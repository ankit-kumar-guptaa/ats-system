<?php require_once BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container-fluid vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="row w-100">
        <div class="col-md-8 col-lg-6 mx-auto">
            <div class="text-center text-white mb-5">
                <h1 class="display-4 fw-bold mb-3"><i class="bi bi-briefcase-fill"></i> Advanced ATS System</h1>
                <p class="lead">Complete Applicant Tracking Solution</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-ats text-center p-4" style="cursor: pointer;" onclick="window.location='<?php echo BASE_URL; ?>/admin/login'">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="bi bi-shield-lock text-white"></i>
                        </div>
                        <h5 class="mt-3 fw-bold">Admin Login</h5>
                        <p class="text-muted">Manage system & users</p>
                        <i class="bi bi-arrow-right-circle fs-2 text-primary"></i>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card-ats text-center p-4" style="cursor: pointer;" onclick="window.location='<?php echo BASE_URL; ?>/employee/login'">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                            <i class="bi bi-person-badge text-white"></i>
                        </div>
                        <h5 class="mt-3 fw-bold">Employee Login</h5>
                        <p class="text-muted">Manage job applications</p>
                        <i class="bi bi-arrow-right-circle fs-2 text-danger"></i>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card-ats text-center p-4" style="cursor: pointer;" onclick="window.location='<?php echo BASE_URL; ?>/candidate/login'">
                        <div class="stat-icon mx-auto" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="bi bi-person-circle text-white"></i>
                        </div>
                        <h5 class="mt-3 fw-bold">Candidate Login</h5>
                        <p class="text-muted">Apply for jobs</p>
                        <i class="bi bi-arrow-right-circle fs-2 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
