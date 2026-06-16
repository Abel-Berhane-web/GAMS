<?php
$role = $currentUser['role'] ?? 'buyer';
$sidebarMap = ['farmer'=>'farmer','buyer'=>'buyer','staff'=>'staff','office_head'=>'staff','admin'=>'admin'];
$sidebarFolder = $sidebarMap[$role] ?? 'buyer';
?>
<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['transaction_history']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if(empty($txns)):?><div class="empty-state"><p><?=$t['no_transactions']?></p></div>
            <?php else:?>
            <div class="table-wrapper"><table>
                <thead><tr><th>Date</th><th>Type</th><th><?=$t['amount']?></th><th>Fee</th><th>Before</th><th>After</th><th>Ref</th><th><?=$t['status']?></th></tr></thead>
                <tbody><?php foreach($txns as $tx):?>
                <tr><td class="text-sm"><?=date('M d, H:i',strtotime($tx['created_at']))?></td>
                    <td><span class="badge badge-<?=in_array($tx['type'],['deposit','earning','refund'])?'green':'blue'?>"><?=ucfirst($tx['type'])?></span></td>
                    <td class="font-bold"><?=number_format($tx['amount'],2)?></td>
                    <td class="text-sm"><?=$tx['fee']>0?number_format($tx['fee'],2):'-'?></td>
                    <td class="text-sm"><?=number_format($tx['balance_before'],2)?></td>
                    <td class="text-sm"><?=number_format($tx['balance_after'],2)?></td>
                    <td class="text-xs text-muted"><?=$tx['reference']??'-'?></td>
                    <td><span class="badge badge-<?=$tx['status']==='completed'?'green':'yellow'?>"><?=ucfirst($tx['status'])?></span></td></tr>
                <?php endforeach;?></tbody>
            </table></div>
            <?php endif;?>
        </div>
    </div>
</div>
</body></html>
