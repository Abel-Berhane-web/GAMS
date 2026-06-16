<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['verify_farmers']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if(empty($pending)):?><div class="empty-state"><div class="icon">&#9989;</div><p>No pending farmer verifications.</p></div>
            <?php else:?>
            <?php foreach($pending as $f):?>
            <div class="card mb-3">
                <div class="card-header"><h2 class="card-title"><?=htmlspecialchars($f['full_name'])?></h2><span class="badge badge-yellow">Pending</span></div>
                <div class="card-body">
                    <div class="grid-2" style="gap:16px;">
                        <div>
                            <p class="text-sm"><strong><?=$t['email']?>:</strong> <?=htmlspecialchars($f['email'])?></p>
                            <p class="text-sm"><strong><?=$t['phone']?>:</strong> <?=htmlspecialchars($f['phone']??'-')?></p>
                            <p class="text-sm"><strong><?=$t['kebele']?>:</strong> <?=htmlspecialchars($f['kebele']??'-')?></p>
                            <p class="text-sm"><strong><?=$t['woreda']?>:</strong> <?=htmlspecialchars($f['woreda']??'-')?></p>
                            <p class="text-sm"><strong><?=$t['location']?>:</strong> <?=htmlspecialchars($f['farm_location']??'-')?></p>
                            <p class="text-sm"><strong>Products:</strong> <?=htmlspecialchars($f['product_types']??'-')?></p>
                        </div>
                        <div>
                            <?php if($f['national_id_image']):?>
                            <p class="text-sm font-semibold mb-1"><?=$t['national_id']?>:</p>
                            <img src="<?=$appUrl?>/uploads/ids/<?=$f['national_id_image']?>" alt="ID" style="max-width:100%;border-radius:var(--radius);border:1px solid var(--gray-200);">
                            <?php else:?><p class="text-sm text-muted">No ID uploaded yet.</p><?php endif;?>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form method="POST" action="<?=$appUrl?>/staff/verify-farmer/<?=$f['user_id']?>" class="flex gap-2 items-center" style="flex-wrap:wrap;">
                        <?=$csrf?>
                        <input type="text" name="notes" class="form-control" style="max-width:300px;" placeholder="<?=$t['verification_notes']?> (optional)">
                        <button name="action" value="approve" class="btn btn-primary btn-sm"><?=$t['approve']?></button>
                        <button name="action" value="reject" class="btn btn-danger btn-sm"><?=$t['reject']?></button>
                    </form>
                </div>
            </div>
            <?php endforeach;?>
            <?php endif;?>
        </div>
    </div>
</div>
</body></html>
