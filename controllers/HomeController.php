<?php
/**
 * GAMS - Home Controller (Public pages)
 */
class HomeController extends Controller {

    public function landing(): void {
        $stats = [
            'farmers'  => $this->db->count('users', "role = 'farmer' AND status = 'active'"),
            'buyers'   => $this->db->count('users', "role = 'buyer' AND status = 'active'"),
            'products' => $this->db->count('products', "status = 'active'"),
            'orders'   => $this->db->count('orders'),
        ];
        $featured = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name, c.name as category_name
             FROM products p
             JOIN users u ON p.farmer_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.status = 'active' ORDER BY p.created_at DESC LIMIT 6"
        );
        $prices = $this->db->fetchAll(
            "SELECT dp.* FROM daily_prices dp
             INNER JOIN (
                 SELECT MAX(id) as max_id FROM daily_prices GROUP BY commodity_name
             ) latest ON dp.id = latest.max_id
             ORDER BY dp.commodity_name LIMIT 8"
        );
        $this->view('home.landing', [
            'title' => 'Home', 'stats' => $stats,
            'featured' => $featured, 'prices' => $prices,
        ]);
    }

    public function products(): void {
        $q = $this->sanitize($this->input('q', ''));
        $catId = (int)$this->input('category', 0);
        $where = "p.status = 'active'";
        $params = [];
        if ($q) {
            $where .= ' AND (p.name LIKE ? OR p.description LIKE ?)';
            $params[] = "%$q%"; $params[] = "%$q%";
        }
        if ($catId) {
            $where .= ' AND p.category_id = ?';
            $params[] = $catId;
        }
        $products = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name, c.name as category_name
             FROM products p JOIN users u ON p.farmer_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE $where ORDER BY p.created_at DESC", $params
        );
        $categories = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name");
        $this->view('home.products', [
            'title' => 'Products', 'products' => $products,
            'categories' => $categories, 'q' => $q, 'catId' => $catId,
        ]);
    }

    public function productDetail(string $id): void {
        $product = $this->db->fetch(
            "SELECT p.*, u.full_name as farmer_name, u.phone as farmer_phone,
                    c.name as category_name, fd.farm_location, fd.kebele, fd.woreda
             FROM products p JOIN users u ON p.farmer_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN farmer_details fd ON u.id = fd.user_id
             WHERE p.id = ? AND p.status = 'active'", [(int)$id]
        );
        if (!$product) {
            Session::flash('danger', 'Product not found.');
            $this->redirect('/products');
        }
        $this->db->query("UPDATE products SET views_count = views_count + 1 WHERE id = ?", [(int)$id]);
        $related = $this->db->fetchAll(
            "SELECT p.*, u.full_name as farmer_name FROM products p
             JOIN users u ON p.farmer_id = u.id
             WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' LIMIT 3",
            [$product['category_id'], (int)$id]
        );
        $this->view('home.product-detail', [
            'title' => $product['name'], 'product' => $product, 'related' => $related,
        ]);
    }

    public function dailyPrices(): void {
        $prices = $this->db->fetchAll(
            "SELECT dp.*, c.name as category_name FROM daily_prices dp
             INNER JOIN (
                 SELECT MAX(id) as max_id FROM daily_prices GROUP BY commodity_name
             ) latest ON dp.id = latest.max_id
             LEFT JOIN categories c ON dp.category_id = c.id
             ORDER BY dp.commodity_name"
        );
        $this->view('home.daily-prices', ['title' => 'Daily Prices', 'prices' => $prices]);
    }

    public function about(): void {
        $this->view('home.about', ['title' => 'About']);
    }

    public function getNotifications(): void {
        $this->requireAuth();
        $notifs = $this->db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 20",
            [Session::userId()]
        );
        $this->json(['notifications' => $notifs]);
    }

    public function markNotificationRead(): void {
        $this->requireAuth();
        $id = (int)$this->input('id', 0);
        if ($id) {
            $this->db->update('notifications', ['is_read' => 1], 'id = ? AND user_id = ?', [$id, Session::userId()]);
        }
        $this->json(['success' => true]);
    }
}
