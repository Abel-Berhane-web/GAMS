<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Withdraw Funds'; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <div class="flex items-center gap-2 mb-6">
                <a href="<?= $appUrl ?>/staff/office-wallet" class="btn btn-secondary btn-sm">&larr; Back</a>
                <h2 class="card-title" style="margin:0;">Office Withdrawal</h2>
            </div>

            <div class="grid-2" style="gap:32px; align-items:start;">
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Transfer Details</h2></div>
                    <form method="POST" action="<?= $appUrl ?>/staff/withdraw" class="card-body">
                        <?= $csrf ?>
                        <div class="form-group">
                            <label class="form-label">Available Profit (Office Balance)</label>
                            <div style="font-size: 2rem; font-weight: 900; color: var(--primary-dark);"><?= number_format($wallet['balance'], 2) ?> ETB</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Amount to Withdraw (ETB)</label>
                            <input type="number" name="amount" class="form-control" step="0.01" min="100" max="<?= $wallet['balance'] ?>" required>
                            <small class="text-muted">Minimum withdrawal: 100 ETB</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Select Destination Bank</label>
                            <select name="bank_code" class="form-control" required>
                                <option value="">-- Select Bank --</option>
                                <?php foreach($banks as $bank): ?>
                                <option value="<?= $bank['id'] ?>"><?= htmlspecialchars($bank['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control" placeholder="Enter bank account number" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Account Name (Must match Bank)</label>
                            <input type="text" name="account_name" class="form-control" placeholder="Enter account holder name" required>
                        </div>

                        <div style="background: var(--mint); padding: 16px; border-radius: var(--radius); margin-bottom: 24px; border: 1px solid var(--accent);">
                            <p class="text-sm" style="color: var(--primary-dark); font-weight: 600;">
                                Note: Funds will be transferred directly to the specified account using the Chapa Transfer API.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg" onclick="return confirm('Confirm withdrawal to ' + document.getElementsByName('account_name')[0].value + '?')">
                            Confirm Withdrawal
                        </button>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header"><h2 class="card-title">Withdrawal Policy</h2></div>
                    <div class="card-body">
                        <ul style="padding-left: 20px; color: var(--gray-600);">
                            <li class="mb-2">Only <strong>Office Head</strong> role can initiate profit withdrawals.</li>
                            <li class="mb-2">Ensure the account name matches exactly with your bank records to avoid delays.</li>
                            <li class="mb-2">Transfers are usually instant but may take up to 24 hours depending on the bank.</li>
                            <li class="mb-2">Profit consists of accumulated platform commissions and withdrawal fees.</li>
                        </ul>
                        <div style="margin-top: 30px; text-align: center;">
                            <img src="https://chapa.co/favicon.png" style="width: 48px; opacity: 0.5;" alt="Chapa Secured">
                            <div class="text-xs text-muted mt-2">Secured by Chapa Transfer API</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
