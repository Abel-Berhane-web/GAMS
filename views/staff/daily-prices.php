<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['daily_prices'] ?? 'Daily Prices'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start;">
                <!-- Left: Upload Form -->
                <div class="card" style="position: sticky; top: 24px;">
                    <div class="card-header"><h2 class="card-title"><?= $t['upload_prices'] ?? 'Upload Prices' ?></h2></div>
                    <div class="card-body">
                        <form method="POST" action="<?=$appUrl?>/staff/daily-prices" style="display:flex; flex-direction:column; gap:12px;">
                            <?=$csrf?>
                            <input type="text" name="commodity_name" class="form-control" placeholder="Commodity Name" required>
                            <select name="category_id" class="form-control"><option value="">Select Category</option><?php foreach(($categories ?? []) as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?></select>
                            <input type="number" name="price" step="0.01" class="form-control" placeholder="Price (ETB)" required>
                            <select name="unit" class="form-control"><option value="kg">Kg</option><option value="quintal">Quintal</option><option value="liter">Liter</option><option value="piece">Piece</option></select>
                            <button class="btn btn-primary" style="width:100%;">Add Price</button>
                        </form>
                    </div>
                </div>

                <!-- Right: Prices Table -->
                <div class="card">
                    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <h2 class="card-title">Daily Prices List</h2>
                        <span style="font-size:0.85rem; color:var(--gray-500); font-weight:600;"><?= count($prices ?? []) ?> items</span>
                    </div>
                    <?php if(!isset($prices) || count($prices) === 0): ?>
                        <div class="card-body"><div class="empty-state"><p>No commodities listed yet.</p></div></div>
                    <?php else: ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Commodity</th>
                                    <th>Price (ETB)</th>
                                    <th>Unit</th>
                                    <th>Uploaded By</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($prices as $p): ?>
                                <tr>
                                    <td class="font-semibold"><?= htmlspecialchars($p['commodity_name'] ?? '') ?></td>
                                    <td>
                                        <form method="POST" action="<?=$appUrl?>/staff/daily-prices/update/<?=$p['id']?>" style="display:flex; align-items:center; gap:8px; margin:0;">
                                            <?=$csrf?>
                                            <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($p['price'] ?? '0') ?>" class="form-control" style="width:110px; height:34px; padding:4px 8px; margin:0;" required>
                                            <button type="submit" class="btn btn-primary btn-sm" style="height:34px; line-height:1; padding:0 12px; font-size:0.8rem;">Update</button>
                                        </form>
                                    </td>
                                    <td><?= $p['unit'] ?? '' ?></td>
                                    <td class="text-sm text-muted"><?= htmlspecialchars($p['uploaded_by_name'] ?? '-') ?></td>
                                    <td class="text-sm text-muted"><?= isset($p['price_date']) ? date('M d, Y', strtotime($p['price_date'])) : '-' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media (max-width: 900px) {
    .page-content > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}
</style>
</body></html>
