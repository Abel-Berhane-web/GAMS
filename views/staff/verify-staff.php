<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['verify_staff']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if(empty($staff)):?><div class="empty-state"><p>No staff records.</p></div>
            <?php else:?>
            <div class="table-wrapper"><table>
                <thead><tr><th>Name</th><th>Email</th><th>Position</th><th>Status</th><th>Action</th></tr></thead>
                <tbody><?php foreach($staff as $s):?>
                <tr><td class="font-semibold"><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['email'])?></td>
                    <td><?=htmlspecialchars($s['position']??'-')?></td>
                    <td><span class="badge badge-<?=$s['verification_status']==='approved'?'green':'yellow'?>"><?=ucfirst($s['verification_status'])?></span></td>
                    <td><?php if($s['verification_status']!=='approved'):?>
                        <form method="POST" action="<?=$appUrl?>/staff/verify-staff/<?=$s['user_id']?>" class="flex gap-1"><?=$csrf?>
                            <button name="action" value="approve" class="btn btn-primary btn-sm"><?=$t['approve']?></button>
                            <button name="action" value="reject" class="btn btn-danger btn-sm"><?=$t['reject']?></button>
                        </form><?php else:?><span class="text-muted">—</span><?php endif;?></td></tr>
                <?php endforeach;?></tbody>
            </table></div><?php endif;?>
        </div>
    </div>
</div>
</body></html>
