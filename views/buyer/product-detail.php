<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = htmlspecialchars($product['name']); require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <a href="<?=$appUrl?>/buyer/browse" class="btn btn-secondary btn-sm mb-3">&larr; <?=$t['back']?></a>
            <div class="grid-2" style="gap:32px;align-items:start;">
                <div class="card">
                    <div class="product-img" style="height:280px;">
                        <?php if($product['image']):?><img src="<?=$appUrl?>/uploads/products/<?=$product['image']?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                        <?php else:?><div style="height:100%;display:flex;align-items:center;justify-content:center;background:var(--green-50);color:var(--green-300);font-size:4rem;">&#127807;</div><?php endif;?>
                    </div>
                    <div class="card-body">
                        <h1 style="font-size:1.5rem;margin-bottom:8px;"><?=htmlspecialchars($product['name'])?></h1>
                        <div class="flex gap-1 mb-2">
                            <?php if($product['is_organic']):?><span class="badge badge-green">Organic</span><?php endif;?>
                            <span class="badge badge-blue"><?=$product['category_name']??''?></span>
                        </div>
                        <p style="color:var(--gray-600);margin-bottom:16px;"><?=nl2br(htmlspecialchars($product['description']??''))?></p>
                        <div class="grid-2" style="gap:12px;">
                            <div style="background:var(--gray-50);padding:12px;border-radius:var(--radius);"><div class="text-xs text-muted"><?=$t['quantity']?></div><div class="font-bold"><?=number_format($product['quantity'])?> <?=$product['unit']?></div></div>
                            <div style="background:var(--gray-50);padding:12px;border-radius:var(--radius);"><div class="text-xs text-muted"><?=$t['location']?></div><div class="font-bold"><?=htmlspecialchars($product['farm_location']??$product['location']??'N/A')?></div></div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card">
                        <div class="card-body">
                            <div class="product-price mb-3" style="font-size:2rem;"><?=number_format($product['price'],2)?> ETB <span class="product-unit">/<?=$product['unit']?></span></div>
                            <p class="text-sm text-muted mb-3"><?=$t['farmer']?>: <strong><?=htmlspecialchars($product['farmer_name'])?></strong></p>
                            <form method="POST" action="<?=$appUrl?>/buyer/cart/add"><?=$csrf?>
                                <input type="hidden" name="product_id" value="<?=$product['id']?>">
                                <div class="form-group"><label class="form-label"><?=$t['quantity']?> (<?=$product['unit']?>)</label>
                                    <input type="number" name="quantity" value="<?= $product['min_order'] > 0 ? $product['min_order'] : 1 ?>" min="<?= $product['min_order'] > 0 ? $product['min_order'] : 1 ?>" step="0.01" class="form-control" style="font-size:1.2rem;"></div>
                                
                                <div class="flex gap-2">
                                    <button type="submit" name="place_order" value="1" class="btn btn-primary btn-lg" style="flex:2; height: 56px; font-weight: 800;"><?= icon('cart', 20) ?> Place Order</button>
                                    <button type="submit" class="btn btn-outline btn-lg" style="flex:1; height: 56px;"><?= icon('basket', 20) ?></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
