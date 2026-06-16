<?php
class WalletController extends Controller
{

    public function index(): void
    {
        $this->requireAuth();
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        $txns = $this->db->fetchAll("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 20", [Session::userId()]);
        $this->view('wallet.index', ['title' => 'Wallet', 'sidebarActive' => 'wallet', 'wallet' => $wallet, 'txns' => $txns]);
    }

    public function depositPage(): void
    {
        $this->requireAuth();
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        $this->view('wallet.deposit', ['title' => 'Deposit', 'sidebarActive' => 'wallet', 'wallet' => $wallet]);
    }

    public function initiateDeposit(): void
    {
        $this->requireAuth();
        $this->validateCsrf();
        $amount = (float) $this->input('amount', 0);

        if ($amount < 10) {
            Session::flash('danger', 'Minimum deposit is 10 ETB.');
            $this->redirect('/wallet/deposit');
        }

        $txRef = 'DEP-' . strtoupper(uniqid());
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);

        // Create pending transaction
        $this->db->insert('wallet_transactions', [
            'wallet_id' => $wallet['id'],
            'user_id' => Session::userId(),
            'type' => 'deposit',
            'amount' => $amount,
            'balance_before' => $wallet['balance'],
            'balance_after' => $wallet['balance'],
            'reference' => $txRef,
            'description' => 'Chapa deposit',
            'status' => 'pending',
        ]);

        // Store in chapa_payments
        $this->db->insert('chapa_payments', [
            'user_id' => Session::userId(),
            'tx_ref' => $txRef,
            'amount' => $amount,
            'currency' => 'ETB',
            'payment_type' => 'deposit',
            'status' => 'pending',
        ]);

        // Initialize Chapa payment
        $chapaConfig = $this->config['chapa'];
        // Prepare names safely for Chapa
        $nameParts = explode(' ', trim($user['full_name'] ?? 'User'));
        $firstName = $nameParts[0] ?: 'Customer';
        $lastName = (count($nameParts) > 1) ? end($nameParts) : 'GAMS';

        $payload = [
            'amount' => (string) $amount,
            'currency' => 'ETB',
            // Dynamic email from user profile (Now works because you updated DB to @gmail.com)
            'email' => filter_var($user['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $user['email'] : ($this->config['smtp']['from_email'] ?? 'belachewcha@gmail.com'),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'tx_ref' => $txRef,
            'callback_url' => $chapaConfig['callback_url'],
            'return_url' => $chapaConfig['return_url'] . '?tx_ref=' . $txRef,
            'customization' => [
                'title' => 'GAMS Deposit',
                'description' => 'Add funds to GAMS wallet',
            ],
        ];

        $ch = curl_init($chapaConfig['api_url'] . '/transaction/initialize');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $chapaConfig['secret_key'],
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode === 200 && isset($result['data']['checkout_url'])) {
            header('Location: ' . $result['data']['checkout_url']);
            exit;
        }

        // Diagnostic Error Message
        $msg = $result['message'] ?? 'Unknown error';
        if ($curlError) {
            $msg = "Connection Error: " . $curlError;
        } elseif ($httpCode !== 200) {
            $fullResponse = is_array($result) ? json_encode($result) : $response;
            $msg = "HTTP $httpCode - " . $msg . " (Details: " . $fullResponse . ")";
        }

        Session::flash('danger', 'Chapa Error: ' . $msg);
        $this->redirect('/wallet/deposit');
    }

    public function paymentSuccess(): void
    {
        $txRef = $this->input('tx_ref', '');
        if (!$txRef) {
            $this->redirect('/wallet');
        }

        // Verify with Chapa
        $chapaConfig = $this->config['chapa'];
        $ch = curl_init($chapaConfig['api_url'] . '/transaction/verify/' . $txRef);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false, // Fix for local dev SSL issues
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $chapaConfig['secret_key']],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $result = json_decode($response, true);

        if (isset($result['data']['status']) && $result['data']['status'] === 'success') {
            // We allow fetching even if it was marked failed by a previous webhook trigger
            $payment = $this->db->fetch("SELECT * FROM chapa_payments WHERE tx_ref = ? AND status != 'success'", [$txRef]);
            if ($payment) {
                $amount = $payment['amount'];
                $userId = $payment['user_id'];

                try {
                    $this->db->beginTransaction();
                    $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$amount, $userId]);
                    $newBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$userId]);

                    $this->db->update('wallet_transactions', ['balance_after' => $newBal, 'status' => 'completed'], 'reference = ?', [$txRef]);
                    $this->db->update('chapa_payments', [
                        'status' => 'success',
                        'chapa_reference' => $result['data']['reference'] ?? null,
                        'payment_method' => $result['data']['payment_method'] ?? null,
                        'completed_at' => date('Y-m-d H:i:s'),
                    ], 'tx_ref = ?', [$txRef]);
                    
                    $this->db->commit();

                    $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
                    try {
                        $mailer = new Mailer();
                        $mailer->sendDepositConfirmed($user['email'], $user['full_name'], $amount);
                    } catch (\Throwable $mailErr) {}
                    
                    $this->audit('deposit_completed', 'wallet', null, "Amount: $amount, Ref: $txRef");

                    Session::flash('success', 'Deposit of ' . number_format($amount, 2) . ' ETB successful!');
                } catch (\Throwable $e) {
                    $this->db->rollback();
                    Session::flash('danger', 'Payment was confirmed but wallet update failed.');
                }
            } else {
                // Already processed (duplicate callback)
                Session::flash('info', 'This payment has already been processed.');
            }
        } else {
            Session::flash('warning', 'Payment verification pending. If funds were deducted, they will be credited shortly.');
        }
        $this->redirect('/wallet');
    }

    public function withdrawPage(): void
    {
        $this->requireAuth();
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        $feeRate = (float) $this->getSetting('cashout_fee_rate', 3);
        $minWithdraw = (float) $this->getSetting('min_withdrawal_amount', 300);

        // Fetch supported banks from Chapa
        $banks = [];
        $chapaConfig = $this->config['chapa'];
        $ch = curl_init($chapaConfig['api_url'] . '/banks');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $chapaConfig['secret_key']],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        $bankResult = json_decode($response, true);
        if (isset($bankResult['data'])) $banks = $bankResult['data'];

        $this->view('wallet.withdraw', [
            'title' => 'Withdraw',
            'sidebarActive' => 'wallet',
            'wallet' => $wallet,
            'feeRate' => $feeRate,
            'minWithdraw' => $minWithdraw,
            'banks' => $banks
        ]);
    }

    public function requestWithdrawal(): void
    {
        // DEBUG: Uncomment the line below if you still get a POST error
        // die("Reached Withdrawal Method. Amount: " . $_POST['amount']);

        $this->requireAuth();
        $this->validateCsrf();
        $amount = (float) $this->input('amount', 0);
        $bankCode = $this->input('bank_code', '');
        $accNum = $this->input('account_number', '');
        $accName = $this->input('account_name', '');

        $feeRate = (float) $this->getSetting('cashout_fee_rate', 3);
        $minWithdraw = (float) $this->getSetting('min_withdrawal_amount', 300);
        $fee = $amount * ($feeRate / 100);
        $totalDeduct = $amount + $fee;

        if ($amount < $minWithdraw) {
            Session::flash('danger', "Minimum withdrawal is $minWithdraw ETB.");
            $this->redirect('/wallet/withdraw');
        }

        if (!$bankCode || !$accNum || !$accName) {
            Session::flash('danger', "Please provide complete bank details.");
            $this->redirect('/wallet/withdraw');
        }

        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        if ($wallet['balance'] < $totalDeduct) {
            Session::flash('danger', 'Insufficient balance (amount + fee).');
            $this->redirect('/wallet/withdraw');
        }

        $txRef = 'WDR-' . strtoupper(uniqid());

        // --- Initiate Chapa Transfer ---
        $chapaConfig = $this->config['chapa'];
        $transferPayload = [
            'account_name' => $accName,
            'account_number' => $accNum,
            'amount' => $amount,
            'currency' => 'ETB',
            'reference' => $txRef,
            'bank_code' => $bankCode,
        ];

        $ch = curl_init($chapaConfig['api_url'] . '/transfers');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($transferPayload),
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $chapaConfig['secret_key'],
                'Content-Type: application/json',
            ],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $result = json_decode($response, true);

        if ($httpCode === 200 && ($result['status'] === 'success' || $result['status'] === 'pending')) {
            try {
                $this->db->beginTransaction();
                $this->db->query("UPDATE wallets SET balance = balance - ?, total_withdrawn = total_withdrawn + ? WHERE user_id = ?", [$totalDeduct, $amount, Session::userId()]);
                $newBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [Session::userId()]);

                $this->db->insert('wallet_transactions', [
                    'wallet_id' => $wallet['id'],
                    'user_id' => Session::userId(),
                    'type' => 'withdrawal',
                    'amount' => $amount,
                    'fee' => $fee,
                    'balance_before' => $wallet['balance'],
                    'balance_after' => $newBal,
                    'reference' => $txRef,
                    'description' => "Automated Withdrawal to $accName ($accNum)",
                    'status' => 'completed',
                ]);

                // Credit fee to office wallet
                $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
                if ($officeHead && $fee > 0) {
                    $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$fee, $officeHead['id']]);
                    $officeBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                    
                    // Create a transaction record for the office head so they see the fee income
                    $officeWalletId = $this->db->fetchColumn("SELECT id FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                    if ($officeWalletId) {
                        $this->db->insert('wallet_transactions', [
                            'wallet_id' => $officeWalletId,
                            'user_id' => $officeHead['id'],
                            'type' => 'deposit',
                            'amount' => $fee,
                            'fee' => 0,
                            'balance_before' => $officeBal - $fee,
                            'balance_after' => $officeBal,
                            'reference' => 'FEE-' . $txRef,
                            'description' => "Withdrawal Fee from User #" . Session::userId(),
                            'status' => 'completed',
                        ]);
                    }
                }

                $this->db->commit();

                $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
                $mailer = new Mailer();
                $mailer->sendWithdrawalProcessed($user['email'], $user['full_name'], $amount, $fee);
                $this->audit('withdrawal_automated', 'wallet', $wallet['id'], "Amount: $amount, Ref: $txRef, Bank: $bankCode");

                Session::flash('success', "Transfer of " . number_format($amount, 2) . " ETB initiated successfully!");
            } catch (Exception $e) {
                $this->db->rollback();
                Session::flash('danger', 'Local wallet update failed, but transfer might have initiated. Please contact support.');
            }
        } else {
            $errMsg = $result['message'] ?? 'Transfer failed at Chapa.';
            Session::flash('danger', 'Withdrawal Error: ' . $errMsg);
            $this->redirect('/wallet/withdraw');
        }
        $this->redirect('/wallet');
    }

    public function transactions(): void
    {
        $this->requireAuth();
        $txns = $this->db->fetchAll("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC", [Session::userId()]);
        $this->view('wallet.transactions', ['title' => 'Transactions', 'sidebarActive' => 'wallet', 'txns' => $txns]);
    }

    public function chapaWebhook(): void
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data || !isset($data['tx_ref'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid payload']);
            exit;
        }

        $txRef = $data['tx_ref'];
        $status = $data['status'] ?? '';

        $payment = $this->db->fetch("SELECT * FROM chapa_payments WHERE tx_ref = ? AND status != 'success'", [$txRef]);
        if (!$payment) {
            http_response_code(404);
            echo json_encode(['error' => 'Payment not found or already completed']);
            exit;
        }

        if ($status === 'success') {
            $amount = $payment['amount'];
            $userId = $payment['user_id'];

            $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$amount, $userId]);
            $newBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$userId]);
            $this->db->update('wallet_transactions', ['balance_after' => $newBal, 'status' => 'completed'], 'reference = ?', [$txRef]);
            $this->db->update('chapa_payments', [
                'status' => 'success',
                'chapa_reference' => $data['reference'] ?? null,
                'completed_at' => date('Y-m-d H:i:s'),
            ], 'tx_ref = ?', [$txRef]);

            $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
            $mailer = new Mailer();
            $mailer->sendDepositConfirmed($user['email'], $user['full_name'], $amount);
        } else {
            $this->db->update('chapa_payments', ['status' => 'failed'], 'tx_ref = ?', [$txRef]);
            $this->db->update('wallet_transactions', ['status' => 'failed'], 'reference = ?', [$txRef]);
        }

        http_response_code(200);
        echo json_encode(['status' => 'ok']);
        exit;
    }
}
