<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Report a Problem'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:650px;">
                <div class="card-header"><h2 class="card-title">Report a Problem to Office</h2></div>
                <div class="card-body">
                    <form method="POST" action="<?=$appUrl?>/buyer/report">
                        <?=$csrf?>
                        <div class="form-group">
                            <label class="form-label">Category *</label>
                            <select name="category" class="form-control" required>
                                <option value="transaction_issue">Transaction Issue</option>
                                <option value="product_issue">Product Issue</option>
                                <option value="refund_request">Refund Request</option>
                                <option value="fraud">Fraud / Suspicious Activity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Related Order (optional)</label>
                            <select name="related_order_id" class="form-control">
                                <option value="">— None —</option>
                                <?php foreach($orders as $o): ?>
                                    <option value="<?=$o['id']?>">#<?=htmlspecialchars($o['order_number'])?> — <?=htmlspecialchars($o['product_name'])?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" required placeholder="Brief description of the issue">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required placeholder="Describe your problem in detail..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block">Submit Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
