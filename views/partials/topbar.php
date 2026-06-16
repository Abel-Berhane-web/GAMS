<?php
// Fetch unread notification count
$_notifCount = 0;
$_notifications = [];
if (Session::isLoggedIn()) {
    $db = Database::getInstance();
    $_notifCount = $db->count('notifications', 'user_id = ? AND is_read = 0', [Session::userId()]);
    $_notifications = $db->fetchAll("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 10", [Session::userId()]);
}
?>
<header class="premium-topbar">
    <div class="flex items-center gap-2">
        <button class="sidebar-toggle mobile-only-toggle" onclick="toggleSidebar()">
            <?= icon('menu', 20) ?>
        </button>
        <div class="welcome-msg">
            Hello <span><?= htmlspecialchars($currentUser['full_name'] ?? 'User') ?></span>
        </div>
    </div>

    <div class="topbar-right">
        <?php if ($currentUser && $currentUser['role'] === 'buyer'): ?>
            <div class="cart-wrapper" style="position:relative;">

                <a href="<?= $appUrl ?>/buyer/cart" class="notif-btn"
                    style="background:var(--white); border:none; width:40px; height:40px; border-radius:50%; box-shadow:var(--shadow); display:flex; align-items:center; justify-content:center; cursor:pointer; color: var(--gray-700); text-decoration: none;">
                    <?= icon('cart', 20) ?>
                    <?php $cartCount = Session::cartCount();
                    if ($cartCount > 0): ?><span class="notif-badge"
                            style="background: var(--primary);"><?= $cartCount ?></span><?php endif; ?>
                </a>
            </div>
        <?php endif; ?>

        <div class="notif-wrapper" style="position:relative;">
            <button class="notif-btn" onclick="document.getElementById('notifDrop').classList.toggle('show')"
                style="background:var(--white); border:none; width:40px; height:40px; border-radius:50%; box-shadow:var(--shadow); display:flex; align-items:center; justify-content:center; cursor:pointer; color: var(--gray-700);">
                <?= icon('bell', 20) ?>
                <?php if ($_notifCount > 0): ?><span
                        class="notif-badge"><?= $_notifCount > 9 ? '9+' : $_notifCount ?></span><?php endif; ?>
            </button>
            <div class="notif-dropdown" id="notifDrop">
                <div class="notif-header"><span class="font-semibold">Notifications</span><?php if ($_notifCount): ?><span
                            class="text-xs text-muted"><?= $_notifCount ?> new</span><?php endif; ?></div>
                <div class="notif-list">
                    <?php if (empty($_notifications)): ?>
                        <div class="notif-empty">No notifications</div>
                    <?php else:
                        foreach ($_notifications as $n): ?>
                            <a href="<?= $appUrl . ($n['link'] ?? '#') ?>"
                                class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>" onclick="markRead(<?= $n['id'] ?>)">
                                <div class="notif-dot <?= $n['type'] ?>"></div>
                                <div>
                                    <div class="notif-title"><?= htmlspecialchars($n['title']) ?></div>
                                    <div class="notif-msg"><?= htmlspecialchars($n['message']) ?></div>
                                    <div class="notif-time"><?= date('M d, H:i', strtotime($n['created_at'])) ?></div>
                                </div>
                            </a>
                        <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <div class="lang-switch">
            <a href="?lang=en" class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
            <a href="?lang=am" class="lang-btn <?= $lang === 'am' ? 'active' : '' ?>">AM</a>
        </div>

        <?php if ($currentUser): ?>
            <div class="user-menu" style="margin-left: 10px;">
                <div class="user-avatar"><?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?></div>
                <div class="user-dropdown">
                    <div class="user-dropdown-header">
                        <div class="user-dropdown-name"><?= htmlspecialchars($currentUser['full_name']) ?></div>
                        <div class="user-dropdown-role"><?= $t[$currentUser['role']] ?? $currentUser['role'] ?></div>
                    </div>
                    <a
                        href="<?= $appUrl ?>/<?= $currentUser['role'] === 'office_head' ? 'staff' : $currentUser['role'] ?>/profile">
                        <?= icon('profile', 16) ?>
                        <?= $t['profile'] ?? 'Profile' ?>
                    </a>
                    <div class="divider"></div>
                    <a href="<?= $appUrl ?>/logout" class="logout">
                        <?= icon('logout', 16) ?>
                        <?= $t['logout'] ?? 'Logout' ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</header>
<script>
    /**
     * Global Sidebar Toggle Handler
     */
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        const isDesktop = window.innerWidth > 768;

        if (isDesktop) {
            // Desktop logic: Toggle collapsed rail
            sidebar.classList.remove('show');
            const isNowCollapsed = sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebar-collapsed', isNowCollapsed);
            console.log('Sidebar collapsed:', isNowCollapsed);
        } else {
            // Mobile logic: Toggle full visibility
            sidebar.classList.remove('collapsed');
            const isNowShowing = sidebar.classList.toggle('show');
            console.log('Sidebar showing:', isNowShowing);
        }
    }

    /**
     * Initialize Sidebar State
     */
    function initSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        const isDesktop = window.innerWidth > 768;
        const wasCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';

        if (isDesktop) {
            if (wasCollapsed) {
                sidebar.classList.add('collapsed');
            }
        } else {
            sidebar.classList.remove('collapsed');
            sidebar.classList.remove('show');
        }
    }

    // Attach listeners
    document.addEventListener('DOMContentLoaded', initSidebar);
    window.addEventListener('resize', initSidebar);

    /**
     * Global Click Handler for Dropdowns and Mobile Sidebar
     */
    document.addEventListener('click', function (e) {
        // 1. Handle Notification Dropdown
        if (!e.target.closest('.notif-wrapper')) {
            document.getElementById('notifDrop')?.classList.remove('show');
        }

        // 2. Handle Mobile Sidebar Auto-Close
        if (window.innerWidth <= 768) {
            const sidebar = document.getElementById('sidebar');
            // If sidebar is showing and click is outside sidebar AND outside any toggle button
            if (sidebar?.classList.contains('show')) {
                if (!e.target.closest('#sidebar') && !e.target.closest('.sidebar-toggle') && !e.target.closest('.internal-toggle')) {
                    sidebar.classList.remove('show');
                }
            }
        }
    });

    function markRead(id) { fetch('<?= $appUrl ?>/api/notifications/read', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'id=' + id + '&csrf_token=<?= Session::csrfToken() ?>' }); }
</script>