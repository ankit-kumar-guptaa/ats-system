<?php 
$pageTitle = 'Manage Employees - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/admin-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-people-fill"></i> Manage Employees</h2>
            <p class="text-muted mb-0">Create and manage employee accounts</p>
        </div>
        <button class="btn btn-ats-primary" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">
            <i class="bi bi-plus-circle"></i> Add Employee
        </button>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-ats">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-ats">
            <i class="bi bi-exclamation-triangle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card-ats">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-ats mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Assigned Jobs</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 45px; height: 45px; background: linear-gradient(135deg, #667eea, #764ba2);">
                                        <?php echo strtoupper(substr($employee['full_name'], 0, 1)); ?>
                                    </div>
                                    <strong><?php echo htmlspecialchars($employee['full_name']); ?></strong>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($employee['username']); ?></td>
                            <td><?php echo htmlspecialchars($employee['email']); ?></td>
                            <td><?php echo htmlspecialchars($employee['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $employee['assigned_jobs']; ?> Jobs</span>
                            </td>
                            <td>
                                <span class="badge <?php echo $employee['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?> badge-status">
                                    <?php echo ucfirst($employee['status']); ?>
                                </span>
                            </td>
                            <td><small><?php echo date('d M Y', strtotime($employee['created_at'])); ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Employee Modal -->
<div class="modal fade" id="createEmployeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border-radius: 15px 15px 0 0;">
                <h5 class="modal-title"><i class="bi bi-person-plus"></i> Create Employee Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/admin/employees/create">
                <div class="modal-body">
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
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-ats-primary">
                        <i class="bi bi-check-circle"></i> Create Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
