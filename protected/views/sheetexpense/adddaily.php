<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Add Daily Expense</h1>
        <?php foreach (Yii::app()->user->getFlashes() as $key => $message): ?>
            <div class="alert alert-<?php echo $key === 'error' ? 'danger' : 'info'; ?> alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo CHtml::encode($message); ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="panel panel-default">
            <div class="panel-heading">Daily (food / office / advances)</div>
            <div class="panel-body">
                <form method="POST" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/savedaily" role="form">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo (int)$c->id; ?>"><?php echo CHtml::encode($c->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="entry_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Label / note</label>
                        <input type="text" name="label" class="form-control" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label>Amount</label>
                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Save Daily</button>
                    <a href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/daily" class="btn btn-default">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
