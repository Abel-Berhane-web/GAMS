<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = $t['dashboard']; require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">
            <!-- Hero Section -->
            <div class="dashboard-hero" style="background: linear-gradient(135deg, #1b4332 0%, #059669 100%);">
                <div class="hero-balance-section">
                    <div class="balance-label">Office Wallet Balance</div>
                    <div class="balance-value"><?= number_format(($stats['revenue'] ?? 0), 2) ?> <span style="font-size: 1.5rem; opacity: 0.8;">ETB</span></div>
                    <div class="balance-sub">Commissions + Withdrawal Fees</div>
                    <div style="margin-top: 30px; display: flex; gap: 15px;">
                        <a href="<?=$appUrl?>/staff/withdraw" class="btn btn-primary" style="background: var(--white); color: var(--primary-dark);">Withdraw Money</a>
                        <a href="<?=$appUrl?>/staff/verify-farmers" class="btn btn-outline" style="border-color: white; color: white;">Pending Verifications (<?=$stats['pending_farmers']?>)</a>
                    </div>
                </div>
                <div class="hero-stats-section">
                    <div class="hero-stats-title">
                        <span>MARKET SUMMARY</span>
                        <a href="#" style="font-size: 0.8rem; opacity: 0.8; text-decoration: underline;">Filter</a>
                    </div>
                    <div class="grid-2" style="gap: 15px;">
                        <div style="padding: 15px; background: rgba(255,255,255,0.05); border-radius: var(--radius);">
                            <div style="font-size: 1.5rem; font-weight: 800;"><?=$stats['orders']?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">PLATFORM ORDERS</div>
                        </div>
                        <div style="padding: 15px; background: rgba(255,255,255,0.05); border-radius: var(--radius);">
                            <div style="font-size: 1.5rem; font-weight: 800;"><?=$stats['farmers']?></div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">TOTAL FARMERS</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Left Column: Revenue Chart -->
                <div class="grid-section">
                    <div class="content-card mb-4">
                        <div class="card-title-premium">PLATFORM REVENUE (LAST 7 DAYS)</div>
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>

                    <div class="content-card">
                        <div class="card-title-premium">RECENT TRANSACTIONS</div>
                        <div class="table-wrapper">
                            <table class="table-standard">
                                <thead>
                                    <tr>
                                        <th>ORDER</th>
                                        <th>FARMER</th>
                                        <th>COMMISSION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach(array_slice((is_array($recentOrders) ? $recentOrders : []), 0, 4) as $o): ?>
                                    <tr>
                                        <td class="font-semibold">#<?=$o['order_number']?></td>
                                        <td><?=htmlspecialchars($o['farmer_name'])?></td>
                                        <td class="font-bold" style="color: var(--primary);"><?=number_format($o['buyer_commission'] + $o['farmer_commission'], 2)?> ETB</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Quick Stats -->
                <div class="grid-section">
                    <div class="content-card mb-4">
                        <div class="card-title-premium">QUICK STATS</div>
                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="color: var(--gray-600); font-size: 0.9rem;">Verified Farmers</div>
                                <div style="font-weight: 800; color: var(--primary);"><?= $stats['farmers'] - $stats['pending_farmers'] ?></div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="color: var(--gray-600); font-size: 0.9rem;">Total Buyers</div>
                                <div style="font-weight: 800; color: var(--primary);"><?= $stats['buyers'] ?></div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="color: var(--gray-600); font-size: 0.9rem;">Active Listings</div>
                                <div style="font-weight: 800; color: var(--primary);"><?= $stats['products'] ?></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            </div>
        </div>
    </div>
</div>
<script>
const chartData = <?=json_encode(is_array($chartData) ? $chartData : [])?>;
const labels = chartData.map(d => d.date);
const data = chartData.map(d => parseFloat(d.total));
const ctx = document.getElementById('revenueChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(45, 106, 79, 0.4)');
gradient.addColorStop(1, 'rgba(45, 106, 79, 0)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Revenue (ETB)',
            data: data,
            borderColor: '#2d6a4f',
            backgroundColor: gradient,
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#2d6a4f',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1b4332',
                titleColor: '#fff',
                bodyColor: '#fff',
                padding: 12,
                borderRadius: 10,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                ticks: { color: '#64748b', font: { weight: '600' } }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#64748b', font: { weight: '600' } }
            }
        }
    }
});
</script>
</body></html>
