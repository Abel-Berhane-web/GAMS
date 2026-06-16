<nav class="navbar">
    <div class="navbar-inner">
        <a href="<?= $appUrl ?>/" class="navbar-brand">
            <div>GAMS</div>
        </a>

        <!-- Hamburger Toggle Button -->
        <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle Navigation">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <line x1="3" y1="12" x2="21" y2="12" id="navLine1" />
                <line x1="3" y1="6" x2="21" y2="6" id="navLine2" />
                <line x1="3" y1="18" x2="21" y2="18" id="navLine3" />
            </svg>
        </button>

        <!-- Navbar Menu Container -->
        <div class="navbar-menu" id="navbarMenu">
            <ul class="navbar-nav">
                <li><a href="<?= $appUrl ?>/"
                        class="<?= ($_SERVER['REQUEST_URI'] == '/GAMS/' || $_SERVER['REQUEST_URI'] == '/GAMS') ? 'active' : '' ?>"><?= $t['home'] ?></a>
                </li>
                <li><a href="<?= $appUrl ?>/products"><?= $t['products'] ?></a></li>
                <li><a href="<?= $appUrl ?>/daily-prices"><?= $t['daily_prices'] ?? 'Daily Prices' ?></a></li>
                <li><a href="<?= $appUrl ?>/ussd-simulator">USSD</a></li>
                <li><a href="<?= $appUrl ?>/about"><?= $t['about'] ?></a></li>
            </ul>
            <div class="navbar-actions flex items-center gap-2">
                <div class="lang-switch">
                    <a href="?lang=en" class="lang-btn <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
                    <a href="?lang=am" class="lang-btn <?= $lang === 'am' ? 'active' : '' ?>">አማ</a>
                </div>
                <?php if ($currentUser): ?>
                    <div class="user-menu">
                        <div class="user-avatar"><?= strtoupper(substr($currentUser['full_name'], 0, 1)) ?></div>
                        <div class="user-dropdown">
                            <div class="user-dropdown-header">
                                <div class="user-dropdown-name"><?= htmlspecialchars($currentUser['full_name']) ?></div>
                                <div class="user-dropdown-role"><?= $t[$currentUser['role']] ?? $currentUser['role'] ?></div>
                            </div>
                            <?php
                            $dashMap = ['admin' => '/admin/dashboard', 'office_head' => '/staff/dashboard', 'staff' => '/staff/dashboard', 'farmer' => '/farmer/dashboard', 'buyer' => '/buyer/dashboard'];
                            $dashUrl = $dashMap[$currentUser['role']] ?? '/';
                            ?>
                            <a href="<?= $appUrl . $dashUrl ?>">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1" />
                                    <rect x="14" y="3" width="7" height="7" rx="1" />
                                    <rect x="3" y="14" width="7" height="7" rx="1" />
                                    <rect x="14" y="14" width="7" height="7" rx="1" />
                                </svg>
                                <?= $t['dashboard'] ?>
                            </a>
                            <?php if ($currentUser['role'] !== 'admin'): ?>
                            <a href="<?= $appUrl ?>/wallet">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <path d="M16 12h.01" />
                                </svg>
                                <?= $t['wallet'] ?>
                            </a>
                            <?php endif; ?>
                            <div class="divider"></div>
                            <a href="<?= $appUrl ?>/logout" class="logout">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                <?= $t['logout'] ?>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= $appUrl ?>/login" class="btn btn-outline btn-sm" style="height: 36px; display: inline-flex; align-items: center; justify-content: center;"><?= $t['login'] ?></a>
                    <a href="<?= $appUrl ?>/register" class="btn btn-primary btn-sm" style="height: 36px; display: inline-flex; align-items: center; justify-content: center;"><?= $t['register'] ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        color: var(--primary-dark);
    }
    
    .navbar-menu {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-grow: 1;
        margin-left: 48px;
    }

    @media (max-width: 768px) {
        .navbar-toggle {
            display: block;
        }

        .navbar-inner {
            position: relative;
            flex-wrap: wrap;
        }

        .navbar-menu {
            display: none;
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            background: white;
            padding: 16px 0;
            margin-left: 0;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            margin-top: 15px;
        }

        .navbar-menu.active {
            display: flex;
        }

        .navbar-nav {
            flex-direction: column;
            width: 100%;
            gap: 12px;
            margin-bottom: 20px;
            padding-left: 0;
        }

        .navbar-nav li {
            width: 100%;
        }

        .navbar-nav a {
            display: block;
            width: 100%;
            padding: 10px 0;
            font-size: 1.05rem;
            border-bottom: 1px solid var(--gray-100);
        }

        .navbar-actions {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .lang-switch {
            justify-content: center;
            width: 100%;
        }

        .navbar-actions .btn {
            width: 100%;
            text-align: center;
            justify-content: center;
        }

        .user-menu {
            width: 100%;
        }

        .user-avatar {
            margin: 0 auto 10px;
        }

        .user-dropdown {
            position: static;
            width: 100%;
            box-shadow: none;
            border: 1px solid var(--gray-100);
            display: flex;
            padding: 10px;
            background: var(--gray-50);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('navbarToggle');
        const menu = document.getElementById('navbarMenu');
        
        if (toggle && menu) {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                menu.classList.toggle('active');
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (menu.classList.contains('active') && !menu.contains(e.target) && !toggle.contains(e.target)) {
                    menu.classList.remove('active');
                }
            });
        }
    });
</script>