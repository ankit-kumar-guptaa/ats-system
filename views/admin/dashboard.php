<?php 
$pageTitle = 'Admin Dashboard - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/admin-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
        </div>
        <div>
            <span class="badge bg-primary"><?php echo date('l, d M Y'); ?></span>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-ats">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card-ats" style="border-left-color: #667eea;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <i class="bi bi-briefcase-fill text-white"></i>
                </div>
                <h3 class="text-primary"><?php echo $stats['total_jobs']; ?></h3>
                <p>Total Jobs Posted</p>
                <small class="text-success"><i class="bi bi-arrow-up"></i> <?php echo $stats['active_jobs']; ?> Active</small>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card-ats" style="border-left-color: #f093fb;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <i class="bi bi-people-fill text-white"></i>
                </div>
                <h3 class="text-danger"><?php echo $stats['total_employees']; ?></h3>
                <p>Total Employees</p>
                <small class="text-info"><i class="bi bi-person-check"></i> Active Users</small>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card-ats" style="border-left-color: #4facfe;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <i class="bi bi-person-circle text-white"></i>
                </div>
                <h3 class="text-info"><?php echo $stats['total_candidates']; ?></h3>
                <p>Total Candidates</p>
                <small class="text-success"><i class="bi bi-graph-up"></i> Growing</small>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card-ats" style="border-left-color: #43e97b;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                    <i class="bi bi-file-text-fill text-white"></i>
                </div>
                <h3 class="text-success"><?php echo $stats['total_applications']; ?></h3>
                <p>Total Applications</p>
                <small class="text-warning"><i class="bi bi-hourglass-split"></i> <?php echo $stats['pending_applications']; ?> Pending</small>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-pie-chart-fill"></i> Application Status Distribution
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-bar-chart-fill"></i> Jobs by Department
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="departmentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-graph-up"></i> Monthly Application Trend
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Applications -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i> Recent Applications
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-ats mb-0">
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th>Job Title</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentApplications as $app): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($app['candidate_name'], 0, 1)); ?>
                                            </div>
                                            <strong><?php echo htmlspecialchars($app['candidate_name']); ?></strong>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['job_title']); ?></td>
                                    <td><small><?php echo date('d M Y, h:i A', strtotime($app['applied_date'])); ?></small></td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'applied' => 'bg-info',
                                            'screening' => 'bg-warning',
                                            'shortlisted' => 'bg-primary',
                                            'interview' => 'bg-secondary',
                                            'offered' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'hired' => 'bg-success'
                                        ];
                                        $color = $statusColors[$app['status']] ?? 'bg-secondary';
                                        ?>
                                        <span class="badge <?php echo $color; ?> badge-status">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-activity"></i> Recent Activities
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <?php foreach ($recentActivities as $activity): ?>
                    <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                        <div class="avatar bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; flex-shrink: 0;">
                            <i class="bi bi-bell-fill small"></i>
                        </div>
                        <div>
                            <strong class="d-block"><?php echo htmlspecialchars($activity['full_name']); ?></strong>
                            <small class="text-muted"><?php echo htmlspecialchars($activity['action']); ?></small>
                            <div><small class="text-muted"><i class="bi bi-clock"></i> <?php echo date('h:i A', strtotime($activity['created_at'])); ?></small></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fetch chart data and render charts [web:11][web:13][web:14]
fetch('<?php echo BASE_URL; ?>/api/admin/chart-data')
    .then(response => response.json())
    .then(data => {
        // Status Pie Chart
        const statusLabels = data.statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1));
        const statusCounts = data.statusData.map(item => item.count);
        
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusCounts,
                    backgroundColor: [
                        '#4f46e5',
                        '#06b6d4',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#ec4899'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12,
                                family: "'Segoe UI', sans-serif"
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' applications';
                            }
                        }
                    }
                }
            }
        });
        
        // Department Bar Chart
        const deptLabels = data.departmentData.map(item => item.department || 'Not Specified');
        const deptCounts = data.departmentData.map(item => item.count);
        
        new Chart(document.getElementById('departmentChart'), {
            type: 'bar',
            data: {
                labels: deptLabels,
                datasets: [{
                    label: 'Number of Jobs',
                    data: deptCounts,
                    backgroundColor: 'rgba(79, 70, 229, 0.8)',
                    borderColor: 'rgba(79, 70, 229, 1)',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Monthly Trend Line Chart
        const monthLabels = data.monthlyData.map(item => {
            const date = new Date(item.month + '-01');
            return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        });
        const monthlyCounts = data.monthlyData.map(item => item.count);
        
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Applications',
                    data: monthlyCounts,
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgba(16, 185, 129, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
