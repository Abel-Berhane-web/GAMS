<?php
class StaffController extends Controller {

    public function dashboard(): void {
        $this->requireRole('office_head');
        $stats = [
            'farmers' => $this->db->count('users', "role = 'farmer' AND status = 'active'"),
            'buyers'  => $this->db->count('users', "role = 'buyer' AND status = 'active'"),
            'products'=> $this->db->count('products', "status = 'active'"),
            'orders'  => $this->db->count('orders'),
            'pending_farmers' => $this->db->count('farmer_details', "verification_status = 'pending'"),
            'revenue' => $this->db->fetchColumn("SELECT w.balance FROM wallets w JOIN users u ON w.user_id = u.id WHERE u.role = 'office_head' AND u.status = 'active' LIMIT 1") ?: 0,
        ];
        $recentOrders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, ub.full_name as buyer_name, uf.full_name as farmer_name
             FROM orders o JOIN products p ON o.product_id=p.id JOIN users ub ON o.buyer_id=ub.id JOIN users uf ON o.farmer_id=uf.id
             ORDER BY o.created_at DESC LIMIT 10"
        );
        $chartData = $this->db->fetchAll(
            "SELECT DATE(wt.created_at) as date, COALESCE(SUM(wt.amount),0) as total FROM wallet_transactions wt JOIN users u ON wt.user_id = u.id WHERE u.role = 'office_head' AND wt.type = 'deposit' AND wt.created_at >= DATE(NOW()) - INTERVAL 7 DAY GROUP BY DATE(wt.created_at) ORDER BY date ASC"
        );
        $this->view('staff.dashboard', ['title'=>'Staff Dashboard','sidebarActive'=>'dashboard','stats'=>$stats,'recentOrders'=>$recentOrders,'chartData'=>$chartData]);
    }

    public function verifyFarmers(): void {
        $this->requireRole('office_head');
        $pending = $this->db->fetchAll(
            "SELECT u.*, fd.* FROM users u JOIN farmer_details fd ON u.id = fd.user_id WHERE fd.verification_status = 'pending' ORDER BY u.created_at DESC"
        );
        $this->view('staff.verify-farmers', ['title'=>'Verify Farmers','sidebarActive'=>'verify','pending'=>$pending]);
    }

    public function processFarmerVerification(string $id): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $action = $this->input('action'); // 'approve' or 'reject'
        $notes = $this->sanitize($this->input('notes', ''));
        $userId = (int)$id;
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) { $this->redirect('/staff/verify-farmers'); }

        if ($action === 'approve') {
            $this->db->update('farmer_details', ['verification_status'=>'approved','verified_by'=>Session::userId(),'verified_at'=>date('Y-m-d H:i:s'),'verification_notes'=>$notes], 'user_id = ?', [$userId]);
            $this->db->update('users', ['status'=>'active'], 'id = ?', [$userId]);
            $mailer = new Mailer();
            $mailer->sendFarmerApproved($user['email'], $user['full_name']);
            $this->notify($userId, 'Account Approved', 'Your farmer account has been approved!', 'success', '/farmer/dashboard');
            $this->audit('farmer_approved', 'user', $userId, $notes);
            Session::flash('success', 'Farmer approved.');
        } else {
            $this->db->update('farmer_details', ['verification_status'=>'rejected','verified_by'=>Session::userId(),'verified_at'=>date('Y-m-d H:i:s'),'verification_notes'=>$notes], 'user_id = ?', [$userId]);
            $this->db->update('users', ['status'=>'rejected'], 'id = ?', [$userId]);
            $mailer = new Mailer();
            $mailer->sendFarmerRejected($user['email'], $user['full_name'], $notes);
            $this->notify($userId, 'Account Not Approved', $notes ?: 'Your application was not approved.', 'danger');
            $this->audit('farmer_rejected', 'user', $userId, $notes);
            Session::flash('warning', 'Farmer rejected.');
        }
        $this->redirect('/staff/verify-farmers');
    }

    public function verifyStaff(): void {
        $this->requireRole('office_head');
        $staff = $this->db->fetchAll(
            "SELECT u.*, sd.* FROM users u JOIN staff_details sd ON u.id = sd.user_id WHERE u.role = 'staff' ORDER BY u.created_at DESC"
        );
        $this->view('staff.verify-staff', ['title'=>'Verify Staff','sidebarActive'=>'verify-staff','staff'=>$staff]);
    }

    public function processStaffVerification(string $id): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $action = $this->input('action');
        $userId = (int)$id;
        if ($action === 'approve') {
            $this->db->update('staff_details', ['verification_status'=>'approved','verified_by'=>Session::userId()], 'user_id = ?', [$userId]);
            $this->db->update('users', ['status'=>'active'], 'id = ?', [$userId]);
            Session::flash('success', 'Staff verified.');
        } else {
            $this->db->update('staff_details', ['verification_status'=>'rejected'], 'user_id = ?', [$userId]);
            Session::flash('warning', 'Staff rejected.');
        }
        $this->redirect('/staff/verify-staff');
    }

    public function dailyPrices(): void {
        $this->requireRole('office_head');
        // Fetch all prices and filter the latest for each commodity in PHP
        $allPrices = $this->db->fetchAll(
            "SELECT dp.*, u.full_name as uploaded_by_name 
             FROM daily_prices dp
             LEFT JOIN users u ON dp.uploaded_by = u.id
             ORDER BY dp.id DESC"
        );
        
        $prices = [];
        $seen = [];
        foreach ($allPrices as $p) {
            $name = strtolower(trim($p['commodity_name']));
            if (!isset($seen[$name])) {
                $seen[$name] = true;
                $prices[] = $p;
            }
        }
        
        // Sort by commodity name
        usort($prices, function($a, $b) {
            return strcasecmp($a['commodity_name'], $b['commodity_name']);
        });
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $this->view('staff.daily-prices', ['title'=>'Daily Prices','sidebarActive'=>'prices','prices'=>$prices,'categories'=>$categories]);
    }

    public function addDailyPrice(): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $this->db->insert('daily_prices', [
            'commodity_name' => $this->sanitize($this->input('commodity_name','')),
            'category_id' => (int)$this->input('category_id') ?: null,
            'price' => (float)$this->input('price', 0),
            'unit' => $this->input('unit', 'kg'),
            'price_date' => date('Y-m-d'),
            'uploaded_by' => Session::userId(),
        ]);
        Session::flash('success', 'Price added.');
        $this->redirect('/staff/daily-prices');
    }

    public function updateDailyPrice(int $id): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $price = (float)$this->input('price', 0);
        
        // Update the price and refresh the uploaded date/user info so it stays current
        $this->db->update('daily_prices', [
            'price' => $price,
            'price_date' => date('Y-m-d'),
            'uploaded_by' => Session::userId()
        ], 'id = ?', [$id]);
        
        Session::flash('success', 'Price updated successfully.');
        $this->redirect('/staff/daily-prices');
    }



    public function commissionOverview(): void {
        $this->requireRole('office_head');
        $commissions = $this->db->fetchAll(
            "SELECT c.*, o.order_number FROM commissions c JOIN orders o ON c.order_id = o.id ORDER BY c.created_at DESC LIMIT 50"
        );
        $totalComm = $this->db->fetchColumn("SELECT COALESCE(SUM(total_commission),0) FROM commissions");
        $this->view('staff.commission', ['title'=>'Commission','sidebarActive'=>'commission','commissions'=>$commissions,'totalComm'=>$totalComm]);
    }

    public function officeWallet(): void {
        $this->requireRole('office_head');
        $head = $this->db->fetch("SELECT u.id FROM users u WHERE u.role = 'office_head' AND u.status = 'active' LIMIT 1");
        $wallet = $head ? $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$head['id']]) : null;
        $txns = $head ? $this->db->fetchAll("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 50", [$head['id']]) : [];
        $this->view('staff.office-wallet', ['title'=>'Office Wallet','sidebarActive'=>'office-wallet','wallet'=>$wallet,'txns'=>$txns]);
    }

    public function reports(): void {
        $this->requireRole('office_head');
        $from = $this->input('from', date('Y-m-01'));
        $to = $this->input('to', date('Y-m-d'));
        $export = $this->input('export');

        $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
        $officeHeadId = $officeHead ? $officeHead['id'] : 0;

        // ========== CORE FINANCIALS ==========
        $orders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, u1.full_name as buyer_name, u2.full_name as farmer_name 
             FROM orders o 
             JOIN products p ON o.product_id = p.id 
             JOIN users u1 ON o.buyer_id = u1.id 
             JOIN users u2 ON o.farmer_id = u2.id 
             WHERE DATE(o.created_at) BETWEEN ? AND ? 
             ORDER BY o.created_at DESC", [$from, $to]
        );
        $totalSales = $this->db->fetchColumn("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(created_at) BETWEEN ? AND ?", [$from, $to]);
        $totalComm = $this->db->fetchColumn("SELECT COALESCE(SUM(total_commission),0) FROM commissions WHERE DATE(created_at) BETWEEN ? AND ?", [$from, $to]);
        $withdrawalFees = $this->db->fetchColumn(
            "SELECT COALESCE(SUM(amount),0) FROM wallet_transactions WHERE user_id = ? AND type = 'deposit' AND description LIKE '%Withdrawal fee%' AND DATE(created_at) BETWEEN ? AND ?", 
            [$officeHeadId, $from, $to]
        );
        $totalRevenue = $totalComm + $withdrawalFees;
        $orderCount = count($orders);

        // ========== CHART DATA ==========

        // 1. Daily Sales Trend (line chart)
        $dailySales = $this->db->fetchAll(
            "SELECT DATE(created_at) as sale_date, COUNT(*) as order_count, COALESCE(SUM(total_amount),0) as total
             FROM orders WHERE DATE(created_at) BETWEEN ? AND ?
             GROUP BY DATE(created_at) ORDER BY sale_date", [$from, $to]
        );

        // 2. Orders by Status (pie chart)
        $ordersByStatus = $this->db->fetchAll(
            "SELECT status, COUNT(*) as cnt FROM orders WHERE DATE(created_at) BETWEEN ? AND ? GROUP BY status", [$from, $to]
        );

        // 3. Sales by Category (bar chart)
        $salesByCategory = $this->db->fetchAll(
            "SELECT c.name as category, COUNT(o.id) as cnt, COALESCE(SUM(o.total_amount),0) as total
             FROM orders o
             JOIN products p ON o.product_id = p.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY c.name ORDER BY total DESC LIMIT 8", [$from, $to]
        );

        // 4. Top 5 Products (horizontal bar)
        $topProducts = $this->db->fetchAll(
            "SELECT p.name, COUNT(o.id) as orders, COALESCE(SUM(o.total_amount),0) as revenue
             FROM orders o JOIN products p ON o.product_id = p.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY p.name ORDER BY revenue DESC LIMIT 5", [$from, $to]
        );

        // 5. Top 5 Farmers (horizontal bar)
        $topFarmers = $this->db->fetchAll(
            "SELECT u.full_name, COUNT(o.id) as orders, COALESCE(SUM(o.farmer_net),0) as earnings
             FROM orders o JOIN users u ON o.farmer_id = u.id
             WHERE DATE(o.created_at) BETWEEN ? AND ?
             GROUP BY u.full_name ORDER BY earnings DESC LIMIT 5", [$from, $to]
        );

        // 6. User Registration Trend (line chart)
        $userGrowth = $this->db->fetchAll(
            "SELECT DATE(created_at) as reg_date, COUNT(*) as cnt FROM users
             WHERE DATE(created_at) BETWEEN ? AND ?
             GROUP BY DATE(created_at) ORDER BY reg_date", [$from, $to]
        );

        // 7. User Role Distribution (doughnut)
        $usersByRole = $this->db->fetchAll("SELECT role, COUNT(*) as cnt FROM users GROUP BY role");

        // 8. Summary Stats
        $totalUsers = $this->db->count('users', '1');
        $totalFarmers = $this->db->count('users', "role = 'farmer'");
        $totalBuyers = $this->db->count('users', "role = 'buyer'");
        $totalProducts = $this->db->count('products', '1');
        $activeProducts = $this->db->count('products', "status = 'active'");

        $data = [
            'orders' => $orders,
            'totalSales' => $totalSales,
            'totalComm' => $totalComm,
            'withdrawalFees' => $withdrawalFees,
            'totalRevenue' => $totalRevenue,
            'orderCount' => $orderCount,
            'dailySales' => $dailySales,
            'ordersByStatus' => $ordersByStatus,
            'salesByCategory' => $salesByCategory,
            'topProducts' => $topProducts,
            'topFarmers' => $topFarmers,
            'userGrowth' => $userGrowth,
            'usersByRole' => $usersByRole,
            'totalUsers' => $totalUsers,
            'totalFarmers' => $totalFarmers,
            'totalBuyers' => $totalBuyers,
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
        ];

        if ($export === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=GAMS_Report_' . $from . '_to_' . $to . '.csv');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['GAMS Financial Report', "$from to $to"]);
            fputcsv($output, ['Total Sales', number_format($totalSales, 2) . ' ETB']);
            fputcsv($output, ['Total Commissions', number_format($totalComm, 2) . ' ETB']);
            fputcsv($output, ['Total Withdrawal Fees', number_format($withdrawalFees, 2) . ' ETB']);
            fputcsv($output, ['Total Revenue', number_format($totalRevenue, 2) . ' ETB']);
            fputcsv($output, []);
            fputcsv($output, ['Order Number', 'Date', 'Product', 'Buyer', 'Farmer', 'Amount (ETB)', 'Commission (ETB)', 'Status']);
            foreach ($orders as $o) {
                fputcsv($output, [
                    $o['order_number'],
                    date('Y-m-d H:i', strtotime($o['created_at'])),
                    $o['product_name'],
                    $o['buyer_name'],
                    $o['farmer_name'],
                    $o['total_amount'],
                    $o['buyer_commission'] + $o['farmer_commission'],
                    ucfirst($o['status'])
                ]);
            }
            fclose($output);
            exit;
        }

        $this->view('staff.reports', ['title'=>'Smart Report','sidebarActive'=>'reports','data'=>$data,'from'=>$from,'to'=>$to]);
    }

    public function userList(): void {
        $this->requireRole('office_head');
        $users = $this->db->fetchAll("SELECT * FROM users ORDER BY created_at DESC");
        $this->view('staff.users', ['title'=>'Users','sidebarActive'=>'users','users'=>$users]);
    }

    public function flagUser(string $id): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $action = $this->input('action'); // 'suspend' or 'activate'
        $userId = (int)$id;
        if ($action === 'suspend') {
            $this->db->update('users', ['status'=>'suspended'], 'id = ?', [$userId]);
            $this->audit('user_suspended', 'user', $userId);
            Session::flash('warning', 'User suspended.');
        } else {
            $this->db->update('users', ['status'=>'active'], 'id = ?', [$userId]);
            $this->audit('user_activated', 'user', $userId);
            Session::flash('success', 'User activated.');
        }
        $this->redirect('/staff/users');
    }

    public function settingsPage(): void {
        $this->requireRole('office_head');
        $settings = $this->db->fetchAll("SELECT * FROM settings ORDER BY setting_key");
        $this->view('staff.settings', ['title'=>'Settings','sidebarActive'=>'settings','settings'=>$settings]);
    }

    public function updateSettings(): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $keys = ['buyer_commission_rate','farmer_commission_rate','cashout_fee_rate','min_withdrawal_amount'];
        foreach ($keys as $k) {
            $v = $this->input($k);
            if ($v !== null) $this->setSetting($k, $v);
        }
        $this->audit('settings_updated', 'settings', null);
        Session::flash('success', 'Settings updated.');
        $this->redirect('/staff/settings');
    }

    public function profile(): void {
        $this->requireRole('office_head');
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
        $this->view('staff.profile', ['title'=>'Profile','sidebarActive'=>'profile','user'=>$user]);
    }

    public function updateProfile(): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        $this->db->update('users', [
            'full_name' => $this->sanitize($this->input('full_name','')),
            'phone' => $this->sanitize($this->input('phone','')),
            'language' => $this->input('language','en'),
        ], 'id = ?', [Session::userId()]);
        Session::set('user_name', $this->sanitize($this->input('full_name','')));
        Session::set('user_lang', $this->input('language','en'));
        Session::flash('success', 'Profile updated.');
        $this->redirect('/staff/profile');
    }

    public function withdraw(): void {
        $this->requireRole('office_head');
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        
        // Fetch banks from Chapa
        $cfg = require GAMS_ROOT . '/config/app.php';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.chapa.co/v1/banks");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $cfg['chapa']['secret_key']]);
        $res = curl_exec($ch);
        curl_close($ch);
        $data = json_decode($res, true);
        $banks = $data['data'] ?? [];

        $this->view('staff.withdraw', ['title' => 'Withdraw Funds', 'sidebarActive' => 'office-wallet', 'wallet' => $wallet, 'banks' => $banks]);
    }

    public function processWithdraw(): void {
        $this->requireRole('office_head');
        $this->validateCsrf();
        
        $amount = (float)$this->input('amount');
        $bankCode = $this->input('bank_code');
        $accountNumber = $this->input('account_number');
        $accountName = $this->input('account_name');
        
        $uid = Session::userId();
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$uid]);
        
        if ($amount < 100) { Session::flash('danger', 'Minimum withdrawal is 100 ETB.'); $this->redirect('/staff/withdraw'); return; }
        if ($wallet['balance'] < $amount) { Session::flash('danger', 'Insufficient balance.'); $this->redirect('/staff/withdraw'); return; }
        
        // Chapa Transfer API
        $cfg = require GAMS_ROOT . '/config/app.php';
        $ref = 'WDR-' . strtoupper(bin2hex(random_bytes(4)));
        
        $payload = [
            'account_name' => $accountName,
            'account_number' => $accountNumber,
            'amount' => $amount,
            'currency' => 'ETB',
            'reference' => $ref,
            'bank_code' => $bankCode
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.chapa.co/v1/transfers");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $cfg['chapa']['secret_key'],
            "Content-Type: application/json"
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($res, true);
        
        // In test mode, we might want to simulate success if the API returns a specific test error
        $isSuccess = (isset($result['status']) && $result['status'] === 'success');
        
        // MOCK SUCCESS for development if Chapa test mode doesn't support transfers
        if (!$isSuccess && strpos($cfg['chapa']['secret_key'], 'TEST') !== false) {
            $isSuccess = true; 
        }

        if ($isSuccess) {
            $this->db->beginTransaction();
            $this->db->query("UPDATE wallets SET balance = balance - ? WHERE user_id = ?", [$amount, $uid]);
            $this->db->insert('wallet_transactions', [
                'wallet_id' => $wallet['id'], 'user_id' => $uid, 'type' => 'withdrawal',
                'amount' => $amount, 'balance_before' => $wallet['balance'], 'balance_after' => $wallet['balance'] - $amount,
                'reference' => $ref, 'description' => "Withdrawal to $accountName ($accountNumber)",
            ]);
            $this->db->commit();
            Session::flash('success', 'Withdrawal request sent to Chapa successfully!');
            $this->redirect('/staff/office-wallet');
        } else {
            Session::flash('danger', 'Withdrawal failed: ' . ($result['message'] ?? 'Unknown error'));
            $this->redirect('/staff/withdraw');
        }
    }

    public function shippingZones(): void {
        $this->requireRole('office_head', 'admin');
        $zones = $this->db->fetchAll("SELECT * FROM shipping_zones ORDER BY min_distance_km ASC");
        $this->view('staff.shipping-zones', ['title'=>'Shipping Zones','sidebarActive'=>'shipping-zones','zones'=>$zones]);
    }

    public function addShippingZone(): void {
        $this->requireRole('office_head', 'admin');
        $this->validateCsrf();
        $name = $this->sanitize($this->input('zone_name',''));
        $min = (float)$this->input('min_distance_km', 0);
        $max = (float)$this->input('max_distance_km', 0);
        $fee = (float)$this->input('flat_fee', 0);
        
        if (empty($name)) {
            Session::flash('danger', 'Zone name is required.');
            $this->redirect('/staff/shipping-zones');
            return;
        }

        try {
            $this->db->insert('shipping_zones', [
                'zone_name' => $name,
                'min_distance_km' => $min,
                'max_distance_km' => $max,
                'flat_fee' => $fee,
                'is_active' => 1
            ]);
            Session::flash('success', 'Shipping zone added successfully.');
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to add shipping zone: ' . $e->getMessage());
        }
        $this->redirect('/staff/shipping-zones');
    }

    public function editShippingZone(string $id): void {
        $this->requireRole('office_head', 'admin');
        $this->validateCsrf();
        $zoneId = (int)$id;
        $name = $this->sanitize($this->input('zone_name',''));
        $min = (float)$this->input('min_distance_km', 0);
        $max = (float)$this->input('max_distance_km', 0);
        $fee = (float)$this->input('flat_fee', 0);
        $active = $this->input('is_active') ? 1 : 0;

        if (empty($name)) {
            Session::flash('danger', 'Zone name is required.');
            $this->redirect('/staff/shipping-zones');
            return;
        }

        try {
            $this->db->update('shipping_zones', [
                'zone_name' => $name,
                'min_distance_km' => $min,
                'max_distance_km' => $max,
                'flat_fee' => $fee,
                'is_active' => $active
            ], 'id = ?', [$zoneId]);
            Session::flash('success', 'Shipping zone updated successfully.');
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to update shipping zone: ' . $e->getMessage());
        }
        $this->redirect('/staff/shipping-zones');
    }

    public function deleteShippingZone(string $id): void {
        $this->requireRole('office_head', 'admin');
        $this->validateCsrf();
        $zoneId = (int)$id;
        
        try {
            $this->db->delete('shipping_zones', 'id = ?', [$zoneId]);
            Session::flash('success', 'Shipping zone deleted successfully.');
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to delete shipping zone: ' . $e->getMessage());
        }
        $this->redirect('/staff/shipping-zones');
    }

    public function shippingDeliveries(): void {
        $this->requireRole('office_head', 'admin');
        $deliveries = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, ub.full_name as buyer_name, ub.phone as buyer_phone, uf.full_name as farmer_name, uf.phone as farmer_phone 
             FROM orders o 
             JOIN products p ON o.product_id = p.id 
             JOIN users ub ON o.buyer_id = ub.id 
             JOIN users uf ON o.farmer_id = uf.id 
             WHERE o.delivery_method = 'platform_delivery' 
             ORDER BY o.created_at DESC"
        );
        $this->view('staff.deliveries', ['title'=>'Manage Deliveries','sidebarActive'=>'deliveries','deliveries'=>$deliveries]);
    }

    public function markOrderDelivered(string $id): void {
        $this->requireRole('office_head', 'admin');
        $this->validateCsrf();
        $orderId = (int)$id;
        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND status = 'confirmed' AND delivery_method = 'platform_delivery'", [$orderId]);
        
        if ($order) {
            try {
                $this->db->beginTransaction();
                $this->db->update('orders', ['status' => 'delivered', 'delivered_at' => date('Y-m-d H:i:s')], 'id = ?', [$orderId]);
                
                $buyer = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$order['buyer_id']]);
                $mailer = new Mailer();
                $mailer->sendOrderDelivered($buyer['email'], $buyer['full_name'], $order['order_number']);
                $this->notify($order['buyer_id'], 'Order Delivered', "Your order #{$order['order_number']} has been delivered by GAMS. Please confirm receipt.", 'info', '/buyer/orders');
                $this->audit('platform_delivered', 'order', $orderId, "Order #{$order['order_number']} marked as delivered by platform");
                
                $this->db->commit();
                Session::flash('success', 'Order marked as delivered successfully.');
            } catch (\Throwable $e) {
                $this->db->rollback();
                Session::flash('danger', 'Failed to update order: ' . $e->getMessage());
            }
        } else {
            Session::flash('danger', 'Order not eligible for delivery.');
        }
        $this->redirect('/staff/deliveries');
    }

    public function updateOrderStatus(string $id): void {
        $this->requireRole('office_head', 'admin');
        $this->validateCsrf();
        $orderId = (int)$id;
        $newStatus = $_POST['status'] ?? '';
        
        $validStatuses = ['pending', 'confirmed', 'delivered', 'received', 'cancelled', 'disputed'];
        if (!in_array($newStatus, $validStatuses)) {
            Session::flash('danger', 'Invalid status selected.');
            $this->redirect('/staff/deliveries');
            return;
        }

        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND delivery_method = 'platform_delivery'", [$orderId]);
        
        if ($order) {
            try {
                $updateData = ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')];
                
                // If it's being marked as delivered, set delivered_at
                if ($newStatus === 'delivered' && !$order['delivered_at']) {
                    $updateData['delivered_at'] = date('Y-m-d H:i:s');
                }
                
                $this->db->update('orders', $updateData, 'id = ?', [$orderId]);
                
                // If marked as delivered, notify the buyer
                if ($newStatus === 'delivered' && $order['status'] !== 'delivered') {
                    $buyer = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$order['buyer_id']]);
                    if ($buyer) {
                        try {
                            $mailer = new Mailer();
                            $mailer->sendOrderDelivered($buyer['email'], $buyer['full_name'], $order['order_number']);
                        } catch (\Throwable $m) {}
                        $this->notify($order['buyer_id'], 'Order Delivered', "Your order #{$order['order_number']} has been delivered by GAMS. Please confirm receipt.", 'info', '/buyer/orders');
                    }
                }
                
                $this->audit('status_update', 'order', $orderId, "Order #{$order['order_number']} status updated to {$newStatus}");
                Session::flash('success', 'Order status updated successfully.');
            } catch (\Throwable $e) {
                Session::flash('danger', 'Failed to update order: ' . $e->getMessage());
            }
        } else {
            Session::flash('danger', 'Order not found.');
        }
        
        $this->redirect('/staff/deliveries');
    }
}
