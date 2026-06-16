<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['commission_rate']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="stat-card mb-4" style="max-width:300px;"><div class="stat-icon green">&#128178;</div><div><div class="stat-value"><?=number_format($totalComm,2)?></div><div class="stat-label">Total Commission (ETB)</div></div></div>
            <div class="table-wrapper"><table>
                <thead><tr><th>Order</th><th>Buyer Comm</th><th>Farmer Comm</th><th>Total</th><th>Rates</th><th>Date</th></tr></thead>
                <tbody><?php foreach($commissions as $c):?>
                <tr><td class="font-semibold"><?=$c['order_number']?></td>
                    <td><?=number_format($c['buyer_commission'],2)?></td><td><?=number_format($c['farmer_commission'],2)?></td>
                    <td class="text-green font-bold"><?=number_format($c['total_commission'],2)?></td>
                    <td class="text-sm"><?=$c['buyer_rate']?>% / <?=$c['farmer_rate']?>%</td>
                    <td class="text-sm text-muted"><?=date('M d',strtotime($c['created_at']))?></td></tr>
                <?php endforeach;?></tbody>
            </table></div>
        </div>
    </div>
</div>
</body></html>
