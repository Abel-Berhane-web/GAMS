<?php
class AdminController extends Controller
{

    public function dashboard(): void
    {
        $this->requireRole('admin');
        $stats = [
            'total_users' => $this->db->count('users'),
            'admins' => $this->db->count('users', "role = 'admin'"),
            'office' => $this->db->count('users', "role = 'office_head'"),
            'farmers' => $this->db->count('users', "role = 'farmer'"),
            'buyers' => $this->db->count('users', "role = 'buyer'"),
            'active' => $this->db->count('users', "status = 'active'"),
            'suspended' => $this->db->count('users', "status = 'suspended'"),
        ];
        $recentLogs = $this->db->fetchAll(
            "SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 10"
        );
        $chartData = $this->db->fetchAll(
            "SELECT DATE(created_at) as date, COUNT(*) as count FROM users WHERE created_at >= DATE(NOW()) - INTERVAL 7 DAY GROUP BY DATE(created_at) ORDER BY date ASC"
        );
        $recentProducts = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name FROM products p JOIN users u ON p.farmer_id = u.id ORDER BY p.created_at DESC LIMIT 5"
        );
        $this->view('admin.dashboard', ['title' => 'Admin Dashboard', 'sidebarActive' => 'dashboard', 'stats' => $stats, 'recentLogs' => $recentLogs, 'chartData' => $chartData, 'recentProducts' => $recentProducts]);
    }

    public function users(): void
    {
        $this->requireRole('admin');
        $users = $this->db->fetchAll("SELECT * FROM users ORDER BY created_at DESC");
        $this->view('admin.users', ['title' => 'Manage Users', 'sidebarActive' => 'users', 'users' => $users]);
    }

    public function createUserPage(): void
    {
        $this->requireRole('admin');
        $this->view('admin.create-user', ['title' => 'Create User', 'sidebarActive' => 'users']);
    }

    public function createUser(): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();

        $name     = $this->sanitize($this->input('full_name', ''));
        $email    = $this->sanitize($this->input('email', ''));
        $phone    = $this->sanitize($this->input('phone', ''));
        $password = $this->input('password', '');
        $role     = $this->input('role', '');

        $allowed = ['admin', 'office_head', 'farmer', 'buyer'];
        if (!in_array($role, $allowed)) {
            Session::flash('danger', 'Invalid role selected.');
            $this->redirect('/admin/users/create');
        }

        if (empty($name) || empty($email) || empty($password) || strlen($password) < 6) {
            Session::flash('danger', 'All fields are required. Password must be at least 6 characters.');
            $this->redirect('/admin/users/create');
        }

        if ($this->db->fetch("SELECT id FROM users WHERE email = ?", [$email])) {
            Session::flash('danger', 'Email already registered.');
            $this->redirect('/admin/users/create');
        }

        try {
            $this->db->beginTransaction();

            $userId = $this->db->insert('users', [
                'full_name' => $name,
                'email'     => $email,
                'phone'     => $phone,
                'password'  => password_hash($password, PASSWORD_BCRYPT),
                'role'      => $role,
                'status'    => 'active', // Admin-created accounts are instantly active
            ]);
            $this->db->insert('wallets', ['user_id' => $userId, 'balance' => 0]);

            // If the role is farmer, insert farmer_details
            if ($role === 'farmer') {
                $kebele     = $this->sanitize($this->input('kebele', ''));
                $woreda     = $this->sanitize($this->input('woreda', ''));
                $farmLoc    = $this->sanitize($this->input('farm_location', ''));
                $prodTypes  = $this->sanitize($this->input('product_types', ''));

                // Upload national ID if provided
                $idImage = null;
                if (!empty($_FILES['national_id']['name'])) {
                    $idImage = $this->uploadFile(
                        $_FILES['national_id'],
                        $this->config['uploads']['ids_dir'],
                        $this->config['uploads']['allowed_docs']
                    );
                }

                $this->db->insert('farmer_details', [
                    'user_id'          => $userId,
                    'national_id_image' => $idImage,
                    'farm_location'    => $farmLoc,
                    'kebele'           => $kebele,
                    'woreda'           => $woreda,
                    'product_types'    => $prodTypes,
                ]);
            }

            $this->db->commit();
            $this->audit('user_created', 'user', $userId, "Role: $role, Created by Admin");
            Session::flash('success', "User account created successfully and activated.");
        } catch (\Throwable $e) {
            $this->db->rollback();
            Session::flash('danger', 'Failed to create account: ' . $e->getMessage());
            $this->redirect('/admin/users/create');
        }

        $this->redirect('/admin/users');
    }

    public function editUserPage(string $id): void
    {
        $this->requireRole('admin');
        $userId = (int) $id;
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        
        if (!$user) {
            Session::flash('danger', 'User not found.');
            $this->redirect('/admin/users');
        }

        $this->view('admin.edit-user', ['title' => 'Edit User', 'sidebarActive' => 'users', 'user' => $user]);
    }

    public function updateUser(string $id): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $userId = (int) $id;
        
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) {
            Session::flash('danger', 'User not found.');
            $this->redirect('/admin/users');
        }

        $name = $this->sanitize($this->input('full_name', ''));
        $email = $this->sanitize($this->input('email', ''));
        $role = $this->input('role', '');
        $phone = $this->sanitize($this->input('phone', ''));
        $password = $this->input('password', ''); // Optional

        if (empty($name) || empty($email)) {
            Session::flash('danger', 'Name and email are required.');
            $this->redirect('/admin/users');
        }

        // Check if email belongs to another user
        $existing = $this->db->fetch("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $userId]);
        if ($existing) {
            Session::flash('danger', 'Email is already used by another account.');
            $this->redirect('/admin/users');
        }

        $updateData = [
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone,
            'role' => $role
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
            $updateData['temp_password_flag'] = 0; // Manually set, so not a temp flag necessarily, or admin can inform them.
        }

        try {
            $this->db->update('users', $updateData, 'id = ?', [$userId]);
            $this->audit('user_updated', 'user', $userId, "Updated by Admin");
            Session::flash('success', "User account updated successfully.");
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to update account: ' . $e->getMessage());
        }

        $this->redirect('/admin/users');
    }

    public function deleteUser(string $id): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $userId = (int) $id;

        if ($userId === Session::userId()) {
            Session::flash('danger', 'You cannot delete your own account.');
            $this->redirect('/admin/users');
        }

        try {
            $this->db->beginTransaction();
            // Try to delete their wallet first to avoid basic foreign key constraint
            $this->db->query("DELETE FROM wallets WHERE user_id = ?", [$userId]);
            $this->db->query("DELETE FROM users WHERE id = ?", [$userId]);
            $this->db->commit();
            $this->audit('user_deleted', 'user', $userId, "Deleted by Admin");
            Session::flash('success', "User account permanently deleted.");
        } catch (\Throwable $e) {
            $this->db->rollback();
            Session::flash('danger', 'Cannot delete user because they have existing history (orders, transactions, etc). Please deactivate them instead.');
        }

        $this->redirect('/admin/users');
    }

    public function toggleUser(string $id): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $userId = (int) $id;
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user || $userId === Session::userId()) {
            $this->redirect('/admin/users');
        }

        $newStatus = ($user['status'] === 'active') ? 'suspended' : 'active';
        $this->db->update('users', ['status' => $newStatus], 'id = ?', [$userId]);
        $this->audit('user_status_changed', 'user', $userId, "Changed to: $newStatus");
        Session::flash('success', "User {$newStatus}.");
        $this->redirect('/admin/users');
    }

    public function changeRole(string $id): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $userId = (int) $id;
        $newRole = $this->input('role', '');
        $allowed = ['admin', 'office_head', 'farmer', 'buyer'];
        if (!in_array($newRole, $allowed)) {
            $this->redirect('/admin/users');
        }

        $this->db->update('users', ['role' => $newRole], 'id = ?', [$userId]);
        $this->audit('user_role_changed', 'user', $userId, "New role: $newRole");
        Session::flash('success', 'Role updated.');
        $this->redirect('/admin/users');
    }

    public function resetPassword(string $id): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $userId = (int) $id;
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) {
            $this->redirect('/admin/users');
        }

        $tempPwd = bin2hex(random_bytes(4));
        $this->db->update('users', [
            'password' => password_hash($tempPwd, PASSWORD_BCRYPT),
            'must_change_password' => 1,
            'temp_password_flag' => 1,
        ], 'id = ?', [$userId]);

        $mailer = new Mailer();
        $mailer->sendTempPassword($user['email'], $user['full_name'], $tempPwd);
        $this->audit('password_reset_admin', 'user', $userId);
        Session::flash('success', "Password reset. Temp: $tempPwd");
        $this->redirect('/admin/users');
    }

    public function auditLog(): void
    {
        $this->requireRole('admin');
        $logs = $this->db->fetchAll(
            "SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 200"
        );
        $this->view('admin.audit-log', ['title' => 'Audit Log', 'sidebarActive' => 'audit', 'logs' => $logs]);
    }

    public function settings(): void
    {
        $this->requireRole('admin');
        $settings = $this->db->fetchAll("SELECT * FROM settings ORDER BY setting_key");
        $this->view('admin.settings', ['title' => 'System Settings', 'sidebarActive' => 'settings', 'settings' => $settings]);
    }

    public function updateSettings(): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $keys = ['buyer_commission_rate', 'farmer_commission_rate', 'cashout_fee_rate', 'min_withdrawal_amount'];
        foreach ($keys as $k) {
            $v = $this->input($k);
            if ($v !== null)
                $this->setSetting($k, $v);
        }
        $this->audit('admin_settings_updated', 'settings');
        Session::flash('success', 'Settings saved.');
        $this->redirect('/admin/settings');
    }

    public function profile(): void
    {
        $this->requireRole('admin');
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
        $this->view('admin.profile', ['title' => 'Profile', 'sidebarActive' => 'profile', 'user' => $user]);
    }

    public function updateProfile(): void
    {
        $this->requireRole('admin');
        $this->validateCsrf();
        $this->db->update('users', [
            'full_name' => $this->sanitize($this->input('full_name', '')),
            'phone' => $this->sanitize($this->input('phone', '')),
            'language' => $this->input('language', 'en'),
        ], 'id = ?', [Session::userId()]);
        Session::set('user_name', $this->sanitize($this->input('full_name', '')));
        Session::set('user_lang', $this->input('language', 'en'));
        Session::flash('success', 'Profile updated.');
        $this->redirect('/admin/profile');
    }

    public function manageTransactions(): void
    {
        $this->requireRole('admin', 'office_head', 'staff');
        $status = $this->input('status', 'pending');
        $type = $this->input('type', '');

        $sql = "SELECT wt.*, u.full_name, u.email 
                FROM wallet_transactions wt 
                JOIN users u ON wt.user_id = u.id 
                WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND wt.status = ?";
            $params[] = $status;
        }
        if ($type) {
            $sql .= " AND wt.type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY wt.created_at DESC LIMIT 100";
        $txns = $this->db->fetchAll($sql, $params);

        $this->view('staff.transactions_manage', [
            'title' => 'Manage Transactions',
            'sidebarActive' => 'transactions',
            'txns' => $txns,
            'currentStatus' => $status,
            'currentType' => $type
        ]);
    }

    public function verifyTransaction(string $id): void
    {
        $this->requireRole('admin', 'office_head', 'staff');
        $this->validateCsrf();
        $txn = $this->db->fetch("SELECT * FROM wallet_transactions WHERE id = ?", [(int) $id]);
        if (!$txn || $txn['type'] !== 'deposit') {
            Session::flash('danger', 'Invalid transaction.');
            $this->redirect('/staff/manage-transactions');
        }

        // Ping Chapa for status
        $chapaConfig = $this->config['chapa'];
        $verifyUrl = $chapaConfig['api_url'] . '/transaction/verify/' . $txn['reference'];
        $ch = curl_init($verifyUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $chapaConfig['secret_key']],
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        // Log the raw response for debugging
        error_log("GAMS Chapa Verify [txn_id={$txn['id']}, ref={$txn['reference']}]: HTTP $httpCode | Response: $response");

        // Network/curl error
        if ($curlError) {
            Session::flash('danger', "Could not reach Chapa: $curlError");
            $this->redirect('/staff/manage-transactions?status=pending');
            return;
        }

        $result = json_decode($response, true);

        if (!$result || !is_array($result)) {
            Session::flash('danger', "Invalid response from Chapa (HTTP $httpCode). Check error logs.");
            $this->redirect('/staff/manage-transactions?status=pending');
            return;
        }

        // Chapa verify API returns:
        // Success lookup: {"status":"success","data":{"status":"success|failed|pending",...}}
        // Not found:      {"status":"failed","message":"...not found...","data":null}  (HTTP 200 or 404)
        
        $apiStatus = $result['status'] ?? null;          // "success" = Chapa found the transaction
        $paymentStatus = $result['data']['status'] ?? null; // actual payment outcome

        // Case 1: Chapa found the transaction
        if ($apiStatus === 'success' && $paymentStatus) {
            
            if ($paymentStatus === 'success') {
                // ✅ Payment confirmed successful
                if ($txn['status'] === 'pending' || $txn['status'] === 'failed') {
                    try {
                        $this->db->beginTransaction();
                        $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$txn['amount'], $txn['user_id']]);
                        $newBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$txn['user_id']]);
                        $this->db->update('wallet_transactions', ['balance_after' => $newBal, 'status' => 'completed'], 'id = ?', [$txn['id']]);
                        $this->db->update('chapa_payments', [
                            'status' => 'success',
                            'chapa_reference' => $result['data']['reference'] ?? null,
                            'payment_method' => $result['data']['payment_method'] ?? null,
                            'completed_at' => date('Y-m-d H:i:s')
                        ], 'tx_ref = ?', [$txn['reference']]);
                        $this->db->commit();
                        $this->audit('txn_auto_verified', 'transaction', $txn['id'], "Chapa verified SUCCESS by " . Session::get('user_name'));
                        Session::flash('success', "✅ Chapa confirmed SUCCESS. Wallet credited with " . number_format($txn['amount'], 2) . " ETB.");
                    } catch (\Throwable $e) {
                        $this->db->rollback();
                        Session::flash('danger', 'Chapa confirmed success, but wallet update failed: ' . $e->getMessage());
                    }
                } else {
                    Session::flash('info', "Chapa confirms SUCCESS, but this transaction is already '{$txn['status']}'.");
                }

            } elseif (in_array($paymentStatus, ['failed', 'cancelled', 'expired', 'timeout'])) {
                // ❌ Payment failed/cancelled/expired
                if ($txn['status'] === 'pending') {
                    try {
                        $this->db->beginTransaction();
                        $this->db->update('wallet_transactions', ['status' => 'failed', 'description' => "Chapa: $paymentStatus"], 'id = ?', [$txn['id']]);
                        $this->db->update('chapa_payments', ['status' => 'failed', 'completed_at' => date('Y-m-d H:i:s')], 'tx_ref = ?', [$txn['reference']]);
                        $this->db->commit();
                        $this->audit('txn_failed_verified', 'transaction', $txn['id'], "Chapa status: $paymentStatus, verified by " . Session::get('user_name'));
                        Session::flash('danger', "❌ Chapa confirmed payment " . strtoupper($paymentStatus) . ". Transaction marked as Failed.");
                    } catch (\Throwable $e) {
                        $this->db->rollback();
                        Session::flash('danger', 'Failed to update transaction: ' . $e->getMessage());
                    }
                } else {
                    Session::flash('warning', "Chapa says '$paymentStatus', but transaction is already '{$txn['status']}'.");
                }

            } elseif ($paymentStatus === 'pending') {
                // ⏳ Still processing on Chapa's side
                Session::flash('warning', "⏳ Payment is still processing on Chapa. Please try verifying again later.");

            } else {
                // Unknown status
                Session::flash('warning', "Chapa returned unknown payment status: '$paymentStatus'.");
            }

        } else {
            // Case 2: Chapa could NOT find the transaction (api status != success)
            // This happens when: tx_ref doesn't exist on Chapa, or user never completed the Chapa checkout page
            $chapaMsg = $result['message'] ?? 'Unknown error';
            
            if ($txn['status'] === 'pending') {
                // Transaction not found on Chapa = user never paid = mark as failed
                try {
                    $this->db->beginTransaction();
                    $this->db->update('wallet_transactions', ['status' => 'failed', 'description' => 'Chapa: Transaction not found (user never completed payment)'], 'id = ?', [$txn['id']]);
                    $this->db->update('chapa_payments', ['status' => 'failed', 'completed_at' => date('Y-m-d H:i:s')], 'tx_ref = ?', [$txn['reference']]);
                    $this->db->commit();
                    $this->audit('txn_not_found_verified', 'transaction', $txn['id'], "Chapa: $chapaMsg, verified by " . Session::get('user_name'));
                    Session::flash('danger', "❌ Chapa says: \"$chapaMsg\". This payment was never completed. Marked as Failed.");
                } catch (\Throwable $e) {
                    $this->db->rollback();
                    Session::flash('danger', 'Failed to update: ' . $e->getMessage());
                }
            } else {
                Session::flash('warning', "Chapa says: \"$chapaMsg\". Transaction is already '{$txn['status']}'.");
            }
        }

        $this->redirect('/staff/manage-transactions');
    }

    public function approveTransaction(string $id): void
    {
        $this->requireRole('admin', 'office_head', 'staff');
        $this->validateCsrf();
        $txnId = (int) $id;
        $txn = $this->db->fetch("SELECT * FROM wallet_transactions WHERE id = ?", [$txnId]);

        if (!$txn || $txn['status'] !== 'pending') {
            Session::flash('danger', 'Transaction already processed or invalid.');
            $this->redirect('/staff/manage-transactions');
        }

        try {
            $this->db->beginTransaction();

            // If it's a deposit, we need to add money to the wallet
            if ($txn['type'] === 'deposit') {
                $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$txn['amount'], $txn['user_id']]);
                $newBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$txn['user_id']]);
                $this->db->update('wallet_transactions', ['balance_after' => $newBal, 'status' => 'completed'], 'id = ?', [$txnId]);
                $this->db->update('chapa_payments', ['status' => 'success', 'completed_at' => date('Y-m-d H:i:s')], 'tx_ref = ?', [$txn['reference']]);
            } else {
                // For withdrawals, money is already deducted, just mark completed
                $this->db->update('wallet_transactions', ['status' => 'completed'], 'id = ?', [$txnId]);
            }

            $this->db->commit();
            $this->audit('txn_manually_approved', 'transaction', $txnId, "Approved by: " . Session::get('user_name'));
            Session::flash('success', 'Transaction approved and balance updated.');
        } catch (Throwable $e) {
            $this->db->rollback();
            Session::flash('danger', 'Approval failed: ' . $e->getMessage());
        }

        $this->redirect('/staff/manage-transactions?status=completed');
    }

    public function rejectTransaction(string $id): void
    {
        $this->requireRole('admin', 'office_head', 'staff');
        $this->validateCsrf();
        $txnId = (int) $id;
        $txn = $this->db->fetch("SELECT * FROM wallet_transactions WHERE id = ?", [$txnId]);

        if (!$txn || $txn['status'] !== 'pending') {
            Session::flash('danger', 'Transaction already processed or invalid.');
            $this->redirect('/staff/manage-transactions');
        }

        try {
            $this->db->beginTransaction();
            
            $this->db->update('wallet_transactions', ['status' => 'failed'], 'id = ?', [$txnId]);
            if ($txn['type'] === 'deposit') {
                $this->db->update('chapa_payments', ['status' => 'failed'], 'tx_ref = ?', [$txn['reference']]);
            }
            
            $this->db->commit();
            $this->audit('txn_manually_rejected', 'transaction', $txnId, "Rejected by: " . Session::get('user_name'));
            Session::flash('success', 'Transaction successfully marked as failed.');
        } catch (Throwable $e) {
            $this->db->rollback();
            Session::flash('danger', 'Failed to update transaction: ' . $e->getMessage());
        }
        
        $this->redirect('/staff/manage-transactions?status=failed');
    }

    // --- Issues & Refund Management (Office Head) ---
    public function manageIssues(): void
    {
        $this->requireRole('admin', 'office_head');
        $tab = $this->input('tab', 'reports');
        $status = $this->input('status', ($tab === 'refunds' ? 'pending' : 'open'));
        
        $refunds = [];
        $reports = [];
        
        if ($tab === 'refunds') {
            $refunds = $this->db->fetchAll(
                "SELECT r.*, o.order_number, o.total_amount as order_total, u.full_name as buyer_name, u.email as buyer_email
                 FROM refund_requests r 
                 JOIN orders o ON r.order_id = o.id 
                 JOIN users u ON r.buyer_id = u.id 
                 WHERE r.status = ? ORDER BY r.created_at DESC", [$status]
            );
        } else {
            $reports = $this->db->fetchAll(
                "SELECT r.*, u.full_name, u.email FROM user_reports r JOIN users u ON r.user_id = u.id WHERE r.status = ? ORDER BY r.created_at DESC", [$status]
            );
        }
        
        $this->view('staff.issues', ['title'=>'Issues & Refunds','sidebarActive'=>'issues','tab'=>$tab,'currentStatus'=>$status,'refunds'=>$refunds,'reports'=>$reports]);
    }

    public function approveRefund(string $id): void
    {
        $this->requireRole('admin', 'office_head');
        $this->validateCsrf();
        $refundId = (int)$id;
        // Fetch order_status, subtotal, shipping_fee, and delivery_method as well
        $refund = $this->db->fetch("SELECT r.*, o.order_number, o.buyer_id, o.farmer_id, o.status as order_status, o.subtotal, o.total_amount, o.farmer_net, o.buyer_commission, o.farmer_commission, o.shipping_fee, o.delivery_method FROM refund_requests r JOIN orders o ON r.order_id = o.id WHERE r.id = ? AND r.status = 'pending'", [$refundId]);
        
        if (!$refund) {
            Session::flash('danger', 'Refund request not found or already processed.');
            $this->redirect('/staff/issues?tab=refunds');
        }

        try {
            $this->db->beginTransaction();

            $shippingFee = (float)$refund['shipping_fee'];
            $refundAmount = $refund['subtotal'] + $shippingFee;

            // Refund buyer wallet (subtotal + shipping_fee, buyer commission is non-refundable)
            $buyerWallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$refund['buyer_id']]);
            $this->db->query("UPDATE wallets SET balance = balance + ? WHERE user_id = ?", [$refundAmount, $refund['buyer_id']]);
            $newBuyerBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$refund['buyer_id']]);
            $this->db->insert('wallet_transactions', [
                'wallet_id' => $buyerWallet['id'], 'user_id' => $refund['buyer_id'], 'type' => 'refund',
                'amount' => $refundAmount, 'balance_before' => $buyerWallet['balance'], 'balance_after' => $newBuyerBal,
                'reference' => 'REF-' . $refund['order_number'], 'description' => "Refund for Order #{$refund['order_number']} (incl. Shipping, Commission Non-Refundable)",
                'related_order_id' => $refund['order_id'],
            ]);

            // Deduct from farmer wallet
            $farmerWallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$refund['farmer_id']]);
            if ($farmerWallet) {
                // If order was pending, farmer never paid commission, so deduct subtotal.
                // If order was confirmed, farmer already paid commission, so deduct farmer_net (subtotal - commission).
                $farmerDeduction = ($refund['order_status'] === 'pending') ? $refund['subtotal'] : $refund['farmer_net'];
                
                // If delivery method was farmer delivery, the farmer was also credited the shipping fee, so we must deduct it back.
                if ($refund['delivery_method'] === 'farmer_delivery') {
                    $farmerDeduction += $shippingFee;
                }
                
                $this->db->query("UPDATE wallets SET balance = balance - ? WHERE user_id = ?", [$farmerDeduction, $refund['farmer_id']]);
                $newFarmerBal = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$refund['farmer_id']]);
                $this->db->insert('wallet_transactions', [
                    'wallet_id' => $farmerWallet['id'], 'user_id' => $refund['farmer_id'], 'type' => 'refund',
                    'amount' => $farmerDeduction, 'balance_before' => $farmerWallet['balance'], 'balance_after' => $newFarmerBal,
                    'reference' => 'REF-' . $refund['order_number'], 'description' => "Refund deduction for Order #{$refund['order_number']}",
                    'related_order_id' => $refund['order_id'],
                ]);
            }

            // Deduct from office wallet
            // Deduct farmer commission if order confirmed, and deduct shipping fee if delivery method was platform delivery.
            $officeDeduction = ($refund['order_status'] === 'pending') ? 0 : $refund['farmer_commission'];
            if ($refund['delivery_method'] === 'platform_delivery') {
                $officeDeduction += $shippingFee;
            }

            if ($officeDeduction > 0) {
                $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
                if (!$officeHead) $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'admin' AND status = 'active' LIMIT 1");
                if ($officeHead) {
                    $this->db->query("UPDATE wallets SET balance = balance - ? WHERE user_id = ?", [$officeDeduction, $officeHead['id']]);
                }
            }

            // Update order and refund status
            $this->db->update('orders', ['status' => 'cancelled', 'cancelled_at' => date('Y-m-d H:i:s')], 'id = ?', [$refund['order_id']]);
            $this->db->update('refund_requests', ['status' => 'approved', 'processed_by' => Session::userId(), 'processed_at' => date('Y-m-d H:i:s')], 'id = ?', [$refundId]);

            $this->db->commit();
            $this->notify($refund['buyer_id'], 'Refund Approved', "Your refund of {$refundAmount} ETB for Order #{$refund['order_number']} has been approved.", 'success', '/buyer/orders');
            
            try {
                $buyerInfo = $this->db->fetch("SELECT email, full_name FROM users WHERE id = ?", [$refund['buyer_id']]);
                $mailer = new Mailer();
                $mailer->sendRefundUpdate($buyerInfo['email'], $buyerInfo['full_name'], $refund['order_number'], 'approved');
            } catch (\Throwable $e) {}

            $this->audit('refund_approved', 'refund', $refundId, "Order: {$refund['order_number']}, Refunded to Buyer: {$refundAmount} ETB");
            Session::flash('success', 'Refund approved. Buyer refunded (subtotal + shipping), farmer and office wallets debited appropriately.');
        } catch (\Throwable $e) {
            $this->db->rollback();
            Session::flash('danger', 'Refund failed: ' . $e->getMessage());
        }
        $this->redirect('/staff/issues?tab=refunds');
    }

    public function rejectRefund(string $id): void
    {
        $this->requireRole('admin', 'office_head');
        $this->validateCsrf();
        $refundId = (int)$id;
        $notes = $this->sanitize($this->input('admin_notes', ''));
        
        $refund = $this->db->fetch("SELECT r.*, o.order_number FROM refund_requests r JOIN orders o ON r.order_id = o.id WHERE r.id = ? AND r.status = 'pending'", [$refundId]);
        if (!$refund) {
            Session::flash('danger', 'Refund request not found.');
            $this->redirect('/staff/issues?tab=refunds');
        }

        $this->db->update('refund_requests', [
            'status' => 'rejected', 'admin_notes' => $notes, 
            'processed_by' => Session::userId(), 'processed_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$refundId]);
        
        $this->notify($refund['buyer_id'], 'Refund Rejected', "Your refund for Order #{$refund['order_number']} was rejected. " . ($notes ?: ''), 'danger', '/buyer/orders');
        
        try {
            $buyerInfo = $this->db->fetch("SELECT email, full_name FROM users WHERE id = ?", [$refund['buyer_id']]);
            $mailer = new Mailer();
            $mailer->sendRefundUpdate($buyerInfo['email'], $buyerInfo['full_name'], $refund['order_number'], 'rejected', $notes);
        } catch (\Throwable $e) {}

        $this->audit('refund_rejected', 'refund', $refundId, $notes);
        Session::flash('success', 'Refund request rejected.');
        $this->redirect('/staff/issues?tab=refunds');
    }

    // User Reports actions
    public function resolveReport(string $id): void
    {
        $this->requireRole('admin', 'office_head');
        $this->validateCsrf();
        $reportId = (int)$id;
        $notes = $this->sanitize($this->input('admin_notes', ''));
        $newStatus = $this->input('new_status', 'resolved');

        $report = $this->db->fetch("SELECT * FROM user_reports WHERE id = ?", [$reportId]);
        if (!$report) {
            Session::flash('danger', 'Report not found.');
            $this->redirect('/staff/issues?tab=reports');
        }

        $this->db->update('user_reports', [
            'status' => $newStatus, 'admin_notes' => $notes,
            'resolved_by' => Session::userId(), 'resolved_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$reportId]);

        $this->notify($report['user_id'], 'Report Updated', "Your report \"{$report['subject']}\" has been marked as $newStatus.", 'info');
        $this->audit('report_resolved', 'report', $reportId, "Status: $newStatus, Notes: $notes");
        Session::flash('success', 'Report updated.');
        $this->redirect('/staff/issues?tab=reports');
    }

    public function downloadBackup(): void
    {
        $this->requireRole('admin');
        
        $pdo = $this->db->pdo();
        
        $tables = [];
        $stmt = $pdo->query('SHOW TABLES');
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $sqlScript = "-- GAMS Database Backup\n";
        $sqlScript .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $sqlScript .= "-- Table structure for `$table`\n";
            $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";
            
            $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
            $row = $stmt->fetch(PDO::FETCH_NUM);
            $sqlScript .= $row[1] . ";\n\n";

            $stmt = $pdo->query("SELECT * FROM `$table`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($rows) > 0) {
                $sqlScript .= "-- Data for `$table`\n";
                foreach ($rows as $r) {
                    $keys = array_keys($r);
                    $values = array_map(function($val) use ($pdo) {
                        if ($val === null) return 'NULL';
                        return $pdo->quote($val);
                    }, array_values($r));

                    $sqlScript .= "INSERT INTO `$table` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $values) . ");\n";
                }
                $sqlScript .= "\n";
            }
        }
        
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'gams_backup_' . date('Y_m_d_H_i_s') . '.sql';

        $this->audit('database_backup_downloaded', 'system', null, 'Admin downloaded full database SQL backup.');

        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sqlScript));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        echo $sqlScript;
        exit;
    }
}
