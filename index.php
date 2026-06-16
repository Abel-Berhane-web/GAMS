<?php
/**
 * GAMS - Gondar Agricultural Marketplace System
 * Main Entry Point
 */

define('GAMS_ROOT', __DIR__);
$is_local = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']);
define('GAMS_DEBUG', true); // Temporarily true for debugging production errors

date_default_timezone_set('Africa/Addis_Ababa');

// Load Composer Autoloader
if (file_exists(GAMS_ROOT . '/vendor/autoload.php')) {
    require_once GAMS_ROOT . '/vendor/autoload.php';
}

if (GAMS_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Language loader
function loadLang(string $lang = 'en'): array {
    $file = GAMS_ROOT . '/lang/' . $lang . '.json';
    if (!file_exists($file)) $file = GAMS_ROOT . '/lang/en.json';
    return json_decode(file_get_contents($file), true) ?? [];
}

// Core classes
require GAMS_ROOT . '/core/Database.php';
require GAMS_ROOT . '/core/Session.php';
require GAMS_ROOT . '/core/Router.php';
require GAMS_ROOT . '/core/Controller.php';
require GAMS_ROOT . '/core/Mailer.php';
require GAMS_ROOT . '/core/Icons.php';

// Controllers
require GAMS_ROOT . '/controllers/AuthController.php';
require GAMS_ROOT . '/controllers/HomeController.php';
require GAMS_ROOT . '/controllers/FarmerController.php';
require GAMS_ROOT . '/controllers/BuyerController.php';
require GAMS_ROOT . '/controllers/StaffController.php';
require GAMS_ROOT . '/controllers/AdminController.php';
require GAMS_ROOT . '/controllers/WalletController.php';
require GAMS_ROOT . '/controllers/UssdController.php';

// Start session
Session::start();

// Router
$router = new Router('/GAMS');

// --- Middleware ---
$router->middleware('auth', function() {
    if (!Session::isLoggedIn()) {
        Session::flash('warning', 'Please log in.');
        $cfg = require GAMS_ROOT . '/config/app.php';
        header('Location: ' . $cfg['app_url'] . '/login');
        exit;
        return false;
    }
});

$router->middleware('guest', function() {
    if (Session::isLoggedIn()) {
        $cfg = require GAMS_ROOT . '/config/app.php';
        $role = Session::userRole();
        $map = [
            'admin' => '/admin/dashboard',
            'office_head' => '/staff/dashboard',
            'farmer' => '/farmer/dashboard',
            'buyer' => '/buyer/dashboard',
        ];
        header('Location: ' . $cfg['app_url'] . ($map[$role] ?? '/'));
        exit;
        return false;
    }
});

// =========================================
// PUBLIC ROUTES
// =========================================
$router->get('/', [HomeController::class, 'landing']);
$router->get('/products', [HomeController::class, 'products']);
$router->get('/products/{id}', [HomeController::class, 'productDetail']);
$router->get('/daily-prices', [HomeController::class, 'dailyPrices']);
$router->get('/about', [HomeController::class, 'about']);

// =========================================
// AUTH ROUTES
// =========================================
$router->get('/login', [AuthController::class, 'loginPage'], ['guest']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerPage'], ['guest']);
$router->get('/register/farmer', [AuthController::class, 'registerFarmerPage'], ['guest']);
$router->post('/register/farmer', [AuthController::class, 'registerFarmer']);
$router->get('/register/buyer', [AuthController::class, 'registerBuyerPage'], ['guest']);
$router->post('/register/buyer', [AuthController::class, 'registerBuyer']);
$router->get('/verify-otp', [AuthController::class, 'otpPage']);
$router->post('/verify-otp', [AuthController::class, 'verifyOtp']);
$router->get('/forgot-password', [AuthController::class, 'forgotPasswordPage'], ['guest']);
$router->post('/forgot-password', [AuthController::class, 'forgotPassword']);
$router->get('/change-password', [AuthController::class, 'changePasswordPage'], ['auth']);
$router->post('/change-password', [AuthController::class, 'changePassword']);
$router->get('/pending-approval', [AuthController::class, 'pendingApproval'], ['auth']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->post('/logout', [AuthController::class, 'logout']);

// =========================================
// FARMER ROUTES
// =========================================
$router->get('/farmer/dashboard', [FarmerController::class, 'dashboard'], ['auth']);
$router->get('/farmer/products', [FarmerController::class, 'products'], ['auth']);
$router->get('/farmer/products/add', [FarmerController::class, 'addProductPage'], ['auth']);
$router->post('/farmer/products/add', [FarmerController::class, 'addProduct'], ['auth']);
$router->get('/farmer/products/edit/{id}', [FarmerController::class, 'editProductPage'], ['auth']);
$router->post('/farmer/products/edit/{id}', [FarmerController::class, 'editProduct'], ['auth']);
$router->post('/farmer/products/delete/{id}', [FarmerController::class, 'deleteProduct'], ['auth']);
$router->get('/farmer/orders', [FarmerController::class, 'orders'], ['auth']);
$router->post('/farmer/orders/confirm/{id}', [FarmerController::class, 'confirmOrder'], ['auth']);
$router->post('/farmer/orders/deliver/{id}', [FarmerController::class, 'markDelivered'], ['auth']);
$router->get('/farmer/transactions', [FarmerController::class, 'transactions'], ['auth']);
$router->get('/farmer/profile', [FarmerController::class, 'profile'], ['auth']);
$router->post('/farmer/profile', [FarmerController::class, 'updateProfile'], ['auth']);
$router->get('/farmer/upload-id', [FarmerController::class, 'uploadIdPage'], ['auth']);
$router->post('/farmer/upload-id', [FarmerController::class, 'uploadId'], ['auth']);

// =========================================
// BUYER ROUTES
// =========================================
$router->get('/buyer/dashboard', [BuyerController::class, 'dashboard'], ['auth']);
$router->get('/buyer/browse', [BuyerController::class, 'browse'], ['auth']);
$router->get('/buyer/product/{id}', [BuyerController::class, 'productDetail'], ['auth']);
$router->post('/buyer/cart/add', [BuyerController::class, 'addToCart'], ['auth']);
$router->get('/buyer/cart', [BuyerController::class, 'cart'], ['auth']);
$router->post('/buyer/cart/update', [BuyerController::class, 'updateCart'], ['auth']);
$router->post('/buyer/cart/remove', [BuyerController::class, 'removeFromCart'], ['auth']);
$router->get('/buyer/checkout', [BuyerController::class, 'checkout'], ['auth']);
$router->post('/buyer/checkout', [BuyerController::class, 'placeOrder'], ['auth']);
$router->get('/buyer/orders', [BuyerController::class, 'orders'], ['auth']);
$router->post('/buyer/orders/receive/{id}', [BuyerController::class, 'confirmReceipt'], ['auth']);
$router->get('/buyer/transactions', [BuyerController::class, 'transactions'], ['auth']);
$router->get('/buyer/profile', [BuyerController::class, 'profile'], ['auth']);
$router->post('/buyer/profile', [BuyerController::class, 'updateProfile'], ['auth']);
$router->get('/buyer/refund/{id}', [BuyerController::class, 'requestRefundPage'], ['auth']);
$router->post('/buyer/refund', [BuyerController::class, 'submitRefundRequest'], ['auth']);
$router->get('/buyer/report', [BuyerController::class, 'reportProblemPage'], ['auth']);
$router->post('/buyer/report', [BuyerController::class, 'submitReport'], ['auth']);

// =========================================
// STAFF / OFFICE HEAD ROUTES
// =========================================
$router->get('/staff/dashboard', [StaffController::class, 'dashboard'], ['auth']);
$router->get('/staff/verify-farmers', [StaffController::class, 'verifyFarmers'], ['auth']);
$router->post('/staff/verify-farmer/{id}', [StaffController::class, 'processFarmerVerification'], ['auth']);
$router->get('/staff/verify-staff', [StaffController::class, 'verifyStaff'], ['auth']);
$router->post('/staff/verify-staff/{id}', [StaffController::class, 'processStaffVerification'], ['auth']);
$router->get('/staff/daily-prices', [StaffController::class, 'dailyPrices'], ['auth']);
$router->post('/staff/daily-prices', [StaffController::class, 'addDailyPrice'], ['auth']);
$router->post('/staff/daily-prices/update/{id}', [StaffController::class, 'updateDailyPrice'], ['auth']);

// Shipping zone management routes
$router->get('/staff/shipping-zones', [StaffController::class, 'shippingZones'], ['auth']);
$router->post('/staff/shipping-zones/add', [StaffController::class, 'addShippingZone'], ['auth']);
$router->post('/staff/shipping-zones/edit/{id}', [StaffController::class, 'editShippingZone'], ['auth']);
$router->post('/staff/shipping-zones/delete/{id}', [StaffController::class, 'deleteShippingZone'], ['auth']);

// Platform deliveries routes
$router->get('/staff/deliveries', [StaffController::class, 'shippingDeliveries'], ['auth']);
$router->post('/staff/deliveries/deliver/{id}', [StaffController::class, 'markOrderDelivered'], ['auth']);
$router->post('/staff/deliveries/update-status/{id}', [StaffController::class, 'updateOrderStatus'], ['auth']);

$router->get('/staff/reports', [StaffController::class, 'reports'], ['auth']);
$router->post('/staff/reports/generate', [StaffController::class, 'generateReport'], ['auth']);
$router->get('/staff/commission', [StaffController::class, 'commissionOverview'], ['auth']);
$router->get('/staff/office-wallet', [StaffController::class, 'officeWallet'], ['auth']);
$router->get('/staff/withdraw', [StaffController::class, 'withdraw'], ['auth']);
$router->post('/staff/withdraw', [StaffController::class, 'processWithdraw'], ['auth']);
$router->get('/staff/users', [StaffController::class, 'userList'], ['auth']);
$router->post('/staff/users/flag/{id}', [StaffController::class, 'flagUser'], ['auth']);
$router->get('/staff/settings', [StaffController::class, 'settingsPage'], ['auth']);
$router->post('/staff/settings', [StaffController::class, 'updateSettings'], ['auth']);
$router->get('/staff/profile', [StaffController::class, 'profile'], ['auth']);
$router->post('/staff/profile', [StaffController::class, 'updateProfile'], ['auth']);

// =========================================
// ADMIN ROUTES
// =========================================
$router->get('/admin/dashboard', [AdminController::class, 'dashboard'], ['auth']);
$router->get('/admin/users', [AdminController::class, 'users'], ['auth']);
$router->get('/admin/users/create', [AdminController::class, 'createUserPage'], ['auth']);
$router->post('/admin/users/create', [AdminController::class, 'createUser'], ['auth']);
$router->get('/admin/users/edit/{id}', [AdminController::class, 'editUserPage'], ['auth']);
$router->post('/admin/users/update/{id}', [AdminController::class, 'updateUser'], ['auth']);
$router->post('/admin/users/delete/{id}', [AdminController::class, 'deleteUser'], ['auth']);
$router->post('/admin/users/toggle/{id}', [AdminController::class, 'toggleUser'], ['auth']);
$router->post('/admin/users/role/{id}', [AdminController::class, 'changeRole'], ['auth']);
$router->post('/admin/users/reset-password/{id}', [AdminController::class, 'resetPassword'], ['auth']);
$router->get('/admin/audit-log', [AdminController::class, 'auditLog'], ['auth']);
$router->get('/admin/settings', [AdminController::class, 'settings'], ['auth']);
$router->post('/admin/settings', [AdminController::class, 'updateSettings'], ['auth']);
$router->get('/admin/profile', [AdminController::class, 'profile'], ['auth']);
$router->post('/admin/profile', [AdminController::class, 'updateProfile'], ['auth']);
$router->get('/admin/backup', [AdminController::class, 'downloadBackup'], ['auth']);

// =========================================
// WALLET & PAYMENT ROUTES
// =========================================
$router->get('/wallet', [WalletController::class, 'index'], ['auth']);
$router->get('/wallet/deposit', [WalletController::class, 'depositPage'], ['auth']);
$router->post('/wallet/deposit', [WalletController::class, 'initiateDeposit'], ['auth']);
$router->get('/wallet/withdraw', [WalletController::class, 'withdrawPage'], ['auth']);
$router->post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'], ['auth']);
$router->get('/wallet/transactions', [WalletController::class, 'transactions'], ['auth']);
$router->get('/payment/success', [WalletController::class, 'paymentSuccess']);
$router->post('/webhook/chapa', [WalletController::class, 'chapaWebhook']);

// --- Management / Office Head Routes ---
$router->get('/staff/manage-transactions', [AdminController::class, 'manageTransactions'], ['auth']);
$router->post('/staff/transactions/approve/{id}', [AdminController::class, 'approveTransaction'], ['auth']);
$router->post('/staff/transactions/reject/{id}', [AdminController::class, 'rejectTransaction'], ['auth']);
$router->post('/staff/transactions/verify/{id}', [AdminController::class, 'verifyTransaction'], ['auth']);
$router->get('/staff/issues', [AdminController::class, 'manageIssues'], ['auth']);
$router->post('/staff/refunds/approve/{id}', [AdminController::class, 'approveRefund'], ['auth']);
$router->post('/staff/refunds/reject/{id}', [AdminController::class, 'rejectRefund'], ['auth']);
$router->post('/staff/reports/resolve/{id}', [AdminController::class, 'resolveReport'], ['auth']);

// =========================================
// API / AJAX ROUTES
// =========================================
$router->get('/api/notifications', [HomeController::class, 'getNotifications'], ['auth']);
$router->post('/api/notifications/read', [HomeController::class, 'markNotificationRead'], ['auth']);
$router->post('/api/ussd', [UssdController::class, 'handle']);
$router->get('/api/ussd/lookup', [UssdController::class, 'lookupUser']);
$router->get('/api/ussd/sessions', [UssdController::class, 'recentSessions']);
$router->get('/ussd-simulator', [UssdController::class, 'simulator']);

// Dispatch
$router->dispatch();
