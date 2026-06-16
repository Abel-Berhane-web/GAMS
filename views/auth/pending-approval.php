<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="auth-page">
    <div class="auth-card fade-in text-center">
        <div style="font-size:4rem;margin-bottom:16px;">&#9203;</div>
        <h1 style="font-size:1.5rem;margin-bottom:8px;"><?= $t['pending_approval'] ?></h1>
        <p class="text-muted" style="max-width:320px;margin:0 auto 24px;">
            <?= $t['pending_approval_msg'] ?>
        </p>
        <div style="background:var(--green-50);border-radius:var(--radius);padding:16px;margin-bottom:24px;">
            <p class="text-sm"><strong><?= $t['email'] ?>:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p class="text-sm"><strong><?= $t['status'] ?>:</strong> <span class="badge badge-yellow"><?= ucfirst($user['status']) ?></span></p>
        </div>
        <a href="<?= $appUrl ?>/logout" class="btn btn-secondary"><?= $t['logout'] ?></a>
    </div>
</div>
</body></html>
