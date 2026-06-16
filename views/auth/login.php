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
                    url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 80px;
        color: white;
        position: relative;
    }
    .auth-visual-side::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top left, var(--mint) 0%, transparent 70%);
        opacity: 0.2;
    }
    .auth-form-side {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        background: white;
    }
    .auth-form-container {
        width: 100%;
        max-width: 420px;
    }
    .visual-content {
        position: relative;
        z-index: 2;
    }
    .visual-logo {
        font-size: 3rem;
        font-weight: 900;
        letter-spacing: -2px;
        margin-bottom: 20px;
    }
    .visual-logo span { color: var(--accent); }
    .visual-title {
        font-size: 2.5rem;
        line-height: 1.1;
        font-weight: 800;
        margin-bottom: 20px;
    }
    .visual-text {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.6;
        max-width: 500px;
    }
    
    @media (max-width: 1024px) {
        .auth-visual-side { display: none; }
        .auth-form-side { background: linear-gradient(135deg, var(--mint) 0%, #ffffff 100%); }
    }
</style>

<div class="auth-split-container">
    <!-- Left Side: Visual -->
    <div class="auth-visual-side">
        <div class="visual-content">
            <div class="visual-logo">G<span>AMS</span></div>
            <h1 class="visual-title">Empowering Gondar's Agriculture.</h1>
            <p class="visual-text">
                Connect directly with local farmers, access real-time market prices, and grow your business with the most trusted agricultural marketplace in the region.
            </p>
        </div>
        
        <div style="margin-top: auto; display: flex; gap: 40px; position: relative; z-index: 2;">
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">10k+</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Active Farmers</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">50+</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Commodities</div>
            </div>
        </div>
    </div>

    <!-- Right Side: Form -->
    <div class="auth-form-side">
        <div class="auth-form-container fade-in">
            <div class="mb-8">
                <h2 style="font-size: 2rem; font-weight: 800; color: var(--gray-900); margin-bottom: 8px;"><?=$t['sign_in']?></h2>
                <p style="color: var(--gray-500); font-weight: 500;">Welcome back! Please enter your details.</p>
            </div>

            <form method="POST" action="">
                <?= $csrf ?>
                <div class="form-group">
                    <label class="form-label"><?= $t['email'] ?></label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label"><?= $t['password'] ?></label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <div class="flex justify-between items-center mb-6">
                    <label class="flex items-center gap-2 text-sm font-medium" style="cursor:pointer;">
                        <input type="checkbox" name="remember" style="accent-color: var(--primary); width:16px; height:16px;"> Remember for 30 days
                    </label>
                    <a href="<?= $appUrl ?>/forgot-password" class="text-sm font-bold" style="color: var(--primary);"><?=$t['forgot_password']?></a>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="height: 56px; font-size: 1.1rem; border-radius: 12px;"><?=$t['sign_in']?></button>
            </form>

            <div class="auth-footer" style="margin-top: 32px; text-align: center; color: var(--gray-500); font-weight: 500;">
                <?=$t['dont_have_account']?> <a href="<?= $appUrl ?>/register" class="font-bold" style="color: var(--primary);"><?=$t['create_account']?></a>
            </div>
        </div>
    </div>
</div>
</body></html>
