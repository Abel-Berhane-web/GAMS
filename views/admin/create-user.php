<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Create User'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>

        <div class="page-content">
            <div class="card" style="max-width: 640px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">Create New User</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?=$appUrl?>/admin/users/create" enctype="multipart/form-data">
                        <?=$csrf?>

                        <!-- Role selector -->
                        <div class="form-group">
                            <label class="form-label">User Role *</label>
                            <select name="role" id="roleSelect" class="form-control" required>
                                <option value="" disabled selected>-- Select a role --</option>
                                <option value="admin">Admin</option>
                                <option value="office_head">Office Head</option>
                                <option value="buyer">Buyer</option>
                                <option value="farmer">Farmer</option>
                            </select>
                        </div>

                        <!-- Common fields (always visible) -->
                        <div id="commonFields" style="display:none;">
                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required>
                            </div>

                            <div class="grid-2" style="gap: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone *</label>
                                    <input type="tel" name="phone" class="form-control" placeholder="09..." required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" minlength="6" required>
                                <p class="text-sm text-muted" style="margin-top: 5px;">This will be the user's initial password. They can change it later.</p>
                            </div>
                        </div>

                        <!-- Farmer-specific fields -->
                        <div id="farmerFields" style="display:none;">
                            <hr style="margin: 24px 0; border-color: var(--gray-200);">
                            <p style="font-weight: 700; color: var(--primary); margin-bottom: 16px;">Farmer Details</p>

                            <div class="grid-2" style="gap: 20px;">
                                <div class="form-group">
                                    <label class="form-label">Woreda *</label>
                                    <input type="text" name="woreda" class="form-control" placeholder="Woreda">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Kebele *</label>
                                    <input type="text" name="kebele" class="form-control" placeholder="Kebele">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Farm Location</label>
                                <input type="text" name="farm_location" class="form-control" placeholder="e.g. Near Azezo, West Gondar">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Main Product Types</label>
                                <input type="text" name="product_types" class="form-control" placeholder="e.g. Teff, Wheat, Barley">
                            </div>

                            <div class="form-group" style="background: var(--gray-50); padding: 20px; border-radius: 16px; border: 1px dashed var(--gray-300);">
                                <label class="form-label" style="margin-bottom: 4px;">National ID</label>
                                <p style="font-size: 0.8rem; color: var(--gray-500); margin-bottom: 12px;">Scan or clear photo of their ID card (optional).</p>
                                <input type="file" name="national_id" class="form-control" accept=".jpg,.jpeg,.png,.pdf" style="border:none; padding:0; background:transparent;">
                            </div>
                        </div>

                        <!-- Submit -->
                        <div id="submitArea" style="display:none; margin-top: 24px;">
                            <div class="flex justify-end gap-2">
                                <a href="<?=$appUrl?>/admin/users" class="btn btn-outline">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create Account</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('roleSelect').addEventListener('change', function() {
    const role = this.value;
    const common = document.getElementById('commonFields');
    const farmer = document.getElementById('farmerFields');
    const submit = document.getElementById('submitArea');

    // Always show common fields once a role is picked
    common.style.display = 'block';
    submit.style.display = 'block';

    // Toggle farmer-specific fields
    if (role === 'farmer') {
        farmer.style.display = 'block';
        // Make farmer fields required
        farmer.querySelectorAll('input[name="woreda"], input[name="kebele"]').forEach(el => el.required = true);
    } else {
        farmer.style.display = 'none';
        // Remove farmer required fields
        farmer.querySelectorAll('input').forEach(el => el.required = false);
    }
});
</script>
</body></html>
