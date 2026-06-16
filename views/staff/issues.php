<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Issues & Helpdesk'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            
            <div class="flex gap-4 mb-4" style="border-bottom: 2px solid var(--gray-200); padding-bottom: 16px;">
                <a href="?tab=reports" class="btn <?= $tab === 'reports' ? 'btn-primary' : 'btn-outline' ?>" style="border-radius: 20px;">
                    <?= icon('flag', 16) ?> User Reports
                </a>
                <a href="?tab=refunds" class="btn <?= $tab === 'refunds' ? 'btn-primary' : 'btn-outline' ?>" style="border-radius: 20px;">
                    <?= icon('refund', 16) ?> Refund Requests
                </a>
            </div>

            <?php if ($tab === 'reports'): ?>
                <!-- REPORTS TAB -->
                <div class="flex gap-2 mb-4">
                    <a href="?tab=reports&status=open" class="badge badge-<?= $currentStatus === 'open' ? 'blue' : 'gray' ?>">Open</a>
                    <a href="?tab=reports&status=in_progress" class="badge badge-<?= $currentStatus === 'in_progress' ? 'yellow' : 'gray' ?>">In Progress</a>
                    <a href="?tab=reports&status=resolved" class="badge badge-<?= $currentStatus === 'resolved' ? 'green' : 'gray' ?>">Resolved</a>
                    <a href="?tab=reports&status=closed" class="badge badge-<?= $currentStatus === 'closed' ? 'gray' : 'gray' ?>" style="<?= $currentStatus === 'closed' ? 'background:var(--gray-800);color:#fff;' : '' ?>">Closed</a>
                </div>
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th><th>User</th><th>Category</th><th>Subject</th><th>Status</th><th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($reports)): ?>
                                        <tr><td colspan="6" class="text-center py-8 text-muted">No reports found.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach($reports as $r): ?>
                                        <tr>
                                            <td><?= date('M d, Y H:i', strtotime($r['created_at'])) ?></td>
                                            <td><strong><?= htmlspecialchars($r['full_name']) ?></strong><br><span class="text-xs text-muted"><?= htmlspecialchars($r['email']) ?></span></td>
                                            <td><span class="badge badge-blue"><?= str_replace('_', ' ', ucfirst($r['category'])) ?></span></td>
                                            <td>
                                                <strong><?= htmlspecialchars($r['subject']) ?></strong>
                                                <div class="text-xs text-muted" style="max-width:250px;"><?= htmlspecialchars(substr($r['message'], 0, 80)) ?>...</div>
                                            </td>
                                            <td><span class="badge badge-<?= $r['status']==='resolved'?'success':($r['status']==='open'?'warning':'info') ?>"><?= ucfirst(str_replace('_',' ',$r['status'])) ?></span></td>
                                            <td class="text-right">
                                                <?php if($r['status'] !== 'closed' && $r['status'] !== 'resolved'): ?>
                                                    <form method="POST" action="<?=$appUrl?>/staff/reports/resolve/<?=$r['id']?>" style="display:inline;">
                                                        <?=$csrf?>
                                                        <input type="hidden" name="new_status" value="resolved">
                                                        <input type="hidden" name="admin_notes" value="">
                                                        <button type="submit" class="btn btn-sm btn-primary" onclick="let n=prompt('Resolution notes:'); if(n!==null)this.form.admin_notes.value=n; return n!==null;">Resolve</button>
                                                    </form>
                                                    <form method="POST" action="<?=$appUrl?>/staff/reports/resolve/<?=$r['id']?>" style="display:inline;">
                                                        <?=$csrf?>
                                                        <input type="hidden" name="new_status" value="in_progress">
                                                        <input type="hidden" name="admin_notes" value="Under review">
                                                        <button type="submit" class="btn btn-sm btn-outline">Progress</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-xs text-muted"><?= $r['admin_notes'] ? htmlspecialchars(substr($r['admin_notes'],0,50)) : 'Done' ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- REFUNDS TAB -->
                <div class="flex gap-2 mb-4">
                    <a href="?tab=refunds&status=pending" class="badge badge-<?= $currentStatus === 'pending' ? 'yellow' : 'gray' ?>">Pending</a>
                    <a href="?tab=refunds&status=approved" class="badge badge-<?= $currentStatus === 'approved' ? 'green' : 'gray' ?>">Approved</a>
                    <a href="?tab=refunds&status=rejected" class="badge badge-<?= $currentStatus === 'rejected' ? 'red' : 'gray' ?>">Rejected</a>
                </div>
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Date</th><th>Buyer</th><th>Order</th><th>Amount</th><th>Reason</th><th>Status</th><th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($refunds)): ?>
                                        <tr><td colspan="7" class="text-center py-8 text-muted">No refund requests found.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach($refunds as $r): ?>
                                        <tr>
                                            <td><?= date('M d, Y H:i', strtotime($r['created_at'])) ?></td>
                                            <td><strong><?= htmlspecialchars($r['buyer_name']) ?></strong><br><span class="text-xs text-muted"><?= htmlspecialchars($r['buyer_email']) ?></span></td>
                                            <td><code>#<?= htmlspecialchars($r['order_number']) ?></code></td>
                                            <td class="font-bold"><?= number_format($r['amount'], 2) ?> ETB</td>
                                            <td style="max-width:200px;"><?= htmlspecialchars(substr($r['reason'], 0, 100)) ?></td>
                                            <td><span class="badge badge-<?= $r['status']==='approved'?'success':($r['status']==='pending'?'warning':'danger') ?>"><?= ucfirst($r['status']) ?></span></td>
                                            <td class="text-right">
                                                <?php if($r['status'] === 'pending'): ?>
                                                    <div class="flex justify-end gap-2">
                                                        <form method="POST" action="<?=$appUrl?>/staff/refunds/approve/<?=$r['id']?>">
                                                            <?=$csrf?>
                                                            <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Approve refund of <?=number_format($r['amount'],2)?> ETB? This will credit the buyer and debit the farmer.')">Approve</button>
                                                        </form>
                                                        <form method="POST" action="<?=$appUrl?>/staff/refunds/reject/<?=$r['id']?>">
                                                            <?=$csrf?>
                                                            <input type="hidden" name="admin_notes" value="">
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="let n=prompt('Reason for rejection:'); if(!n)return false; this.form.admin_notes.value=n; return true;">Reject</button>
                                                        </form>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-xs text-muted">Processed</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body></html>
