<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<style>
    body { background: var(--gray-50); }
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: linear-gradient(135deg, var(--mint) 0%, #e2ece9 100%);
        position: relative;
        overflow: hidden;
    }
    .auth-card {
        background: white;
        padding: 48px;
        border-radius: 32px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
        width: 100%;
        max-width: 480px;
        position: relative;
        z-index: 10;
    }
    .auth-logo { margin-bottom: 32px; text-align: center; }
    .auth-logo-icon {
        width: 72px;
        height: 72px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        font-size: 28px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        margin: 0 auto 20px;
        box-shadow: 0 12px 24px rgba(45, 106, 79, 0.25);
    }
    .auth-logo-text {
        font-size: 1.85rem;
        font-weight: 900;
        color: var(--gray-900);
        letter-spacing: -1px;
        margin-bottom: 8px;
    }
    .auth-logo-sub {
        font-size: 1rem;
        color: var(--gray-500);
        line-height: 1.6;
    }
    .form-group { margin-bottom: 24px; }
    .form-label { font-weight: 700; color: var(--gray-700); margin-bottom: 10px; display: block; }
    .form-control {
        height: 56px;
        border-radius: 14px;
        border: 2px solid var(--gray-100);
        background: var(--gray-50);
        font-weight: 500;
    }
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--accent);
    }
    .btn-lg {
        height: 60px;
        border-radius: 16px;
        font-size: 1.1rem;
        margin-top: 10px;
    }
</style>
<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="auth-logo">
            <div class="auth-logo-icon">G</div>
            <div class="auth-logo-text"><?= $t['change_password'] ?></div>
            <div class="auth-logo-sub">You must set a new password to continue.</div>
        </div>
        <form method="POST" action="<?= $appUrl ?>/change-password">
            <?= $csrf ?>
            <div class="form-group">
                <label class="form-label"><?= $t['new_password'] ?></label>
                <input type="password" name="new_password" class="form-control" minlength="6" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label"><?= $t['confirm_password'] ?></label>
                <input type="password" name="confirm_password" class="form-control" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg"><?= $t['change_password'] ?></button>
        </form>
    </div>
</div>
</body></html>
