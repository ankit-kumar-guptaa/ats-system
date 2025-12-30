<?php 
$pageTitle = 'Candidate Dashboard - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/candidate-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-speedometer2"></i> My Dashboard</h2>
            <p class="text-muted mb-0">Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
        </div>
        <div>
            <span class="badge bg-info"><?php echo date('l, d M Y'); ?></span>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #4facfe;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                    <i class="bi bi-file-text-fill text-white"></i>
                </div>
                <h3 class="text-info"><?php echo $stats['total_applications']; ?></h3>
                <p>Total Applications</p>
                <small class="text-muted"><i class="bi bi-briefcase"></i> All Jobs</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #f59e0b;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #fbbf24, #f59e0b);">
                    <i class="bi bi-hourglass-split text-white"></i>
                </div>
                <h3 class="text-warning"><?php echo $stats['pending']; ?></h3>
                <p>Pending Review</p>
                <small class="text-muted"><i class="bi bi-clock-history"></i> Under Review</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #10b981;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="bi bi-check-circle-fill text-white"></i>
                </div>
                <h3 class="text-success"><?php echo $stats['shortlisted']; ?></h3>
                <p>Shortlisted</p>
                <small class="text-success"><i class="bi bi-graph-up"></i> In Progress</small>
            </div>
        </div>
    </div>
    
    <!-- Recent Applications -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card-ats">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history"></i> Recent Applications</span>
                    <a href="<?php echo BASE_URL; ?>/candidate/jobs" class="btn btn-sm btn-light">
                        <i class="bi bi-search"></i> Browse Jobs
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-ats mb-0">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Location</th>
                                    <th>Job Type</th>
                                    <th>Applied Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentApplications as $app): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($app['title']); ?></strong>
                                    </td>
                                    <td><small><?php echo htmlspecialchars($app['location']); ?></small></td>
                                    <td>
                                        <span class="badge bg-info badge-status">
                                            <?php echo ucfirst(str_replace('-', ' ', $app['job_type'])); ?>
                                        </span>
                                    </td>
                                    <td><small><?php echo date('d M Y', strtotime($app['applied_date'])); ?></small></td>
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
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
