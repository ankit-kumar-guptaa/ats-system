<?php require_once BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
    <div class="row w-100">
        <div class="col-md-6 col-lg-5 mx-auto">
            <div class="card-ats">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="stat-icon mx-auto mb-3" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="bi bi-person-plus text-white"></i>
                        </div>
                        <h3 class="fw-bold">Create Account</h3>
                        <p class="text-muted">Join us and start your career journey</p>
                    </div>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-ats">
                            <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?php echo BASE_URL; ?>/candidate/register">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" minlength="8" required>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        
                        <button type="submit" class="btn btn-ats-primary w-100 mb-3">
                            <i class="bi bi-person-check"></i> Register
                        </button>
                        
                        <div class="text-center">
                            <p class="mb-2">Already have an account? 
                                <a href="<?php echo BASE_URL; ?>/candidate/login" class="fw-bold text-decoration-none">Login</a>
                            </p>
                            <a href="<?php echo BASE_URL; ?>" class="text-decoration-none">
                                <i class="bi bi-arrow-left"></i> Back to Home
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
