<?php

class SheetexpenseController extends Controller
{
	public function init()
	{
		$this->checkSession();
		parent::init();
	}

	protected function userId()
	{
		$user = Yii::app()->session->get('userModel');
		return !empty($user['id']) ? (int)$user['id'] : null;
	}

	public function actionIndex()
	{
		$imported = SheetExpenseMeta::isImported();
		$balance = SheetExpenseLedger::currentBalance();
		$rowCount = (int)SheetExpenseLedger::model()->count();

		$sqlDebit = 'SELECT COALESCE(SUM(debit),0) AS t FROM sheet_expense_ledger';
		$sqlCredit = 'SELECT COALESCE(SUM(credit),0) AS t FROM sheet_expense_ledger';
		$totalDebit = (float)Yii::app()->db->createCommand($sqlDebit)->queryScalar();
		$totalCredit = (float)Yii::app()->db->createCommand($sqlCredit)->queryScalar();

		$openDaily = (float)Yii::app()->db->createCommand(
			"SELECT COALESCE(SUM(amount),0) FROM sheet_expense_daily WHERE status='open'"
		)->queryScalar();

		$criteria = new CDbCriteria();
		$criteria->order = 'sort_order DESC, id DESC';
		$criteria->limit = 15;
		$recent = SheetExpenseLedger::model()->findAll($criteria);

		$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
		$monthStart = $month.'-01';
		$monthEnd = date('Y-m-t', strtotime($monthStart));
		$monthDebit = (float)Yii::app()->db->createCommand(
			'SELECT COALESCE(SUM(debit),0) FROM sheet_expense_ledger WHERE entry_date BETWEEN :a AND :b'
		)->queryScalar(array(':a'=>$monthStart, ':b'=>$monthEnd));
		$monthCredit = (float)Yii::app()->db->createCommand(
			'SELECT COALESCE(SUM(credit),0) FROM sheet_expense_ledger WHERE entry_date BETWEEN :a AND :b'
		)->queryScalar(array(':a'=>$monthStart, ':b'=>$monthEnd));

		$this->render('index', array(
			'imported' => $imported,
			'balance' => $balance,
			'rowCount' => $rowCount,
			'totalDebit' => $totalDebit,
			'totalCredit' => $totalCredit,
			'openDaily' => $openDaily,
			'recent' => $recent,
			'month' => $month,
			'monthDebit' => $monthDebit,
			'monthCredit' => $monthCredit,
		));
	}

	public function actionSheet()
	{
		$criteria = new CDbCriteria();
		$criteria->order = 'sort_order ASC, id ASC';

		$q = isset($_GET['q']) ? trim($_GET['q']) : '';
		$month = isset($_GET['month']) ? trim($_GET['month']) : '';
		if ($q !== '') {
			$criteria->addSearchCondition('description', $q, true);
		}
		if ($month !== '' && preg_match('/^\d{4}-\d{2}$/', $month)) {
			$start = $month.'-01';
			$end = date('Y-m-t', strtotime($start));
			$criteria->addBetweenCondition('entry_date', $start, $end);
		}

		$count = (int)SheetExpenseLedger::model()->count($criteria);
		$pages = new CPagination($count);
		$pages->pageSize = 100;
		$pages->applyLimit($criteria);

		$rows = SheetExpenseLedger::model()->findAll($criteria);
		$balance = SheetExpenseLedger::currentBalance();

		$this->render('sheet', array(
			'rows' => $rows,
			'pages' => $pages,
			'q' => $q,
			'month' => $month,
			'balance' => $balance,
			'count' => $count,
		));
	}

	public function actionAdd()
	{
		$this->render('add', array(
			'balance' => SheetExpenseLedger::currentBalance(),
		));
	}

	public function actionSave()
	{
		if (empty($_POST['description'])) {
			Yii::app()->user->setFlash('error', 'Description is required.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/add');
		}

		$debit = isset($_POST['debit']) ? (float)$_POST['debit'] : 0;
		$credit = isset($_POST['credit']) ? (float)$_POST['credit'] : 0;
		if ($debit <= 0 && $credit <= 0) {
			Yii::app()->user->setFlash('error', 'Enter debit or credit amount.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/add');
		}
		if ($debit > 0 && $credit > 0) {
			Yii::app()->user->setFlash('error', 'Enter either debit or credit, not both.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/add');
		}

		$prev = SheetExpenseLedger::currentBalance();
		$row = new SheetExpenseLedger();
		$row->entry_date = !empty($_POST['entry_date']) ? $_POST['entry_date'] : date('Y-m-d');
		$row->description = trim($_POST['description']);
		$row->ref = isset($_POST['ref']) ? trim($_POST['ref']) : null;
		$row->debit = $debit;
		$row->credit = $credit;
		$row->balance = SheetExpenseLedger::nextBalance($prev, $debit, $credit);
		$row->sort_order = SheetExpenseLedger::nextSortOrder();
		$row->source = 'form';
		$row->created_by = $this->userId();
		$row->created_on = date('Y-m-d H:i:s');
		$row->save(false);

		Yii::app()->user->setFlash('success', 'Ledger entry added. Balance: '.number_format($row->balance, 2));
		$this->redirect(Yii::app()->baseUrl.'/sheetexpense/sheet');
	}

	public function actionDaily()
	{
		$categories = SheetExpenseCategory::activeList();
		$status = isset($_GET['status']) ? $_GET['status'] : 'open';
		$categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
		$month = isset($_GET['month']) ? trim($_GET['month']) : date('Y-m');

		$criteria = new CDbCriteria();
		$criteria->with = array('category');
		$criteria->order = 't.entry_date DESC, t.id DESC';
		if (in_array($status, array('open','posted','imported'), true)) {
			$criteria->addCondition("t.status = :st");
			$criteria->params[':st'] = $status;
		}
		if ($categoryId > 0) {
			$criteria->addCondition('t.category_id = :cid');
			$criteria->params[':cid'] = $categoryId;
		}
		if ($month !== '' && preg_match('/^\d{4}-\d{2}$/', $month)) {
			$start = $month.'-01';
			$end = date('Y-m-t', strtotime($start));
			$criteria->addBetweenCondition('t.entry_date', $start, $end);
		}

		$items = SheetExpenseDaily::model()->findAll($criteria);
		$openSum = (float)Yii::app()->db->createCommand(
			"SELECT COALESCE(SUM(amount),0) FROM sheet_expense_daily WHERE status='open'".
			($categoryId > 0 ? ' AND category_id='.(int)$categoryId : '')
		)->queryScalar();

		$this->render('daily', array(
			'categories' => $categories,
			'items' => $items,
			'status' => $status,
			'categoryId' => $categoryId,
			'month' => $month,
			'openSum' => $openSum,
		));
	}

	public function actionAdddaily()
	{
		$this->render('adddaily', array(
			'categories' => SheetExpenseCategory::activeList(),
		));
	}

	public function actionSavedaily()
	{
		if (empty($_POST['category_id']) || !isset($_POST['amount'])) {
			Yii::app()->user->setFlash('error', 'Category and amount are required.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/adddaily');
		}

		$item = new SheetExpenseDaily();
		$item->category_id = (int)$_POST['category_id'];
		$item->entry_date = !empty($_POST['entry_date']) ? $_POST['entry_date'] : date('Y-m-d');
		$item->label = isset($_POST['label']) ? trim($_POST['label']) : '';
		$item->amount = (float)$_POST['amount'];
		$item->status = 'open';
		$item->created_by = $this->userId();
		$item->created_on = date('Y-m-d H:i:s');
		$item->save(false);

		Yii::app()->user->setFlash('success', 'Daily expense added.');
		$this->redirect(Yii::app()->baseUrl.'/sheetexpense/daily');
	}

	public function actionAddcategory()
	{
		if (!empty($_POST['name'])) {
			$name = trim($_POST['name']);
			$exists = SheetExpenseCategory::model()->findByAttributes(array('name'=>$name));
			if (!$exists) {
				$cat = new SheetExpenseCategory();
				$cat->name = $name;
				$cat->status = 1;
				$cat->created_on = date('Y-m-d H:i:s');
				$cat->save(false);
				Yii::app()->user->setFlash('success', 'Category added.');
			} else {
				Yii::app()->user->setFlash('error', 'Category already exists.');
			}
		}
		$this->redirect(Yii::app()->baseUrl.'/sheetexpense/daily');
	}

	public function actionPostdaily()
	{
		$categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
		$description = isset($_POST['description']) ? trim($_POST['description']) : '';
		$entryDate = !empty($_POST['entry_date']) ? $_POST['entry_date'] : date('Y-m-d');

		if ($categoryId <= 0) {
			Yii::app()->user->setFlash('error', 'Select a category to post.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/daily');
		}

		$cat = SheetExpenseCategory::model()->findByPk($categoryId);
		if (!$cat) {
			Yii::app()->user->setFlash('error', 'Category not found.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/daily');
		}

		$criteria = new CDbCriteria();
		$criteria->addCondition("category_id = :cid AND status = 'open'");
		$criteria->params[':cid'] = $categoryId;
		$items = SheetExpenseDaily::model()->findAll($criteria);
		if (!$items) {
			Yii::app()->user->setFlash('error', 'No open daily items for this category.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/daily');
		}

		$sum = 0;
		foreach ($items as $it) {
			$sum += (float)$it->amount;
		}
		$sum = round($sum, 2);
		if ($description === '') {
			$description = strtoupper($cat->name).' M/O '.date('M-Y', strtotime($entryDate));
		}

		$transaction = Yii::app()->db->beginTransaction();
		try {
			$prev = SheetExpenseLedger::currentBalance();
			$ledger = new SheetExpenseLedger();
			$ledger->entry_date = $entryDate;
			$ledger->description = $description;
			$ledger->ref = null;
			$ledger->debit = $sum;
			$ledger->credit = 0;
			$ledger->balance = SheetExpenseLedger::nextBalance($prev, $sum, 0);
			$ledger->sort_order = SheetExpenseLedger::nextSortOrder();
			$ledger->source = 'daily_post';
			$ledger->created_by = $this->userId();
			$ledger->created_on = date('Y-m-d H:i:s');
			$ledger->save(false);

			$batchId = (int)$ledger->id;
			$ledger->daily_batch_id = $batchId;
			$ledger->save(false);

			foreach ($items as $it) {
				$it->status = 'posted';
				$it->ledger_id = $batchId;
				$it->save(false);
			}

			$transaction->commit();
			Yii::app()->user->setFlash('success', 'Posted '.number_format($sum, 2).' to main sheet as debit.');
		} catch (Exception $e) {
			$transaction->rollback();
			Yii::app()->user->setFlash('error', 'Post failed: '.$e->getMessage());
		}

		$this->redirect(Yii::app()->baseUrl.'/sheetexpense/sheet');
	}

	public function actionImport()
	{
		$this->render('import', array(
			'imported' => SheetExpenseMeta::isImported(),
			'rowCount' => (int)SheetExpenseLedger::model()->count(),
			'balance' => SheetExpenseLedger::currentBalance(),
		));
	}

	public function actionDoimport()
	{
		$force = !empty($_POST['force']);
		if (SheetExpenseMeta::isImported() && !$force) {
			Yii::app()->user->setFlash('error', 'Import already done. Tick force re-import only if you intend to wipe and reload.');
			$this->redirect(Yii::app()->baseUrl.'/sheetexpense/import');
		}

		$uploadFolder = Yii::getPathOfAlias('webroot').'/imports/sheetexpense/';
		if (!is_dir($uploadFolder)) {
			@mkdir($uploadFolder, 0777, true);
		}

		$xlsxPath = null;
		$ledgerCsv = null;
		$dailyCsv = null;

		if (!empty($_FILES['sheetfile']['tmp_name'])) {
			$orig = $_FILES['sheetfile']['name'];
			$ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
			$saved = $uploadFolder.'upload_'.date('Ymd_His').'.'.$ext;
			if (!move_uploaded_file($_FILES['sheetfile']['tmp_name'], $saved)) {
				Yii::app()->user->setFlash('error', 'Upload failed.');
				$this->redirect(Yii::app()->baseUrl.'/sheetexpense/import');
			}
			if ($ext === 'csv') {
				$ledgerCsv = $saved;
			} elseif (in_array($ext, array('xlsx','xls'), true)) {
				$xlsxPath = $saved;
			} else {
				Yii::app()->user->setFlash('error', 'Upload .xlsx or ledger .csv');
				$this->redirect(Yii::app()->baseUrl.'/sheetexpense/import');
			}
		} else {
			// Use bundled workbook under doc/
			$bundled = Yii::getPathOfAlias('webroot').'/doc/GB EXPENSE SHEET.xlsx';
			if (!is_file($bundled)) {
				Yii::app()->user->setFlash('error', 'No file uploaded and doc/GB EXPENSE SHEET.xlsx not found.');
				$this->redirect(Yii::app()->baseUrl.'/sheetexpense/import');
			}
			$xlsxPath = $bundled;
		}

		if ($xlsxPath) {
			$converted = $this->convertXlsxToCsv($xlsxPath, $uploadFolder);
			if (!$converted) {
				Yii::app()->user->setFlash('error', 'Could not convert XLSX. Install openpyxl for Python or upload a CSV.');
				$this->redirect(Yii::app()->baseUrl.'/sheetexpense/import');
			}
			$ledgerCsv = $converted['ledger'];
			$dailyCsv = $converted['daily'];
		}

		$result = $this->importLedgerCsv($ledgerCsv, $force);
		$dailyCount = 0;
		if ($dailyCsv && is_file($dailyCsv)) {
			$dailyCount = $this->importDailyCsv($dailyCsv);
		}

		SheetExpenseMeta::setValue('import_done', '1');
		SheetExpenseMeta::setValue('import_at', date('Y-m-d H:i:s'));
		SheetExpenseMeta::setValue('import_rows', (string)$result['rows']);
		SheetExpenseMeta::setValue('import_last_balance', (string)$result['last_balance']);

		Yii::app()->user->setFlash(
			'success',
			'Imported '.$result['rows'].' ledger rows'.
			($dailyCount ? ' and '.$dailyCount.' daily notes' : '').
			'. Closing balance: '.number_format($result['last_balance'], 2)
		);
		$this->redirect(Yii::app()->baseUrl.'/sheetexpense/index');
	}

	protected function convertXlsxToCsv($xlsxPath, $outDir)
	{
		$script = Yii::getPathOfAlias('application').'/scripts/sheet_expense_xlsx_to_csv.py';
		$pyCandidates = array(
			'/tmp/xlsvenv/bin/python',
			'/usr/bin/python3',
			'python3',
		);
		$py = null;
		foreach ($pyCandidates as $c) {
			if ($c === 'python3' || is_file($c)) {
				$py = $c;
				break;
			}
		}
		if (!$py || !is_file($script)) {
			return false;
		}

		$cmd = escapeshellcmd($py).' '.escapeshellarg($script).' '.escapeshellarg($xlsxPath).
			' --out-dir '.escapeshellarg($outDir).' 2>&1';
		exec($cmd, $output, $code);
		if ($code !== 0) {
			Yii::log('sheetexpense convert failed: '.implode("\n", $output), CLogger::LEVEL_ERROR);
			return false;
		}

		$ledger = $outDir.'/sheet_expense_ledger.csv';
		$daily = $outDir.'/sheet_expense_daily.csv';
		if (!is_file($ledger)) {
			return false;
		}
		return array('ledger'=>$ledger, 'daily'=>is_file($daily) ? $daily : null);
	}

	protected function importLedgerCsv($csvPath, $force = false)
	{
		if ($force) {
			Yii::app()->db->createCommand('DELETE FROM sheet_expense_daily')->execute();
			Yii::app()->db->createCommand('DELETE FROM sheet_expense_ledger')->execute();
		}

		$fh = fopen($csvPath, 'r');
		if ($fh === false) {
			throw new CHttpException(500, 'Unable to read ledger CSV');
		}

		$header = fgetcsv($fh);
		$rows = 0;
		$sort = 0;
		$lastBal = 0.0;
		$prevBal = null;
		$batch = array();
		$now = date('Y-m-d H:i:s');
		$userId = $this->userId();

		while (($cols = fgetcsv($fh)) !== false) {
			if (count($cols) < 2) {
				continue;
			}
			$dateRaw = isset($cols[0]) ? trim($cols[0]) : '';
			$desc = isset($cols[1]) ? trim($cols[1]) : '';
			$ref = isset($cols[2]) ? trim($cols[2]) : '';
			$debit = $this->parseAmount(isset($cols[3]) ? $cols[3] : '');
			$credit = $this->parseAmount(isset($cols[4]) ? $cols[4] : '');
			$balSheet = $this->parseAmount(isset($cols[5]) ? $cols[5] : '');

			if ($desc === '' && $dateRaw === '' && $debit == 0 && $credit == 0) {
				continue;
			}

			$entryDate = $this->parseDate($dateRaw);
			// Prefer Excel BAL when present so import matches sheet; else recompute.
			if (isset($cols[5]) && trim((string)$cols[5]) !== '' && is_numeric(str_replace(array(',', ' '), '', $cols[5]))) {
				$balance = $balSheet;
			} elseif ($prevBal === null) {
				$balance = SheetExpenseLedger::nextBalance(0, $debit, $credit);
			} else {
				$balance = SheetExpenseLedger::nextBalance($prevBal, $debit, $credit);
			}
			$prevBal = $balance;
			$lastBal = $balance;
			$sort++;

			$batch[] = array(
				$entryDate,
				$desc,
				$ref !== '' ? $ref : null,
				$debit,
				$credit,
				$balance,
				$sort,
				'import',
				$userId,
				$now,
			);
			$rows++;

			if (count($batch) >= 500) {
				$this->insertLedgerBatch($batch);
				$batch = array();
			}
		}
		fclose($fh);

		if ($batch) {
			$this->insertLedgerBatch($batch);
		}

		return array('rows'=>$rows, 'last_balance'=>$lastBal);
	}

	protected function insertLedgerBatch($batch)
	{
		$placeholders = array();
		$params = array();
		$i = 0;
		foreach ($batch as $row) {
			$placeholders[] = '(:d'.$i.',:desc'.$i.',:ref'.$i.',:deb'.$i.',:cre'.$i.',:bal'.$i.',:so'.$i.',:src'.$i.',:cb'.$i.',:co'.$i.')';
			$params[':d'.$i] = $row[0];
			$params[':desc'.$i] = $row[1];
			$params[':ref'.$i] = $row[2];
			$params[':deb'.$i] = $row[3];
			$params[':cre'.$i] = $row[4];
			$params[':bal'.$i] = $row[5];
			$params[':so'.$i] = $row[6];
			$params[':src'.$i] = $row[7];
			$params[':cb'.$i] = $row[8];
			$params[':co'.$i] = $row[9];
			$i++;
		}
		$sql = 'INSERT INTO sheet_expense_ledger
			(entry_date, description, ref, debit, credit, balance, sort_order, source, created_by, created_on)
			VALUES '.implode(',', $placeholders);
		Yii::app()->db->createCommand($sql)->execute($params);
	}

	protected function importDailyCsv($csvPath)
	{
		$cat = SheetExpenseCategory::model()->findByAttributes(array('name'=>'Food / Lunch'));
		if (!$cat) {
			$cat = new SheetExpenseCategory();
			$cat->name = 'Food / Lunch';
			$cat->status = 1;
			$cat->created_on = date('Y-m-d H:i:s');
			$cat->save(false);
		}
		$catId = (int)$cat->id;
		$fh = fopen($csvPath, 'r');
		if ($fh === false) {
			return 0;
		}
		fgetcsv($fh);
		$count = 0;
		$now = date('Y-m-d H:i:s');
		$userId = $this->userId();
		while (($cols = fgetcsv($fh)) !== false) {
			$label = isset($cols[0]) ? trim($cols[0]) : '';
			$amount = $this->parseAmount(isset($cols[1]) ? $cols[1] : '');
			if ($label === '' && $amount == 0) {
				continue;
			}
			$entryDate = $this->parseDate($label);
			$item = new SheetExpenseDaily();
			$item->category_id = $catId;
			$item->entry_date = $entryDate;
			$item->label = $entryDate ? ($label !== $entryDate ? $label : 'Daily food') : $label;
			$item->amount = $amount;
			$item->status = 'imported';
			$item->created_by = $userId;
			$item->created_on = $now;
			$item->save(false);
			$count++;
		}
		fclose($fh);
		return $count;
	}

	protected function parseAmount($v)
	{
		if ($v === null || $v === '') {
			return 0.0;
		}
		$v = str_replace(array(',', ' '), '', trim((string)$v));
		return is_numeric($v) ? round((float)$v, 2) : 0.0;
	}

	protected function parseDate($v)
	{
		if ($v === null || $v === '') {
			return null;
		}
		$v = trim((string)$v);
		if (preg_match('/^\d{4}-\d{2}-\d{2}/', $v)) {
			return substr($v, 0, 10);
		}
		$ts = strtotime($v);
		if ($ts) {
			return date('Y-m-d', $ts);
		}
		return null;
	}
}
