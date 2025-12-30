<?php 
$pageTitle = 'Applications - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/employee-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text"></i> Applications</h2>
            <p class="text-muted mb-0"><?php echo htmlspecialchars($job['title']); ?></p>
        </div>
        <a href="<?php echo BASE_URL; ?>/employee/my-jobs" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Jobs
        </a>
    </div>
    
    <div class="card-ats mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($job['title']); ?></h5>
                    <p class="mb-2"><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
                    <p class="mb-2"><strong>Job Type:</strong> <?php echo ucfirst(str_replace('-', ' ', $job['job_type'])); ?></p>
                    <p class="mb-0"><strong>Department:</strong> <?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="stat-card-ats">
                        <h3 class="text-primary mb-0"><?php echo count($applications); ?></h3>
                        <p class="mb-0">Total Applications</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Buttons -->
    <div class="card-ats mb-4">
        <div class="card-body">
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-sm btn-outline-primary active" onclick="filterApplications('all')">
                    All (<?php echo count($applications); ?>)
                </button>
                <button class="btn btn-sm btn-outline-info" onclick="filterApplications('applied')">
                    Applied
                </button>
                <button class="btn btn-sm btn-outline-warning" onclick="filterApplications('screening')">
                    Screening
                </button>
                <button class="btn btn-sm btn-outline-primary" onclick="filterApplications('shortlisted')">
                    Shortlisted
                </button>
                <button class="btn btn-sm btn-outline-secondary" onclick="filterApplications('interview')">
                    Interview
                </button>
                <button class="btn btn-sm btn-outline-success" onclick="filterApplications('offered')">
                    Offered
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="filterApplications('rejected')">
                    Rejected
                </button>
                <button class="btn btn-sm btn-outline-dark" onclick="filterApplications('hired')">
                    Hired
                </button>
            </div>
        </div>
    </div>
    
    <?php if (empty($applications)): ?>
    <div class="card-ats">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox display-1 text-muted"></i>
            <h4 class="mt-3">No Applications Yet</h4>
            <p class="text-muted">This job hasn't received any applications yet.</p>
        </div>
    </div>
    <?php else: ?>
    <div class="card-ats">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-ats mb-0" id="applicationsTable">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Contact</th>
                            <th>Applied Date</th>
                            <th>Resume</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr data-status="<?php echo $app['status']; ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 45px; height: 45px;">
                                        <?php echo strtoupper(substr($app['full_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($app['full_name']); ?></strong>
                                        <?php if ($app['cover_letter']): ?>
                                        <br><small class="text-muted" title="<?php echo htmlspecialchars(substr($app['cover_letter'], 0, 50)); ?>...">
                                            <i class="bi bi-file-text"></i> Has cover letter
                                        </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small class="d-block"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($app['email']); ?></small>
                                <small class="d-block"><i class="bi bi-telephone"></i> <?php echo htmlspecialchars($app['phone'] ?? 'N/A'); ?></small>
                            </td>
                            <td><small><?php echo date('d M Y', strtotime($app['applied_date'])); ?><br><?php echo date('h:i A', strtotime($app['applied_date'])); ?></small></td>
                            <td>
                                <?php if ($app['resume_path']): ?>
                                <a href="<?php echo BASE_URL; ?>/uploads/resumes/<?php echo $app['resume_path']; ?>" 
                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-file-pdf"></i> View
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">No resume</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <select class="form-select form-select-sm status-select" 
                                        data-app-id="<?php echo $app['id']; ?>"
                                        onchange="updateStatus(this)"
                                        style="min-width: 140px;">
                                    <option value="applied" <?php echo $app['status'] === 'applied' ? 'selected' : ''; ?>>Applied</option>
                                    <option value="screening" <?php echo $app['status'] === 'screening' ? 'selected' : ''; ?>>Screening</option>
                                    <option value="shortlisted" <?php echo $app['status'] === 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                                    <option value="interview" <?php echo $app['status'] === 'interview' ? 'selected' : ''; ?>>Interview</option>
                                    <option value="offered" <?php echo $app['status'] === 'offered' ? 'selected' : ''; ?>>Offered</option>
                                    <option value="rejected" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    <option value="hired" <?php echo $app['status'] === 'hired' ? 'selected' : ''; ?>>Hired</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                        data-bs-target="#viewModal<?php echo $app['id']; ?>">
                                    <i class="bi bi-eye"></i> Details
                                </button>
                            </td>
                        </tr>
                        
                        <!-- View Details Modal -->
                        <div class="modal fade" id="viewModal<?php echo $app['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="border-radius: 15px;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                                        <h5 class="modal-title"><i class="bi bi-person-circle"></i> Application Details</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <h6 class="fw-bold text-primary mb-3">
                                                    <i class="bi bi-person-fill"></i> Candidate Information
                                                </h6>
                                                <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($app['full_name']); ?></p>
                                                <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($app['email']); ?></p>
                                                <p class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($app['phone'] ?? 'Not provided'); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="fw-bold text-success mb-3">
                                                    <i class="bi bi-calendar-check"></i> Application Info
                                                </h6>
                                                <p class="mb-2"><strong>Applied Date:</strong><br><?php echo date('d M Y, h:i A', strtotime($app['applied_date'])); ?></p>
                                                <p class="mb-2"><strong>Current Status:</strong><br>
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
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <?php if ($app['resume_path']): ?>
                                        <hr>
                                        <div class="mb-3">
                                            <h6 class="fw-bold"><i class="bi bi-file-pdf"></i> Resume</h6>
                                            <a href="<?php echo BASE_URL; ?>/uploads/resumes/<?php echo $app['resume_path']; ?>" 
                                               target="_blank" class="btn btn-outline-primary">
                                                <i class="bi bi-download"></i> Download Resume
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($app['cover_letter']): ?>
                                        <hr>
                                        <div class="mb-3">
                                            <h6 class="fw-bold"><i class="bi bi-file-text"></i> Cover Letter</h6>
                                            <div class="p-3 bg-light rounded">
                                                <p style="white-space: pre-wrap;"><?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?></p>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function filterApplications(status) {
    const rows = document.querySelectorAll('#applicationsTable tbody tr');
    const buttons = document.querySelectorAll('.card-body .btn-sm');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter rows
    let visibleCount = 0;
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    console.log(`Showing ${visibleCount} applications with status: ${status}`);
}

function updateStatus(select) {
    const appId = select.dataset.appId;
    const newStatus = select.value;
    const oldValue = select.options[select.selectedIndex].defaultSelected ? select.value : null;
    
    if (!confirm(`Update application status to: ${newStatus}?`)) {
        // Revert to old value if cancelled
        if (oldValue) {
            select.value = oldValue;
        }
        return;
    }
    
    const formData = new FormData();
    formData.append('csrf_token', '<?php echo csrf_token(); ?>');
    formData.append('application_id', appId);
    formData.append('status', newStatus);
    
    // Show loading state
    select.disabled = true;
    
    fetch('<?php echo BASE_URL; ?>/employee/application/status', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the row's data attribute
            const row = select.closest('tr');
            row.dataset.status = newStatus;
            
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-ats';
            alertDiv.innerHTML = '<i class="bi bi-check-circle"></i> Status updated successfully!';
            document.querySelector('.main-content-ats').insertBefore(alertDiv, document.querySelector('.main-content-ats').firstChild);
            
            // Auto-hide alert
            setTimeout(() => {
                alertDiv.style.transition = 'opacity 0.5s';
                alertDiv.style.opacity = '0';
                setTimeout(() => alertDiv.remove(), 500);
            }, 3000);
            
            select.disabled = false;
        } else {
            alert('Failed to update status. Please try again.');
            select.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        select.disabled = false;
    });
}

// Initialize - mark selected options as default
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.status-select').forEach(select => {
        select.options[select.selectedIndex].defaultSelected = true;
    });
});
</script>

<style>
.status-select {
    cursor: pointer;
    transition: all 0.3s ease;
}

.status-select:hover {
    border-color: #4facfe;
    box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
}

.status-select:disabled {
    opacity: 0.6;
    cursor: wait;
}

@media (max-width: 768px) {
    .table-ats {
        font-size: 0.85rem;
    }
    
    .avatar {
        width: 35px !important;
        height: 35px !important;
    }
}
</style>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
