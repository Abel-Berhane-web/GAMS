<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['office_wallet']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="flex justify-between items-center mb-4">
                <div class="stat-card" style="max-width:300px; margin-bottom:0;">
                    <div class="stat-icon green">&#127970;</div>
                    <div>
                        <div class="stat-value"><?=number_format($wallet['balance']??0,2)?></div>
                        <div class="stat-label">Office Balance (ETB)</div>
                    </div>
                </div>
                <a href="<?=$appUrl?>/staff/withdraw" class="btn btn-primary btn-lg">Withdraw Money</a>
            </div>
            <div class="card"><div class="card-header"><h2 class="card-title">Recent Transactions</h2></div>
                <?php if(empty($txns)):?><div class="card-body"><div class="empty-state"><p>No transactions.</p></div></div>
                <?php else:?>
                <div class="table-wrapper"><table>
                    <thead><tr><th>Date</th><th>Type</th><th><?=$t['amount']?></th><th><?=$t['description']?></th></tr></thead>
                    <tbody><?php foreach($txns as $tx):?>
                    <tr><td class="text-sm"><?=date('M d, H:i',strtotime($tx['created_at']))?></td>
                        <td><span class="badge badge-green"><?=ucfirst($tx['type'])?></span></td>
                        <td class="font-bold text-green"><?=number_format($tx['amount'],2)?></td>
                        <td class="text-sm"><?=htmlspecialchars($tx['description']??'')?></td></tr>
                    <?php endforeach;?></tbody>
                </table></div>
                <?php endif;?>
            </div>
        </div>
    </div>
</div>
</body></html>
