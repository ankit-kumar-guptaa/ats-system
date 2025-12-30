<?php
class EmployeeController {
    private $db;
    
    public function __construct() {
        checkRole(['employee']);
        $this->db = Database::getInstance();
    }
    
    public function dashboard() {
        $employeeId = $_SESSION['user_id'];
        
        // Get assigned jobs
        $assignedJobs = $this->db->fetchAll(
            "SELECT j.*, ja.assigned_date, ja.notes,
             COUNT(DISTINCT a.id) as total_applications,
             COUNT(DISTINCT CASE WHEN a.status = 'applied' THEN a.id END) as pending_review
             FROM job_assignments ja
             JOIN jobs j ON ja.job_id = j.id
             LEFT JOIN applications a ON j.id = a.job_id
             WHERE ja.employee_id = ? AND ja.status = 'active'
             GROUP BY j.id
             ORDER BY ja.assigned_date DESC",
            [$employeeId]
        );
        
        // Get today's updates
        $todayUpdates = $this->db->fetchAll(
            "SELECT ju.*, j.title as job_title 
             FROM job_updates ju 
             JOIN jobs j ON ju.job_id = j.id 
             WHERE ju.employee_id = ? AND ju.update_date = CURDATE()
             ORDER BY ju.created_at DESC",
            [$employeeId]
        );
        
        view('employee/dashboard', [
            'assignedJobs' => $assignedJobs,
            'todayUpdates' => $todayUpdates
        ]);
    }
    
    public function myJobs() {
        $employeeId = $_SESSION['user_id'];
        
        $jobs = $this->db->fetchAll(
            "SELECT j.*, ja.assigned_date, ja.notes,
             COUNT(DISTINCT a.id) as total_applications,
             COUNT(DISTINCT CASE WHEN a.status IN ('shortlisted', 'interview') THEN a.id END) as in_progress
             FROM job_assignments ja
             JOIN jobs j ON ja.job_id = j.id
             LEFT JOIN applications a ON j.id = a.job_id
             WHERE ja.employee_id = ? AND ja.status = 'active'
             GROUP BY j.id",
            [$employeeId]
        );
        
        view('employee/my-jobs', ['jobs' => $jobs]);
    }
    
    // FIXED METHOD - Changed parameter name from $jobId to $id
    public function viewApplications($id) {
        $employeeId = $_SESSION['user_id'];
        $jobId = (int)$id; // Convert to integer for safety
        
        // Verify assignment
        $assignment = $this->db->fetchOne(
            "SELECT * FROM job_assignments WHERE job_id = ? AND employee_id = ? AND status = 'active'",
            [$jobId, $employeeId]
        );
        
        if (!$assignment) {
            die('Access denied');
        }
        
        $applications = $this->db->fetchAll(
            "SELECT a.*, u.full_name, u.email, u.phone 
             FROM applications a 
             JOIN users u ON a.candidate_id = u.id 
             WHERE a.job_id = ? 
             ORDER BY a.applied_date DESC",
            [$jobId]
        );
        
        $job = $this->db->fetchOne("SELECT * FROM jobs WHERE id = ?", [$jobId]);
        
        view('employee/applications', [
            'applications' => $applications,
            'job' => $job
        ]);
    }
    
    public function updateApplicationStatus() {
        verify_csrf();
        
        $applicationId = (int)$_POST['application_id'];
        $status = sanitize($_POST['status']);
        
        $this->db->query(
            "UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?",
            [$status, $applicationId]
        );
        
        echo json_encode(['success' => true]);
    }
    
    public function addJobUpdate() {
        verify_csrf();
        
        $data = [
            'job_id' => (int)$_POST['job_id'],
            'employee_id' => $_SESSION['user_id'],
            'update_text' => sanitize($_POST['update_text']),
            'applications_reviewed' => (int)($_POST['applications_reviewed'] ?? 0),
            'shortlisted_count' => (int)($_POST['shortlisted_count'] ?? 0),
            'interviewed_count' => (int)($_POST['interviewed_count'] ?? 0),
            'update_date' => date('Y-m-d')
        ];
        
        $this->db->query(
            "INSERT INTO job_updates (job_id, employee_id, update_text, applications_reviewed, shortlisted_count, interviewed_count, update_date) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            array_values($data)
        );
        
        $_SESSION['success'] = 'Update added successfully';
        redirect(BASE_URL . '/employee/dashboard');
    }
    
    public function createJob() {
        verify_csrf();
        
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'requirements' => sanitize($_POST['requirements'] ?? ''),
            'location' => sanitize($_POST['location'] ?? ''),
            'job_type' => sanitize($_POST['job_type'] ?? ''),
            'salary_range' => sanitize($_POST['salary_range'] ?? ''),
            'department' => sanitize($_POST['department'] ?? ''),
            'experience_required' => sanitize($_POST['experience_required'] ?? ''),
            'deadline' => $_POST['deadline'] ?? null,
            'posted_by' => $_SESSION['user_id']
        ];
        
        $this->db->query(
            "INSERT INTO jobs (title, description, requirements, location, job_type, salary_range, department, experience_required, deadline, posted_by, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open')",
            array_values($data)
        );
        
        $_SESSION['success'] = 'Job posted successfully';
        redirect(BASE_URL . '/employee/my-jobs');
    }
    
    public function getChartData() {
        header('Content-Type: application/json');
        
        $employeeId = $_SESSION['user_id'];
        
        // My job statistics
        $myStats = $this->db->fetchAll(
            "SELECT j.title, COUNT(a.id) as applications
             FROM job_assignments ja
             JOIN jobs j ON ja.job_id = j.id
             LEFT JOIN applications a ON j.id = a.job_id
             WHERE ja.employee_id = ? AND ja.status = 'active'
             GROUP BY j.id",
            [$employeeId]
        );
        
        echo json_encode(['myStats' => $myStats]);
    }
}
