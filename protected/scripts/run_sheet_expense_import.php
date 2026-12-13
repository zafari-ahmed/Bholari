<?php
/**
 * CLI one-time import for SheetExpense.
 * Usage: php protected/scripts/run_sheet_expense_import.php
 */
defined('YII_DEBUG') or define('YII_DEBUG', true);
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/';

$yii = dirname(__FILE__).'/../../framework/yii.php';
require_once($yii);
$config = dirname(__FILE__).'/../config/main.php';
Yii::createWebApplication($config);

$controller = new SheetexpenseController('sheetexpense');
$ref = new ReflectionClass($controller);
$m = $ref->getMethod('importLedgerCsv');
$m->setAccessible(true);
$d = $ref->getMethod('importDailyCsv');
$d->setAccessible(true);

$ledger = dirname(__FILE__).'/../../imports/sheetexpense/sheet_expense_ledger.csv';
$daily = dirname(__FILE__).'/../../imports/sheetexpense/sheet_expense_daily.csv';

Yii::app()->db->createCommand('DELETE FROM sheet_expense_daily')->execute();
Yii::app()->db->createCommand('DELETE FROM sheet_expense_ledger')->execute();

$result = $m->invoke($controller, $ledger, true);
$dailyCount = is_file($daily) ? $d->invoke($controller, $daily) : 0;

SheetExpenseMeta::setValue('import_done', '1');
SheetExpenseMeta::setValue('import_at', date('Y-m-d H:i:s'));
SheetExpenseMeta::setValue('import_rows', (string)$result['rows']);
SheetExpenseMeta::setValue('import_last_balance', (string)$result['last_balance']);

echo "Imported {$result['rows']} ledger rows, {$dailyCount} daily, balance={$result['last_balance']}\n";
