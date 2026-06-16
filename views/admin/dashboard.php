<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Admin Dashboard';
        require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- Hero Stats Section -->
            <div class="dashboard-hero" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="hero-balance-section" style="border-right-color: rgba(255,255,255,0.1);">
                    <div class="balance-label">Total Platform Users</div>
                    <div class="balance-value"><?= $stats['total_users'] ?></div>
                    <div class="balance-sub" style="color: var(--green-500);">+<?= $stats['new_today'] ?? 0 ?> Active
                        today</div>
                    <div style="margin-top: 30px; display: flex; gap: 15px;">
                        <a href="<?= $appUrl ?>/admin/users" class="btn btn-primary"
                            style="background: var(--primary);">Manage Users</a>
                        <a href="<?= $appUrl ?>/admin/audit-log" class="btn btn-outline"
                            style="border-color: white; color: white;">Audit Logs</a>
                    </div>
                </div>
                <div class="hero-stats-section">
                    <div class="hero-stats-title">
                        <span>SYSTEM HEALTH</span>
                        <span class="badge badge-green"
                            style="background: rgba(34,197,94,0.2); color: #22c55e;">ONLINE</span>
                    </div>
                    <div class="grid-2" style="gap: 15px;">
                        <div style="padding: 15px; background: rgba(255,255,255,0.05); border-radius: var(--radius);">
                            <div style="font-size: 1.5rem; font-weight: 800;"><?= $stats['farmers'] ?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">FARMERS</div>
                        </div>
                        <div style="padding: 15px; background: rgba(255,255,255,0.05); border-radius: var(--radius);">
                            <div style="font-size: 1.5rem; font-weight: 800;"><?= $stats['buyers'] ?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">BUYERS</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Left Column: User Growth -->
                <div class="grid-section">
                    <div class="content-card mb-4">
                        <div class="card-title-premium">USER REGISTRATIONS (LAST 7 DAYS)</div>
                        <div class="chart-container">
                            <canvas id="registrationsChart"></canvas>
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="card-title-premium">
                            <span>LATEST PRODUCTS</span>
                            <a href="<?= $appUrl ?>/products" style="font-size: 0.8rem; color: var(--primary);">View
                                All</a>
                        </div>
                        <div class="table-wrapper">
                            <table class="table-standard">
                                <thead>
                                    <tr>
                                        <th>PRODUCT</th>
                                        <th>FARMER</th>
                                        <th>PRICE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ((is_array($recentProducts) ? $recentProducts : []) as $p): ?>
                                        <tr>
                                            <td class="font-semibold"><?= htmlspecialchars($p['name']) ?></td>
                                            <td><?= htmlspecialchars($p['farmer_name']) ?></td>
                                            <td class="font-bold" style="color: var(--primary);">
                                                <?= number_format($p['price'], 2) ?> ETB</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Activity & Quick Actions -->
                <div class="grid-section">
                    <div class="content-card mb-4">
                        <div class="card-title-premium">RECENT ACTIVITY</div>
                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            <?php foreach ((is_array($recentLogs) ? $recentLogs : []) as $l): ?>
                                <div
                                    style="display: flex; gap: 12px; align-items: flex-start; padding-bottom: 12px; border-bottom: 1px solid var(--gray-100);">
                                    <div
                                        style="width: 8px; height: 8px; border-radius: 50%; background: var(--primary); margin-top: 6px;">
                                    </div>
                                    <div>
                                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--gray-900);">
                                            <?= htmlspecialchars($l['full_name'] ?? 'System') ?></div>
                                        <div style="font-size: 0.8rem; color: var(--gray-600);"><?= $l['action'] ?></div>
                                        <div style="font-size: 0.75rem; color: var(--gray-400);">
                                            <?= date('H:i, M d', strtotime($l['created_at'])) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="<?= $appUrl ?>/admin/audit-log" class="btn btn-primary"
                            style="width: 100%; margin-top: 20px; font-size: 0.85rem;">View Full Log</a>
                    </div>

                    <div class="content-card" style="background: var(--primary-dark); color: white;">
                        <div class="card-title-premium" style="color: white;">SYSTEM SETTINGS</div>
                        <div style="display: flex; flex-direction: column; gap: 10px;">

                            <a href="<?= $appUrl ?>/admin/audit-log"
                                style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: rgba(255,255,255,0.05); border-radius: var(--radius);">
                                <span style="font-size: 0.9rem;">Security Audit</span>
                                <?= icon('profile', 16) ?>
                            </a>
                            <a href="<?= $appUrl ?>/admin/backup"
                                style="display: flex; align-items: center; justify-content: space-between; padding: 12px; background: rgba(255,255,255,0.1); border-radius: var(--radius); border: 1px solid rgba(255,255,255,0.2);">
                                <span style="font-size: 0.9rem; font-weight: bold;">Download Database Backup</span>
                                ⬇️
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const chartData = <?= json_encode(is_array($chartData) ? $chartData : []) ?>;
    const labels = chartData.map(d => d.date);
    const data = chartData.map(d => d.count);
    new Chart(document.getElementById('registrationsChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'New Users',
                data: data,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
</body>

</html>