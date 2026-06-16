<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<style>
    .hero-section-premium {
        position: relative;
        padding: 120px 0 160px;
        background: linear-gradient(135deg, rgba(27, 67, 50, 0.95) 0%, rgba(8, 28, 21, 0.9) 100%),
            url('https://images.unsplash.com/photo-1464226184884-fa280b87c399?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        overflow: hidden;
    }

    .hero-section-premium::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: linear-gradient(to top, var(--white) 0%, transparent 100%);
    }

    .hero-badge-new {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 24px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .hero-title-lg {
        font-size: 4rem;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 24px;
        letter-spacing: -2px;
    }

    .hero-title-lg span {
        color: var(--accent);
    }

    .hero-subtitle-lg {
        font-size: 1.25rem;
        max-width: 600px;
        margin: 0 auto 40px;
        opacity: 0.9;
        line-height: 1.6;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 32px;
        transition: var(--transition);
    }

    .glass-card:hover {
        background: rgba(255, 255, 255, 0.06);
        transform: translateY(-5px);
    }

    .feature-icon-v2 {
        width: 64px;
        height: 64px;
        background: var(--primary);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        color: white;
    }

    .section-title-premium {
        font-size: 2.5rem;
        font-weight: 900;
        text-align: center;
        margin-bottom: 48px;
        color: var(--gray-900);
    }

    .price-marquee-container {
        background: var(--primary-dark);
        color: white;
        padding: 15px 0;
        overflow: hidden;
        white-space: nowrap;
    }

    .price-marquee {
        display: inline-block;
        animation: marquee 30s linear infinite;
    }

    @keyframes marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .marquee-item {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-right: 50px;
        font-weight: 700;
    }

    .marquee-item span {
        color: var(--accent);
    }

    .hero-actions {
        display: flex;
        justify-content: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .featured-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .cta-section-premium {
        padding: 100px 0;
        background: var(--primary);
        color: white;
        text-align: center;
    }

    .cta-title {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 24px;
    }

    .cta-desc {
        font-size: 1.2rem;
        opacity: 0.8;
        max-width: 600px;
        margin: 0 auto 40px;
    }

    @media (max-width: 768px) {
        .hero-title-lg {
            font-size: 2.5rem;
            letter-spacing: -1px;
        }

        .hero-subtitle-lg {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .hero-section-premium {
            padding: 80px 0 100px;
        }

        .featured-header-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .featured-header-row .btn {
            margin-top: 0 !important;
            align-self: flex-start;
        }

        .cta-section-premium {
            padding: 60px 0;
        }

        .cta-title {
            font-size: 2rem;
        }

        .cta-desc {
            font-size: 1rem;
            margin-bottom: 30px;
        }
    }

    @media (max-width: 576px) {
        .hero-actions {
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .hero-actions .btn {
            width: 100%;
            min-width: unset !important;
        }

        .hero-title-lg {
            font-size: 2rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section-premium text-center">
    <div class="container">
        <h1 class="hero-title-lg"><?= $t['landing_hero_title_1'] ?><br><span><?= $t['landing_hero_title_2'] ?></span></h1>
        <p class="hero-subtitle-lg">
            <?= $t['landing_hero_subtitle'] ?>
        </p>
        <div class="hero-actions">
            <a href="<?= $appUrl ?>/register" class="btn btn-primary btn-lg"
                style="min-width: 200px;"><?= $t['get_started'] ?></a>
            <a href="<?= $appUrl ?>/products" class="btn btn-outline btn-lg"
                style="border-color: white; color: white; min-width: 200px;"><?= $t['browse_products'] ?></a>
        </div>
    </div>
</section>




<!-- Price Marquee -->
<?php if (!empty($prices)): ?>
    <div class="price-marquee-container mt-12">
        <div class="price-marquee">
            <?php foreach (array_merge($prices, $prices) as $pr): ?>
                <div class="marquee-item">
                    <?= htmlspecialchars($pr['commodity_name']) ?>: <span><?= number_format($pr['price'], 2) ?> ETB</span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Featured Products -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="featured-header-row mb-12">
            <div>
                <h2 style="font-size: 2.2rem; font-weight: 900; color: var(--gray-900);"><?= $t['featured_products'] ?>
                </h2>
                <p style="color: var(--gray-500); font-weight: 500;"><?= $t['landing_featured_subtitle'] ?></p>
            </div>
            <a href="<?= $appUrl ?>/products" class="btn btn-outline"
                style="border-radius: 25px; height: 50px; padding: 5px 15px; display: inline-flex; align-items: center; justify-content: center;"><?= $t['view_all'] ?>
                &rarr;</a>
        </div>

        <div class="grid-3">
            <?php foreach ($featured as $p): ?>
                <div class="product-card-v2">
                    <div class="product-badge-v2"><?= $p['category_name'] ?? 'Premium' ?></div>
                    <div class="product-img-v2" style="background: var(--gray-50); border-radius: 16px;">
                        <?php if ($p['image']): ?>
                            <img src="<?= $appUrl ?>/uploads/products/<?= $p['image'] ?>"
                                alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <div style="font-size: 3rem; opacity: 0.1;"><?= icon('leaf', 64) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="product-name-v2"><?= htmlspecialchars($p['name']) ?></div>
                    <p class="product-desc-v2"><?= htmlspecialchars($p['farmer_name']) ?> &bull;
                        <?= htmlspecialchars($p['location'] ?? 'Gondar') ?>
                    </p>
                    <div class="product-rating-v2">
                        <span class="star-green">★★★★★</span>
                        <span class="rating-count-v2">(12 reviews)</span>
                    </div>
                    <div class="product-price-row-v2">
                        <div class="price-box-v2">
                            <div class="price-val-v2"><?= number_format($p['price'], 2) ?></div>
                            <div class="price-unit-v2">ETB / <?= $p['unit'] ?></div>
                        </div>
                    </div>
                    <div class="product-actions-v2">
                        <a href="<?= $appUrl ?>/products/<?= $p['id'] ?>" class="btn btn-primary btn-block"
                            style="grid-column: span 2; border-radius: 12px;"><?= $t['view_details'] ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works Modern (Zig-Zag Layout) -->
<section style="padding: 100px 0; background: var(--white); overflow: hidden;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 class="section-title-premium" style="margin-bottom: 16px;"><?= $t['how_it_works'] ?></h2>
            <p style="color: var(--gray-500); max-width: 600px; margin: 0 auto; font-size: 1.1rem; line-height: 1.6;">
                <?= $t['landing_how_subtitle'] ?>
            </p>
        </div>

        <!-- Step 1 -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 40px; margin-bottom: 80px;">
            <div style="flex: 1; min-width: 300px;">
                <div
                    style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(34, 197, 94, 0.1); color: var(--primary); border-radius: 12px; margin-bottom: 24px;">
                    <?= icon('profile', 24) ?>
                </div>
                <h3 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;"><?= $t['landing_step1_title'] ?></h3>
                <p style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7; margin-bottom: 24px;">
                    <?= $t['landing_step1_desc'] ?>
                </p>
                <ul
                    style="list-style: none; padding: 0; color: var(--gray-700); display: flex; flex-direction: column; gap: 12px;">
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span style="color: var(--primary);"><?= icon('verify', 16) ?></span> <?= $t['landing_step1_b1'] ?>
                    </li>
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span style="color: var(--primary);"><?= icon('wallet', 16) ?></span> <?= $t['landing_step1_b2'] ?>
                    </li>
                </ul>
            </div>
            <div style="flex: 1; min-width: 300px; position: relative;">
                <div
                    style="position: absolute; top: -10%; right: -10%; width: 120%; height: 120%; background: radial-gradient(circle, rgba(34,197,94,0.1) 0%, rgba(255,255,255,0) 70%); z-index: 0;">
                </div>
                <img src="<?= $appUrl ?>/assets/images/process-1.png" alt="Registration and Verification"
                    style="width: 100%; position: relative; z-index: 1; object-fit: contain; background: transparent;">
            </div>
        </div>

        <!-- Step 2 -->
        <div
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 40px; flex-direction: row-reverse; margin-bottom: 80px;">
            <div style="flex: 1; min-width: 300px;">
                <div
                    style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(59, 130, 246, 0.1); color: var(--blue-500); border-radius: 12px; margin-bottom: 24px;">
                    <?= icon('wallet', 24) ?>
                </div>
                <h3 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;"><?= $t['landing_step2_title'] ?></h3>
                <p style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7; margin-bottom: 24px;">
                    <?= $t['landing_step2_desc'] ?>
                </p>
                <ul
                    style="list-style: none; padding: 0; color: var(--gray-700); display: flex; flex-direction: column; gap: 12px;">
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span style="color: var(--blue-500);"><?= icon('wallet', 16) ?></span> <?= $t['landing_step2_b1'] ?>
                    </li>
                </ul>
            </div>
            <div style="flex: 1; min-width: 300px; position: relative;">
                <div
                    style="position: absolute; top: -10%; left: -10%; width: 120%; height: 120%; background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, rgba(255,255,255,0) 70%); z-index: 0;">
                </div>
                <img src="<?= $appUrl ?>/assets/images/process-2.png" alt="Wallet and Deposits"
                    style="width: 100%; position: relative; z-index: 1; object-fit: contain; background: transparent;">
            </div>
        </div>

        <!-- Step 3 -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 40px; margin-bottom: 80px;">
            <div style="flex: 1; min-width: 300px;">
                <div
                    style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-radius: 12px; margin-bottom: 24px;">
                    <?= icon('prices', 24) ?>
                </div>
                <h3 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;"><?= $t['landing_step3_title'] ?></h3>
                <p style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7; margin-bottom: 24px;">
                    <?= $t['landing_step3_desc'] ?>
                </p>
                <ul
                    style="list-style: none; padding: 0; color: var(--gray-700); display: flex; flex-direction: column; gap: 12px;">
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span style="color: #f59e0b;"><?= icon('prices', 16) ?></span> <?= $t['landing_step3_b1'] ?>
                    </li>
                </ul>
            </div>
            <div style="flex: 1; min-width: 300px; position: relative;">
                <div
                    style="position: absolute; top: -10%; right: -10%; width: 120%; height: 120%; background: radial-gradient(circle, rgba(245,158,11,0.1) 0%, rgba(255,255,255,0) 70%); z-index: 0;">
                </div>
                <img src="<?= $appUrl ?>/assets/images/process-3.png" alt="Trading and Market Prices"
                    style="width: 100%; position: relative; z-index: 1; object-fit: contain; background: transparent;">
            </div>
        </div>

        <!-- Step 4 -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 40px; flex-direction: row-reverse;">
            <div style="flex: 1; min-width: 300px;">
                <div
                    style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; background: rgba(139, 92, 246, 0.1); color: #8b5cf6; border-radius: 12px; margin-bottom: 24px;">
                    <?= icon('truck', 24) ?>
                </div>
                <h3 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 16px;"><?= $t['landing_step4_title'] ?></h3>
                <p style="font-size: 1.1rem; color: var(--gray-600); line-height: 1.7; margin-bottom: 24px;">
                    <?= $t['landing_step4_desc'] ?>
                </p>
                <ul
                    style="list-style: none; padding: 0; color: var(--gray-700); display: flex; flex-direction: column; gap: 12px;">
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <span style="color: #8b5cf6;"><?= icon('truck', 16) ?></span> <?= $t['landing_step4_b1'] ?>
                    </li>
                </ul>
            </div>
            <div style="flex: 1; min-width: 300px; position: relative;">
                <div
                    style="position: absolute; top: -10%; left: -10%; width: 120%; height: 120%; background: radial-gradient(circle, rgba(139,92,246,0.1) 0%, rgba(255,255,255,0) 70%); z-index: 0;">
                </div>
                <img src="<?= $appUrl ?>/assets/images/process-4.png" alt="Logistics and Delivery"
                    style="width: 100%; position: relative; z-index: 1; object-fit: contain; background: transparent;">
            </div>
        </div>

    </div>
</section>

<!-- CTA / Contact Section -->
<section style="padding: 100px 0; background: white;">
    <div class="container">
        <div
            style="background: white; border-radius: 30px; overflow: hidden; display: flex; flex-wrap: wrap; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.05);">
            <div
                style="flex: 1; min-width: 300px; padding: 60px; display: flex; flex-direction: column; justify-content: center;">
                <h2 style="font-size: 3rem; font-weight: 900; margin-bottom: 24px; color: var(--gray-900);"><?= $t['landing_cta_title'] ?></h2>
                <p style="font-size: 1.2rem; color: var(--gray-600); margin-bottom: 40px; line-height: 1.6;">
                    <?= $t['landing_cta_desc'] ?>
                </p>
                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    <a href="<?= $appUrl ?>/register" class="btn btn-primary btn-lg"
                        style="font-size: 1.1rem; border-radius: 50px; padding: 12px 30px;"><?= $t['create_account'] ?></a>
                    <a href="<?= $appUrl ?>/about" class="btn btn-outline btn-lg"
                        style="font-size: 1.1rem; border-radius: 50px; padding: 12px 30px;"><?= $t['landing_contact_us'] ?></a>
                </div>
            </div>
            <div
                style="flex: 1; min-width: 300px; position: relative; background: white; display: flex; align-items: center; justify-content: center; min-height: 400px;">
                <img src="<?= $appUrl ?>/assets/images/contact-image.png" alt="Contact Us"
                    style="width: 100%; height: 100%; object-fit: contain; position: absolute; top: 0; left: 0; padding: 20px;">
            </div>
        </div>
    </div>
</section>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>