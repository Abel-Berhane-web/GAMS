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
    .auth-page::before {
        content: '';
        position: absolute;
        width: 1000px;
        height: 1000px;
        background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
        top: -500px;
        right: -500px;
        opacity: 0.5;
    }
    .auth-card {
        background: white;
        padding: 48px;
        border-radius: 32px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
        width: 100%;
        max-width: 480px;
        text-align: center;
        position: relative;
        z-index: 10;
        border: 1px solid rgba(255,255,255,0.8);
        backdrop-filter: blur(10px);
    }
    .auth-logo { margin-bottom: 32px; }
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
        font-weight: 500;
    }
    .otp-inputs {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin: 40px 0;
    }
    .otp-input {
        width: 54px;
        height: 68px;
        text-align: center;
        font-size: 1.75rem;
        font-weight: 800;
        border: 2.5px solid var(--gray-100);
        border-radius: 16px;
        background: var(--gray-50);
        transition: all 0.2s ease;
        color: var(--primary-dark);
    }
    .otp-input:focus {
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 5px var(--accent);
        outline: none;
        transform: translateY(-2px);
    }
    .auth-footer {
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid var(--gray-100);
    }
    #timer {
        font-weight: 800;
        color: var(--primary);
        font-variant-numeric: tabular-nums;
    }
    .btn-lg {
        height: 60px;
        border-radius: 16px;
        font-size: 1.1rem;
    }
</style>
<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="auth-logo">
            <div class="auth-logo-icon">G</div>
            <div class="auth-logo-text"><?= $t['enter_otp'] ?></div>
            <div class="auth-logo-sub"><?= $t['otp_sent'] ?><br><strong><?= htmlspecialchars($email) ?></strong></div>
        </div>
        <form method="POST" action="<?= $appUrl ?>/verify-otp" id="otpForm">
            <?= $csrf ?>
            <input type="hidden" name="otp" id="otpHidden">
            <div class="otp-inputs">
                <?php for($i=0;$i<6;$i++): ?>
                <input type="text" maxlength="1" class="otp-input" data-index="<?= $i ?>" autocomplete="off">
                <?php endfor; ?>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg"><?= $t['verify'] ?></button>
        </form>
        <div class="auth-footer">
            <p class="text-sm text-muted"><?= $t['code_expires_in'] ?> <span id="timer">10:00</span></p>
        </div>
    </div>
</div>
<script>
// OTP input logic
const inputs = document.querySelectorAll('.otp-input');
const hidden = document.getElementById('otpHidden');
inputs.forEach((inp, i) => {
    inp.addEventListener('input', e => {
        if (e.target.value.length === 1 && i < 5) inputs[i+1].focus();
        updateHidden();
    });
    inp.addEventListener('keydown', e => {
        if (e.key === 'Backspace' && !e.target.value && i > 0) inputs[i-1].focus();
    });
    inp.addEventListener('paste', e => {
        e.preventDefault();
        const data = (e.clipboardData.getData('text')).replace(/\D/g, '').slice(0, 6);
        data.split('').forEach((c, j) => { if (inputs[j]) inputs[j].value = c; });
        updateHidden();
        if (data.length === 6) document.getElementById('otpForm').submit();
    });
});
function updateHidden() {
    hidden.value = Array.from(inputs).map(i => i.value).join('');
}
// Timer
let secs = 600;
const timerEl = document.getElementById('timer');
const ti = setInterval(() => {
    secs--;
    if (secs <= 0) { clearInterval(ti); timerEl.textContent = 'Expired'; return; }
    timerEl.textContent = Math.floor(secs/60) + ':' + String(secs%60).padStart(2, '0');
}, 1000);
inputs[0].focus();
</script>
</body></html>
