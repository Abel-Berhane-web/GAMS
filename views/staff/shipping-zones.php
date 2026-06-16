<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Manage Shipping Zones'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="grid-2" style="gap:24px; align-items:start; grid-template-columns: 2fr 1fr;">
                
                <!-- LEFT: Zones List Table -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><?= icon('truck', 18) ?> Active Shipping Zones</h2>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Zone Name</th>
                                    <th>Min Dist (km)</th>
                                    <th>Max Dist (km)</th>
                                    <th>Flat Fee (ETB)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($zones as $z): ?>
                                <tr>
                                    <td class="font-semibold"><?= htmlspecialchars($z['zone_name']) ?></td>
                                    <td><?= number_format($z['min_distance_km'], 1) ?> km</td>
                                    <td><?= $z['max_distance_km'] >= 999 ? '∞' : number_format($z['max_distance_km'], 1) . ' km' ?></td>
                                    <td class="font-bold text-green"><?= number_format($z['flat_fee'], 2) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $z['is_active'] ? 'green' : 'gray' ?>">
                                            <?= $z['is_active'] ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex gap-1">
                                            <button type="button" class="btn btn-outline btn-sm" onclick="editZone(<?= htmlspecialchars(json_encode($z)) ?>)">
                                                <?= icon('edit', 14) ?> Edit
                                            </button>
                                            <?php if ($z['zone_name'] !== 'Self-Pickup'): ?>
                                            <form method="POST" action="<?= $appUrl ?>/staff/shipping-zones/delete/<?= $z['id'] ?>" onsubmit="return confirm('Are you sure you want to delete this zone?')">
                                                <?= $csrf ?>
                                                <button type="submit" class="btn btn-sm btn-outline" style="color:var(--red-500); border-color:var(--red-200);">
                                                    <?= icon('x', 14) ?> Delete
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- RIGHT: Dynamic Add / Edit Card -->
                <div>
                    <!-- ADD ZONE CARD -->
                    <div class="card" id="addZoneCard">
                        <div class="card-header">
                            <h2 class="card-title"><?= icon('add', 18) ?> Add New Zone</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= $appUrl ?>/staff/shipping-zones/add">
                                <?= $csrf ?>
                                <div class="form-group">
                                    <label class="form-label">Zone Name</label>
                                    <input type="text" name="zone_name" class="form-control" placeholder="e.g., Gondar Zuria" required>
                                </div>
                                <div class="grid-2" style="gap:12px;">
                                    <div class="form-group">
                                        <label class="form-label">Min Dist (km)</label>
                                        <input type="number" step="0.1" name="min_distance_km" class="form-control" value="0" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Max Dist (km)</label>
                                        <input type="number" step="0.1" name="max_distance_km" class="form-control" value="50" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Flat Fee (ETB)</label>
                                    <input type="number" step="0.01" name="flat_fee" class="form-control" value="50" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block"><?= icon('check', 16) ?> Create Zone</button>
                            </form>
                        </div>
                    </div>

                    <!-- EDIT ZONE CARD (Hidden by default) -->
                    <div class="card" id="editZoneCard" style="display:none;">
                        <div class="card-header" style="display:flex; justify-content:between; align-items:center;">
                            <h2 class="card-title"><?= icon('edit', 18) ?> Edit Zone</h2>
                            <button type="button" class="btn btn-sm btn-outline" onclick="cancelEdit()"><?= icon('x', 14) ?></button>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="editZoneForm" action="">
                                <?= $csrf ?>
                                <div class="form-group">
                                    <label class="form-label">Zone Name</label>
                                    <input type="text" name="zone_name" id="edit_zone_name" class="form-control" required>
                                </div>
                                <div class="grid-2" style="gap:12px;">
                                    <div class="form-group">
                                        <label class="form-label">Min Dist (km)</label>
                                        <input type="number" step="0.1" name="min_distance_km" id="edit_min_distance" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Max Dist (km)</label>
                                        <input type="number" step="0.1" name="max_distance_km" id="edit_max_distance" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Flat Fee (ETB)</label>
                                    <input type="number" step="0.01" name="flat_fee" id="edit_flat_fee" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" style="display:flex; align-items:center; gap:8px;">
                                        <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                                        Is Active
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block"><?= icon('check', 16) ?> Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function editZone(zone) {
        document.getElementById('addZoneCard').style.display = 'none';
        
        const editCard = document.getElementById('editZoneCard');
        editCard.style.display = 'block';
        
        document.getElementById('editZoneForm').action = '<?= $appUrl ?>/staff/shipping-zones/edit/' + zone.id;
        document.getElementById('edit_zone_name').value = zone.zone_name;
        document.getElementById('edit_min_distance').value = zone.min_distance_km;
        document.getElementById('edit_max_distance').value = zone.max_distance_km;
        document.getElementById('edit_flat_fee').value = zone.flat_fee;
        document.getElementById('edit_is_active').checked = parseInt(zone.is_active) === 1;

        // Disable name and distance inputs for Self-Pickup to avoid breaking calculation invariants
        if (zone.zone_name === 'Self-Pickup') {
            document.getElementById('edit_zone_name').readOnly = true;
            document.getElementById('edit_min_distance').readOnly = true;
            document.getElementById('edit_max_distance').readOnly = true;
        } else {
            document.getElementById('edit_zone_name').readOnly = false;
            document.getElementById('edit_min_distance').readOnly = false;
            document.getElementById('edit_max_distance').readOnly = false;
        }
    }

    function cancelEdit() {
        document.getElementById('editZoneCard').style.display = 'none';
        document.getElementById('addZoneCard').style.display = 'block';
    }
</script>
</body>
</html>
