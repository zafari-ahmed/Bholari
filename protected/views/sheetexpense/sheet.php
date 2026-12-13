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

<div class="row" style="margin-bottom:10px;">
    <div class="col-lg-12">
        <a class="btn btn-default btn-sm" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense">Dashboard</a>
        <a class="btn btn-success btn-sm" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/add">Add Entry</a>
        <a class="btn btn-info btn-sm" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/daily">Daily</a>
        <span class="pull-right"><strong>Balance:</strong> <?php echo number_format($balance, 2); ?> &nbsp;|&nbsp; <strong>Rows:</strong> <?php echo number_format($count); ?></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                Ledger (A–F)
                <form method="get" class="form-inline pull-right" style="margin:0;">
                    <input type="month" name="month" class="form-control input-sm" value="<?php echo CHtml::encode($month); ?>">
                    <input type="text" name="q" class="form-control input-sm" placeholder="Search description" value="<?php echo CHtml::encode($q); ?>">
                    <button class="btn btn-primary btn-sm" type="submit">Filter</button>
                    <a class="btn btn-default btn-sm" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/sheet">Clear</a>
                </form>
            </div>
            <div class="panel-body" style="overflow-x:auto;">
                <table class="table table-bordered table-striped table-condensed" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th style="width:110px;">DATE</th>
                            <th>DESCRIPTION</th>
                            <th style="width:100px;">REF</th>
                            <th class="text-right" style="width:120px;">DEBIT</th>
                            <th class="text-right" style="width:120px;">CREDIT</th>
                            <th class="text-right" style="width:120px;">BAL</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($rows): foreach ($rows as $r): ?>
                        <tr>
                            <td><?php echo (int)$r->sort_order; ?></td>
                            <td><?php echo $r->entry_date ? date('d-M-Y', strtotime($r->entry_date)) : ''; ?></td>
                            <td><?php echo CHtml::encode($r->description); ?></td>
                            <td><?php echo CHtml::encode($r->ref); ?></td>
                            <td class="text-right"><?php echo $r->debit > 0 ? number_format((float)$r->debit, 2) : ''; ?></td>
                            <td class="text-right"><?php echo $r->credit > 0 ? number_format((float)$r->credit, 2) : ''; ?></td>
                            <td class="text-right"><strong><?php echo number_format((float)$r->balance, 2); ?></strong></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="7">No rows. Run one-time import first.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                <?php $this->widget('CLinkPager', array('pages'=>$pages)); ?>
            </div>
        </div>
    </div>
</div>
