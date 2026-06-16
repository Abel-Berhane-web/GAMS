<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['edit_product']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:700px;">
                <div class="card-body">
                    <form method="POST" action="<?= $appUrl ?>/farmer/products/edit/<?= $product['id'] ?>" enctype="multipart/form-data">
                        <?= $csrf ?>
                        <div class="form-group"><label class="form-label"><?= $t['product_name'] ?> *</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']) ?>" required></div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label"><?= $t['category'] ?></label>
                                <select name="category_id" class="form-control"><option value="">Select</option>
                                <?php foreach($categories as $c):?><option value="<?=$c['id']?>" <?=$product['category_id']==$c['id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endforeach;?>
                                </select></div>
                            <div class="form-group"><label class="form-label"><?= $t['unit'] ?></label>
                                <select name="unit" class="form-control">
                                <?php foreach(['kg','quintal','ton','piece','bundle','liter','sack'] as $u):?><option value="<?=$u?>" <?=$product['unit']==$u?'selected':''?>><?=ucfirst($u)?></option><?php endforeach;?>
                                </select></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label"><?= $t['price'] ?> (ETB)</label><input type="number" name="price" step="0.01" class="form-control" value="<?= $product['price'] ?>" required></div>
                            <div class="form-group"><label class="form-label"><?= $t['quantity'] ?></label><input type="number" name="quantity" step="0.01" class="form-control" value="<?= $product['quantity'] ?>" required></div>
                        </div>
                        <div class="form-group"><label class="form-label"><?= $t['description'] ?></label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description'] ?? '') ?></textarea></div>
                        <div class="form-group"><label class="form-label"><?= $t['location'] ?></label><input type="text" name="location" class="form-control" value="<?= htmlspecialchars($product['location'] ?? '') ?>"></div>
                        <div class="form-group"><label class="form-label"><?= $t['min_order'] ?></label><input type="number" name="min_order" step="0.01" class="form-control" value="<?= $product['min_order'] ?>"></div>
                        <div class="form-group"><label class="form-label">Product Image</label><input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
                        <div class="form-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" name="is_organic" value="1" <?= $product['is_organic']?'checked':'' ?>> <?= $t['organic'] ?></label></div>
                        <div class="flex gap-2"><button type="submit" class="btn btn-primary btn-lg"><?= $t['save'] ?></button><a href="<?= $appUrl ?>/farmer/products" class="btn btn-secondary btn-lg"><?= $t['cancel'] ?></a></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
