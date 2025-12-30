<?php 
$pageTitle = 'Manage Jobs - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/admin-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-briefcase"></i> Manage Jobs</h2>
            <p class="text-muted mb-0">Post jobs and assign to employees</p>
        </div>
        <button class="btn btn-ats-primary" data-bs-toggle="modal" data-bs-target="#createJobModal">
            <i class="bi bi-plus-circle"></i> Post New Job
        </button>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-ats">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <div class="card-ats">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-ats mb-0">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Location</th>
                            <th>Applications</th>
                            <th>Assigned</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($job['title']); ?></strong>
                                <br><small class="text-muted">Posted by: <?php echo htmlspecialchars($job['posted_by_name']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-info badge-status">
                                    <?php echo ucfirst(str_replace('-', ' ', $job['job_type'])); ?>
                                </span>
                            </td>
                            <td><small><?php echo htmlspecialchars($job['location']); ?></small></td>
                            <td><span class="badge bg-primary"><?php echo $job['total_applications']; ?></span></td>
                            <td><span class="badge bg-success"><?php echo $job['assigned_employees']; ?> Employees</span></td>
                            <td>
                                <?php
                                $statusColors = ['open' => 'bg-success', 'closed' => 'bg-danger', 'on-hold' => 'bg-warning'];
                                ?>
                                <span class="badge <?php echo $statusColors[$job['status']]; ?> badge-status">
                                    <?php echo ucfirst($job['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                        data-bs-target="#assignModal<?php echo $job['id']; ?>">
                                    <i class="bi bi-person-plus"></i> Assign
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Assign Modal for each job -->
                        <div class="modal fade" id="assignModal<?php echo $job['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content" style="border-radius: 15px;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                                        <h5 class="modal-title">Assign Employee to: <?php echo htmlspecialchars($job['title']); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/admin/assign-job">
                                        <div class="modal-body">
                                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Select Employee</label>
                                                <select name="employee_id" class="form-select" required>
                                                    <option value="">Choose employee...</option>
                                                    <?php foreach ($employees as $emp): ?>
                                                    <option value="<?php echo $emp['id']; ?>">
                                                        <?php echo htmlspecialchars($emp['full_name']); ?> (<?php echo $emp['username']; ?>)
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Notes (Optional)</label>
                                                <textarea name="notes" class="form-control" rows="3" 
                                                          placeholder="Any special instructions..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-ats-primary">
                                                <i class="bi bi-check-circle"></i> Assign Job
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Job Modal -->
<div class="modal fade" id="createJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                <h5 class="modal-title"><i class="bi bi-briefcase-fill"></i> Post New Job</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/admin/jobs/create">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Job Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Department</label>
                            <input type="text" name="department" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Job Type</label>
                            <select name="job_type" class="form-select" required>
                                <option value="full-time">Full Time</option>
                                <option value="part-time">Part Time</option>
                                <option value="contract">Contract</option>
                                <option value="internship">Internship</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Salary Range</label>
                            <input type="text" name="salary_range" class="form-control" placeholder="e.g., 5-8 LPA">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Experience Required</label>
                            <input type="text" name="experience_required" class="form-control" placeholder="e.g., 2-5 years">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Application Deadline</label>
                            <input type="date" name="deadline" class="form-control">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Job Description</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Requirements</label>
                        <textarea name="requirements" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-ats-primary">
                        <i class="bi bi-check-circle"></i> Post Job
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
