<?php 
$pageTitle = 'My Jobs - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/employee-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-briefcase"></i> My Assigned Jobs</h2>
            <p class="text-muted mb-0">Manage your job assignments</p>
        </div>
    </div>
    
    <div class="row g-4">
        <?php foreach ($jobs as $job): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card-ats h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($job['title']); ?></h5>
                        <span class="badge bg-success badge-status">Open</span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['location']); ?></small>
                        <small class="text-muted d-block"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></small>
                        <small class="text-muted d-block"><i class="bi bi-calendar"></i> Assigned: <?php echo date('d M Y', strtotime($job['assigned_date'])); ?></small>
                    </div>
                    
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge bg-primary"><?php echo $job['total_applications']; ?> Applications</span>
                        <span class="badge bg-warning"><?php echo $job['in_progress']; ?> In Progress</span>
                    </div>
                    
                    <?php if ($job['notes']): ?>
                    <div class="alert alert-info small mb-3">
                        <strong>Notes:</strong> <?php echo htmlspecialchars($job['notes']); ?>
                    </div>
                    <?php endif; ?>
                    
                    <a href="<?php echo BASE_URL; ?>/employee/applications/<?php echo $job['id']; ?>" 
                       class="btn btn-ats-primary w-100">
                        <i class="bi bi-eye"></i> View Applications
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
