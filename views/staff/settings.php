<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['settings']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:600px;">
                <div class="card-header"><h2 class="card-title"><?=$t['system_config']?></h2></div>
                <div class="card-body">
                    <form method="POST" action="<?=$appUrl?>/staff/settings"><?=$csrf?>
                        <?php foreach($settings as $s):?>
                        <div class="form-group">
                            <label class="form-label"><?=htmlspecialchars(ucwords(str_replace('_',' ',$s['setting_key'])))?></label>
                            <input type="text" name="<?=$s['setting_key']?>" class="form-control" value="<?=htmlspecialchars($s['setting_value'])?>">
                            <?php if($s['description']):?><div class="form-text"><?=htmlspecialchars($s['description'])?></div><?php endif;?>
                        </div>
                        <?php endforeach;?>
                        <button class="btn btn-primary"><?=$t['save']?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
