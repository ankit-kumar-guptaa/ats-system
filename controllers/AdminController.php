<?php
class AdminController {
    private $db;
    
    public function __construct() {
        checkRole(['admin']);
        $this->db = Database::getInstance();
    }
    
    public function dashboard() {
        // Get statistics
        $stats = [
            'total_jobs' => $this->db->fetchOne("SELECT COUNT(*) as count FROM jobs")['count'],
            'active_jobs' => $this->db->fetchOne("SELECT COUNT(*) as count FROM jobs WHERE status = 'open'")['count'],
            'total_employees' => $this->db->fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'employee'")['count'],
            'total_candidates' => $this->db->fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'candidate'")['count'],
            'total_applications' => $this->db->fetchOne("SELECT COUNT(*) as count FROM applications")['count'],
            'pending_applications' => $this->db->fetchOne("SELECT COUNT(*) as count FROM applications WHERE status = 'applied'")['count']
        ];
        
        // Recent applications
        $recentApplications = $this->db->fetchAll(
            "SELECT a.*, j.title as job_title, u.full_name as candidate_name 
             FROM applications a 
             JOIN jobs j ON a.job_id = j.id 
             JOIN users u ON a.candidate_id = u.id 
             ORDER BY a.applied_date DESC LIMIT 10"
        );
        
        // Recent activities
        $recentActivities = $this->db->fetchAll(
            "SELECT al.*, u.full_name 
             FROM activity_logs al 
             JOIN users u ON al.user_id = u.id 
             ORDER BY al.created_at DESC LIMIT 15"
        );
        
        view('admin/dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
            'recentActivities' => $recentActivities
        ]);
    }
    
    public function employees() {
        $employees = $this->db->fetchAll(
            "SELECT u.*, COUNT(ja.id) as assigned_jobs 
             FROM users u 
             LEFT JOIN job_assignments ja ON u.id = ja.employee_id AND ja.status = 'active'
             WHERE u.role = 'employee' 
             GROUP BY u.id 
             ORDER BY u.created_at DESC"
        );
        
        view('admin/employees', ['employees' => $employees]);
    }
    
    public function createEmployee() {
        verify_csrf();
        
        $username = sanitize($_POST['username'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $full_name = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $this->db->query(
                "INSERT INTO users (username, email, password, full_name, phone, role, status) VALUES (?, ?, ?, ?, ?, 'employee', 'active')",
                [$username, $email, $hashedPassword, $full_name, $phone]
            );
            
            $_SESSION['success'] = 'Employee created successfully';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Failed to create employee';
        }
        
        redirect(BASE_URL . '/admin/employees');
    }
    
    public function jobs() {
        $jobs = $this->db->fetchAll(
            "SELECT j.*, u.full_name as posted_by_name, 
             COUNT(DISTINCT a.id) as total_applications,
             COUNT(DISTINCT ja.id) as assigned_employees
             FROM jobs j 
             LEFT JOIN users u ON j.posted_by = u.id 
             LEFT JOIN applications a ON j.id = a.job_id 
             LEFT JOIN job_assignments ja ON j.id = ja.job_id AND ja.status = 'active'
             GROUP BY j.id 
             ORDER BY j.created_at DESC"
        );
        
        $employees = $this->db->fetchAll(
            "SELECT id, full_name FROM users WHERE role = 'employee' AND status = 'active'"
        );
        
        view('admin/jobs', [
            'jobs' => $jobs,
            'employees' => $employees
        ]);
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
        redirect(BASE_URL . '/admin/jobs');
    }
    
    public function assignJob() {
        verify_csrf();
        
        $jobId = (int)$_POST['job_id'];
        $employeeId = (int)$_POST['employee_id'];
        $notes = sanitize($_POST['notes'] ?? '');
        
        try {
            $this->db->query(
                "INSERT INTO job_assignments (job_id, employee_id, assigned_by, notes, status) VALUES (?, ?, ?, ?, 'active')",
                [$jobId, $employeeId, $_SESSION['user_id'], $notes]
            );
            
            $_SESSION['success'] = 'Job assigned successfully';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Employee already assigned to this job';
        }
        
        redirect(BASE_URL . '/admin/jobs');
    }
    
    public function analytics() {
        view('admin/analytics');
    }
    
    public function getChartData() {
        header('Content-Type: application/json');
        
        // Application status distribution [web:11][web:14]
        $statusData = $this->db->fetchAll(
            "SELECT status, COUNT(*) as count FROM applications GROUP BY status"
        );
        
        // Jobs by department
        $departmentData = $this->db->fetchAll(
            "SELECT department, COUNT(*) as count FROM jobs GROUP BY department"
        );
        
        // Monthly applications trend
        $monthlyData = $this->db->fetchAll(
            "SELECT DATE_FORMAT(applied_date, '%Y-%m') as month, COUNT(*) as count 
             FROM applications 
             WHERE applied_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY month 
             ORDER BY month"
        );
        
        echo json_encode([
            'statusData' => $statusData,
            'departmentData' => $departmentData,
            'monthlyData' => $monthlyData
        ]);
    }
}
