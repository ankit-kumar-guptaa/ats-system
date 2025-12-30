<?php 
$pageTitle = 'Analytics - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/admin-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-graph-up"></i> Analytics Dashboard</h2>
            <p class="text-muted mb-0">Comprehensive insights and metrics</p>
        </div>
        <div>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> Print Report
            </button>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-pie-chart-fill"></i> Application Status Overview
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 400px;">
                        <canvas id="analyticsStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-bar-chart-fill"></i> Department-wise Distribution
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 400px;">
                        <canvas id="analyticsDeptChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-12">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-graph-up"></i> 6-Month Application Trend
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 400px;">
                        <canvas id="analyticsTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch and render analytics charts [web:11][web:13][web:14]
fetch('<?php echo BASE_URL; ?>/api/admin/chart-data')
    .then(response => response.json())
    .then(data => {
        // Status Distribution Chart
        new Chart(document.getElementById('analyticsStatusChart'), {
            type: 'pie',
            data: {
                labels: data.statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
                datasets: [{
                    data: data.statusData.map(item => item.count),
                    backgroundColor: [
                        '#667eea', '#f093fb', '#4facfe', '#43e97b',
                        '#fa709a', '#fee140', '#30cfd0', '#a8edea'
                    ],
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 20,
                            font: { size: 13 }
                        }
                    }
                }
            }
        });
        
        // Department Chart
        new Chart(document.getElementById('analyticsDeptChart'), {
            type: 'bar',
            data: {
                labels: data.departmentData.map(item => item.department || 'Other'),
                datasets: [{
                    label: 'Jobs',
                    data: data.departmentData.map(item => item.count),
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
        
        // Trend Chart
        new Chart(document.getElementById('analyticsTrendChart'), {
            type: 'line',
            data: {
                labels: data.monthlyData.map(item => {
                    const date = new Date(item.month + '-01');
                    return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Applications',
                    data: data.monthlyData.map(item => item.count),
                    backgroundColor: 'rgba(67, 233, 123, 0.2)',
                    borderColor: 'rgba(67, 233, 123, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: 'rgba(67, 233, 123, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    });
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
