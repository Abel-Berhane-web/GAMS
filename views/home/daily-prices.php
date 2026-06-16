<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<?php require GAMS_ROOT . '/views/partials/navbar.php'; ?>

<style>
    .page-header-premium {
        position: relative;
        padding: 100px 0 140px;
        background: linear-gradient(135deg, rgba(45, 106, 79, 0.9) 0%, rgba(27, 67, 50, 0.8) 100%), 
                    url('https://images.unsplash.com/photo-1464226184884-fa280b87c399?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        text-align: center;
    }
</style>

<section class="page-header-premium">
    <div class="container">
        <h1 style="font-size: 3.5rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 12px;"><?= $t['todays_prices'] ?></h1>
        <p style="font-size: 1.1rem; opacity: 0.8; font-weight: 600;"><?= date('l, M d, Y') ?></p>
    </div>
</section>

<section style="padding: 100px 0; background: var(--gray-50); margin-top: -60px; border-radius: 60px 60px 0 0; position: relative; z-index: 5;">
<div class="container">
    <?php if (empty($prices)): ?>
    <div class="empty-state" style="background: white; border-radius: 30px; padding: 100px;">
        <div style="font-size: 5rem; opacity: 0.1; margin-bottom: 24px;"><?= icon('chart', 80) ?></div>
        <h2 style="color: var(--gray-900); font-weight: 900;"><?= $t['market_closed_title'] ?></h2>
        <p style="color: var(--gray-500); font-size: 1.1rem;"><?= $t['market_closed_desc'] ?></p>
    </div>
    <?php else: ?>
    <div class="content-card" style="border-radius: 30px; overflow: hidden; border: none; box-shadow: var(--shadow-xl);">
        <div class="table-wrapper">
            <table class="table-standard">
                <thead>
                    <tr>
                        <th style="padding: 24px;"><?= $t['commodity'] ?></th>
                        <th><?= $t['category'] ?></th>
                        <th class="text-right"><?= $t['price'] ?> (ETB)</th>
                        <th><?= $t['unit'] ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($prices as $p): ?>
                <tr>
                    <td style="padding: 20px 24px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%;"></div>
                            <span class="font-bold" style="font-size: 1.1rem; color: var(--gray-900);"><?= htmlspecialchars($p['commodity_name']) ?></span>
                        </div>
                    </td>
                    <td><span class="badge badge-gray"><?= htmlspecialchars($p['category_name'] ?? '-') ?></span></td>
                    <td class="text-right font-black" style="font-size: 1.2rem; color: var(--primary);"><?= number_format($p['price'], 2) ?></td>
                    <td><span class="text-muted font-semibold"><?= $p['unit'] ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
    </div>
    <p class="text-center mt-8 text-muted" style="font-size: 0.85rem; font-weight: 600;"><?= $t['market_prices_disclaimer'] ?></p>
    <?php endif; ?>
</div>
</section>

<?php require GAMS_ROOT . '/views/partials/footer.php'; ?>
