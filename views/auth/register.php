<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<style>
    .auth-split-container {
        display: flex;
        min-height: 100vh;
        background: #ffffff;
    }
    .auth-visual-side {
        flex: 1;
        background: linear-gradient(135deg, rgba(27, 67, 50, 0.9) 0%, rgba(45, 106, 79, 0.95) 100%), 
                    url('https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
        color: white;
    }
    .auth-form-side {
        flex: 1.2;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
    }
    .role-selection-container {
        width: 100%;
        max-width: 560px;
    }
    .role-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 32px;
    }
    .role-card {
        border: 2px solid var(--gray-100);
        padding: 30px;
        border-radius: 20px;
        transition: all 0.3s ease;
        text-align: center;
    }
    .role-card:hover {
        border-color: var(--primary);
        background: var(--mint);
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    .role-icon {
        width: 64px;
        height: 64px;
        background: var(--gray-50);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: var(--primary);
    }
    .role-card:hover .role-icon {
        background: var(--primary);
        color: white;
    }
    
    @media (max-width: 768px) {
        .auth-visual-side { display: none; }
        .role-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="auth-split-container">
    <div class="auth-visual-side">
        <div style="font-size: 2.5rem; font-weight: 900; margin-bottom: 20px;">Join the Ecosystem.</div>
        <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.6;">
            Whether you're a producer looking to reach more buyers, or a trader seeking the best quality produce from Gondar, we have the tools to help you succeed.
        </p>
    </div>

    <div class="auth-form-side">
        <div class="role-selection-container fade-in">
            <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 8px;"><?= $t['create_account'] ?></h2>
            <p style="color: var(--gray-500); font-size: 1.1rem; font-weight: 500;"><?= $t['choose_role'] ?></p>

            <div class="role-grid">
                <a href="<?= $appUrl ?>/register/farmer" class="role-card" style="text-decoration:none;">
                    <div class="role-icon">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 style="font-size:1.2rem; margin-bottom:8px; color:var(--gray-900); font-weight: 800;"><?= $t['farmer'] ?></h3>
                    <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.5;"><?= $t['farmer_desc'] ?></p>
                </a>

                <a href="<?= $appUrl ?>/register/buyer" class="role-card" style="text-decoration:none;">
                    <div class="role-icon">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/></svg>
                    </div>
                    <h3 style="font-size:1.2rem; margin-bottom:8px; color:var(--gray-900); font-weight: 800;"><?= $t['buyer'] ?></h3>
                    <p style="font-size: 0.9rem; color: var(--gray-500); line-height: 1.5;"><?= $t['buyer_desc'] ?></p>
                </a>
            </div>

            <div style="margin-top: 40px; text-align: center; color: var(--gray-500); font-weight: 500;">
                <?= $t['already_have_account'] ?> <a href="<?= $appUrl ?>/login" class="font-bold" style="color: var(--primary);"><?= $t['sign_in'] ?></a>
            </div>
        </div>
    </div>
</div>
</body></html>
