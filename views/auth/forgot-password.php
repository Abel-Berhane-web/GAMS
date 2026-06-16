<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<style>
    .auth-split-container {
        display: flex;
        min-height: 100vh;
        background: #ffffff;
    }
    .auth-visual-side {
        flex: 1.2;
        background: linear-gradient(135deg, rgba(27, 67, 50, 0.85) 0%, rgba(45, 106, 79, 0.9) 100%), 
                    url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 80px;
        color: white;
        position: relative;
    }
    .auth-form-side {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 40px;
        background: white;
    }
    .auth-form-container {
        width: 100%;
        max-width: 420px;
    }
    .visual-content { position: relative; z-index: 2; }
    .visual-logo { font-size: 3rem; font-weight: 900; letter-spacing: -2px; margin-bottom: 20px; }
    .visual-logo span { color: var(--accent); }
    @media (max-width: 1024px) {
        .auth-visual-side { display: none; }
    }
</style>

<div class="auth-split-container">
    <!-- Left Side -->
    <div class="auth-visual-side">
        <div class="visual-content">
            <div class="visual-logo">G<span>AMS</span></div>
            <h1 style="font-size: 3rem; font-weight: 900; line-height: 1.1; margin-bottom: 24px;">Secure Your<br>Account.</h1>
            <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.6; max-width: 500px;">
                Safety first. If you've forgotten your access details, we'll help you get back to business in seconds.
            </p>
        </div>
    </div>

    <!-- Right Side -->
    <div class="auth-form-side">
        <div class="auth-form-container fade-in">
            <div class="mb-12">
                <div style="width: 64px; height: 64px; background: var(--mint); color: var(--primary); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; font-size: 2rem;">
                    <?= icon('lock', 32) ?>
                </div>
                <h2 style="font-size: 2.2rem; font-weight: 900; color: var(--gray-900); margin-bottom: 8px;"><?= $t['forgot_password'] ?></h2>
                <p style="color: var(--gray-500); font-weight: 500;">No worries. Enter your email and we'll send a temporary password.</p>
            </div>

            <form method="POST" action="<?= $appUrl ?>/forgot-password">
                <?= $csrf ?>
                <div class="form-group">
                    <label class="form-label"><?= $t['email'] ?></label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your registered email" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="height: 60px; font-size: 1.1rem; border-radius: 14px; margin-top: 20px;"><?= $t['reset_password'] ?></button>
            </form>

            <div class="auth-footer" style="margin-top: 40px; text-align: center; color: var(--gray-500); font-weight: 500;">
                <a href="<?= $appUrl ?>/login" class="font-bold" style="color: var(--primary); display: flex; align-items: center; justify-content: center; gap: 8px;">
                    &larr; Back to Login
                </a>
            </div>
        </div>
    </div>
</div>
</body></html>
