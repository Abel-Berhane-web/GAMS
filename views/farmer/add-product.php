<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['add_product']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:700px;">
                <div class="card-body">
                    <form method="POST" action="<?= $appUrl ?>/farmer/products/add" enctype="multipart/form-data">
                        <?= $csrf ?>
                        <div class="form-group"><label class="form-label"><?= $t['product_name'] ?> *</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label"><?= $t['category'] ?></label>
                                <select name="category_id" class="form-control"><option value="">Select</option>
                                <?php foreach($categories as $c):?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach;?>
                                </select></div>
                            <div class="form-group"><label class="form-label"><?= $t['unit'] ?></label>
                                <select name="unit" class="form-control"><option value="kg">Kg</option><option value="quintal">Quintal</option><option value="ton">Ton</option><option value="piece">Piece</option><option value="bundle">Bundle</option><option value="liter">Liter</option><option value="sack">Sack</option></select></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label"><?= $t['price'] ?> (ETB) *</label><input type="number" name="price" step="0.01" class="form-control" required></div>
                            <div class="form-group"><label class="form-label"><?= $t['quantity'] ?> *</label><input type="number" name="quantity" step="0.01" class="form-control" required></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label"><?= $t['min_order'] ?></label><input type="number" name="min_order" step="0.01" value="1" class="form-control"></div>
                            <div class="form-group"><label class="form-label"><?= $t['location'] ?></label><input type="text" name="location" class="form-control"></div>
                        </div>
                        <div class="form-group"><label class="form-label"><?= $t['description'] ?></label><textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="form-group"><label class="form-label">Product Image</label><input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
                        <div class="form-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" name="is_organic" value="1"> <?= $t['organic'] ?></label></div>
                        <div class="flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg"><?= $t['add_product'] ?></button>
                            <a href="<?= $appUrl ?>/farmer/products" class="btn btn-secondary btn-lg"><?= $t['cancel'] ?></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
