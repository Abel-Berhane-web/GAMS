<?php require GAMS_ROOT . '/views/partials/head.php'; ?>
<div class="dashboard-layout">
    <?php require GAMS_ROOT . '/views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php $pageTitle = 'Smart Financial Report';
        require GAMS_ROOT . '/views/partials/topbar.php'; ?>
        <div class="page-content">

            <!-- Date Range Filter Toolbar -->
            <div
                style="background: white; border: 1px solid var(--gray-200); border-radius: 8px; padding: 10px 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <form method="GET" action="<?= $appUrl ?>/staff/reports"
                    style="display:flex; flex-wrap:wrap; align-items:center; gap:16px; width:100%;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="font-size:0.85rem; font-weight:600; color:var(--gray-600);">Date Range:</span>
                        <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" required
                            style="border:1px solid var(--gray-300); border-radius:6px; padding:6px 10px; font-size:0.85rem; outline:none;">
                        <span style="color:var(--gray-400); font-size:0.85rem;">to</span>
                        <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" required
                            style="border:1px solid var(--gray-300); border-radius:6px; padding:6px 10px; font-size:0.85rem; outline:none;">
                    </div>
                    <button type="submit" class="btn btn-primary"
                        style="padding:6px 16px; height:auto; font-size:0.85rem;"> Generate</button>

                    <div style="display:flex; gap:8px; margin-left:auto; flex-wrap:wrap;">
                        <button type="submit" name="export" value="csv" class="btn btn-outline"
                            style="padding:6px 12px; height:auto; font-size:0.85rem;">CSV</button>
                        <button type="button" onclick="downloadPDF()" class="btn btn-outline"
                            style="padding:6px 12px; height:auto; font-size:0.85rem; border-color:#ef4444; color:#ef4444;">
                            PDF</button>
                    </div>
                </form>
            </div>

            <?php if (isset($data)): ?>

                <!-- Summary Cards -->
                <div
                    style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:16px; margin-bottom:24px;">
                    <div class="card">
                        <div class="card-body text-center" style="padding:24px 16px;">
                            <div
                                style="font-size:0.7rem; color:var(--gray-500); text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-bottom:8px;">
                                Total Orders</div>
                            <div style="font-size:2rem; font-weight:900; color:var(--gray-900);"><?= $data['orderCount'] ?>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:24px 16px;">
                            <div
                                style="font-size:0.7rem; color:var(--gray-500); text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-bottom:8px;">
                                Total Sales</div>
                            <div style="font-size:1.8rem; font-weight:900; color:var(--gray-900);">
                                <?= number_format($data['totalSales'], 2) ?> <span
                                    style="font-size:0.8rem; font-weight:400; color:var(--gray-500);">ETB</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:24px 16px;">
                            <div
                                style="font-size:0.7rem; color:var(--gray-500); text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-bottom:8px;">
                                Commissions</div>
                            <div style="font-size:1.8rem; font-weight:900; color:#16a34a;">
                                <?= number_format($data['totalComm'], 2) ?> <span
                                    style="font-size:0.8rem; font-weight:400; color:var(--gray-500);">ETB</span>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:24px 16px;">
                            <div
                                style="font-size:0.7rem; color:var(--gray-500); text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-bottom:8px;">
                                Withdrawal Fees</div>
                            <div style="font-size:1.8rem; font-weight:900; color:#16a34a;">
                                <?= number_format($data['withdrawalFees'], 2) ?> <span
                                    style="font-size:0.8rem; font-weight:400; color:var(--gray-500);">ETB</span>
                            </div>
                        </div>
                    </div>
                    <div class="card" style="background:linear-gradient(135deg, #1e40af, #3b82f6); border:none;">
                        <div class="card-body text-center" style="padding:24px 16px;">
                            <div
                                style="font-size:0.7rem; color:rgba(255,255,255,0.7); text-transform:uppercase; letter-spacing:1px; font-weight:700; margin-bottom:8px;">
                                Platform Revenue</div>
                            <div style="font-size:2rem; font-weight:900; color:#fff;">
                                <?= number_format($data['totalRevenue'], 2) ?> <span
                                    style="font-size:0.8rem; font-weight:400; opacity:0.7;">ETB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Platform Stats Bar -->
                <div
                    style="display:grid; grid-template-columns:repeat(auto-fit, minmax(120px,1fr)); gap:12px; margin-bottom:24px;">
                    <div class="card">
                        <div class="card-body text-center" style="padding:16px 8px;">
                            <div
                                style="font-size:0.65rem; color:var(--gray-500); text-transform:uppercase; font-weight:700;">
                                Total Users</div>
                            <div style="font-size:1.4rem; font-weight:800; color:var(--gray-900);">
                                <?= $data['totalUsers'] ?>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:16px 8px;">
                            <div
                                style="font-size:0.65rem; color:var(--gray-500); text-transform:uppercase; font-weight:700;">
                                Farmers</div>
                            <div style="font-size:1.4rem; font-weight:800; color:#16a34a;"><?= $data['totalFarmers'] ?>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:16px 8px;">
                            <div
                                style="font-size:0.65rem; color:var(--gray-500); text-transform:uppercase; font-weight:700;">
                                Buyers</div>
                            <div style="font-size:1.4rem; font-weight:800; color:#2563eb;"><?= $data['totalBuyers'] ?></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:16px 8px;">
                            <div
                                style="font-size:0.65rem; color:var(--gray-500); text-transform:uppercase; font-weight:700;">
                                Products</div>
                            <div style="font-size:1.4rem; font-weight:800; color:#7c3aed;"><?= $data['totalProducts'] ?>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body text-center" style="padding:16px 8px;">
                            <div
                                style="font-size:0.65rem; color:var(--gray-500); text-transform:uppercase; font-weight:700;">
                                Active Products</div>
                            <div style="font-size:1.4rem; font-weight:800; color:#059669;"><?= $data['activeProducts'] ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 1: Sales Trend + Order Status -->
                <div
                    style="display:grid; grid-template-columns:repeat(auto-fit, minmax(400px, 1fr)); gap:20px; margin-bottom:20px;">
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> Daily Sales Trend</h3>
                            <button onclick="downloadChart('chartSalesTrend', 'Daily_Sales_Trend')" class="btn btn-outline"
                                style="padding:4px 8px; font-size:0.75rem; height:auto;"> Export</button>
                        </div>
                        <div class="card-body">
                            <div style="position:relative; height:260px;"><canvas id="chartSalesTrend"></canvas></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> Orders by Status</h3>
                            <button onclick="downloadChart('chartOrderStatus', 'Orders_by_Status')" class="btn btn-outline"
                                style="padding:4px 8px; font-size:0.75rem; height:auto;"> Export</button>
                        </div>
                        <div class="card-body">
                            <div style="position:relative; height:260px;"><canvas id="chartOrderStatus"></canvas></div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 2: Category Sales + User Roles -->
                <div
                    style="display:grid; grid-template-columns:repeat(auto-fit, minmax(400px, 1fr)); gap:20px; margin-bottom:20px;">
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> Sales by Category</h3>
                            <button onclick="downloadChart('chartCategory', 'Sales_by_Category')" class="btn btn-outline"
                                style="padding:4px 8px; font-size:0.75rem; height:auto;"> Export</button>
                        </div>
                        <div class="card-body">
                            <div style="position:relative; height:260px;"><canvas id="chartCategory"></canvas></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> User Role Distribution</h3>
                            <button onclick="downloadChart('chartUserRoles', 'User_Role_Distribution')"
                                class="btn btn-outline" style="padding:4px 8px; font-size:0.75rem; height:auto;">
                                Export</button>
                        </div>
                        <div class="card-body">
                            <div style="position:relative; height:260px;"><canvas id="chartUserRoles"></canvas></div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 3: Top Products + Top Farmers -->
                <div
                    style="display:grid; grid-template-columns:repeat(auto-fit, minmax(400px, 1fr)); gap:20px; margin-bottom:20px;">
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> Top Products by Revenue</h3>
                            <button onclick="downloadChart('chartTopProducts', 'Top_Products')" class="btn btn-outline"
                                style="padding:4px 8px; font-size:0.75rem; height:auto;"> Export</button>
                        </div>
                        <?php $prodHeight = max(150, count($data['topProducts']) * 40 + 60); ?>
                        <div class="card-body">
                            <div style="position:relative; height:<?= $prodHeight ?>px;"><canvas
                                    id="chartTopProducts"></canvas></div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                            <h3 class="card-title"> Top Farmers by Earnings</h3>
                            <button onclick="downloadChart('chartTopFarmers', 'Top_Farmers')" class="btn btn-outline"
                                style="padding:4px 8px; font-size:0.75rem; height:auto;"> Export</button>
                        </div>
                        <?php $farmerHeight = max(150, count($data['topFarmers']) * 40 + 60); ?>
                        <div class="card-body">
                            <div style="position:relative; height:<?= $farmerHeight ?>px;"><canvas
                                    id="chartTopFarmers"></canvas></div>
                        </div>
                    </div>
                </div>

                <!-- User Growth Chart -->
                <div class="card mb-4">
                    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <h3 class="card-title"> User Registration Trend</h3>
                        <button onclick="downloadChart('chartUserGrowth', 'User_Registration_Trend')"
                            class="btn btn-outline" style="padding:4px 8px; font-size:0.75rem; height:auto;">
                            Export</button>
                    </div>
                    <div class="card-body">
                        <div style="position:relative; height:180px;"><canvas id="chartUserGrowth"></canvas></div>
                    </div>
                </div>

                <!-- Order Table -->
                <div class="card">
                    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <h3 class="card-title"> Order Breakdown (<?= count($data['orders']) ?>)</h3>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Order #</th>
                                    <th>Product</th>
                                    <th>Buyer & Farmer</th>
                                    <th style="text-align:right;">Amount</th>
                                    <th style="text-align:right;">Commission</th>
                                    <th style="text-align:right;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($data['orders'])): ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:40px; color:var(--gray-500);">No sales
                                            found in this period.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($data['orders'] as $o): ?>
                                        <tr>
                                            <td class="text-sm text-muted"><?= date('M d, Y', strtotime($o['created_at'])) ?></td>
                                            <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                                            <td><?= htmlspecialchars($o['product_name']) ?></td>
                                            <td class="text-sm">
                                                <div style="margin-bottom:2px;"><span class="text-muted">B:</span>
                                                    <?= htmlspecialchars($o['buyer_name']) ?></div>
                                                <div><span class="text-muted">F:</span> <?= htmlspecialchars($o['farmer_name']) ?>
                                                </div>
                                            </td>
                                            <td style="text-align:right; font-weight:700;">
                                                <?= number_format($o['total_amount'], 2) ?>
                                            </td>
                                            <td style="text-align:right; color:#16a34a; font-weight:600;">
                                                +<?= number_format($o['buyer_commission'] + $o['farmer_commission'], 2) ?></td>
                                            <td style="text-align:right;"><span
                                                    class="badge badge-<?= $o['status'] === 'delivered' ? 'success' : 'blue' ?>"><?= ucfirst($o['status']) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<?php if (isset($data)): ?>
    <script>
        // Color palette
        const colors = ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4', '#f97316'];
        const colorsBg = ['rgba(59,130,246,0.15)', 'rgba(34,197,94,0.15)', 'rgba(245,158,11,0.15)', 'rgba(239,68,68,0.15)', 'rgba(139,92,246,0.15)', 'rgba(236,72,153,0.15)', 'rgba(6,182,212,0.15)', 'rgba(249,115,22,0.15)'];

        const statusColors = {
            'pending': '#f59e0b', 'confirmed': '#3b82f6', 'delivered': '#22c55e',
            'received': '#06b6d4', 'cancelled': '#ef4444', 'disputed': '#8b5cf6'
        };

        // Default chart config
        Chart.defaults.font.family = "'Inter', 'Segoe UI', sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.plugins.legend.labels.usePointStyle = true;

        // 1. Daily Sales Trend
        const salesData = <?= json_encode($data['dailySales']) ?>;
        new Chart(document.getElementById('chartSalesTrend'), {
            type: 'line',
            data: {
                labels: salesData.map(d => d.sale_date),
                datasets: [{
                    label: 'Revenue (ETB)',
                    data: salesData.map(d => parseFloat(d.total)),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6',
                }, {
                    label: 'Orders',
                    data: salesData.map(d => parseInt(d.order_count)),
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.1)',
                    fill: false,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 3,
                    yAxisID: 'y1',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'ETB' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Orders' } }
                }
            }
        });

        // 2. Orders by Status
        const statusData = <?= json_encode($data['ordersByStatus']) ?>;
        new Chart(document.getElementById('chartOrderStatus'), {
            type: 'doughnut',
            data: {
                labels: statusData.map(d => d.status.charAt(0).toUpperCase() + d.status.slice(1)),
                datasets: [{
                    data: statusData.map(d => parseInt(d.cnt)),
                    backgroundColor: statusData.map(d => statusColors[d.status] || '#94a3b8'),
                    borderWidth: 2, borderColor: '#fff',
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '60%' }
        });

        // 3. Sales by Category
        const catData = <?= json_encode($data['salesByCategory']) ?>;
        new Chart(document.getElementById('chartCategory'), {
            type: 'bar',
            data: {
                labels: catData.map(d => d.category || 'Uncategorized'),
                datasets: [{
                    label: 'Revenue (ETB)',
                    data: catData.map(d => parseFloat(d.total)),
                    backgroundColor: colors,
                    borderRadius: 8, borderSkipped: false,
                    maxBarThickness: 50
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // 4. User Role Distribution
        const roleData = <?= json_encode($data['usersByRole']) ?>;
        const roleColors = { 'farmer': '#22c55e', 'buyer': '#3b82f6', 'admin': '#ef4444', 'office_head': '#f59e0b', 'staff': '#8b5cf6' };
        new Chart(document.getElementById('chartUserRoles'), {
            type: 'doughnut',
            data: {
                labels: roleData.map(d => d.role.charAt(0).toUpperCase() + d.role.replace('_', ' ').slice(1)),
                datasets: [{
                    data: roleData.map(d => parseInt(d.cnt)),
                    backgroundColor: roleData.map(d => roleColors[d.role] || '#94a3b8'),
                    borderWidth: 2, borderColor: '#fff',
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '55%' }
        });

        // 5. Top Products
        const prodData = <?= json_encode($data['topProducts']) ?>;
        new Chart(document.getElementById('chartTopProducts'), {
            type: 'bar',
            data: {
                labels: prodData.map(d => d.name),
                datasets: [{
                    label: 'Revenue (ETB)',
                    data: prodData.map(d => parseFloat(d.revenue)),
                    backgroundColor: ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6'],
                    borderRadius: 8, borderSkipped: false,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // 6. Top Farmers
        const farmerData = <?= json_encode($data['topFarmers']) ?>;
        new Chart(document.getElementById('chartTopFarmers'), {
            type: 'bar',
            data: {
                labels: farmerData.map(d => d.full_name),
                datasets: [{
                    label: 'Earnings (ETB)',
                    data: farmerData.map(d => parseFloat(d.earnings)),
                    backgroundColor: ['#22c55e', '#16a34a', '#15803d', '#166534', '#14532d'],
                    borderRadius: 8, borderSkipped: false,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // 7. User Growth
        const growthData = <?= json_encode($data['userGrowth']) ?>;
        new Chart(document.getElementById('chartUserGrowth'), {
            type: 'bar',
            data: {
                labels: growthData.map(d => d.reg_date),
                datasets: [{
                    label: 'New Users',
                    data: growthData.map(d => parseInt(d.cnt)),
                    backgroundColor: 'rgba(59,130,246,0.6)',
                    borderColor: '#3b82f6',
                    borderWidth: 1, borderRadius: 6,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // ===== PDF DOWNLOAD =====
        function downloadPDF() {
            window.print();
        }

        // ===== CHART IMAGE DOWNLOAD =====
        function downloadChart(canvasId, name) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;

            // Create a temporary canvas to draw a white background (since chart.js canvas is transparent)
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = canvas.width;
            tempCanvas.height = canvas.height;
            const ctx = tempCanvas.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
            ctx.drawImage(canvas, 0, 0);

            const link = document.createElement('a');
            link.download = name + '.png';
            link.href = tempCanvas.toDataURL('image/png', 1.0);
            link.click();
        }
    </script>

    <style>
        @media print {

            .sidebar,
            .topbar,
            form,
            .btn,
            .phone-actions,
            .navbar {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .dashboard-layout {
                display: block !important;
            }

            .card {
                break-inside: avoid;
                page-break-inside: avoid;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

            canvas {
                max-height: 250px !important;
            }
        }
    </style>
<?php endif; ?>

</body>

</html>