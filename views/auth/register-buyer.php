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
                    url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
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
        max-width: 480px;
    }
    .visual-content { position: relative; z-index: 2; }
    .visual-logo { font-size: 3rem; font-weight: 900; letter-spacing: -2px; margin-bottom: 20px; }
    .visual-logo span { color: var(--accent); }
    .badge-pill {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    @media (max-width: 1024px) {
        .auth-visual-side { display: none; }
    }
</style>

<div class="auth-split-container">
    <!-- Left Side -->
    <div class="auth-visual-side">
        <div class="visual-content">
            <div class="visual-logo">G<span>AMS</span></div>
            <div class="badge-pill">
                <span style="width:8px; height:8px; background:var(--accent); border-radius:50%;"></span>
                Secure Buyer Portal
            </div>
            <h1 style="font-size: 3rem; font-weight: 900; line-height: 1.1; margin-bottom: 24px;">Source Direct.<br>Buy Smart.</h1>
            <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.6; max-width: 500px;">
                Access the freshest produce from Central Gondar. Transparent pricing, secure digital payments, and guaranteed quality from verified farms.
            </p>
        </div>
        
        <div style="margin-top: auto; display: flex; gap: 40px; position: relative; z-index: 2;">
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">Real-time</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Market Prices</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">Verified</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Farmers Only</div>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div class="auth-form-side">
        <div class="auth-form-container fade-in">
            <div class="mb-12">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: var(--gray-900); margin-bottom: 8px;"><?= $t['register_as_buyer'] ?></h2>
                <p style="color: var(--gray-500); font-weight: 500;">Join thousands of smart buyers in Gondar.</p>
            </div>

            <form method="POST" action="">
                <?= $csrf ?>
                <div class="form-group">
                    <label class="form-label"><?= $t['full_name'] ?> *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required
                        pattern="[\p{L}\s\.\-]+" title="Letters and spaces only — no numbers allowed">
                </div>
                
                <div class="form-group">
                    <label class="form-label"><?= $t['email'] ?> *</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label"><?= $t['phone'] ?> *</label>
                    <input type="tel" name="phone" class="form-control" placeholder="09xxxxxxxx" required
                        pattern="(\+251|0)(9|7)\d{8}" title="Enter a valid Ethiopian phone number (e.g. 0912345678)">
                </div>

                <div class="form-group">
                    <label class="form-label"><?= $t['password'] ?> *</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" minlength="6" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="height: 60px; font-size: 1.1rem; border-radius: 14px; margin-top: 20px;"><?= $t['create_account'] ?></button>
            </form>

            <div class="auth-footer" style="margin-top: 40px; text-align: center; color: var(--gray-500); font-weight: 500;">
                <?= $t['already_have_account'] ?> <a href="<?= $appUrl ?>/login" class="font-bold" style="color: var(--primary);"><?= $t['sign_in'] ?></a>
            </div>
        </div>
    </div>
</div>
</body></html>
