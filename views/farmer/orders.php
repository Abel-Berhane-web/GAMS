<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['orders']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if (empty($orders)): ?>
            <div class="empty-state"><div class="icon">&#128203;</div><p>No orders yet.</p></div>
            <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>#</th><th><?= $t['product_name'] ?></th><th><?= $t['buyer'] ?></th><th>Qty</th><th><?= $t['total'] ?></th><th>Net</th><th><?= $t['status'] ?></th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="font-semibold"><?= $o['order_number'] ?></td>
                        <td>
                            <div class="font-semibold"><?= htmlspecialchars($o['product_name']) ?></div>
                            <div class="text-xs text-muted" style="margin-top:4px;">
                                <span style="display:inline-flex; align-items:center; gap:4px;"><?= icon('truck', 12) ?> <?= ucwords(str_replace('_', ' ', $o['delivery_method'])) ?></span>
                                <?php if ($o['delivery_method'] === 'farmer_delivery'): ?>
                                    <span class="font-semibold" style="margin-left:4px; color:var(--primary);">(You Deliver - Fee: <?= number_format($o['shipping_fee'], 2) ?> ETB)</span>
                                <?php endif; ?>
                                <?php if (!empty($o['delivery_address'])): ?>
                                    <div style="margin-top:2px; font-style:italic;">Deliver to: <?= htmlspecialchars($o['delivery_address']) ?></div>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($o['buyer_name']) ?></td>
                        <td><?= number_format($o['quantity']) ?></td>
                        <td class="font-bold"><?= number_format($o['total_amount'],2) ?></td>
                        <td class="text-green font-bold"><?= number_format($o['farmer_net'],2) ?></td>
                        <td><span class="badge badge-<?= $o['status']==='pending'?'yellow':($o['status']==='delivered'?'blue':($o['status']==='received'?'green':'gray')) ?>"><?= ucfirst($o['status']) ?></span></td>
                        <td>
                            <?php if ($o['status']==='pending'): ?>
                            <form method="POST" action="<?= $appUrl ?>/farmer/orders/confirm/<?= $o['id'] ?>" style="display:inline"><?= $csrf ?><button class="btn btn-primary btn-sm"><?= $t['confirm'] ?></button></form>
                            <?php elseif ($o['status']==='confirmed'): ?>
                                <?php if ($o['delivery_method'] === 'self_pickup'): ?>
                                <form method="POST" action="<?= $appUrl ?>/farmer/orders/deliver/<?= $o['id'] ?>" style="display:inline"><?= $csrf ?><button class="btn btn-primary btn-sm">Mark Ready for Pickup</button></form>
                                <?php else: ?>
                                <span class="text-muted text-sm font-semibold">Awaiting Platform Pickup</span>
                                <?php endif; ?>
                            <?php else: ?>
                            <span class="text-sm text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body></html>
