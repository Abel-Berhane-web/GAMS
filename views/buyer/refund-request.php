<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Request Refund'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <a href="<?=$appUrl?>/buyer/orders" class="btn btn-secondary btn-sm mb-3">&larr; Back to Orders</a>
            <div class="card" style="max-width:600px;">
                <div class="card-header"><h2 class="card-title">Refund Request — Order #<?=htmlspecialchars($order['order_number'])?></h2></div>
                <div class="card-body">
                    <div style="background:var(--gray-50);padding:16px;border-radius:var(--radius);margin-bottom:20px;">
                        <div class="flex justify-between mb-1"><span>Product</span><strong><?=htmlspecialchars($order['product_name'])?></strong></div>
                        <div class="flex justify-between mb-1"><span>Amount</span><strong><?=number_format($order['total_amount'],2)?> ETB</strong></div>
                        <div class="flex justify-between"><span>Status</span><span class="badge badge-<?=$order['status']==='delivered'?'success':'warning'?>"><?=ucfirst($order['status'])?></span></div>
                    </div>
                    <?php if($existing): ?>
                        <div class="alert alert-warning">A refund request is already pending for this order. Please wait for it to be reviewed.</div>
                    <?php else: ?>
                        <form method="POST" action="<?=$appUrl?>/buyer/refund">
                            <?=$csrf?>
                            <input type="hidden" name="order_id" value="<?=$order['id']?>">
                            <div class="form-group">
                                <label class="form-label">Reason for Refund *</label>
                                <textarea name="reason" class="form-control" rows="4" required placeholder="Explain why you need a refund (e.g., product not received, wrong item, damaged, etc.)"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-block" onclick="return confirm('Submit refund request for <?=number_format($order['total_amount'],2)?> ETB?')">Submit Refund Request</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
