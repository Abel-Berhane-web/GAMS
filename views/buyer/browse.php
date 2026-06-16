<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['browse_products']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <form method="GET" action="<?=$appUrl?>/buyer/browse" class="flex gap-2 mb-3" style="flex-wrap:wrap;">
                <input type="text" name="q" class="form-control" style="max-width:300px;" placeholder="<?=$t['search']?>..." value="<?=htmlspecialchars($q)?>">
                <select name="category" class="form-control" style="max-width:200px;" onchange="this.form.submit()">
                    <option value="0"><?=$t['all_categories']?></option>
                    <?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=$catId==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endforeach;?>
                </select>
                <button class="btn btn-primary"><?=$t['search']?></button>
            </form>
            <?php if(empty($products)):?><div class="empty-state"><div class="icon">&#128722;</div><p><?=$t['no_products_found']?></p></div>
            <?php else:?>
            <div class="grid-3">
                <?php foreach($products as $p): ?>
                <div class="product-card-v2">
                    <div class="product-badge-v2">
                        <?= icon('truck', 14) ?> <?= number_format($p['views_count']) ?> Views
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
                            <input type="hidden" name="quantity" value="<?= $p['min_order'] > 0 ? $p['min_order'] : 1 ?>">
                            <input type="hidden" name="buy_now" value="1">
                            <button type="submit" class="btn-v2 btn-buy-now" style="width:100%;">
                                <?= icon('cart', 18) ?> Buy Now
                            </button>
                        </form>
                        <form method="POST" action="<?= $appUrl ?>/buyer/cart/add">
                            <?= $csrf ?>
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <input type="hidden" name="quantity" value="<?= $p['min_order'] > 0 ? $p['min_order'] : 1 ?>">
                            <button type="submit" class="btn-v2 btn-add-basket" style="width:100%;">
                                <?= icon('basket', 18) ?> Add to Basket
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif;?>
        </div>
    </div>
</div>
</body></html>
