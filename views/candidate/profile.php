<?php 
$pageTitle = 'My Profile - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/candidate-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-person"></i> My Profile</h2>
            <p class="text-muted mb-0">Manage your profile information</p>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card-ats text-center">
                <div class="card-body">
                    <div class="avatar bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 120px; height: 120px; font-size: 3rem; background: linear-gradient(135deg, #4facfe, #00f2fe);">
                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                    </div>
                    <h4 class="fw-bold"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                    <p class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <span class="badge bg-success badge-status">
                        <i class="bi bi-check-circle"></i> <?php echo ucfirst($user['status']); ?>
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Profile Information
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-semibold">Full Name:</div>
                        <div class="col-md-8"><?php echo htmlspecialchars($user['full_name']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-semibold">Username:</div>
                        <div class="col-md-8"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-semibold">Email:</div>
                        <div class="col-md-8"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-semibold">Phone:</div>
                        <div class="col-md-8"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-semibold">Member Since:</div>
                        <div class="col-md-8"><?php echo date('d M Y', strtotime($user['created_at'])); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 fw-semibold">Account Status:</div>
                        <div class="col-md-8">
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
