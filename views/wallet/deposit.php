<?php
$role = $currentUser['role'] ?? 'buyer';
$sidebarMap = ['farmer'=>'farmer','buyer'=>'buyer','staff'=>'staff','office_head'=>'staff','admin'=>'admin'];
$sidebarFolder = $sidebarMap[$role] ?? 'buyer';
?>
<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['deposit_money']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:480px;">
                <div class="card-body">
                    <div style="background:var(--green-50);padding:16px;border-radius:var(--radius);margin-bottom:24px;">
                        <div class="text-sm text-muted"><?=$t['balance']?></div>
                        <div class="font-bold" style="font-size:1.5rem;color:var(--green-600);"><?=number_format($wallet['balance']??0,2)?> ETB</div>
                    </div>
                    <form method="POST" action="<?=$appUrl?>/wallet/deposit"><?=$csrf?>
                        <div class="form-group">
                            <label class="form-label"><?=$t['amount']?> (ETB)</label>
                            <input type="number" name="amount" class="form-control" min="10" step="0.01" placeholder="Enter amount" required autofocus style="font-size:1.2rem;padding:14px;">
                            <div class="form-text">Minimum deposit: 10 ETB. No deposit fees.</div>
                        </div>
                        <div class="grid-3 mb-3" style="gap:8px;">
                            <button type="button" onclick="document.querySelector('[name=amount]').value=100" class="btn btn-secondary btn-sm">100</button>
                            <button type="button" onclick="document.querySelector('[name=amount]').value=500" class="btn btn-secondary btn-sm">500</button>
                            <button type="button" onclick="document.querySelector('[name=amount]').value=1000" class="btn btn-secondary btn-sm">1,000</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-block"><?=$t['deposit']?> via Chapa</button>
                    </form>
                    <p class="text-xs text-muted text-center mt-3">Payments processed securely via Chapa (Telebirr, CBE, M-Pesa, Card)</p>
                </div>
            </div>
            <a href="<?=$appUrl?>/wallet" class="btn btn-secondary mt-3">&larr; <?=$t['back']?></a>
        </div>
    </div>
</div>
</body></html>
