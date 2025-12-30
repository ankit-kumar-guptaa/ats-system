<?php
class CandidateController {
    private $db;
    
    public function __construct() {
        checkRole(['candidate']);
        $this->db = Database::getInstance();
    }
    
    public function dashboard() {
        $candidateId = $_SESSION['user_id'];
        
        // My application statistics
        $stats = [
            'total_applications' => $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM applications WHERE candidate_id = ?",
                [$candidateId]
            )['count'],
            'pending' => $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM applications WHERE candidate_id = ? AND status = 'applied'",
                [$candidateId]
            )['count'],
            'shortlisted' => $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM applications WHERE candidate_id = ? AND status IN ('shortlisted', 'interview')",
                [$candidateId]
            )['count']
        ];
        
        // Recent applications
        $recentApplications = $this->db->fetchAll(
            "SELECT a.*, j.title, j.location, j.job_type 
             FROM applications a 
             JOIN jobs j ON a.job_id = j.id 
             WHERE a.candidate_id = ? 
             ORDER BY a.applied_date DESC LIMIT 5",
            [$candidateId]
        );
        
        view('candidate/dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications
        ]);
    }
    
    public function browseJobs() {
        $candidateId = $_SESSION['user_id'];
        
        // Get all open jobs
        $jobs = $this->db->fetchAll(
            "SELECT j.*, 
             CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as already_applied
             FROM jobs j
             LEFT JOIN applications a ON j.id = a.job_id AND a.candidate_id = ?
             WHERE j.status = 'open' AND (j.deadline IS NULL OR j.deadline >= CURDATE())
             ORDER BY j.created_at DESC",
            [$candidateId]
        );
        
        view('candidate/jobs', ['jobs' => $jobs]);
    }
    
    // FIXED METHOD - Changed parameter name from $id to match
    public function viewJob($id) {
        $candidateId = $_SESSION['user_id'];
        $jobId = (int)$id; // Convert to integer for safety
        
        $job = $this->db->fetchOne(
            "SELECT j.*, u.full_name as posted_by_name,
             CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END as already_applied,
             a.status as application_status
             FROM jobs j
             LEFT JOIN users u ON j.posted_by = u.id
             LEFT JOIN applications a ON j.id = a.job_id AND a.candidate_id = ?
             WHERE j.id = ?",
            [$candidateId, $jobId]
        );
        
        if (!$job) {
            die('Job not found');
        }
        
        view('candidate/job-detail', ['job' => $job]);
    }
    
    public function applyJob() {
        verify_csrf();
        
        $jobId = (int)$_POST['job_id'];
        $candidateId = $_SESSION['user_id'];
        $coverLetter = sanitize($_POST['cover_letter'] ?? '');
        
        // Handle resume upload
        $resumePath = null;
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $result = uploadFile($_FILES['resume'], ['pdf', 'doc', 'docx']);
            if ($result['success']) {
                $resumePath = $result['filename'];
            }
        }
        
        try {
            $this->db->query(
                "INSERT INTO applications (job_id, candidate_id, resume_path, cover_letter, status) VALUES (?, ?, ?, ?, 'applied')",
                [$jobId, $candidateId, $resumePath, $coverLetter]
            );
            
            $_SESSION['success'] = 'Application submitted successfully';
        } catch (Exception $e) {
            $_SESSION['error'] = 'You have already applied for this job';
        }
        
        redirect(BASE_URL . '/candidate/jobs');
    }
    
    public function myApplications() {
        $candidateId = $_SESSION['user_id'];
        
        $applications = $this->db->fetchAll(
            "SELECT a.*, j.title, j.location, j.job_type, j.department 
             FROM applications a 
             JOIN jobs j ON a.job_id = j.id 
             WHERE a.candidate_id = ? 
             ORDER BY a.applied_date DESC",
            [$candidateId]
        );
        
        view('candidate/applications', ['applications' => $applications]);
    }
    
    public function profile() {
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE id = ?",
            [$_SESSION['user_id']]
        );
        
        view('candidate/profile', ['user' => $user]);
    }
}
