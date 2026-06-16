<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<section style="padding: 100px 0; background: var(--gray-50);">
<div class="container" style="max-width: 1000px;">
    <a href="<?= $appUrl ?>/products" class="btn btn-outline btn-sm mb-8" style="border-radius: 50px; padding: 10px 20px;">
        &larr; <?= $t['back_to_catalog'] ?>
    </a>

    <div class="grid-2" style="gap: 48px; align-items: start;">
        <!-- Product Image -->
        <div style="background: white; border-radius: 30px; padding: 24px; box-shadow: var(--shadow-xl); border: 1px solid var(--gray-100);">
            <div style="height: 400px; display: flex; align-items: center; justify-content: center; background: var(--mint); border-radius: 20px; overflow: hidden;">
                <?php if ($product['image']): ?>
                <img src="<?= $appUrl ?>/uploads/products/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: contain;">
                <?php else: ?>
                <div style="font-size: 6rem; opacity: 0.1; color: var(--primary);"><?= icon('leaf', 120) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="flex gap-2 mb-4">
                <span class="badge badge-blue" style="font-size: 0.85rem; padding: 6px 16px; border-radius: 50px;"><?= $product['category_name'] ?? 'Premium' ?></span>
                <?php if ($product['is_organic']): ?><span class="badge badge-green" style="font-size: 0.85rem; padding: 6px 16px; border-radius: 50px;">Organic</span><?php endif; ?>
            </div>
            
            <h1 style="font-size: 3rem; font-weight: 900; color: var(--gray-900); margin-bottom: 12px; letter-spacing: -1px;">
                <?= htmlspecialchars($product['name']) ?>
            </h1>

            <div style="display: flex; align-items: baseline; gap: 10px; margin-bottom: 24px;">
                <span style="font-size: 2.5rem; font-weight: 900; color: var(--primary);"><?= number_format($product['price'], 2) ?></span>
                <span style="font-size: 1.1rem; color: var(--gray-400); font-weight: 700;">ETB / <?= $product['unit'] ?></span>
            </div>

            <p style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.8; margin-bottom: 32px; background: white; padding: 24px; border-radius: 20px; border: 1px solid var(--gray-100);">
                <?= nl2br(htmlspecialchars($product['description'] ?? $t['no_description_provided'])) ?>
            </p>

            <div class="grid-2 mb-8" style="gap: 20px;">
                <div style="background: white; padding: 20px; border-radius: 20px; border: 1px solid var(--gray-100);">
                    <div style="font-size: 0.75rem; color: var(--gray-400); font-weight: 800; text-transform: uppercase; margin-bottom: 4px;"><?= $t['stock_available'] ?></div>
                    <div style="font-size: 1.25rem; font-weight: 900; color: var(--gray-900);"><?= number_format($product['quantity'], 0) ?> <?= $product['unit'] ?></div>
                </div>
                <div style="background: white; padding: 20px; border-radius: 20px; border: 1px solid var(--gray-100);">
                    <div style="font-size: 0.75rem; color: var(--gray-400); font-weight: 800; text-transform: uppercase; margin-bottom: 4px;"><?= $t['origin'] ?></div>
                    <div style="font-size: 1.25rem; font-weight: 900; color: var(--gray-900);"><?= htmlspecialchars($product['location'] ?? $product['farm_location'] ?? 'Gondar') ?></div>
                </div>
            </div>

            <div style="background: var(--primary-dark); color: white; padding: 24px; border-radius: 24px; margin-bottom: 32px; display: flex; align-items: center; gap: 20px;">
                <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <?= icon('farmer', 32) ?>
                </div>
                <div>
                    <div style="font-size: 0.75rem; opacity: 0.6; font-weight: 800; text-transform: uppercase;"><?= $t['verified_farmer'] ?></div>
                    <div style="font-size: 1.1rem; font-weight: 800;"><?= htmlspecialchars($product['farmer_name']) ?></div>
                    <div style="font-size: 0.85rem; opacity: 0.8;"><?= htmlspecialchars($product['woreda'] ?? '') ?>, <?= htmlspecialchars($product['kebele'] ?? '') ?></div>
                </div>
            </div>

            <?php if ($currentUser && $currentUser['role'] === 'buyer'): ?>
            <a href="<?= $appUrl ?>/buyer/product/<?= $product['id'] ?>" class="btn btn-primary btn-lg btn-block" style="border-radius: 16px; height: 64px; font-size: 1.2rem;"><?= $t['add_to_cart'] ?></a>
            <?php elseif (!$currentUser): ?>
            <a href="<?= $appUrl ?>/login" class="btn btn-primary btn-lg btn-block" style="border-radius: 16px; height: 64px; font-size: 1.2rem;"><?= $t['login_to_purchase'] ?></a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($related)): ?>
    <div style="margin-top: 100px;">
        <h2 style="font-size: 2rem; font-weight: 900; color: var(--gray-900); margin-bottom: 40px;"><?= $t['related_products'] ?></h2>
        <div class="grid-3">
            <?php foreach ($related as $r): ?>
            <div class="product-card-v2">
                <div class="product-badge-v2"><?= $r['category_name'] ?? 'Premium' ?></div>
                <div class="product-img-v2">
                    <div style="font-size: 3rem; opacity: 0.1; color: var(--primary);"><?= icon('leaf', 64) ?></div>
                </div>
                <div class="product-name-v2" style="font-size: 1.25rem;"><?= htmlspecialchars($r['name']) ?></div>
                <div class="product-price-row-v2" style="border: none; padding: 0;">
                    <div style="font-size: 1.25rem; font-weight: 900; color: var(--primary);"><?= number_format($r['price'], 2) ?> ETB</div>
                </div>
                <div class="product-actions-v2" style="margin-top: 20px;">
                    <a href="<?= $appUrl ?>/products/<?= $r['id'] ?>" class="btn btn-outline btn-block" style="grid-column: span 2; border-radius: 12px;"><?= $t['view_details'] ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
</section>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>
