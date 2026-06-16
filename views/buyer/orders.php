<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['my_orders']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if(empty($orders)):?><div class="empty-state"><div class="icon">&#128203;</div><p>No orders yet.</p><a href="<?=$appUrl?>/buyer/browse" class="btn btn-primary"><?=$t['browse_products']?></a></div>
            <?php else:?>
            <div class="table-wrapper"><table>
                <thead><tr><th>#</th><th><?=$t['product_name']?></th><th><?=$t['farmer']?></th><th>Qty</th><th><?=$t['total']?></th><th><?=$t['status']?></th><th>Date</th><th>Action</th></tr></thead>
                <tbody><?php foreach($orders as $o):?>
                <tr>
                    <td class="font-semibold"><?=$o['order_number']?></td>
                    <td>
                        <div class="font-semibold"><?=htmlspecialchars($o['product_name'])?></div>
                        <div class="text-xs text-muted" style="margin-top:4px;">
                            <span style="display:inline-flex; align-items:center; gap:4px;"><?= icon('truck', 12) ?> <?= ucwords(str_replace('_', ' ', $o['delivery_method'])) ?></span>
                            <?php if ($o['delivery_method'] !== 'self_pickup'): ?>
                                <span class="font-semibold" style="margin-left:4px;">(Fee: <?= number_format($o['shipping_fee'], 2) ?> ETB)</span>
                            <?php endif; ?>
                            <?php if (!empty($o['delivery_address'])): ?>
                                <div style="margin-top:2px; font-style:italic;">Address: <?= htmlspecialchars($o['delivery_address']) ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?=htmlspecialchars($o['farmer_name'])?></td>
                    <td><?=number_format($o['quantity'])?></td>
                    <td class="font-bold"><?=number_format($o['total_amount'],2)?></td>
                    <td><span class="badge badge-<?=$o['status']==='pending'?'yellow':($o['status']==='confirmed'?'blue':($o['status']==='delivered'?'blue':($o['status']==='received'?'green':'gray')))?>"><?=ucfirst($o['status'])?></span></td>
                    <td class="text-sm text-muted"><?=date('M d',strtotime($o['created_at']))?></td>
                    <td>
                        <div class="flex gap-1">
                        <?php if($o['status']==='delivered'):?>
                            <form method="POST" action="<?=$appUrl?>/buyer/orders/receive/<?=$o['id']?>"><?=$csrf?><button class="btn btn-primary btn-sm"><?=$t['confirm_receipt']?></button></form>
                        <?php endif;?>
                        <?php if(in_array($o['status'], ['pending','confirmed','delivered','received'])):?>
                            <a href="<?=$appUrl?>/buyer/refund/<?=$o['id']?>" class="btn btn-outline btn-sm" style="color:var(--red-500);border-color:var(--red-200);">Refund</a>
                        <?php endif;?>
                        <?php if($o['status']==='cancelled'):?>
                            <span class="text-muted text-xs">Cancelled</span>
                        <?php endif;?>
                        </div>
                    </td>
                </tr>
                <?php endforeach;?></tbody>
            </table></div>
            <?php endif;?>
        </div>
    </div>
</div>
</body></html>
