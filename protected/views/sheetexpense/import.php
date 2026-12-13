<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">One-time Sheet Import</h1>
        <?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
            <div class="alert alert-<?php echo $key === 'error' ? 'danger' : 'info'; ?> alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo CHtml::encode($message); ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="panel panel-default">
            <div class="panel-heading">Import GB EXPENSE SHEET</div>
            <div class="panel-body">
                <?php if ($imported): ?>
                    <div class="alert alert-success">
                        Import already completed. Ledger rows: <strong><?php echo number_format($rowCount); ?></strong>,
                        balance: <strong><?php echo number_format($balance, 2); ?></strong>.
                        Use forms to add new expenses.
                    </div>
                <?php else: ?>
                    <p>Upload the Excel once (or leave empty to use <code>doc/GB EXPENSE SHEET.xlsx</code>). After import, all new entries go through forms.</p>
                <?php endif; ?>

                <form method="POST" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/doimport" enctype="multipart/form-data" role="form">
                    <div class="form-group">
                        <label>XLSX / CSV file (optional if bundled file exists)</label>
                        <input type="file" name="sheetfile" class="form-control" accept=".xlsx,.xls,.csv">
                    </div>
                    <?php if ($imported): ?>
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="force" value="1"> Force re-import (wipes ledger &amp; daily and reloads)
                            </label>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Run one-time import now?');">
                        <?php echo $imported ? 'Re-import' : 'Import now'; ?>
                    </button>
                    <a href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense" class="btn btn-default">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
