<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['dashboard'];
        require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- Hero Balance Card -->
            <div class="dashboard-hero">
                <div class="hero-balance-section">
                    <div class="balance-label">Your Wallet Balance</div>
                    <div class="balance-value"><?= number_format(($wallet['balance'] ?? 0), 2) ?> <span
                            style="font-size: 1.5rem; opacity: 0.8;">ETB</span></div>

                    <div style="margin-top: 30px; display: flex; gap: 15px;">
                        <a href="<?= $appUrl ?>/wallet/deposit" class="btn btn-primary"
                            style="background: white; color: var(--primary); border: none; font-weight: bold;"><?= $t['deposit_money'] ?></a>
                        <a href="<?= $appUrl ?>/buyer/browse" class="btn btn-outline"
                            style="border-color: white; color: white;">Shop Now</a>
                    </div>
                </div>
                <div class="hero-stats-section">
                    <div class="hero-stats-title">
                        <span>YOUR RECENT ORDERS</span>
                        <a href="<?= $appUrl ?>/buyer/orders"
                            style="font-size: 0.8rem; opacity: 0.8; text-decoration: underline;">View All</a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <div style="opacity: 0.6; font-style: italic;">No active orders found.</div>
                    <?php else: ?>
                        <div class="table-wrapper" style="margin-top: 0;">
                            <table class="hero-table">
                                <thead>
                                    <tr>
                                        <th>ID ORDER</th>
                                        <th>PRODUCT</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice((is_array($recentOrders) ? $recentOrders : []), 0, 3) as $o): ?>
                                        <tr>
                                            <td>#<?= $o['order_number'] ?></td>
                                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                                            <td><span class="hero-badge"><?= ucfirst($o['status']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Left Column: Products & Feed -->
                <div class="grid-section">
                    <div class="content-card">
                        <div class="card-title-premium">
                            <span>RECOMMENDED FOR YOU</span>
                            <a href="<?= $appUrl ?>/buyer/browse" style="font-size: 0.8rem; color: var(--primary);">More
                                ></a>
                        </div>
                        <div class="grid-2">
                            <?php foreach ($recommended as $p): ?>
                            <div class="product-card-v2">
                                <div class="product-badge-v2">
                                    <?= icon('truck', 14) ?> <?= number_format($p['views_count'] ?? 0) ?> Views
                                </div>
                                
                                <a href="<?= $appUrl ?>/buyer/product/<?= $p['id'] ?>" style="text-decoration: none; color: inherit; display: block;">
                                    <div class="product-img-v2">
                                        <?php if($p['image']): ?>
                                            <img src="<?= $appUrl ?>/uploads/products/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                                        <?php else: ?>
                                            <div style="font-size:4rem;"><?= icon('leaf', 64) ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="product-name-v2"><?= htmlspecialchars($p['name']) ?></div>
                                    <div class="product-desc-v2"><?= htmlspecialchars($p['category_name'] ?? 'Agricultural Product') ?></div>
                                </a>

                                <div class="product-meta-v2">
                                    <div class="meta-item-v2"><?= icon('location', 16) ?> <?= htmlspecialchars($p['location'] ?? 'Gondar') ?></div>
                                    <div class="meta-divider-v2"></div>
                                    <div class="meta-item-v2"><?= icon('shield', 16) ?> Verified Farmer</div>
                                </div>

                                <div class="product-price-row-v2">
                                    <div class="price-box-v2">
                                        <div class="price-val-v2"><?= number_format($p['price'], 2) ?> ETB</div>
                                        <div class="price-unit-v2">/ <?= $p['unit'] ?></div>
                                    </div>
                                </div>

                                <div class="product-actions-v2">
                                    <form method="POST" action="<?= $appUrl ?>/buyer/cart/add">
                                        <?= $csrf ?>
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="quantity" value="<?= $p['min_order'] ?>">
                                        <input type="hidden" name="buy_now" value="1">
                                        <button type="submit" class="btn-v2 btn-buy-now" style="width:100%;">
                                            <?= icon('cart', 18) ?> Buy Now
                                        </button>
                                    </form>
                                    <form method="POST" action="<?= $appUrl ?>/buyer/cart/add">
                                        <?= $csrf ?>
                                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="quantity" value="<?= $p['min_order'] ?>">
                                        <button type="submit" class="btn-v2 btn-add-basket" style="width:100%;">
                                            <?= icon('basket', 18) ?> Add to Basket
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Stats & Support -->
                <div class="grid-section">
                    <div class="content-card mb-2">
                        <div class="card-title-premium">STATISTICS</div>
                        <div style="text-align: center; padding: 20px 0;">
                            <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary);">
                                <?= $stats['orders'] ?>
                            </div>
                            <div
                                style="font-size: 0.8rem; color: var(--gray-500); font-weight: 700; text-transform: uppercase;">
                                Total Orders Completed</div>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; border-top: 1px solid var(--gray-100); padding-top: 15px;">
                            <div class="text-center">
                                <div class="font-bold"><?= $stats['pending'] ?></div>
                                <div class="text-xs text-muted">Pending</div>
                            </div>
                            <div class="text-center">
                                <div class="font-bold"><?= number_format($stats['spent'], 0) ?></div>
                                <div class="text-xs text-muted">Spent (ETB)</div>
                            </div>
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="card-title-premium">
                            <span>MARKET PRICE TRENDS</span>
                            <a href="<?= $appUrl ?>/daily-prices" style="font-size: 0.8rem; color: var(--primary);">Full List</a>
                        </div>
                        <div class="price-feed">
                            <?php if (empty($dailyPrices)): ?>
                                <div style="opacity: 0.6; font-style: italic; padding: 10px;">No price data today.</div>
                            <?php else: foreach ($dailyPrices as $dp): ?>
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--gray-100);">
                                    <div>
                                        <div style="font-weight: 700; color: var(--gray-800);"><?= htmlspecialchars($dp['commodity_name'] ?? 'Unknown Product') ?></div>
                                        <div style="font-size: 0.75rem; color: var(--gray-500);"><?= htmlspecialchars($dp['category_name'] ?? 'General') ?></div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-weight: 800; color: var(--primary);">
                                            <?php if (isset($dp['price_min'], $dp['price_max'])): ?>
                                                <?= number_format($dp['price_min'], 0) ?> - <?= number_format($dp['price_max'], 0) ?>
                                            <?php else: ?>
                                                <?= number_format($dp['price'] ?? 0, 0) ?>
                                            <?php endif; ?>
                                            ETB
                                        </div>
                                        <div style="font-size: 0.75rem; color: var(--gray-400);">per <?= htmlspecialchars($dp['unit'] ?? 'kg') ?></div>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>

</html>