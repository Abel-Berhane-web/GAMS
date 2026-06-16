<?php
// Determine which sidebar to show based on user role
$role = $currentUser['role'] ?? 'buyer';
$sidebarMap = ['farmer'=>'farmer','buyer'=>'buyer','staff'=>'staff','office_head'=>'staff','admin'=>'admin'];
$sidebarFolder = $sidebarMap[$role] ?? 'buyer';
?>
<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['wallet']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- Premium Wallet Hero -->
            <div class="dashboard-hero">
                <div class="hero-balance-section">
                    <div class="balance-label">Current Account Balance</div>
                    <div class="balance-value"><?= number_format($wallet['balance'] ?? 0, 2) ?> <span style="font-size: 1.5rem; opacity: 0.8;">ETB</span></div>
                    <div class="balance-sub">Secured and encrypted</div>
                    <div style="margin-top: 30px; display: flex; gap: 15px;">
                        <a href="<?=$appUrl?>/wallet/deposit" class="btn btn-primary" style="background: white; color: var(--primary); border: none; font-weight: bold;"><?= $t['deposit_money'] ?></a>
                        <a href="<?=$appUrl?>/wallet/withdraw" class="btn btn-outline" style="border-color: white; color: white;"><?= $t['withdraw_money'] ?></a>
                    </div>
                </div>
                <div class="hero-stats-section">
                    <div class="hero-stats-title">FINANCIAL SUMMARY</div>
                    <div class="grid-2" style="gap: 15px;">
                        <div style="padding: 15px; background: rgba(255,255,255,0.1); border-radius: var(--radius);">
                            <div style="font-size: 1.25rem; font-weight: 800;"><?= number_format($wallet['total_earned'] ?? 0, 2) ?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">TOTAL EARNED</div>
                        </div>
                        <div style="padding: 15px; background: rgba(255,255,255,0.1); border-radius: var(--radius);">
                            <div style="font-size: 1.25rem; font-weight: 800;"><?= number_format($wallet['total_spent'] ?? 0, 2) ?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">TOTAL SPENT</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h2 class="card-title"><?=$t['transaction_history']?></h2><a href="<?=$appUrl?>/wallet/transactions" class="btn btn-outline btn-sm"><?=$t['view_all']?></a></div>
                <?php if(empty($txns)):?><div class="card-body"><div class="empty-state"><p><?=$t['no_transactions']?></p></div></div>
                <?php else:?>
                <div class="table-wrapper"><table>
                    <thead><tr><th>Date</th><th>Type</th><th><?=$t['amount']?></th><th>Fee</th><th>Balance</th><th><?=$t['status']?></th></tr></thead>
                    <tbody><?php foreach($txns as $tx):?>
                    <tr><td class="text-sm"><?=date('M d, H:i',strtotime($tx['created_at']))?></td>
                        <td><span class="badge badge-<?=in_array($tx['type'],['deposit','earning','refund'])?'green':'blue'?>"><?=ucfirst($tx['type'])?></span></td>
                        <td class="font-bold <?=in_array($tx['type'],['deposit','earning','refund'])?'text-green':'text-red'?>"><?=in_array($tx['type'],['deposit','earning','refund'])?'+':'-'?><?=number_format($tx['amount'],2)?></td>
                        <td class="text-sm"><?=$tx['fee']>0?number_format($tx['fee'],2):'-'?></td>
                        <td class="text-sm"><?=number_format($tx['balance_after'],2)?></td>
                        <td><span class="badge badge-<?=$tx['status']==='completed'?'green':'yellow'?>"><?=ucfirst($tx['status'])?></span></td></tr>
                    <?php endforeach;?></tbody>
                </table></div>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>
</body></html>
