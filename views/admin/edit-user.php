<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $title ?? 'Edit User'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        
        <div class="page-content">
            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">Edit User Details</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?=$appUrl?>/admin/users/update/<?=$user['id']?>">
                        <?=$csrf?>
                        
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?=htmlspecialchars($user['full_name'])?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($user['email'])?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($user['phone'] ?? '')?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">User Role</label>
                            <select name="role" class="form-control">
                                <option value="admin" <?=$user['role'] === 'admin' ? 'selected' : ''?>>Admin</option>
                                <option value="office_head" <?=$user['role'] === 'office_head' ? 'selected' : ''?>>Office Head</option>
                                <option value="staff" <?=$user['role'] === 'staff' ? 'selected' : ''?>>Staff</option>
                                <option value="farmer" <?=$user['role'] === 'farmer' ? 'selected' : ''?>>Farmer</option>
                                <option value="buyer" <?=$user['role'] === 'buyer' ? 'selected' : ''?>>Buyer</option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-top: 30px;">
                            <label class="form-label" style="color: var(--primary);">Change Password (Optional)</label>
                            <p class="text-sm text-muted" style="margin-top: -5px; margin-bottom: 10px;">Leave blank if you do not wish to change the password.</p>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password">
                        </div>
                        
                        <div class="flex justify-end gap-2" style="margin-top: 20px;">
                            <a href="<?=$appUrl?>/admin/users" class="btn btn-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
