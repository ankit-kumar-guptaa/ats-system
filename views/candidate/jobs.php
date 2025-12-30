<?php 
$pageTitle = 'Browse Jobs - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/candidate-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-search"></i> Browse Jobs</h2>
            <p class="text-muted mb-0">Find your dream job</p>
        </div>
        <div>
            <input type="text" class="form-control" id="searchInput" placeholder="Search jobs..." 
                   onkeyup="searchJobs()">
        </div>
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
    
    <div class="row g-4" id="jobsContainer">
        <?php foreach ($jobs as $job): ?>
        <div class="col-md-6 col-lg-4 job-card" data-title="<?php echo strtolower($job['title']); ?>" 
             data-location="<?php echo strtolower($job['location']); ?>">
            <div class="card-ats h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($job['title']); ?></h5>
                        <?php if ($job['already_applied']): ?>
                        <span class="badge bg-success badge-status">Applied</span>
                        <?php else: ?>
                        <span class="badge bg-primary badge-status">Open</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($job['location']); ?></small>
                        <small class="text-muted d-block"><i class="bi bi-building"></i> <?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></small>
                        <small class="text-muted d-block"><i class="bi bi-briefcase"></i> <?php echo ucfirst(str_replace('-', ' ', $job['job_type'])); ?></small>
                        <?php if ($job['salary_range']): ?>
                        <small class="text-muted d-block"><i class="bi bi-cash"></i> <?php echo htmlspecialchars($job['salary_range']); ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <p class="text-muted small mb-3">
                        <?php echo htmlspecialchars(substr($job['description'], 0, 100)); ?>...
                    </p>
                    
                    <div class="d-flex gap-2">
                        <a href="<?php echo BASE_URL; ?>/candidate/job/<?php echo $job['id']; ?>" 
                           class="btn btn-outline-primary btn-sm flex-grow-1">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        <?php if (!$job['already_applied']): ?>
                        <button class="btn btn-ats-primary btn-sm flex-grow-1" data-bs-toggle="modal" 
                                data-bs-target="#applyModal<?php echo $job['id']; ?>">
                            <i class="bi bi-send"></i> Apply Now
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Apply Modal -->
        <?php if (!$job['already_applied']): ?>
        <div class="modal fade" id="applyModal<?php echo $job['id']; ?>" tabindex="-1">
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
                                <label class="form-label fw-semibold">Upload Resume (PDF/DOC/DOCX)</label>
                                <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Cover Letter</label>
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
        <?php endforeach; ?>
    </div>
</div>

<script>
function searchJobs() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const jobCards = document.querySelectorAll('.job-card');
    
    jobCards.forEach(card => {
        const title = card.dataset.title;
        const location = card.dataset.location;
        
        if (title.includes(input) || location.includes(input)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
