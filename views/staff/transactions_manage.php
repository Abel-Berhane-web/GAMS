<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Manage Transactions'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        
        <div class="page-content">
            <div class="flex justify-between items-center mb-6">
                <div class="flex gap-4">
                    <a href="?status=pending" class="btn <?= $currentStatus === 'pending' ? 'btn-primary' : 'btn-outline' ?>">Pending</a>
                    <a href="?status=completed" class="btn <?= $currentStatus === 'completed' ? 'btn-primary' : 'btn-outline' ?>">Completed</a>
                    <a href="?status=failed" class="btn <?= $currentStatus === 'failed' ? 'btn-primary' : 'btn-outline' ?>">Failed</a>
                </div>
                <div class="flex gap-2">
                    <a href="?type=deposit&status=<?=$currentStatus?>" class="btn btn-sm <?= $currentType === 'deposit' ? 'btn-secondary' : 'btn-outline' ?>">Deposits Only</a>
                    <a href="?type=withdrawal&status=<?=$currentStatus?>" class="btn btn-sm <?= $currentType === 'withdrawal' ? 'btn-secondary' : 'btn-outline' ?>">Withdrawals Only</a>
                    <a href="?status=<?=$currentStatus?>" class="btn btn-sm btn-outline">Clear Type</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($txns)): ?>
                                    <tr><td colspan="7" class="text-center py-8 text-muted">No transactions found.</td></tr>
                                <?php endif; ?>
                                <?php foreach($txns as $txn): ?>
                                    <tr>
                                        <td><?= date('M d, Y H:i', strtotime($txn['created_at'])) ?></td>
                                        <td>
                                            <div class="font-bold"><?= htmlspecialchars($txn['full_name']) ?></div>
                                            <div class="text-xs text-muted"><?= htmlspecialchars($txn['email']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $txn['type'] === 'deposit' ? 'success' : 'warning' ?>">
                                                <?= ucfirst($txn['type']) ?>
                                            </span>
                                        </td>
                                        <td class="font-bold"><?= number_format($txn['amount'], 2) ?> ETB</td>
                                        <td><code class="text-xs"><?= $txn['reference'] ?></code></td>
                                        <td>
                                            <span class="badge badge-<?= $txn['status'] === 'completed' ? 'success' : ($txn['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                                <?= ucfirst($txn['status']) ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <?php if($txn['status'] === 'pending' || ($txn['status'] === 'failed' && $txn['type'] === 'deposit')): ?>
                                                <div class="flex justify-end gap-2">
                                                    <?php if($txn['type'] === 'deposit'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline" onclick="handleTxn(event, 'verify', <?=$txn['id']?>)">Verify Chapa</button>
                                                    <?php endif; ?>
                                                    <?php if($txn['status'] === 'pending'): ?>
                                                    <button type="button" class="btn btn-sm btn-primary" onclick="handleTxn(event, 'approve', <?=$txn['id']?>)">Approve</button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="handleTxn(event, 'reject', <?=$txn['id']?>)">Fail</button>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-xs text-muted">No actions</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function handleTxn(e, action, id) {
    let msg = action === 'approve' ? 'Manually approve this transaction and update user wallet?' : 
             (action === 'reject' ? 'Manually fail this transaction?' : '');
    if(msg && !confirm(msg)) return;
    
    let btn = e.currentTarget || e.target;
    let oldText = btn.innerText;
    btn.innerText = 'Processing...';
    btn.disabled = true;

    fetch('<?=$appUrl?>/staff/transactions/' + action + '/' + id, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: '_csrf=<?=Session::csrfToken()?>',
        redirect: 'manual'
    }).then(() => {
        window.location.reload();
    }).catch(err => {
        alert('Request failed: ' + err);
        btn.innerText = oldText;
        btn.disabled = false;
    });
}
</script>
</body></html>
