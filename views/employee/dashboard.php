<?php 
$pageTitle = 'Employee Dashboard - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/employee-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-speedometer2"></i> Employee Dashboard</h2>
            <p class="text-muted mb-0">Welcome, <?php echo $_SESSION['full_name']; ?>!</p>
        </div>
        <div>
            <span class="badge bg-success"><?php echo date('l, d M Y'); ?></span>
        </div>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-ats">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <!-- Assigned Jobs Summary -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #667eea;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                    <i class="bi bi-briefcase-fill text-white"></i>
                </div>
                <h3 class="text-primary"><?php echo count($assignedJobs); ?></h3>
                <p>Assigned Jobs</p>
                <small class="text-muted"><i class="bi bi-check-circle"></i> Active Assignments</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #f093fb;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                    <i class="bi bi-file-earmark-text text-white"></i>
                </div>
                <h3 class="text-danger">
                    <?php 
                    $totalApps = array_sum(array_column($assignedJobs, 'total_applications'));
                    echo $totalApps;
                    ?>
                </h3>
                <p>Total Applications</p>
                <small class="text-info"><i class="bi bi-people"></i> All Jobs Combined</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card-ats" style="border-left-color: #43e97b;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                    <i class="bi bi-clock-history text-white"></i>
                </div>
                <h3 class="text-success"><?php echo count($todayUpdates); ?></h3>
                <p>Today's Updates</p>
                <small class="text-warning"><i class="bi bi-calendar-check"></i> Posted Today</small>
            </div>
        </div>
    </div>
    
    <!-- Assigned Jobs -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card-ats">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-briefcase"></i> My Assigned Jobs</span>
                    <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#postJobModal">
                        <i class="bi bi-plus-circle"></i> Post New Job
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-ats mb-0">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Assigned Date</th>
                                    <th>Applications</th>
                                    <th>Pending Review</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignedJobs as $job): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($job['title']); ?></strong>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($job['location']); ?></small>
                                    </td>
                                    <td><small><?php echo date('d M Y', strtotime($job['assigned_date'])); ?></small></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $job['total_applications']; ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning"><?php echo $job['pending_review']; ?></span>
                                    </td>
                                    <td><small><?php echo htmlspecialchars(substr($job['notes'] ?? 'No notes', 0, 30)); ?></small></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/employee/applications/<?php echo $job['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" 
                                                data-bs-target="#updateModal<?php echo $job['id']; ?>">
                                            <i class="bi bi-pencil"></i> Update
                                        </button>
                                    </td>
                                </tr>
                                
                                <!-- Daily Update Modal -->
                                <div class="modal fade" id="updateModal<?php echo $job['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="border-radius: 15px;">
                                            <div class="modal-header" style="background: linear-gradient(135deg, #43e97b, #38f9d7); color: white;">
                                                <h5 class="modal-title"><i class="bi bi-clipboard-check"></i> Add Daily Update</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="<?php echo BASE_URL; ?>/employee/job/update">
                                                <div class="modal-body">
                                                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                                    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                                    
                                                    <div class="alert alert-info">
                                                        <strong>Job:</strong> <?php echo htmlspecialchars($job['title']); ?>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Update Description</label>
                                                        <textarea name="update_text" class="form-control" rows="4" 
                                                                  placeholder="Describe today's work progress..." required></textarea>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fw-semibold">Applications Reviewed</label>
                                                            <input type="number" name="applications_reviewed" class="form-control" 
                                                                   value="0" min="0">
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fw-semibold">Shortlisted</label>
                                                            <input type="number" name="shortlisted_count" class="form-control" 
                                                                   value="0" min="0">
                                                        </div>
                                                        <div class="col-md-4 mb-3">
                                                            <label class="form-label fw-semibold">Interviewed</label>
                                                            <input type="number" name="interviewed_count" class="form-control" 
                                                                   value="0" min="0">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-ats-primary">
                                                        <i class="bi bi-check-circle"></i> Submit Update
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
    </div>
    
    <!-- Today's Updates -->
    <?php if (!empty($todayUpdates)): ?>
    <div class="row g-4">
        <div class="col-12">
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-calendar-check"></i> Today's Updates (<?php echo date('d M Y'); ?>)
                </div>
                <div class="card-body">
                    <?php foreach ($todayUpdates as $update): ?>
                    <div class="p-3 mb-3 border rounded" style="background: #f8fafc;">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="mb-0 fw-bold text-primary">
                                <i class="bi bi-briefcase"></i> <?php echo htmlspecialchars($update['job_title']); ?>
                            </h6>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($update['created_at'])); ?></small>
                        </div>
                        <p class="mb-2"><?php echo nl2br(htmlspecialchars($update['update_text'])); ?></p>
                        <div class="d-flex gap-3">
                            <span class="badge bg-info">Reviewed: <?php echo $update['applications_reviewed']; ?></span>
                            <span class="badge bg-success">Shortlisted: <?php echo $update['shortlisted_count']; ?></span>
                            <span class="badge bg-warning">Interviewed: <?php echo $update['interviewed_count']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Post Job Modal -->
<div class="modal fade" id="postJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white;">
                <h5 class="modal-title"><i class="bi bi-briefcase-fill"></i> Post New Job</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/employee/jobs/create">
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
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Requirements</label>
                        <textarea name="requirements" class="form-control" rows="3" required></textarea>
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
