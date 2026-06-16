<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['transactions']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <?php if (empty($txns)): ?>
            <div class="empty-state"><p><?= $t['no_transactions'] ?></p></div>
            <?php else: ?>
            <div class="table-wrapper"><table>
                <thead><tr><th>Date</th><th>Type</th><th><?= $t['amount'] ?></th><th>Fee</th><th><?= $t['description'] ?></th><th><?= $t['status'] ?></th></tr></thead>
                <tbody>
                <?php foreach ($txns as $tx): ?>
                <tr>
                    <td class="text-sm"><?= date('M d, H:i', strtotime($tx['created_at'])) ?></td>
                    <td><span class="badge badge-<?= in_array($tx['type'],['earning','deposit'])?'green':'blue' ?>"><?= ucfirst($tx['type']) ?></span></td>
                    <td class="font-bold <?= in_array($tx['type'],['earning','deposit','refund'])?'text-green':'text-red' ?>"><?= in_array($tx['type'],['earning','deposit','refund'])?'+':'-' ?><?= number_format($tx['amount'],2) ?></td>
                    <td class="text-sm"><?= $tx['fee'] > 0 ? number_format($tx['fee'],2) : '-' ?></td>
                    <td class="text-sm"><?= htmlspecialchars($tx['description'] ?? '') ?></td>
                    <td><span class="badge badge-<?= $tx['status']==='completed'?'green':'yellow' ?>"><?= ucfirst($tx['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body></html>
