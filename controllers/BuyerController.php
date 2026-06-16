<?php
class BuyerController extends Controller {

    public function dashboard(): void {
        $this->requireRole('buyer');
        $uid = Session::userId();
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$uid]);
        $stats = [
            'orders' => $this->db->count('orders', 'buyer_id = ?', [$uid]),
            'pending' => $this->db->count('orders', "buyer_id = ? AND status IN ('pending','confirmed')", [$uid]),
            'spent' => $this->db->fetchColumn("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE buyer_id = ? AND status != 'cancelled'", [$uid]),
        ];
        $recentOrders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, u.full_name as farmer_name FROM orders o
             JOIN products p ON o.product_id = p.id JOIN users u ON o.farmer_id = u.id
             WHERE o.buyer_id = ? ORDER BY o.created_at DESC LIMIT 5", [$uid]
        );
        $recommended = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name, c.name as category_name 
             FROM products p JOIN users u ON p.farmer_id = u.id 
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'active' ORDER BY RAND() LIMIT 4"
        );
        $dailyPrices = $this->db->fetchAll(
            "SELECT dp.*, c.name as category_name FROM daily_prices dp 
             JOIN categories c ON dp.category_id = c.id 
             ORDER BY dp.price_date DESC, dp.created_at DESC LIMIT 4"
        );
        $this->view('buyer.dashboard', [
            'title' => 'Buyer Dashboard',
            'sidebarActive' => 'dashboard',
            'wallet' => $wallet,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'recommended' => $recommended,
            'dailyPrices' => $dailyPrices
        ]);
    }

    public function browse(): void {
        $this->requireRole('buyer');
        $q = $this->sanitize($this->input('q', ''));
        $catId = (int)$this->input('category', 0);
        $where = "p.status = 'active'"; $params = [];
        if ($q) { $where .= ' AND (p.name LIKE ? OR p.description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
        if ($catId) { $where .= ' AND p.category_id = ?'; $params[] = $catId; }
        $products = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name, c.name as category_name FROM products p
             JOIN users u ON p.farmer_id = u.id LEFT JOIN categories c ON p.category_id = c.id
             WHERE $where ORDER BY p.created_at DESC", $params
        );
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $this->view('buyer.browse', ['title'=>'Browse','sidebarActive'=>'browse','products'=>$products,'categories'=>$categories,'q'=>$q,'catId'=>$catId]);
    }

    public function productDetail(string $id): void {
        $this->requireRole('buyer');
        $product = $this->db->fetch(
            "SELECT p.*, u.full_name as farmer_name, c.name as category_name, fd.farm_location
             FROM products p JOIN users u ON p.farmer_id = u.id LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN farmer_details fd ON u.id = fd.user_id WHERE p.id = ? AND p.status = 'active'", [(int)$id]
        );
        if (!$product) { Session::flash('danger','Product not found.'); $this->redirect('/buyer/browse'); }
        $this->view('buyer.product-detail', ['title'=>$product['name'],'sidebarActive'=>'browse','product'=>$product]);
    }

    public function addToCart(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $pid = (int)$this->input('product_id', 0);
        $qty = (float)$this->input('quantity', 1);
        $buyNow = $this->input('buy_now', false);
        $placeOrder = $this->input('place_order', false);
        
        if ($pid && $qty > 0) {
            // Check stock availability before adding to cart
            $product = $this->db->fetch("SELECT quantity FROM products WHERE id = ? AND status = 'active'", [$pid]);
            if (!$product || $product['quantity'] < $qty) {
                Session::flash('danger', 'Insufficient stock. Only ' . ($product['quantity'] ?? 0) . ' available.');
                $this->redirect('/buyer/browse');
                return;
            }

            if ($placeOrder) {
                Session::clearCart();
                Session::addToCart($pid, $qty);
                $this->redirect('/buyer/checkout');
                return;
            }
            Session::addToCart($pid, $qty); 
            if (!$buyNow) Session::flash('success', 'Added to cart!'); 
        }
        
        if ($buyNow) {
            $this->redirect('/buyer/checkout');
        } else {
            $this->redirect('/buyer/browse');
        }
    }

    public function cart(): void {
        $this->requireRole('buyer');
        $cartItems = Session::getCart();
        $items = [];
        foreach ($cartItems as $pid => $qty) {
            $p = $this->db->fetch("SELECT p.*, u.full_name as farmer_name FROM products p JOIN users u ON p.farmer_id = u.id WHERE p.id = ?", [$pid]);
            if ($p) { $p['cart_qty'] = $qty; $items[] = $p; }
        }
        $this->view('buyer.cart', ['title'=>'Cart','sidebarActive'=>'cart','items'=>$items]);
    }

    public function updateCart(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $pid = (int)$this->input('product_id', 0);
        $qty = (float)$this->input('quantity', 0);
        Session::updateCart($pid, $qty);
        $redirect = $this->sanitize($this->input('redirect', '/buyer/cart'));
        $this->redirect($redirect);
    }

    public function removeFromCart(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        Session::removeFromCart((int)$this->input('product_id', 0));
        Session::flash('success', 'Item removed.');
        $redirect = $this->sanitize($this->input('redirect', '/buyer/cart'));
        $this->redirect($redirect);
    }

    public function checkout(): void {
        $this->requireRole('buyer');
        $cartItems = Session::getCart();
        if (empty($cartItems)) { Session::flash('warning', 'Cart is empty.'); $this->redirect('/buyer/browse'); }
        $items = []; $subtotal = 0;
        foreach ($cartItems as $pid => $qty) {
            $p = $this->db->fetch("SELECT p.*, u.full_name as farmer_name, u.latitude as farmer_lat, u.longitude as farmer_lng, fd.farm_location, fd.woreda as farmer_woreda FROM products p JOIN users u ON p.farmer_id = u.id LEFT JOIN farmer_details fd ON u.id = fd.user_id WHERE p.id = ?", [$pid]);
            if ($p) { $p['cart_qty'] = $qty; $p['line_total'] = $p['price'] * $qty; $subtotal += $p['line_total']; $items[] = $p; }
        }
        $buyerRate = (float)$this->getSetting('buyer_commission_rate', 3);
        $buyerComm = $subtotal * ($buyerRate / 100);

        // Load shipping zones
        $shippingZones = $this->db->fetchAll("SELECT * FROM shipping_zones WHERE is_active = 1 ORDER BY min_distance_km ASC");

        // Get buyer location from profile
        $buyer = $this->db->fetch("SELECT latitude, longitude, woreda FROM users WHERE id = ?", [Session::userId()]);

        // Auto-detect default shipping fee (use first farmer's distance as estimate)
        $defaultShippingFee = 0;
        $detectedZone = 'Self-Pickup';
        if (!empty($items) && $buyer && $buyer['latitude'] && $buyer['longitude']) {
            $farmer = $this->db->fetch("SELECT u.latitude, u.longitude FROM users u WHERE u.id = ?", [$items[0]['farmer_id']]);
            if ($farmer && $farmer['latitude'] && $farmer['longitude']) {
                $distKm = $this->haversineDistance($buyer['latitude'], $buyer['longitude'], $farmer['latitude'], $farmer['longitude']);
                foreach ($shippingZones as $zone) {
                    if ($zone['min_distance_km'] == 0 && $zone['max_distance_km'] == 0) continue; // skip self-pickup
                    if ($distKm >= $zone['min_distance_km'] && $distKm < $zone['max_distance_km']) {
                        $defaultShippingFee = (float)$zone['flat_fee'];
                        $detectedZone = $zone['zone_name'];
                        break;
                    }
                }
            }
        }

        $total = $subtotal + $buyerComm + $defaultShippingFee;
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [Session::userId()]);
        $this->view('buyer.checkout', [
            'title'=>'Checkout','sidebarActive'=>'cart','items'=>$items,
            'subtotal'=>$subtotal,'buyerComm'=>$buyerComm,'total'=>$total,
            'wallet'=>$wallet,'buyerRate'=>$buyerRate,
            'shippingZones'=>$shippingZones,'defaultShippingFee'=>$defaultShippingFee,
            'detectedZone'=>$detectedZone,'buyerHasLocation'=>($buyer && $buyer['latitude']),
        ]);
    }

    /**
     * Calculate distance between two GPS coordinates using the Haversine formula.
     * Returns distance in kilometers.
     */
    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }

    public function placeOrder(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $uid = Session::userId();
        $cartItems = Session::getCart();
        if (empty($cartItems)) { $this->redirect('/buyer/browse'); }

        $buyerRate = (float)$this->getSetting('buyer_commission_rate', 3);
        $farmerRate = (float)$this->getSetting('farmer_commission_rate', 3);
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$uid]);

        // Get shipping info from form
        $deliveryMethod = $this->input('delivery_method', 'self_pickup');
        $shippingFee = 0;
        $shippingZoneName = null;
        $buyerLat = null;
        $buyerLng = null;
        $deliveryAddress = $this->sanitize($this->input('delivery_address', ''));

        if ($deliveryMethod === 'platform_delivery') {
            $shippingZoneId = (int)$this->input('shipping_zone_id', 0);
            if ($shippingZoneId) {
                $zone = $this->db->fetch("SELECT * FROM shipping_zones WHERE id = ? AND is_active = 1", [$shippingZoneId]);
                if ($zone) {
                    $shippingFee = (float)$zone['flat_fee'];
                    $shippingZoneName = $zone['zone_name'];
                }
            }
            $buyerLat = $this->input('buyer_lat') ? (float)$this->input('buyer_lat') : null;
            $buyerLng = $this->input('buyer_lng') ? (float)$this->input('buyer_lng') : null;
        }

        // Calculate total needed + verify stock availability
        $totalNeeded = 0;
        $orderItems = [];
        foreach ($cartItems as $pid => $qty) {
            $p = $this->db->fetch("SELECT * FROM products WHERE id = ? AND status = 'active'", [$pid]);
            if (!$p) continue;

            // CRITICAL: Check stock before allowing order
            if ($p['quantity'] < $qty) {
                Session::flash('danger', 'Insufficient stock for "' . htmlspecialchars($p['name']) . '". Only ' . $p['quantity'] . ' ' . $p['unit'] . ' available.');
                $this->redirect('/buyer/cart');
                return;
            }

            $sub = $p['price'] * $qty;
            $bComm = $sub * ($buyerRate / 100);
            $fComm = $sub * ($farmerRate / 100);
            $totalNeeded += $sub + $bComm;
            $orderItems[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $sub, 'buyer_comm' => $bComm, 'farmer_comm' => $fComm];
        }
        // Add shipping to totalNeeded
        $totalNeeded += $shippingFee;

        if (empty($orderItems)) {
            Session::flash('danger', 'No valid products in cart.');
            $this->redirect('/buyer/browse');
            return;
        }

        $totalNeeded = round($totalNeeded, 2);
        if (!$wallet || round($wallet['balance'], 2) < $totalNeeded) {
            Session::flash('danger', 'Insufficient wallet balance. Please deposit first.');
            $this->redirect('/buyer/checkout');
        }

        // Find commission recipient BEFORE starting — fail early if not found
        $officeHead = $this->db->fetch("SELECT u.id FROM users u WHERE u.role = 'office_head' AND u.status = 'active' LIMIT 1");
        if (!$officeHead) {
            // Fallback: try admin
            $officeHead = $this->db->fetch("SELECT u.id FROM users u WHERE u.role = 'admin' AND u.status = 'active' LIMIT 1");
        }
        if (!$officeHead) {
            error_log("GAMS CRITICAL: No active office_head or admin found to receive commissions!");
            Session::flash('danger', 'System error: No commission recipient configured. Please contact the administrator.');
            $this->redirect('/buyer/checkout');
            return;
        }

        try {
            $this->db->beginTransaction();
            foreach ($orderItems as $item) {
                $p = $item['product'];
                $orderNum = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));
                $totalAmt = $item['subtotal'] + $item['buyer_comm'];
                $farmerNet = $item['subtotal'] - $item['farmer_comm'];
                $totalComm = $item['buyer_comm'] + $item['farmer_comm'];

                // Create order (with shipping details)
                $perItemShipping = count($orderItems) > 1 ? round($shippingFee / count($orderItems), 2) : $shippingFee;
                $orderId = $this->db->insert('orders', [
                    'order_number' => $orderNum, 'buyer_id' => $uid, 'farmer_id' => $p['farmer_id'],
                    'product_id' => $p['id'], 'quantity' => $item['qty'], 'unit_price' => $p['price'],
                    'subtotal' => $item['subtotal'], 'buyer_commission' => $item['buyer_comm'],
                    'farmer_commission' => $item['farmer_comm'],
                    'shipping_fee' => $perItemShipping,
                    'delivery_method' => $deliveryMethod,
                    'shipping_zone' => $shippingZoneName,
                    'total_amount' => $totalAmt + $perItemShipping,
                    'farmer_net' => $farmerNet, 'status' => 'pending',
                    'delivery_address' => $deliveryAddress ?: null,
                    'buyer_lat' => $buyerLat, 'buyer_lng' => $buyerLng,
                ]);

                // === 1. Deduct from buyer wallet ===
                $buyerWalletBefore = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$uid]);
                $this->db->query("UPDATE wallets SET balance = balance - ?, total_spent = total_spent + ? WHERE user_id = ?", [$totalAmt, $totalAmt, $uid]);
                $buyerWalletAfter = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$uid]);
                $this->db->insert('wallet_transactions', [
                    'wallet_id' => $wallet['id'], 'user_id' => $uid, 'type' => 'payment',
                    'amount' => $item['subtotal'], 'fee' => $item['buyer_comm'],
                    'balance_before' => $buyerWalletBefore, 'balance_after' => $buyerWalletAfter,
                    'reference' => $orderNum, 'description' => "Order $orderNum", 'related_order_id' => $orderId,
                ]);

                // === 2. Credit farmer wallet (FULL subtotal, fee deferred until confirmation) ===
                $fw = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$p['farmer_id']]);
                if ($fw) {
                    $farmerBalBefore = (float)$fw['balance'];
                    $this->db->query("UPDATE wallets SET balance = balance + ?, total_earned = total_earned + ? WHERE user_id = ?", [$item['subtotal'], $item['subtotal'], $p['farmer_id']]);
                    $farmerBalAfter = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$p['farmer_id']]);
                    $this->db->insert('wallet_transactions', [
                        'wallet_id' => $fw['id'], 'user_id' => $p['farmer_id'], 'type' => 'earning',
                        'amount' => $item['subtotal'], 'fee' => 0.00,
                        'balance_before' => $farmerBalBefore, 'balance_after' => $farmerBalAfter,
                        'reference' => $orderNum, 'description' => "Sale $orderNum (Fee deferred until confirmation)", 'related_order_id' => $orderId,
                    ]);
                }

                // === 3. Credit office wallet with ONLY buyer portion initially ===
                $officeBalBefore = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                $this->db->query("UPDATE wallets SET balance = balance + ?, total_earned = total_earned + ? WHERE user_id = ?", [$item['buyer_comm'], $item['buyer_comm'], $officeHead['id']]);
                $officeBalAfter = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$officeHead['id']]);

                // Record in commissions table (store expected total)
                $this->db->insert('commissions', [
                    'order_id' => $orderId, 'buyer_commission' => $item['buyer_comm'],
                    'farmer_commission' => $item['farmer_comm'], 'total_commission' => $totalComm,
                    'buyer_rate' => $buyerRate, 'farmer_rate' => $farmerRate,
                ]);

                // Record commission as wallet transaction for office head
                $officeWallet = $this->db->fetch("SELECT id FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                if ($officeWallet) {
                    $this->db->insert('wallet_transactions', [
                        'wallet_id' => $officeWallet['id'], 'user_id' => $officeHead['id'], 'type' => 'commission',
                        'amount' => $item['buyer_comm'], 'balance_before' => $officeBalBefore, 'balance_after' => $officeBalAfter,
                        'reference' => 'COM-' . $orderNum, 'description' => "Buyer Commission from Order $orderNum",
                        'related_order_id' => $orderId,
                    ]);
                }

                // Update product quantity and sold_count (SQL-level guard: only if enough stock)
                $affected = $this->db->query(
                    "UPDATE products SET quantity = quantity - ?, sold_count = sold_count + ? WHERE id = ? AND quantity >= ?",
                    [$item['qty'], $item['qty'], $p['id'], $item['qty']]
                )->rowCount();
                if ($affected === 0) {
                    throw new \Exception('Stock depleted for "' . $p['name'] . '". Order cancelled.');
                }

                // Auto-deactivate product if quantity reaches zero
                $remainingQty = $this->db->fetchColumn("SELECT quantity FROM products WHERE id = ?", [$p['id']]);
                if ($remainingQty <= 0) {
                    $this->db->update('products', ['status' => 'sold_out'], 'id = ?', [$p['id']]);
                }

                // Notify farmer (don't let email failure crash the order)
                $this->notify($p['farmer_id'], 'New Order!', "Order #$orderNum received.", 'order', '/farmer/orders');
                try {
                    $farmer = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$p['farmer_id']]);
                    $mailer = new Mailer();
                    $mailer->sendNewOrder($farmer['email'], $farmer['full_name'], $orderNum, $totalAmt);
                } catch (\Throwable $mailErr) {
                    // Email failure is non-critical, log it
                    error_log("GAMS: Failed to email farmer for order $orderNum: " . $mailErr->getMessage());
                }
            }

            Session::clearCart();
            $this->db->commit();
            Session::flash('success', 'Order placed successfully!');
            $this->redirect('/buyer/orders');
        } catch (\Throwable $e) {
            $this->db->rollback();
            error_log("GAMS Order Placement Error: " . $e->getMessage());
            Session::flash('danger', 'Order failed: ' . $e->getMessage());
            $this->redirect('/buyer/checkout');
        }
    }

    public function orders(): void {
        $this->requireRole('buyer');
        $uid = Session::userId();


        $orders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, u.full_name as farmer_name FROM orders o
             JOIN products p ON o.product_id = p.id JOIN users u ON o.farmer_id = u.id
             WHERE o.buyer_id = ? ORDER BY o.created_at DESC", [$uid]
        );
        $this->view('buyer.orders', ['title'=>'My Orders','sidebarActive'=>'orders','orders'=>$orders]);
    }

    public function confirmReceipt(string $id): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND buyer_id = ? AND status = 'delivered'", [(int)$id, Session::userId()]);
        if ($order) {
            $this->db->update('orders', ['status'=>'received','received_at'=>date('Y-m-d H:i:s')], 'id = ?', [(int)$id]);
            $this->notify($order['farmer_id'], 'Receipt Confirmed', "Buyer confirmed receipt for #{$order['order_number']}.", 'success');
            Session::flash('success', 'Receipt confirmed.');
        }
        $this->redirect('/buyer/orders');
    }

    public function transactions(): void {
        $this->requireRole('buyer');
        $txns = $this->db->fetchAll("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC", [Session::userId()]);
        $this->view('buyer.transactions', ['title'=>'Transactions','sidebarActive'=>'transactions','txns'=>$txns]);
    }

    public function profile(): void {
        $this->requireRole('buyer');
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
        $this->view('buyer.profile', ['title'=>'Profile','sidebarActive'=>'profile','user'=>$user]);
    }

    public function updateProfile(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $this->db->update('users', [
            'full_name' => $this->sanitize($this->input('full_name','')),
            'phone' => $this->sanitize($this->input('phone','')),
            'language' => $this->input('language','en'),
            'latitude' => $this->input('latitude') ? (float)$this->input('latitude') : null,
            'longitude' => $this->input('longitude') ? (float)$this->input('longitude') : null,
            'woreda' => $this->sanitize($this->input('woreda','')),
            'kebele' => $this->sanitize($this->input('kebele','')),
        ], 'id = ?', [Session::userId()]);
        Session::set('user_name', $this->sanitize($this->input('full_name','')));
        Session::set('user_lang', $this->input('language','en'));
        Session::flash('success', 'Profile updated.');
        $this->redirect('/buyer/profile');
    }

    // --- Refund Request ---
    public function requestRefundPage(string $id): void {
        $this->requireRole('buyer');
        $order = $this->db->fetch(
            "SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id WHERE o.id = ? AND o.buyer_id = ? AND o.status IN ('delivered','received','confirmed','pending')", 
            [(int)$id, Session::userId()]
        );
        if (!$order) { Session::flash('danger', 'Order not eligible for refund.'); $this->redirect('/buyer/orders'); }
        $existing = $this->db->fetch("SELECT * FROM refund_requests WHERE order_id = ? AND status = 'pending'", [(int)$id]);
        $this->view('buyer.refund-request', ['title'=>'Request Refund','sidebarActive'=>'orders','order'=>$order,'existing'=>$existing]);
    }

    public function submitRefundRequest(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $orderId = (int)$this->input('order_id', 0);
        $reason = $this->sanitize($this->input('reason', ''));

        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND buyer_id = ?", [$orderId, Session::userId()]);
        if (!$order || empty($reason)) {
            Session::flash('danger', 'Invalid refund request.');
            $this->redirect('/buyer/orders');
        }

        // Check no pending refund exists
        $existing = $this->db->fetch("SELECT * FROM refund_requests WHERE order_id = ? AND status = 'pending'", [$orderId]);
        if ($existing) {
            Session::flash('warning', 'A refund request is already pending for this order.');
            $this->redirect('/buyer/orders');
        }

        try {
            $this->db->insert('refund_requests', [
                'order_id' => $orderId,
                'buyer_id' => Session::userId(),
                'reason' => $reason,
                'amount' => $order['total_amount'],
            ]);
            // Notify office head
            $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
            if ($officeHead) {
                $this->notify($officeHead['id'], 'Refund Request', "Refund requested for Order #{$order['order_number']}.", 'warning', '/staff/issues?tab=refunds');
            }
            $this->audit('refund_requested', 'order', $orderId, "Amount: {$order['total_amount']} ETB");
            Session::flash('success', 'Refund request submitted. The office will review it shortly.');
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to submit refund request: ' . $e->getMessage());
        }
        $this->redirect('/buyer/orders');
    }

    // --- Problem Reporting ---
    public function reportProblemPage(): void {
        $this->requireRole('buyer');
        $orders = $this->db->fetchAll(
            "SELECT o.id, o.order_number, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id WHERE o.buyer_id = ? ORDER BY o.created_at DESC", 
            [Session::userId()]
        );
        $this->view('buyer.report-problem', ['title'=>'Report Problem','sidebarActive'=>'report','orders'=>$orders]);
    }

    public function submitReport(): void {
        $this->requireRole('buyer');
        $this->validateCsrf();
        $subject = $this->sanitize($this->input('subject', ''));
        $category = $this->input('category', 'other');
        $message = $this->sanitize($this->input('message', ''));
        $orderId = (int)$this->input('related_order_id', 0);

        if (empty($subject) || empty($message)) {
            Session::flash('danger', 'Subject and message are required.');
            $this->redirect('/buyer/report');
        }

        try {
            $this->db->insert('user_reports', [
                'user_id' => Session::userId(),
                'subject' => $subject,
                'category' => $category,
                'related_order_id' => $orderId > 0 ? $orderId : null,
                'message' => $message,
            ]);
            $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
            if ($officeHead) {
                $this->notify($officeHead['id'], 'New Report: ' . $subject, substr($message, 0, 100), 'warning', '/staff/issues?tab=reports');
            }
            Session::flash('success', 'Your report has been submitted. We will review it shortly.');
        } catch (\Throwable $e) {
            Session::flash('danger', 'Failed to submit report: ' . $e->getMessage());
        }
        $this->redirect('/buyer/report');
    }
}
