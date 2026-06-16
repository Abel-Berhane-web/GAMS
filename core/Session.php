<?php
/**
 * GAMS - Session Manager
 * Handles PHP native sessions, auth state, flash messages, CSRF tokens.
 */

class Session {

    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            // Simplify session params for InfinityFree compatibility
            session_set_cookie_params(7200, '/');
            session_start();
        }
    }

    public static function set(string $key, $value): void {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    // --- Auth helpers ---

    public static function login(array $user): void {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name']  = $user['full_name'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_lang']  = $user['language'] ?? 'en';
        $_SESSION['logged_in']  = true;
    }

    public static function isLoggedIn(): bool {
        return !empty($_SESSION['logged_in']);
    }

    public static function userId(): ?int {
        return $_SESSION['user_id'] ?? null;
    }

    public static function userRole(): ?string {
        return $_SESSION['user_role'] ?? null;
    }

    public static function user(): ?array {
        if (!self::isLoggedIn()) return null;
        return [
            'id'        => $_SESSION['user_id'],
            'email'     => $_SESSION['user_email'],
            'full_name' => $_SESSION['user_name'],
            'role'      => $_SESSION['user_role'],
            'language'  => $_SESSION['user_lang'] ?? 'en',
        ];
    }

    // --- Flash messages ---

    public static function flash(string $type, string $message): void {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function getFlashes(): array {
        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $flashes;
    }

    // --- CSRF ---

    public static function csrfToken(): string {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verifyCsrf(string $token): bool {
        return hash_equals(self::csrfToken(), $token);
    }

    public static function csrfField(): string {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::csrfToken()) . '">';
    }

    // --- Cart (session-based, buyers only) ---

    public static function getCart(): array {
        return $_SESSION['cart'] ?? [];
    }

    public static function addToCart(int $productId, float $qty): void {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $qty;
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
    }

    public static function updateCart(int $productId, float $qty): void {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
    }

    public static function removeFromCart(int $productId): void {
        unset($_SESSION['cart'][$productId]);
    }

    public static function clearCart(): void {
        unset($_SESSION['cart']);
    }

    public static function cartCount(): int {
        return count($_SESSION['cart'] ?? []);
    }
}
