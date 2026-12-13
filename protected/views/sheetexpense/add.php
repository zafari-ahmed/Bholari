<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Add Sheet Entry</h1>
        <?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
            <div class="alert alert-<?php echo $key === 'error' ? 'danger' : 'info'; ?> alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo CHtml::encode($message); ?>
            </div>
        <?php endforeach; ?>
        <p>Current balance: <strong><?php echo number_format($balance, 2); ?></strong></p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="panel panel-default">
            <div class="panel-heading">Main ledger (DATE / DESCRIPTION / REF / DEBIT / CREDIT)</div>
            <div class="panel-body">
                <form method="POST" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/save" role="form">
                    <div class="form-group col-lg-4">
                        <label>Date</label>
                        <input type="date" name="entry_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group col-lg-8">
                        <label>Description</label>
                        <input type="text" name="description" class="form-control" required autocomplete="off">
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Ref</label>
                        <input type="text" name="ref" class="form-control" autocomplete="off">
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Debit</label>
                        <input type="number" step="0.01" min="0" name="debit" class="form-control" value="0">
                    </div>
                    <div class="form-group col-lg-4">
                        <label>Credit</label>
                        <input type="number" step="0.01" min="0" name="credit" class="form-control" value="0">
                    </div>
                    <div class="col-lg-12">
                        <p class="help-block">Enter either Debit or Credit (not both). Balance updates as previous − debit + credit.</p>
                        <button type="submit" class="btn btn-success">Save Entry</button>
                        <a href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/sheet" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
