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
                    url('https://images.unsplash.com/photo-1500937386664-56d1dfef3854?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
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
        overflow-y: auto;
    }
    .auth-form-container {
        width: 100%;
        max-width: 520px;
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
                Farmer Partnership Program
            </div>
            <h1 style="font-size: 3rem; font-weight: 900; line-height: 1.1; margin-bottom: 24px;">Grow your harvest,<br>Reach new markets.</h1>
            <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.6; max-width: 500px;">
                Join the largest network of verified farmers in Gondar. Get fair prices, government verification, and direct access to bulk buyers across Ethiopia.
            </p>
        </div>
        
        <div style="margin-top: auto; display: flex; gap: 40px; position: relative; z-index: 2;">
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">100%</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Verified Trade</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 800;">Zero</div>
                <div style="font-size: 0.8rem; opacity: 0.7; text-transform: uppercase; font-weight: 700;">Middlemen</div>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div class="auth-form-side">
        <div class="auth-form-container fade-in">
            <div class="mb-12">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: var(--gray-900); margin-bottom: 8px;"><?= $t['register_as_farmer'] ?></h2>
                <p style="color: var(--gray-500); font-weight: 500;">Fill in your details to start selling.</p>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <?= $csrf ?>
                <div class="form-group">
                    <label class="form-label"><?= $t['full_name'] ?> *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required
                        pattern="[\p{L}\s\.\-]+" title="Letters and spaces only — no numbers allowed">
                </div>
                
                <div class="grid-2" style="gap: 20px;">
                    <div class="form-group">
                        <label class="form-label"><?= $t['email'] ?> *</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= $t['phone'] ?> *</label>
                        <input type="tel" name="phone" class="form-control" placeholder="09xxxxxxxx" required
                            pattern="(\+251|0)(9|7)\d{8}" title="Enter a valid Ethiopian phone number (e.g. 0912345678)">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label"><?= $t['password'] ?> *</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" minlength="6" required>
                </div>

                <div class="grid-2" style="gap: 20px;">
                    <div class="form-group">
                        <label class="form-label"><?= $t['woreda'] ?> *</label>
                        <input type="text" name="woreda" class="form-control" placeholder="Your Woreda" required
                            pattern="[\p{L}\p{N}\s\.\-]+" title="Letters, numbers and spaces only">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?= $t['kebele'] ?> *</label>
                        <input type="text" name="kebele" class="form-control" placeholder="Your Kebele" required
                            pattern="[\p{L}\p{N}\s\.\-]+" title="Letters, numbers and spaces only">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Main Product Types</label>
                    <input type="text" name="product_types" class="form-control" placeholder="e.g. Teff, Wheat, Barley">
                </div>

                <div class="form-group" style="background: var(--gray-50); padding: 20px; border-radius: 16px; border: 1px dashed var(--gray-300);">
                    <label class="form-label" style="margin-bottom: 4px;"><?= $t['national_id'] ?> *</label>
                    <p style="font-size: 0.8rem; color: var(--gray-500); margin-bottom: 12px;">Scan or clear photo of your ID card.</p>
                    <input type="file" name="national_id" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required style="border: none; padding: 0; background: transparent;">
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
