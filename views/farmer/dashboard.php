<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['dashboard'];
        require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- Hero Balance Card -->
            <div class="dashboard-hero" style="background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);">
                <div class="hero-balance-section">
                    <div class="balance-label">Total Earnings (Wallet)</div>
                    <div class="balance-value"><?= number_format(($wallet['balance'] ?? 0), 2) ?> <span
                            style="font-size: 1.5rem; opacity: 0.8;">ETB</span></div>
                    <div class="balance-sub">Available for withdrawal</div>
                    <div style="margin-top: 30px; display: flex; gap: 15px;">
                        <a href="<?= $appUrl ?>/wallet/withdraw" class="btn btn-primary"
                            style="background: var(--white); color: var(--primary-dark);">Withdraw Funds</a>
                        <a href="<?= $appUrl ?>/farmer/products/add" class="btn btn-outline"
                            style="border-color: white; color: white;">Add Product</a>
                    </div>
                </div>
                <div class="hero-stats-section">
                    <div class="hero-stats-title">
                        <span>LATEST SALES</span>
                        <a href="<?= $appUrl ?>/farmer/orders"
                            style="font-size: 0.8rem; opacity: 0.8; text-decoration: underline;">View All</a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <div style="opacity: 0.6; font-style: italic;">No sales recorded yet.</div>
                    <?php else: ?>
                        <div class="table-wrapper" style="margin-top: 0;">
                            <table class="hero-table">
                                <thead>
                                    <tr>
                                        <th>ORDER</th>
                                        <th>PRODUCT</th>
                                        <th>NET EARNING</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice((is_array($recentOrders) ? $recentOrders : []), 0, 3) as $o): ?>
                                        <tr>
                                            <td>#<?= $o['order_number'] ?></td>
                                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                                            <td><?= number_format($o['farmer_net'], 2) ?> ETB</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Left Column: My Products -->
                <div class="grid-section">
                    <div class="content-card">
                        <div class="card-title-premium">
                            <span>MY PRODUCTS</span>
                            <a href="<?= $appUrl ?>/farmer/products"
                                style="font-size: 0.8rem; color: var(--primary);">Manage ></a>
                        </div>
                        <div class="grid-2">
                            <div
                                style="padding: 20px; background: var(--gray-50); border-radius: var(--radius); text-align: center;">
                                <div style="font-size: 2rem; font-weight: 900; color: var(--primary);">
                                    <?= $stats['products'] ?></div>
                                <div class="text-xs text-muted font-bold">ACTIVE PRODUCTS</div>
                            </div>
                            <div
                                style="padding: 20px; background: var(--gray-50); border-radius: var(--radius); text-align: center;">
                                <div style="font-size: 2rem; font-weight: 900; color: var(--blue-500);">
                                    <?= $stats['orders'] ?></div>
                                <div class="text-xs text-muted font-bold">TOTAL SALES</div>
                            </div>
                        </div>
                        <div style="margin-top: 24px;">
                            <div class="card-title-premium" style="font-size: 0.8rem;">RECENT ACTIVITY</div>
                            <?php if (empty($recentActivities)): ?>
                                <div style="font-size: 0.85rem; color: var(--gray-500); font-style: italic;">No recent activity yet.</div>
                            <?php else: ?>
                                <?php foreach ($recentActivities as $idx => $act): ?>
                                    <div style="font-size: 0.85rem; color: var(--gray-600); border-left: 2px solid <?= $idx === 0 ? 'var(--primary)' : 'var(--gray-200)' ?>; padding-left: 12px; margin-bottom: 10px;">
                                        <strong><?= htmlspecialchars(ucwords(str_replace('_', ' ', $act['action']))) ?></strong>
                                        <div style="margin-top:2px; color:var(--gray-700);"><?= htmlspecialchars($act['details']) ?></div>
                                        <div style="font-size:0.7rem; color:var(--gray-400); margin-top:4px;">
                                            <?= date('M d, Y h:i A', strtotime($act['created_at'])) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Farmer Tips & Support -->
                <div class="grid-section">
                    <div class="content-card mb-2" style="background: var(--accent); border: none;">
                        <div class="card-title-premium" style="display:flex; justify-content:space-between; align-items:center;">
                            <span>TODAY'S MARKET PRICES</span>
                            <a href="<?= $appUrl ?>/daily-prices" style="font-size:0.75rem; color:var(--primary-dark); text-decoration:underline; font-weight:normal;">View All</a>
                        </div>
                        <?php if (empty($dailyPrices)): ?>
                            <p style="font-size: 0.85rem; color: var(--primary-dark); opacity: 0.8; margin-top:10px;">No market prices updated recently.</p>
                        <?php else: ?>
                            <div style="display:flex; flex-direction:column; gap:10px; margin-top:12px;">
                                <?php foreach ($dailyPrices as $dp): ?>
                                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid rgba(0,0,0,0.05); padding-bottom:8px;">
                                        <div>
                                            <div style="font-weight:700; font-size:0.9rem; color:var(--primary-dark);"><?= htmlspecialchars($dp['commodity_name']) ?></div>
                                            <div style="font-size:0.75rem; color:var(--gray-600);"><?= htmlspecialchars($dp['category_name']) ?> &bull; <?= htmlspecialchars($dp['unit']) ?></div>
                                        </div>
                                        <div style="font-weight:800; color:#16a34a; font-size:1rem;">
                                            <?= number_format($dp['price'], 2) ?> ETB
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:12px; font-size:0.75rem; color:var(--gray-600); font-style:italic;">
                                Tip: Keep your prices competitive with the current market rates.
                            </div>
                        <?php endif; ?>
                    </div>


                </div>
            </div>
        </div>
    </div>
    </body>

    </html>