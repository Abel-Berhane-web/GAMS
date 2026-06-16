<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['manage_users']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- User List -->
            <div class="card">
                <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                    <h2 class="card-title">All Users (<?=count($users)?>)</h2>
                    <a href="<?=$appUrl?>/admin/users/create" class="btn btn-primary">+ Create User</a>
                </div>
                <div class="table-wrapper"><table>
                    <thead><tr><th>Name</th><th><?=$t['email']?></th><th><?=$t['role']?></th><th><?=$t['status']?></th><th>Last Login</th><th>Actions</th></tr></thead>
                    <tbody><?php foreach($users as $u):?>
                    <tr>
                        <td class="font-semibold"><?=htmlspecialchars($u['full_name'])?></td>
                        <td class="text-sm"><?=htmlspecialchars($u['email'])?></td>
                        <td><span class="badge badge-blue"><?=ucfirst(str_replace('_',' ',$u['role']))?></span></td>
                        <td><span class="badge badge-<?=$u['status']==='active'?'green':($u['status']==='suspended'?'red':'yellow')?>"><?=ucfirst($u['status'])?></span></td>
                        <td class="text-sm text-muted"><?=$u['last_login']?date('M d H:i',strtotime($u['last_login'])):'Never'?></td>
                        <td class="flex gap-1" style="flex-wrap:wrap;">
                            <?php if($u['id'] != Session::userId()):?>
                            <a href="<?=$appUrl?>/admin/users/edit/<?=$u['id']?>" class="btn btn-primary btn-sm">Edit</a>
                            <form method="POST" action="<?=$appUrl?>/admin/users/toggle/<?=$u['id']?>"><?=$csrf?>
                                <button class="btn btn-<?=$u['status']==='active'?'warning':'success'?> btn-sm"><?=$u['status']==='active'?$t['deactivate']:$t['activate']?></button></form>
                            <form method="POST" action="<?=$appUrl?>/admin/users/reset-password/<?=$u['id']?>" onsubmit="return confirm('Reset password?')"><?=$csrf?>
                                <button class="btn btn-secondary btn-sm"><?=$t['reset_password']?></button></form>
                            <form method="POST" action="<?=$appUrl?>/admin/users/delete/<?=$u['id']?>" onsubmit="return confirm('PERMANENTLY delete this user? This cannot be undone!')"><?=$csrf?>
                                <button class="btn btn-danger btn-sm">Delete</button></form>
                            <?php endif;?>
                        </td>
                    </tr>
                    <?php endforeach;?></tbody>
                </table></div>
            </div>
        </div>
    </div>
</div>
</body></html>
