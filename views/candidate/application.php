<?php 
$pageTitle = 'My Applications - ATS System';
require_once BASE_PATH . '/views/layouts/header.php'; 
require_once BASE_PATH . '/views/layouts/candidate-sidebar.php';
?>

<div class="main-content-ats">
    <div class="top-navbar-ats">
        <div>
            <h2 class="mb-0 fw-bold"><i class="bi bi-file-text"></i> My Applications</h2>
            <p class="text-muted mb-0">Track your job applications</p>
        </div>
    </div>
    
    <div class="card-ats">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-ats mb-0">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Job Type</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($app['title']); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></td>
                            <td><small><?php echo htmlspecialchars($app['location']); ?></small></td>
                            <td>
                                <span class="badge bg-info badge-status">
                                    <?php echo ucfirst(str_replace('-', ' ', $app['job_type'])); ?>
                                </span>
                            </td>
                            <td><small><?php echo date('d M Y, h:i A', strtotime($app['applied_date'])); ?></small></td>
                            <td>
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
                                $statusIcons = [
                                    'applied' => 'bi-hourglass-split',
                                    'screening' => 'bi-search',
                                    'shortlisted' => 'bi-star-fill',
                                    'interview' => 'bi-person-video',
                                    'offered' => 'bi-check-circle-fill',
                                    'rejected' => 'bi-x-circle-fill',
                                    'hired' => 'bi-trophy-fill'
                                ];
                                $color = $statusColors[$app['status']] ?? 'bg-secondary';
                                $icon = $statusIcons[$app['status']] ?? 'bi-circle';
                                ?>
                                <span class="badge <?php echo $color; ?> badge-status">
                                    <i class="bi <?php echo $icon; ?>"></i> <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                        data-bs-target="#detailModal<?php echo $app['id']; ?>">
                                    <i class="bi bi-eye"></i> Details
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal<?php echo $app['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="border-radius: 15px;">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                        <h5 class="modal-title">Application Details</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h6 class="fw-bold mb-3"><?php echo htmlspecialchars($app['title']); ?></h6>
                                        <p><strong>Location:</strong> <?php echo htmlspecialchars($app['location']); ?></p>
                                        <p><strong>Department:</strong> <?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></p>
                                        <p><strong>Job Type:</strong> <?php echo ucfirst(str_replace('-', ' ', $app['job_type'])); ?></p>
                                        <p><strong>Applied Date:</strong> <?php echo date('d M Y, h:i A', strtotime($app['applied_date'])); ?></p>
                                        <p><strong>Current Status:</strong> 
                                            <span class="badge <?php echo $color; ?>">
                                                <?php echo ucfirst($app['status']); ?>
                                            </span>
                                        </p>
                                        
                                        <?php if ($app['cover_letter']): ?>
                                        <hr>
                                        <h6 class="fw-bold">Your Cover Letter:</h6>
                                        <p><?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?></p>
                                        <?php endif; ?>
                                        
                                        <?php if ($app['resume_path']): ?>
                                        <hr>
                                        <a href="<?php echo BASE_URL; ?>/uploads/resumes/<?php echo $app['resume_path']; ?>" 
                                           target="_blank" class="btn btn-outline-primary">
                                            <i class="bi bi-file-pdf"></i> View Resume
                                        </a>
                                        <?php endif; ?>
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
</div>

<?php require_once BASE_PATH . '/views/layouts/footer.php'; ?>
