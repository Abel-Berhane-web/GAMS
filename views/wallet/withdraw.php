<?php
$role = $currentUser['role'] ?? 'buyer';
$sidebarMap = ['farmer'=>'farmer','buyer'=>'buyer','staff'=>'staff','office_head'=>'staff','admin'=>'admin'];
$sidebarFolder = $sidebarMap[$role] ?? 'buyer';
?>
<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['withdraw_money']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="card" style="max-width:480px;">
                <div class="card-body">
                    <div style="background:var(--green-50);padding:16px;border-radius:var(--radius);margin-bottom:24px;">
                        <div class="text-sm text-muted"><?=$t['balance']?></div>
                        <div class="font-bold" style="font-size:1.5rem;color:var(--green-600);"><?=number_format($wallet['balance']??0,2)?> ETB</div>
                    </div>
                    <div class="alert alert-info"><?=$t['withdrawal_fee']?>: <strong><?=$feeRate?>%</strong> | <?=$t['min_withdrawal']?>: <strong><?=number_format($minWithdraw,0)?> ETB</strong></div>
                    <form method="POST" action="<?=$appUrl?>/wallet/withdraw" id="withdrawForm"><?=$csrf?>
                        <!-- Amount Section -->
                        <div class="form-group">
                            <label class="form-label" style="font-weight:600;"><?=$t['amount']?> (ETB)</label>
                            <input type="number" name="amount" id="wdAmount" class="form-control" min="<?=$minWithdraw?>" step="0.01" placeholder="0.00" required style="font-size:1.4rem; height:60px; font-weight:700; color:var(--green-700);" oninput="calcFee()">
                        </div>

                        <!-- Payment Method Section -->
                        <div class="form-group">
                            <label class="form-label" style="font-weight:600;">Withdrawal Method</label>
                            <select name="bank_code" class="form-control" required style="height:50px;">
                                <option value="">-- Choose Mobile Banking / Bank --</option>
                                <optgroup label="Mobile Banking">
                                    <?php foreach($banks as $bank): if(stripos($bank['name'], 'birr') !== false || stripos($bank['name'], 'pesa') !== false): ?>
                                        <option value="<?=$bank['id']?>" selected>📱 <?=$bank['name']?></option>
                                    <?php endif; endforeach; ?>
                                </optgroup>
                                <optgroup label="Commercial Banks">
                                    <?php foreach($banks as $bank): if(stripos($bank['name'], 'birr') === false && stripos($bank['name'], 'pesa') === false): ?>
                                        <option value="<?=$bank['id']?>">🏦 <?=$bank['name']?></option>
                                    <?php endif; endforeach; ?>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Mobile / Account Section -->
                        <div class="form-group">
                            <label class="form-label" style="font-weight:600;">Mobile Number or Account Number</label>
                            <input type="text" name="account_number" class="form-control" placeholder="e.g. 0911... or 1000..." required style="height:50px;">
                            <small class="text-muted">For TeleBirr/M-Pesa, enter your mobile number.</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label" style="font-weight:600;">Account Holder Name</label>
                            <input type="text" name="account_name" class="form-control" placeholder="The name on the account" required style="height:50px;">
                        </div>

                        <!-- Fee Info -->
                        <div id="feeInfo" style="background:var(--gray-50);padding:16px;border-radius:var(--radius);margin-bottom:24px;display:none;border:1px solid var(--gray-200);">
                            <div class="flex justify-between text-sm py-1"><span>Withdrawal Amount</span><span id="dispAmt" class="font-bold">0.00</span></div>
                            <div class="flex justify-between text-sm py-1"><span>Service Fee (<?=$feeRate?>%)</span><span id="dispFee" class="text-red-600">- 0.00</span></div>
                            <div class="flex justify-between font-bold py-2 mt-2" style="border-top:1px dashed var(--gray-300); color:var(--green-700); font-size:1.1rem;"><span>Total to Deduct</span><span id="dispTotal">0.00</span></div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block" style="height:60px; font-weight:700; font-size:1.2rem; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.2);">
                            Initiate Withdrawal
                        </button>
                    </form>
                </div>
            </div>
            <a href="<?=$appUrl?>/wallet" class="btn btn-secondary mt-3">&larr; <?=$t['back']?></a>
        </div>
    </div>
</div>

<script>
function calcFee(){
    const amountInput = document.getElementById('wdAmount');
    const feeInfo = document.getElementById('feeInfo');
    const a = parseFloat(amountInput.value) || 0;
    const feeRate = <?=$feeRate?>;
    const fee = a * (feeRate / 100);
    
    if (a > 0) {
        feeInfo.style.display = 'block';
        document.getElementById('dispAmt').textContent = a.toLocaleString() + ' ETB';
        document.getElementById('dispFee').textContent = fee.toLocaleString() + ' ETB';
        document.getElementById('dispTotal').textContent = (a + fee).toLocaleString() + ' ETB';
    } else {
        feeInfo.style.display = 'none';
    }
}
</script>
</body></html>
