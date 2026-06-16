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
                            <div style="font-size: 0.9rem; color: var(--gray-500); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;"><?= ucfirst($user['role']) ?> Account</div>
                            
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

                    <?php if ($farmer): ?>
                    <div class="card">
                        <div class="card-header"><h2 class="card-title"><?= $t['farm_details'] ?></h2></div>
                        <div class="card-body">
                            <p style="margin-bottom: 8px;"><strong><?= $t['kebele'] ?>:</strong> <?= htmlspecialchars($farmer['kebele'] ?? '-') ?></p>
                            <p style="margin-bottom: 8px;"><strong><?= $t['woreda'] ?>:</strong> <?= htmlspecialchars($farmer['woreda'] ?? '-') ?></p>
                            <p style="margin-bottom: 8px;"><strong><?= $t['location'] ?>:</strong> <?= htmlspecialchars($farmer['farm_location'] ?? '-') ?></p>
                            <p style="margin-bottom: 8px;"><strong>Verification:</strong> <span class="badge badge-<?= $farmer['verification_status']==='approved'?'green':'yellow' ?>"><?= ucfirst($farmer['verification_status']) ?></span></p>
                            <?php if (empty($farmer['national_id_image'])): ?>
                            <a href="<?= $appUrl ?>/farmer/upload-id" class="btn btn-outline btn-sm mt-2"><?= $t['upload_id'] ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Profile Details Column -->
                <div>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h2 class="card-title">Personal Information</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= $appUrl ?>/farmer/profile"><?= $csrf ?>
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

                                <!-- Location Settings Section -->
                                <div style="margin-top: 30px; border-top: 1px solid var(--gray-100); padding-top: 20px;">
                                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 15px; color: var(--gray-800); display: flex; align-items: center; gap: 8px;">
                                        <?= icon('location', 18) ?> Farm Location & Details
                                    </h3>
                                    
                                    <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                                        <div class="form-group mb-0">
                                            <label class="form-label">Woreda</label>
                                            <input type="text" name="woreda" class="form-control" value="<?=htmlspecialchars($user['woreda']??'')?>" placeholder="e.g., Central Gondar">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-label">Kebele</label>
                                            <input type="text" name="kebele" class="form-control" value="<?=htmlspecialchars($user['kebele']??'')?>" placeholder="e.g., Kebele 05">
                                        </div>
                                    </div>

                                    <div class="grid-2" style="gap: 20px; margin-bottom: 20px; align-items: end;">
                                        <div class="form-group mb-0">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" name="latitude" id="profileLat" class="form-control" value="<?=htmlspecialchars($user['latitude']??'')?>" readonly style="background: var(--gray-50);">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" name="longitude" id="profileLng" class="form-control" value="<?=htmlspecialchars($user['longitude']??'')?>" readonly style="background: var(--gray-50);">
                                        </div>
                                    </div>

                                    <div style="margin-bottom: 20px;">
                                        <button type="button" id="detectProfileLocationBtn" class="btn btn-secondary" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;">
                                            <?= icon('gps', 18) ?> Detect GPS Coordinates
                                        </button>
                                        <div id="profileLocationStatus" class="text-sm text-muted" style="margin-top:6px;text-align:center;"></div>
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
<script>
document.getElementById('detectProfileLocationBtn')?.addEventListener('click', function() {
    const statusEl = document.getElementById('profileLocationStatus');
    if (!navigator.geolocation) {
        statusEl.textContent = '❌ Geolocation is not supported by your browser.';
        return;
    }
    statusEl.textContent = '⏳ Detecting location...';
    this.disabled = true;

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude.toFixed(7);
            const lng = pos.coords.longitude.toFixed(7);
            document.getElementById('profileLat').value = lat;
            document.getElementById('profileLng').value = lng;
            statusEl.innerHTML = '✅ Detected: <strong>' + lat + ', ' + lng + '</strong>';
            document.getElementById('detectProfileLocationBtn').disabled = false;
        },
        function(err) {
            statusEl.textContent = '❌ Error detecting location. Make sure GPS permissions are enabled.';
            document.getElementById('detectProfileLocationBtn').disabled = false;
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
});
</script>
</body></html>
