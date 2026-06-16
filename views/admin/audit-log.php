<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['audit_log']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="table-wrapper"><table>
                <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Entity</th><th>Details</th><th>IP</th></tr></thead>
                <tbody><?php foreach($logs as $l):?>
                <tr><td class="text-sm"><?=date('M d H:i',strtotime($l['created_at']))?></td>
                    <td class="font-semibold"><?=htmlspecialchars($l['full_name']??'System')?></td>
                    <td><span class="badge badge-blue"><?=$l['action']?></span></td>
                    <td class="text-sm"><?=$l['entity_type']??'-'?> <?=$l['entity_id']??''?></td>
                    <td class="text-sm text-muted"><?=htmlspecialchars($l['details']??'-')?></td>
                    <td class="text-xs text-muted"><?=$l['ip_address']??'-'?></td></tr>
                <?php endforeach;?></tbody>
            </table></div>
        </div>
    </div>
</div>
</body></html>
