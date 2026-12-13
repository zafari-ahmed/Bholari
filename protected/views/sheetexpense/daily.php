<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">Daily Expenses</h1>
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
        <a class="btn btn-success btn-sm" href="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/adddaily">Add Daily</a>
        <span class="pull-right"><strong>Open total:</strong> <?php echo number_format($openSum, 2); ?></span>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                Daily items
                <form method="get" class="form-inline pull-right" style="margin:0;">
                    <select name="status" class="form-control input-sm">
                        <option value="open" <?php echo $status==='open'?'selected':''; ?>>Open</option>
                        <option value="posted" <?php echo $status==='posted'?'selected':''; ?>>Posted</option>
                        <option value="imported" <?php echo $status==='imported'?'selected':''; ?>>Imported</option>
                        <option value="all" <?php echo $status==='all'?'selected':''; ?>>All</option>
                    </select>
                    <select name="category_id" class="form-control input-sm">
                        <option value="0">All categories</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo (int)$c->id; ?>" <?php echo $categoryId==$c->id?'selected':''; ?>><?php echo CHtml::encode($c->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="month" name="month" class="form-control input-sm" value="<?php echo CHtml::encode($month); ?>">
                    <button class="btn btn-primary btn-sm" type="submit">Filter</button>
                </form>
            </div>
            <div class="panel-body" style="overflow-x:auto;">
                <table class="table table-bordered table-striped table-condensed">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Label</th>
                            <th class="text-right">Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($items): foreach ($items as $it): ?>
                        <tr>
                            <td><?php echo $it->entry_date ? date('d-M-Y', strtotime($it->entry_date)) : ''; ?></td>
                            <td><?php echo CHtml::encode($it->category ? $it->category->name : ''); ?></td>
                            <td><?php echo CHtml::encode($it->label); ?></td>
                            <td class="text-right"><?php echo number_format((float)$it->amount, 2); ?></td>
                            <td><?php echo CHtml::encode($it->status); ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5">No items for this filter.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel panel-default">
            <div class="panel-heading">Post open daily → main sheet</div>
            <div class="panel-body">
                <form method="POST" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/postdaily">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo (int)$c->id; ?>"><?php echo CHtml::encode($c->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Post date</label>
                        <input type="date" name="entry_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Description on main sheet</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. LUNCH M/O NOV-2026">
                    </div>
                    <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Sum all OPEN items for this category into one Debit on the main sheet?');">
                        Post sum to main
                    </button>
                </form>
            </div>
        </div>
        <div class="panel panel-default">
            <div class="panel-heading">Add category</div>
            <div class="panel-body">
                <form method="POST" action="<?php echo Yii::app()->baseUrl; ?>/sheetexpense/addcategory">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Category name" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
