<div class="sidebar-ats">
    <div class="logo-section">
        <h4><i class="bi bi-briefcase-fill"></i> ATS Pro</h4>
        <small class="text-white-50">Candidate Portal</small>
    </div>
    <nav class="nav flex-column mt-4">
        <a href="<?php echo BASE_URL; ?>/candidate/dashboard" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/candidate/dashboard') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?php echo BASE_URL; ?>/candidate/jobs" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/candidate/jobs') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-search"></i> Browse Jobs
        </a>
        <a href="<?php echo BASE_URL; ?>/candidate/applications" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/candidate/applications') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-file-text"></i> My Applications
        </a>
        <a href="<?php echo BASE_URL; ?>/candidate/profile" class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/candidate/profile') !== false) ? 'active' : ''; ?>">
            <i class="bi bi-person"></i> Profile
        </a>
        <hr style="border-color: rgba(255,255,255,0.2); margin: 20px 15px;">
        <a href="<?php echo BASE_URL; ?>/logout" class="nav-link">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
    <div style="position: absolute; bottom: 20px; left: 20px; right: 20px;">
        <div class="text-white-50 small">
            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['full_name']; ?>
        </div>
    </div>
</div>
