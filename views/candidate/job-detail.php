<?php 
$pageTitle = 'Job Details - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/candidate-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-briefcase"></i> Job Details</h2>
            <p class="text-muted mb-0">Complete job information</p>
        </div>
        <a href="<?php echo BASE_URL; ?>/candidate/jobs" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Jobs
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-ats">
            <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-ats">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="fw-bold mb-2"><?php echo htmlspecialchars($job['title']); ?></h3>
                            <p class="text-muted mb-0">Posted by: <?php echo htmlspecialchars($job['posted_by_name']); ?></p>
                        </div>
                        <?php if ($job['already_applied']): ?>
                        <span class="badge bg-success badge-status" style="font-size: 1rem; padding: 10px 20px;">
                            <i class="bi bi-check-circle"></i> Already Applied
                        </span>
                        <?php else: ?>
                        <button class="btn btn-ats-primary" data-bs-toggle="modal" data-bs-target="#applyModal">
                            <i class="bi bi-send"></i> Apply Now
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Location</small>
                                    <strong><?php echo htmlspecialchars($job['location']); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-briefcase-fill text-success fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Job Type</small>
                                    <strong><?php echo ucfirst(str_replace('-', ' ', $job['job_type'])); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-building text-info fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Department</small>
                                    <strong><?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-cash-stack text-warning fs-4 me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Salary Range</small>
                                    <strong><?php echo htmlspecialchars($job['salary_range'] ?? 'Not Specified'); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-file-text"></i> Job Description</h5>
                        <p style="white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-check-circle"></i> Requirements</h5>
                        <p style="white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>
                    </div>
                    
                    <?php if ($job['experience_required']): ?>
                    <hr>
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-star"></i> Experience Required</h5>
                        <p><?php echo htmlspecialchars($job['experience_required']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card-ats mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Application Status
                </div>
                <div class="card-body">
                    <?php if ($job['already_applied']): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i> You have applied for this job
                    </div>
                    <p><strong>Current Status:</strong></p>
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
                    $color = $statusColors[$job['application_status']] ?? 'bg-secondary';
                    ?>
                    <span class="badge <?php echo $color; ?> badge-status" style="font-size: 1rem; padding: 8px 15px;">
                        <?php echo ucfirst($job['application_status']); ?>
                    </span>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill"></i> You haven't applied yet
                    </div>
                    <button class="btn btn-ats-primary w-100" data-bs-toggle="modal" data-bs-target="#applyModal">
                        <i class="bi bi-send"></i> Apply for this Job
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-ats">
                <div class="card-header">
                    <i class="bi bi-calendar"></i> Important Dates
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Posted:</strong><br><?php echo date('d M Y', strtotime($job['created_at'])); ?></p>
                    <?php if ($job['deadline']): ?>
                    <p class="mb-0"><strong>Deadline:</strong><br><?php echo date('d M Y', strtotime($job['deadline'])); ?></p>
                    <?php else: ?>
                    <p class="mb-0"><strong>Deadline:</strong><br>No deadline</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Apply Modal -->
<?php if (!$job['already_applied']): ?>
<div class="modal fade" id="applyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                <h5 class="modal-title"><i class="bi bi-send"></i> Apply for Job</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>/candidate/apply" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                    
                    <div class="alert alert-info">
                        <strong>Applying for:</strong> <?php echo htmlspecialchars($job['title']); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Resume (PDF/DOC/DOCX) *</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                        <small class="text-muted">Max file size: 5MB</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover Letter (Optional)</label>
                        <textarea name="cover_letter" class="form-control" rows="5" 
                                  placeholder="Tell us why you're a great fit for this role..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-ats-primary">
                        <i class="bi bi-check-circle"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
