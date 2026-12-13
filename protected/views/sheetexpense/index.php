<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">GB Expense Sheet</h1>
        <?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
            <div class="alert alert-<?php echo $key === 'error' ? 'danger' : 'info'; ?> alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo CHtml::encode($message); ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="row" style="margin-bottom:15px;">
    <div class="col-lg-12">
        <a class="btn btn-primary" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/sheet">View Sheet</a>
        <a class="btn btn-success" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/add">Add Entry</a>
        <a class="btn btn-info" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/daily">Daily Expenses</a>
        <a class="btn btn-warning" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/adddaily">Add Daily</a>
        <?php if (!$imported): ?>
            <a class="btn btn-danger" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/import">One-time XLS Import</a>
        <?php else: ?>
            <a class="btn btn-default" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/import">Import status</a>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <div style="font-size:28px;"><?php echo number_format($balance, 2); ?></div>
                        <div>Current Balance</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-red">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <div style="font-size:28px;"><?php echo number_format($totalDebit, 2); ?></div>
                        <div>Total Debit</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-green">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <div style="font-size:28px;"><?php echo number_format($totalCredit, 2); ?></div>
                        <div>Total Credit</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="panel panel-yellow">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <div style="font-size:28px;"><?php echo number_format($openDaily, 2); ?></div>
                        <div>Open Daily</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                Month snapshot
                <form method="get" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/index" class="pull-right" style="margin:0;">
                    <input type="month" name="month" value="<?php echo CHtml::encode($month); ?>" onchange="this.form.submit()">
                </form>
            </div>
            <div class="panel-body">
                <p><strong>Rows in sheet:</strong> <?php echo number_format($rowCount); ?></p>
                <p><strong>Month debit:</strong> <?php echo number_format($monthDebit, 2); ?></p>
                <p><strong>Month credit:</strong> <?php echo number_format($monthCredit, 2); ?></p>
                <p><strong>Import:</strong> <?php echo $imported ? 'Done — use forms for new entries' : 'Not done yet'; ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel panel-default">
            <div class="panel-heading">Latest ledger entries</div>
            <div class="panel-body" style="max-height:320px;overflow:auto;">
                <table class="table table-condensed table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Credit</th>
                            <th class="text-right">Bal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($recent): foreach ($recent as $r): ?>
                        <tr>
                            <td><?php echo $r->entry_date ? date('d-M-Y', strtotime($r->entry_date)) : ''; ?></td>
                            <td><?php echo CHtml::encode($r->description); ?></td>
                            <td class="text-right"><?php echo $r->debit > 0 ? number_format($r->debit, 2) : ''; ?></td>
                            <td class="text-right"><?php echo $r->credit > 0 ? number_format($r->credit, 2) : ''; ?></td>
                            <td class="text-right"><?php echo number_format($r->balance, 2); ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5">No entries yet. Run one-time import.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
