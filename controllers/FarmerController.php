<?php
class FarmerController extends Controller {

    public function dashboard(): void {
        $this->requireRole('farmer');
        $uid = Session::userId();
        $farmer = $this->db->fetch("SELECT * FROM farmer_details WHERE user_id = ?", [$uid]);
        $wallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$uid]);
        $stats = [
            'products' => $this->db->count('products', 'farmer_id = ?', [$uid]),
            'orders'   => $this->db->count('orders', 'farmer_id = ?', [$uid]),
            'pending'  => $this->db->count('orders', "farmer_id = ? AND status = 'pending'", [$uid]),
            'revenue'  => $this->db->fetchColumn("SELECT COALESCE(SUM(farmer_net),0) FROM orders WHERE farmer_id = ? AND status IN ('confirmed','delivered','received')", [$uid]),
        ];
        $recentOrders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, u.full_name as buyer_name FROM orders o
             JOIN products p ON o.product_id = p.id JOIN users u ON o.buyer_id = u.id
             WHERE o.farmer_id = ? ORDER BY o.created_at DESC LIMIT 5", [$uid]
        );
        
        // Fetch real activities by combining user audits and direct notifications
        $recentActivities = $this->db->fetchAll(
            "SELECT 'audit' AS type, action, details, created_at FROM audit_logs 
             WHERE user_id = ? AND action NOT IN ('login_success', 'logout')
             UNION ALL
             SELECT 'notification' AS type, title AS action, message AS details, created_at FROM notifications 
             WHERE user_id = ?
             ORDER BY created_at DESC LIMIT 5", [$uid, $uid]
        );

        // Fetch recent official daily price updates to display as a contextual tip
        $dailyPrices = $this->db->fetchAll(
            "SELECT dp.*, c.name as category_name FROM daily_prices dp
             LEFT JOIN categories c ON dp.category_id = c.id
             ORDER BY dp.price_date DESC, dp.commodity_name ASC LIMIT 5"
        );

        $this->view('farmer.dashboard', [
            'title'=>'Farmer Dashboard','sidebarActive'=>'dashboard',
            'farmer'=>$farmer,'wallet'=>$wallet,'stats'=>$stats,'recentOrders'=>$recentOrders,
            'recentActivities'=>$recentActivities,'dailyPrices'=>$dailyPrices
        ]);
    }

    public function products(): void {
        $this->requireRole('farmer');
        $products = $this->db->fetchAll(
            "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.farmer_id = ? ORDER BY p.created_at DESC",
            [Session::userId()]
        );
        $this->view('farmer.products', ['title'=>'My Products','sidebarActive'=>'products','products'=>$products]);
    }

    public function addProductPage(): void {
        $this->requireRole('farmer');
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $this->view('farmer.add-product', ['title'=>'Add Product','sidebarActive'=>'products','categories'=>$categories]);
    }

    public function addProduct(): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        try {
            $image = null;
            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadFile($_FILES['image'], $this->config['uploads']['products_dir'], $this->config['uploads']['allowed_images']);
            }
            $catId = (int)$this->input('category_id');
            $name = $this->sanitize($this->input('name',''));
            $price = (float)$this->input('price',0);
            $unit = $this->input('unit','kg');
            $newId = $this->db->insert('products', [
                'farmer_id' => Session::userId(),
                'category_id' => $catId > 0 ? $catId : null,
                'name' => $name,
                'description' => $this->sanitize($this->input('description','')),
                'quantity' => (float)$this->input('quantity',0),
                'unit' => $unit,
                'price' => $price,
                'min_order' => (float)$this->input('min_order',1),
                'location' => $this->sanitize($this->input('location','')),
                'is_organic' => $this->input('is_organic') ? 1 : 0,
                'image' => $image,
                'status' => 'active',
            ]);
            $this->audit('add_product', 'product', $newId, "Added product: {$name} ({$price} ETB/{$unit})");
            Session::flash('success', 'Product added successfully!');
        } catch (\Throwable $e) {
            error_log("GAMS Add Product Error: " . $e->getMessage());
            Session::flash('danger', 'Failed to add product: ' . $e->getMessage());
        }
        $this->redirect('/farmer/products');
    }

    public function editProductPage(string $id): void {
        $this->requireRole('farmer');
        $product = $this->db->fetch("SELECT * FROM products WHERE id = ? AND farmer_id = ?", [(int)$id, Session::userId()]);
        if (!$product) { Session::flash('danger','Product not found.'); $this->redirect('/farmer/products'); }
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $this->view('farmer.edit-product', ['title'=>'Edit Product','sidebarActive'=>'products','product'=>$product,'categories'=>$categories]);
    }

    public function editProduct(string $id): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        $name = $this->sanitize($this->input('name',''));
        $data = [
            'category_id' => (int)$this->input('category_id') ?: null,
            'name' => $name,
            'description' => $this->sanitize($this->input('description','')),
            'quantity' => (float)$this->input('quantity',0),
            'unit' => $this->input('unit','kg'),
            'price' => (float)$this->input('price',0),
            'min_order' => (float)$this->input('min_order',1),
            'location' => $this->sanitize($this->input('location','')),
            'is_organic' => $this->input('is_organic') ? 1 : 0,
        ];
        if (!empty($_FILES['image']['name'])) {
            $img = $this->uploadFile($_FILES['image'], $this->config['uploads']['products_dir'], $this->config['uploads']['allowed_images']);
            if ($img) $data['image'] = $img;
        }
        $this->db->update('products', $data, 'id = ? AND farmer_id = ?', [(int)$id, Session::userId()]);
        $this->audit('edit_product', 'product', (int)$id, "Updated product: {$name}");
        Session::flash('success', 'Product updated.');
        $this->redirect('/farmer/products');
    }

    public function deleteProduct(string $id): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        // Fetch product name first to audit log it nicely
        $prod = $this->db->fetch("SELECT name FROM products WHERE id = ? AND farmer_id = ?", [(int)$id, Session::userId()]);
        $prodName = $prod ? $prod['name'] : 'Unknown Product';
        
        $this->db->delete('products', 'id = ? AND farmer_id = ?', [(int)$id, Session::userId()]);
        $this->audit('delete_product', 'product', (int)$id, "Deleted product: {$prodName}");
        Session::flash('success', 'Product deleted.');
        $this->redirect('/farmer/products');
    }

    public function orders(): void {
        $this->requireRole('farmer');
        $orders = $this->db->fetchAll(
            "SELECT o.*, p.name as product_name, u.full_name as buyer_name FROM orders o
             JOIN products p ON o.product_id = p.id JOIN users u ON o.buyer_id = u.id
             WHERE o.farmer_id = ? ORDER BY o.created_at DESC", [Session::userId()]
        );
        $this->view('farmer.orders', ['title'=>'Orders','sidebarActive'=>'orders','orders'=>$orders]);
    }

    public function confirmOrder(string $id): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND farmer_id = ? AND status = 'pending'", [(int)$id, Session::userId()]);
        if ($order) {
            $farmerId = Session::userId();
            $farmerComm = $order['farmer_commission'];

            // Deduct commission from farmer wallet
            $farmerWallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$farmerId]);
            if ($farmerWallet && $farmerComm > 0) {
                $farmerBalBefore = (float)$farmerWallet['balance'];
                $this->db->query("UPDATE wallets SET balance = balance - ? WHERE user_id = ?", [$farmerComm, $farmerId]);
                $farmerBalAfter = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$farmerId]);
                $this->db->insert('wallet_transactions', [
                    'wallet_id' => $farmerWallet['id'], 'user_id' => $farmerId, 'type' => 'commission',
                    'amount' => $farmerComm, 'balance_before' => $farmerBalBefore, 'balance_after' => $farmerBalAfter,
                    'reference' => 'COM-' . $order['order_number'], 'description' => "Commission Fee for Order {$order['order_number']}",
                    'related_order_id' => $order['id'],
                ]);
            }

            // Credit commission to office wallet
            $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'office_head' AND status = 'active' LIMIT 1");
            if (!$officeHead) $officeHead = $this->db->fetch("SELECT id FROM users WHERE role = 'admin' AND status = 'active' LIMIT 1");
            if ($officeHead && $farmerComm > 0) {
                $officeWallet = $this->db->fetch("SELECT * FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                if ($officeWallet) {
                    $officeBalBefore = (float)$officeWallet['balance'];
                    $this->db->query("UPDATE wallets SET balance = balance + ?, total_earned = total_earned + ? WHERE user_id = ?", [$farmerComm, $farmerComm, $officeHead['id']]);
                    $officeBalAfter = $this->db->fetchColumn("SELECT balance FROM wallets WHERE user_id = ?", [$officeHead['id']]);
                    $this->db->insert('wallet_transactions', [
                        'wallet_id' => $officeWallet['id'], 'user_id' => $officeHead['id'], 'type' => 'commission',
                        'amount' => $farmerComm, 'balance_before' => $officeBalBefore, 'balance_after' => $officeBalAfter,
                        'reference' => 'COM-' . $order['order_number'], 'description' => "Farmer Commission from Order {$order['order_number']}",
                        'related_order_id' => $order['id'],
                    ]);
                }
            }

            $this->db->update('orders', ['status'=>'confirmed','confirmed_at'=>date('Y-m-d H:i:s')], 'id = ?', [(int)$id]);
            $buyer = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$order['buyer_id']]);
            $mailer = new Mailer();
            $mailer->sendOrderConfirmed($buyer['email'], $buyer['full_name'], $order['order_number']);
            $this->notify($order['buyer_id'], 'Order Confirmed', "Order #{$order['order_number']} confirmed.", 'success', '/buyer/orders');
            $this->audit('confirm_order', 'order', (int)$id, "Confirmed Order #{$order['order_number']} and deducted commission");
            Session::flash('success', 'Order confirmed and commission deducted.');
        }
        $this->redirect('/farmer/orders');
    }

    public function markDelivered(string $id): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        $order = $this->db->fetch("SELECT * FROM orders WHERE id = ? AND farmer_id = ? AND status = 'confirmed' AND delivery_method = 'self_pickup'", [(int)$id, Session::userId()]);
        if ($order) {
            $this->db->update('orders', ['status'=>'delivered','delivered_at'=>date('Y-m-d H:i:s')], 'id = ?', [(int)$id]);
            $buyer = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$order['buyer_id']]);
            $mailer = new Mailer();
            $mailer->sendOrderDelivered($buyer['email'], $buyer['full_name'], $order['order_number']);
            $this->notify($order['buyer_id'], 'Order Ready', "Your order #{$order['order_number']} is ready for pickup.", 'info', '/buyer/orders');
            $this->audit('mark_delivered', 'order', (int)$id, "Marked Order #{$order['order_number']} as ready for self-pickup");
            Session::flash('success', 'Marked as ready for self-pickup.');
        } else {
            Session::flash('danger', 'Unauthorized or invalid action for platform delivery orders.');
        }
        $this->redirect('/farmer/orders');
    }

    public function transactions(): void {
        $this->requireRole('farmer');
        $txns = $this->db->fetchAll("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY created_at DESC", [Session::userId()]);
        $this->view('farmer.transactions', ['title'=>'Transactions','sidebarActive'=>'transactions','txns'=>$txns]);
    }

    public function profile(): void {
        $this->requireRole('farmer');
        $user = $this->db->fetch("SELECT * FROM users WHERE id = ?", [Session::userId()]);
        $farmer = $this->db->fetch("SELECT * FROM farmer_details WHERE user_id = ?", [Session::userId()]);
        $this->view('farmer.profile', ['title'=>'Profile','sidebarActive'=>'profile','user'=>$user,'farmer'=>$farmer]);
    }

    public function updateProfile(): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        $uid = Session::userId();
        
        $woreda = $this->sanitize($this->input('woreda',''));
        $kebele = $this->sanitize($this->input('kebele',''));
        
        $this->db->update('users', [
            'full_name' => $this->sanitize($this->input('full_name','')),
            'phone' => $this->sanitize($this->input('phone','')),
            'language' => $this->input('language','en'),
            'latitude' => $this->input('latitude') ? (float)$this->input('latitude') : null,
            'longitude' => $this->input('longitude') ? (float)$this->input('longitude') : null,
            'woreda' => $woreda,
            'kebele' => $kebele,
        ], 'id = ?', [$uid]);
        
        // Sync with farmer_details
        $this->db->update('farmer_details', [
            'woreda' => $woreda,
            'kebele' => $kebele,
            'farm_location' => $woreda . ', ' . $kebele
        ], 'user_id = ?', [$uid]);
        
        Session::set('user_name', $this->sanitize($this->input('full_name','')));
        Session::set('user_lang', $this->input('language','en'));
        Session::flash('success', 'Profile updated.');
        $this->redirect('/farmer/profile');
    }

    public function uploadIdPage(): void {
        $this->requireRole('farmer');
        $this->view('farmer.upload-id', ['title'=>'Upload ID','sidebarActive'=>'profile']);
    }

    public function uploadId(): void {
        $this->requireRole('farmer');
        $this->validateCsrf();
        if (!empty($_FILES['national_id']['name'])) {
            $img = $this->uploadFile($_FILES['national_id'], $this->config['uploads']['ids_dir'], $this->config['uploads']['allowed_docs']);
            if ($img) {
                $this->db->update('farmer_details', ['national_id_image'=>$img,'verification_status'=>'pending'], 'user_id = ?', [Session::userId()]);
                Session::flash('success', 'ID uploaded. Awaiting verification.');
            }
        }
        $this->redirect('/farmer/profile');
    }
}
