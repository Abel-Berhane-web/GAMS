<?php
/**
 * GAMS - Base Controller
 */

class Controller {
    protected Database $db;
    protected array $config;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->config = require GAMS_ROOT . '/config/app.php';
    }

    protected function view(string $view, array $data = []): void {
        extract($data);
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'am'])) {
            Session::set('user_lang', $_GET['lang']);
        }
        $currentUser = Session::user();
        $lang        = Session::get('user_lang', 'en');
        $t           = loadLang($lang);
        $appUrl      = $this->config['app_url'];
        $appName     = $this->config['app_name'];
        $flashes     = Session::getFlashes();
        $cartCount   = Session::cartCount();
        $csrf        = Session::csrfField();
        $notifCount  = 0;
        if ($currentUser) {
            $notifCount = $this->db->count('notifications', 'user_id = ? AND is_read = 0', [$currentUser['id']]);
        }
        $viewPath = GAMS_ROOT . '/views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "View not found: {$view}";
            return;
        }
        require $viewPath;
    }

    protected function requireAuth(): void {
        if (!Session::isLoggedIn()) {
            Session::flash('warning', 'Please log in to continue.');
            $this->redirect('/login');
        }
    }

    protected function requireRole(string ...$roles): void {
        $this->requireAuth();
        if (!in_array(Session::userRole(), $roles)) {
            http_response_code(403);
            $appUrl = $this->config['app_url'];
            $lang = Session::get('user_lang', 'en');
            $t = loadLang($lang);
            $title = 'Access Denied';
            require GAMS_ROOT . '/views/errors/403.php';
            exit;
        }
    }

    protected function redirect(string $path): void {
        header('Location: ' . $this->config['app_url'] . $path);
        exit;
    }

    protected function validateCsrf(): void {
        $token = $_POST['_csrf'] ?? '';
        if (!Session::verifyCsrf($token)) {
            Session::flash('danger', 'Invalid security token. Please try again.');
            $ref = $_SERVER['HTTP_REFERER'] ?? $this->config['app_url'] . '/';
            header('Location: ' . $ref);
            exit;
        }
    }

    protected function input(string $key, $default = null) {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function sanitize(string $str): string {
        return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
    }

    protected function json(array $data, int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function uploadFile(array $file, string $destDir, array $allowedExts = []): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!empty($allowedExts) && !in_array($ext, $allowedExts)) return null;
        if ($file['size'] > $this->config['uploads']['max_size']) return null;
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        $filename = uniqid('gams_', true) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $destDir . $filename)) {
            return $filename;
        }
        return null;
    }

    protected function audit(string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void {
        $this->db->insert('audit_logs', [
            'user_id'     => Session::userId(),
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'details'     => $details,
            'ip_address'  => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent'  => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    }

    protected function notify(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): void {
        $this->db->insert('notifications', [
            'user_id' => $userId, 'title' => $title,
            'message' => $message, 'type' => $type, 'link' => $link,
        ]);
    }

    protected function getSetting(string $key, $default = null) {
        $row = $this->db->fetch("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $row ? $row['setting_value'] : $default;
    }

    protected function setSetting(string $key, string $value): void {
        $this->db->update('settings', ['setting_value' => $value, 'updated_by' => Session::userId()], 'setting_key = ?', [$key]);
    }
}
