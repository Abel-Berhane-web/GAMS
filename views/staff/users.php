<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Users'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="table-wrapper"><table>
                <thead><tr><th>Name</th><th><?=$t['email']?></th><th><?=$t['role']?></th><th><?=$t['status']?></th><th>Joined</th><th>Action</th></tr></thead>
                <tbody><?php foreach($users as $u):?>
                <tr><td class="font-semibold"><?=htmlspecialchars($u['full_name'])?></td><td class="text-sm"><?=htmlspecialchars($u['email'])?></td>
                    <td><span class="badge badge-blue"><?=ucfirst($u['role'])?></span></td>
                    <td><span class="badge badge-<?=$u['status']==='active'?'green':($u['status']==='suspended'?'red':'yellow')?>"><?=ucfirst($u['status'])?></span></td>
                    <td class="text-sm text-muted"><?=date('M d, Y',strtotime($u['created_at']))?></td>
                    <td><?php if($u['id']!=Session::userId()):?>
                        <form method="POST" action="<?=$appUrl?>/staff/users/flag/<?=$u['id']?>" style="display:inline"><?=$csrf?>
                            <?php if($u['status']==='active'):?><button name="action" value="suspend" class="btn btn-danger btn-sm" onclick="return confirm('Suspend?')"><?=$t['suspend_user']?></button>
                            <?php else:?><button name="action" value="activate" class="btn btn-primary btn-sm"><?=$t['activate']?></button><?php endif;?>
                        </form><?php endif;?>
                    </td></tr>
                <?php endforeach;?></tbody>
            </table></div>
        </div>
    </div>
</div>
</body></html>
