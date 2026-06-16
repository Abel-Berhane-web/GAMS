<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['my_products']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if (empty($products)): ?>
            <div class="empty-state"><div class="icon">&#128230;</div><p><?= $t['no_products_found'] ?></p><a href="<?= $appUrl ?>/farmer/products/add" class="btn btn-primary"><?= $t['add_product'] ?></a></div>
            <?php else: ?>
            <div style="display: flex; justify-content: flex-end; margin-bottom: 24px;">
                <a href="<?= $appUrl ?>/farmer/products/add" class="btn btn-primary" style="border-radius: 8px; font-weight: bold; padding: 10px 24px; box-shadow: 0 4px 10px rgba(45, 106, 79, 0.2);">
                    <span style="font-size: 1.2rem; margin-right: 6px; line-height: 1;">+</span> <?= $t['add_product'] ?>
                </a>
            </div>
            <div class="grid-3">
                <?php foreach ($products as $p): ?>
                <div class="product-card-v2" style="padding: 24px; display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                    <div>
                        <div class="product-img-v2" style="height: 180px; background: var(--gray-50); border-radius: 16px; overflow: hidden; display: flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                            <?php if ($p['image']): ?>
                                <img src="<?= $appUrl ?>/uploads/products/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                            <?php else: ?>
                                <div style="font-size: 3rem; color: var(--primary-light);"><?= icon('leaf', 48) ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-name-v2" style="font-size: 1.15rem; font-weight: 700; color: var(--gray-900); margin-bottom: 6px;">
                            <?= htmlspecialchars($p['name']) ?>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span class="badge badge-<?= $p['status']==='active'?'green':'yellow' ?>" style="text-transform: uppercase; font-size: 0.7rem; font-weight: 800; letter-spacing: 0.5px;">
                                <?= ucfirst($p['status']) ?>
                            </span>
                            <span style="font-size: 0.85rem; color: var(--gray-500); font-weight: 600;">
                                Stock: <?= number_format($p['quantity']) ?> <?= htmlspecialchars($p['unit']) ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="product-price-row-v2" style="margin-top: 10px; padding-top: 14px; border-top: 1px dashed var(--gray-200); display: flex; justify-content: space-between; align-items: center;">
                            <div class="price-box-v2" style="display: flex; align-items: baseline;">
                                <span class="price-val-v2" style="font-size: 1.2rem; font-weight: 800; color: var(--primary);"><?= number_format($p['price'], 2) ?></span>
                                <span class="price-unit-v2" style="font-size: 0.8rem; color: var(--gray-400); font-weight: 700; margin-left: 4px;">ETB/<?= htmlspecialchars($p['unit']) ?></span>
                            </div>
                        </div>

                        <div class="product-actions-v2" style="margin-top: 16px; display: flex; gap: 10px; width: 100%;">
                            <a href="<?= $appUrl ?>/farmer/products/edit/<?= $p['id'] ?>" class="btn btn-outline btn-sm" style="flex: 1; text-align: center; justify-content: center; display: flex; align-items: center; gap: 6px;">
                                <?= icon('settings', 14) ?> <?= $t['edit'] ?>
                            </a>
                            <form method="POST" action="<?= $appUrl ?>/farmer/products/delete/<?= $p['id'] ?>" onsubmit="return confirm('Delete this product?')" style="flex: 1; display: inline-block; width: 100%;">
                                <?= $csrf ?>
                                <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center; display: flex; align-items: center; gap: 6px;">
                                    <?= icon('x', 14) ?> <?= $t['delete'] ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body></html>
