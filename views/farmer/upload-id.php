<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['upload_id']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:500px;">
                <div class="card-body">
                    <p class="text-muted mb-3">Upload your National ID for verification by the Agriculture Office.</p>
                    <form method="POST" action="<?=$appUrl?>/farmer/upload-id" enctype="multipart/form-data"><?=$csrf?>
                        <div class="form-group"><label class="form-label"><?=$t['national_id']?></label>
                            <input type="file" name="national_id" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                            <div class="form-text">JPG, PNG, or PDF. Max 5MB.</div></div>
                        <button class="btn btn-primary"><?=$t['submit']?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
