<?php
$sa = $sidebarActive ?? '';
$role = $currentUser['role'] ?? '';
$profileFolder = $role;
if ($role === 'office_head')
    $profileFolder = 'staff';
?>
<aside class="sidebar" id="sidebar">
    <script>
        if (window.innerWidth > 768 && localStorage.getItem('sidebar-collapsed') === 'true') {
            document.getElementById('sidebar').classList.add('collapsed');
        }
    </script>
    <div class="sidebar-brand-logout" style="justify-content: space-between;">
        <a href="<?= $appUrl ?>/" class="sidebar-brand-text"
            style="text-decoration: none; display: flex; align-items: center; gap: 10px;">
            <div class="sidebar-brand-icon">G</div>
        </a>
        <button class="internal-toggle" onclick="toggleSidebar()">
            <?= icon('menu', 20) ?>
        </button>
    </div>

    <nav class="sidebar-menu" style="margin-top: 20px;">


        <?php if ($role === 'admin'): ?>
            <a href="<?= $appUrl ?>/admin/dashboard" class="sidebar-link <?= $sa === 'dashboard' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('dashboard') ?></span> <?= $t['dashboard'] ?></a>
            <a href="<?= $appUrl ?>/admin/users" class="sidebar-link <?= $sa === 'users' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('users') ?></span> <?= $t['manage_users'] ?></a>
            <a href="<?= $appUrl ?>/admin/audit-log" class="sidebar-link <?= $sa === 'audit' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('audit') ?></span> <?= $t['audit_log'] ?></a>
        <?php elseif ($role === 'staff' || $role === 'office_head'): ?>
            <a href="<?= $appUrl ?>/staff/dashboard" class="sidebar-link <?= $sa === 'dashboard' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('dashboard') ?></span> <?= $t['dashboard'] ?></a>
            <a href="<?= $appUrl ?>/staff/verify-farmers" class="sidebar-link <?= $sa === 'verify' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('verify') ?></span> <?= $t['verify_farmers'] ?></a>
            <a href="<?= $appUrl ?>/staff/manage-transactions"
                class="sidebar-link <?= $sa === 'transactions' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('transactions') ?></span> Transactions</a>
            <a href="<?= $appUrl ?>/staff/daily-prices" class="sidebar-link <?= $sa === 'prices' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('prices') ?></span> <?= $t['daily_prices'] ?></a>
            <a href="<?= $appUrl ?>/staff/users" class="sidebar-link <?= $sa === 'users' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('users') ?></span> Users</a>
            <a href="<?= $appUrl ?>/staff/commission" class="sidebar-link <?= $sa === 'commission' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('commission') ?></span> <?= $t['commission_rate'] ?></a>
            <a href="<?= $appUrl ?>/staff/office-wallet"
                class="sidebar-link <?= $sa === 'office-wallet' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('office') ?></span> <?= $t['office_wallet'] ?></a>
            <a href="<?= $appUrl ?>/staff/shipping-zones"
                class="sidebar-link <?= $sa === 'shipping-zones' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('truck') ?></span> Shipping Zones</a>
            <a href="<?= $appUrl ?>/staff/deliveries" class="sidebar-link <?= $sa === 'deliveries' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('truck') ?></span> Deliveries</a>
            <a href="<?= $appUrl ?>/staff/issues" class="sidebar-link <?= $sa === 'issues' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('flag') ?></span> Issues & Helpdesk</a>
            <a href="<?= $appUrl ?>/staff/reports" class="sidebar-link <?= $sa === 'reports' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('reports') ?></span> <?= $t['reports'] ?></a>
        <?php elseif ($role === 'farmer'): ?>
            <a href="<?= $appUrl ?>/farmer/dashboard" class="sidebar-link <?= $sa === 'dashboard' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('dashboard') ?></span> <?= $t['dashboard'] ?></a>
            <a href="<?= $appUrl ?>/farmer/products" class="sidebar-link <?= $sa === 'products' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('products') ?></span> <?= $t['my_products'] ?></a>
            <a href="<?= $appUrl ?>/farmer/orders" class="sidebar-link <?= $sa === 'orders' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('orders') ?></span> <?= $t['orders'] ?></a>
            <a href="<?= $appUrl ?>/wallet" class="sidebar-link <?= $sa === 'wallet' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('wallet') ?></span> <?= $t['wallet'] ?></a>
            <a href="<?= $appUrl ?>/farmer/transactions"
                class="sidebar-link <?= $sa === 'transactions' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('transactions') ?></span> <?= $t['transactions'] ?></a>
        <?php elseif ($role === 'buyer'): ?>
            <a href="<?= $appUrl ?>/buyer/dashboard" class="sidebar-link <?= $sa === 'dashboard' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('dashboard') ?></span> <?= $t['dashboard'] ?></a>
            <a href="<?= $appUrl ?>/buyer/browse" class="sidebar-link <?= $sa === 'browse' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('browse') ?></span> <?= $t['browse_products'] ?></a>
            <a href="<?= $appUrl ?>/buyer/cart" class="sidebar-link <?= $sa === 'cart' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('cart') ?></span>
                <?= $t['cart'] ?>    <?php if (isset($cartCount) && $cartCount > 0): ?><span
                        class="sidebar-badge"><?= $cartCount ?></span><?php endif; ?></a>
            <a href="<?= $appUrl ?>/buyer/orders" class="sidebar-link <?= $sa === 'orders' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('orders') ?></span> <?= $t['my_orders'] ?></a>
            <a href="<?= $appUrl ?>/wallet" class="sidebar-link <?= $sa === 'wallet' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('wallet') ?></span> <?= $t['wallet'] ?></a>
            <a href="<?= $appUrl ?>/buyer/transactions"
                class="sidebar-link <?= $sa === 'transactions' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('transactions') ?></span> <?= $t['transactions'] ?></a>
            <a href="<?= $appUrl ?>/buyer/report" class="sidebar-link <?= $sa === 'report' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('flag') ?></span> Report Problem</a>
        <?php endif; ?>



        <?php if ($role === 'staff' || $role === 'office_head'): ?>
            <a href="<?= $appUrl ?>/staff/settings" class="sidebar-link <?= $sa === 'settings' ? 'active' : '' ?>"><span
                    class="icon"><?= icon('settings') ?></span> <?= $t['settings'] ?></a>
        <?php endif; ?>

    </nav>

    <div class="sidebar-footer">
        <form action="<?= $appUrl ?>/logout" method="POST">
            <?= $csrf ?? '' ?>
            <button type="submit" class="btn-logout-sidebar">
                <?= icon('logout') ?> <?= $t['logout'] ?>
            </button>
        </form>
    </div>
</aside>