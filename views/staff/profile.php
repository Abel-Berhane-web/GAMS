<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['profile']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="grid-2" style="gap: 32px; align-items: start; grid-template-columns: 1fr 2fr;">
                <!-- Profile Overview Column -->
                <div>
                    <div class="card mb-3">
                        <div class="card-body text-center" style="padding: 40px 20px;">
                            <div style="width: 100px; height: 100px; background: var(--accent); color: var(--primary-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 900; margin: 0 auto 20px;">
                                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                            </div>
                            <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 5px; color: var(--gray-900);"><?= htmlspecialchars($user['full_name']) ?></h2>
                            <div style="font-size: 0.9rem; color: var(--gray-500); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;">
                                <?= $user['role'] === 'office_head' ? 'Office Head' : ucfirst($user['role']) ?> Account
                            </div>
                            
                            <span class="badge badge-<?= $user['status']==='active'?'green':($user['status']==='pending'?'yellow':'red') ?>" style="padding: 8px 16px; font-size: 0.9rem;">
                                <?= ucfirst($user['status']) ?>
                            </span>
                            
                            <div style="margin-top: 30px; border-top: 1px solid var(--gray-100); padding-top: 20px; text-align: left;">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-muted text-sm">Member Since</span>
                                    <span class="font-semibold text-sm"><?= date('M d, Y', strtotime($user['created_at'])) ?></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-muted text-sm">Last Login</span>
                                    <span class="font-semibold text-sm"><?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : '-' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details Column -->
                <div>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h2 class="card-title">Personal Information</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= $appUrl ?>/staff/profile"><?= $csrf ?>
                                <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><?= $t['full_name'] ?></label>
                                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="form-label"><?= $t['email'] ?></label>
                                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background: var(--gray-50);">
                                    </div>
                                </div>
                                <div class="grid-2" style="gap: 20px; margin-bottom: 24px;">
                                    <div class="form-group mb-0">
                                        <label class="form-label"><?= $t['phone'] ?></label>
                                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="form-label"><?= $t['language'] ?></label>
                                        <select name="language" class="form-control">
                                            <option value="en" <?=$user['language']==='en'?'selected':''?>>English</option>
                                            <option value="am" <?=$user['language']==='am'?'selected':''?>>አማርኛ</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg" style="padding: 12px 30px; border-radius: 12px; font-weight: bold;"><?= icon('check', 18) ?> <?= $t['save'] ?> Changes</button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Security Settings</h2>
                        </div>
                        <div class="card-body flex justify-between items-center">
                            <div>
                                <div class="font-bold mb-1">Account Password</div>
                                <div class="text-sm text-muted">Regularly changing your password helps keep your account secure.</div>
                            </div>
                            <a href="<?= $appUrl ?>/change-password" class="btn btn-outline" style="border-radius: 12px; font-weight: bold;"><?= $t['change_password'] ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
