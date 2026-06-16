<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Manage Deliveries'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?= icon('truck', 18) ?> Platform Deliveries</h2>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Product</th>
                                <th>Buyer</th>
                                <th>Farmer</th>
                                <th>Delivery Address</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($deliveries)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding:40px;">No platform deliveries found.</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($deliveries as $d): ?>
                            <tr>
                                <td class="font-semibold"><?= htmlspecialchars($d['order_number']) ?></td>
                                <td>
                                    <div class="font-semibold"><?= htmlspecialchars($d['product_name']) ?></div>
                                    <div class="text-sm text-muted">Qty: <?= (float)$d['quantity'] ?> &bull; <?= number_format((float)($d['total_amount'] ?? 0), 2) ?> ETB</div>
                                </td>
                                <td>
                                    <div class="font-semibold"><?= htmlspecialchars($d['buyer_name']) ?></div>
                                    <div class="text-sm text-muted"><?= htmlspecialchars($d['buyer_phone']) ?></div>
                                </td>
                                <td>
                                    <div class="font-semibold"><?= htmlspecialchars($d['farmer_name']) ?></div>
                                    <div class="text-sm text-muted"><?= htmlspecialchars($d['farmer_phone']) ?></div>
                                </td>
                                <td>
                                    <div class="text-sm"><?= htmlspecialchars($d['delivery_address'] ?? 'N/A') ?></div>
                                    <?php if (!empty($d['shipping_zone'])): ?>
                                    <div class="text-sm text-muted"><?= htmlspecialchars($d['shipping_zone']) ?> &bull; <?= number_format((float)($d['shipping_fee'] ?? 0), 2) ?> ETB</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $badgeMap = [
                                        'pending'   => 'badge-secondary',
                                        'confirmed' => 'badge-warning',
                                        'delivered' => 'badge-green',
                                        'received'  => 'badge-green',
                                        'cancelled' => 'badge-red',
                                        'disputed'  => 'badge-red',
                                    ];
                                    $cls = $badgeMap[$d['status']] ?? 'badge-blue';
                                    ?>
                                    <span class="badge <?= $cls ?>"><?= ucfirst($d['status']) ?></span>
                                </td>
                                <td>
                                    <?php if ($d['status'] === 'confirmed'): ?>
                                    <form method="POST" action="<?= $appUrl ?>/staff/deliveries/deliver/<?= $d['id'] ?>" onsubmit="return confirm('Mark this order as delivered?');">
                                        <?= $csrf ?>
                                        <button type="submit" class="btn btn-sm" style="background:var(--green-500);color:white;">Mark Delivered</button>
                                    </form>
                                    <?php elseif ($d['status'] === 'pending'): ?>
                                    <span class="text-sm text-muted">Awaiting Farmer</span>
                                    <?php else: ?>
                                    <span class="text-sm text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
</body></html>
