<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<style>
    .page-header-premium {
        position: relative;
        padding: 100px 0 140px;
        background: linear-gradient(135deg, rgba(27, 67, 50, 0.9) 0%, rgba(8, 28, 21, 0.8) 100%), 
                    url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        text-align: center;
    }
    .page-header-premium::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 100px;
        background: linear-gradient(to top, var(--mint) 0%, transparent 100%);
    }
    .filter-bar {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        padding: 32px;
        border-radius: 30px;
        box-shadow: var(--shadow-xl);
        display: flex;
        gap: 24px;
        align-items: center;
        margin-top: -80px;
        position: relative;
        z-index: 10;
        flex-wrap: wrap;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }
    .filter-group { flex: 1; min-width: 200px; }
    .catalog-title { font-size: 3.5rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 12px; }
    .catalog-subtitle { font-size: 1.1rem; opacity: 0.8; max-width: 600px; margin: 0 auto; line-height: 1.6; }
</style>

<section class="page-header-premium">
    <div class="container">
        <h1 class="catalog-title"><?= $t['browse_products'] ?></h1>
        <p class="catalog-subtitle"><?= $t['products_subtitle'] ?></p>
    </div>
</section>

<div class="container" style="margin-bottom: 100px;">
    <!-- Filters -->
    <form method="GET" action="<?= $appUrl ?>/products" class="filter-bar">
        <div class="filter-group">
            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500); letter-spacing: 1px; font-weight: 800;"><?= $t['products_search_label'] ?></label>
            <input type="text" name="q" class="form-control" placeholder="<?= $t['search'] ?>..." value="<?= htmlspecialchars($q) ?>" style="background: white;">
        </div>
        <div class="filter-group">
            <label class="form-label" style="font-size: 0.75rem; color: var(--gray-500); letter-spacing: 1px; font-weight: 800;"><?= $t['products_category_label'] ?></label>
            <select name="category" class="form-control" onchange="this.form.submit()" style="background: white;">
                <option value="0"><?= $t['all_categories'] ?></option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $catId == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="padding-top: 24px;">
            <button type="submit" class="btn btn-primary" style="height: 52px; min-width: 140px; border-radius: 15px; font-size: 1rem;"><?= $t['filter'] ?></button>
        </div>
    </form>

    <?php if (empty($products)): ?>
    <div class="empty-state" style="padding: 100px 0;">
        <div style="font-size: 5rem; opacity: 0.1; margin-bottom: 24px;"><?= icon('leaf', 80) ?></div>
        <h2 style="color: var(--gray-900); font-weight: 900;"><?= $t['no_products_found'] ?></h2>
        <p style="color: var(--gray-500); font-size: 1.1rem; margin-top: 8px;"><?= $t['products_empty_desc'] ?></p>
    </div>
    <?php else: ?>
    <div class="grid-3" style="margin-top: 60px;">
        <?php foreach ($products as $p): ?>
        <div class="product-card-v2">
            <div class="product-badge-v2"><?= $p['category_name'] ?? 'Premium' ?></div>
            <div class="product-img-v2">
                <?php if ($p['image']): ?>
                <img src="<?= $appUrl ?>/uploads/products/<?= $p['image'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <?php else: ?>
                <div style="font-size: 4rem; opacity: 0.1; color: var(--primary);"><?= icon('leaf', 80) ?></div>
                <?php endif; ?>
            </div>
            <div class="product-name-v2"><?= htmlspecialchars($p['name']) ?></div>
            <p class="product-desc-v2"><?= htmlspecialchars($p['farmer_name']) ?> &bull; <?= htmlspecialchars($p['location'] ?? 'Gondar') ?></p>
            <div class="product-rating-v2">
                <span class="star-green">★★★★★</span>
                <span class="rating-count-v2"><?= $t['products_reviews_mock'] ?></span>
            </div>
            <div class="product-price-row-v2">
                <div class="price-box-v2">
                    <div class="price-val-v2"><?= number_format($p['price'], 2) ?></div>
                    <span class="price-unit-v2">ETB / <?= $p['unit'] ?></span>
                </div>
            </div>
            <div class="product-actions-v2">
                <a href="<?= $appUrl ?>/products/<?= $p['id'] ?>" class="btn btn-primary btn-block" style="grid-column: span 2; border-radius: 14px; padding: 14px;"><?= $t['view_details'] ?></a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>
