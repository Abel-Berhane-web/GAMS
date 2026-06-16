<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<style>
    .page-header-premium {
        position: relative;
        padding: 120px 0 160px;
        background: linear-gradient(135deg, rgba(8, 28, 21, 0.95) 0%, rgba(27, 67, 50, 0.85) 100%), 
                    url('https://images.unsplash.com/photo-1595062584113-47ba1908fe65?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        text-align: center;
    }
    .about-story-section {
        padding: 100px 0;
        background: white;
        margin-top: -80px;
        border-radius: 60px 60px 0 0;
        position: relative;
        z-index: 5;
    }
    .mission-card {
        padding: 40px;
        border-radius: 30px;
        background: var(--gray-50);
        border: 1px solid var(--gray-100);
        transition: var(--transition);
        height: 100%;
    }
    .mission-card:hover {
        background: white;
        transform: translateY(-10px);
        box-shadow: var(--shadow-xl);
    }
</style>

<section class="page-header-premium">
    <div class="container">
        <h1 style="font-size: 4rem; font-weight: 900; letter-spacing: -2px; margin-bottom: 20px;"><?= $t['about_hero_title'] ?></h1>
        <p style="font-size: 1.25rem; opacity: 0.8; max-width: 800px; margin: 0 auto; line-height: 1.6;">
            <?= $t['about_hero_subtitle'] ?>
        </p>
    </div>
</section>

<section class="about-story-section">
    <div class="container">
        <div class="grid-2" style="gap: 80px; align-items: center;">
            <div>
                <h2 style="font-size: 2.5rem; font-weight: 900; color: var(--gray-900); margin-bottom: 24px;"><?= $t['about_vision_title'] ?></h2>
                <p style="color: var(--gray-600); font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
                    <?= $t['about_vision_p1'] ?>
                </p>
                <p style="color: var(--gray-600); font-size: 1.1rem; line-height: 1.8;">
                    <?= $t['about_vision_p2'] ?>
                </p>
            </div>
            <div style="position: relative;">
                <img src="https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" style="width: 100%; border-radius: 40px; box-shadow: var(--shadow-2xl);">
                <div style="position: absolute; -bottom: 30px; -right: 30px; background: var(--primary); color: white; padding: 24px; border-radius: 24px; box-shadow: var(--shadow-xl);">
                    <div style="font-size: 2rem; font-weight: 900;">100%</div>
                    <div style="font-size: 0.85rem; font-weight: 700;"><?= $t['about_gov_verified'] ?></div>
                </div>
            </div>
        </div>

        <div class="grid-3" style="margin-top: 100px; gap: 30px;">
            <div class="mission-card">
                <div style="width: 56px; height: 56px; background: rgba(34, 197, 94, 0.1); color: var(--primary); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <?= icon('farmer', 28) ?>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 16px;"><?= $t['about_for_farmers'] ?></h3>
                <p style="color: var(--gray-500); line-height: 1.6;"><?= $t['about_farmers_desc'] ?></p>
            </div>
            <div class="mission-card">
                <div style="width: 56px; height: 56px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <?= icon('cart', 28) ?>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 16px;"><?= $t['about_for_buyers'] ?></h3>
                <p style="color: var(--gray-500); line-height: 1.6;"><?= $t['about_buyers_desc'] ?></p>
            </div>
            <div class="mission-card">
                <div style="width: 56px; height: 56px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <?= icon('settings', 28) ?>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 16px;"><?= $t['about_system_oversight'] ?></h3>
                <p style="color: var(--gray-500); line-height: 1.6;"><?= $t['about_system_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>
