<?php
require_once BASE_PATH . '/core/Auth.php';

class AuthController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function index() {
        if (isLoggedIn()) {
            $role = getUserRole();
            redirect(BASE_URL . '/' . $role . '/dashboard');
        }
        view('auth/index');
    }
    
    public function adminLogin() {
        if (isLoggedIn() && getUserRole() === 'admin') {
            redirect(BASE_URL . '/admin/dashboard');
        }
        view('auth/admin-login');
    }
    
    public function adminLoginProcess() {
        verify_csrf();
        
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE username = ? AND role = 'admin' AND status = 'active'",
            [$username]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            $this->logActivity($user['id'], 'Admin Login', 'Admin logged in successfully');
            redirect(BASE_URL . '/admin/dashboard');
        }
        
        $_SESSION['error'] = 'Invalid credentials';
        redirect(BASE_URL . '/admin/login');
    }
    
    public function employeeLogin() {
        if (isLoggedIn() && getUserRole() === 'employee') {
            redirect(BASE_URL . '/employee/dashboard');
        }
        view('auth/employee-login');
    }
    
    public function employeeLoginProcess() {
        verify_csrf();
        
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE username = ? AND role = 'employee' AND status = 'active'",
            [$username]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            $this->logActivity($user['id'], 'Employee Login', 'Employee logged in successfully');
            redirect(BASE_URL . '/employee/dashboard');
        }
        
        $_SESSION['error'] = 'Invalid credentials';
        redirect(BASE_URL . '/employee/login');
    }
    
    public function candidateLogin() {
        if (isLoggedIn() && getUserRole() === 'candidate') {
            redirect(BASE_URL . '/candidate/dashboard');
        }
        view('auth/candidate-login');
    }
    
    public function candidateLoginProcess() {
        verify_csrf();
        
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ? AND role = 'candidate' AND status = 'active'",
            [$email]
        );
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            
            $this->logActivity($user['id'], 'Candidate Login', 'Candidate logged in successfully');
            redirect(BASE_URL . '/candidate/dashboard');
        }
        
        $_SESSION['error'] = 'Invalid credentials';
        redirect(BASE_URL . '/candidate/login');
    }
    
    public function candidateRegister() {
        view('auth/candidate-register');
    }
    
    public function candidateRegisterProcess() {
        verify_csrf();
        
        $username = sanitize($_POST['username'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $full_name = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        
        // Validation [web:17][web:20]
        if (strlen($password) < 8) {
            $_SESSION['error'] = 'Password must be at least 8 characters';
            redirect(BASE_URL . '/candidate/register');
        }
        
        // Check existing user
        $existing = $this->db->fetchOne(
            "SELECT id FROM users WHERE username = ? OR email = ?",
            [$username, $email]
        );
        
        if ($existing) {
            $_SESSION['error'] = 'Username or email already exists';
            redirect(BASE_URL . '/candidate/register');
        }
        
        // Create user with secure password hashing [web:17][web:20]
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $this->db->query(
            "INSERT INTO users (username, email, password, full_name, phone, role, status) VALUES (?, ?, ?, ?, ?, 'candidate', 'active')",
            [$username, $email, $hashedPassword, $full_name, $phone]
        );
        
        $_SESSION['success'] = 'Registration successful! Please login.';
        redirect(BASE_URL . '/candidate/login');
    }
    
    public function logout() {
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId) {
            $this->logActivity($userId, 'Logout', 'User logged out');
        }
        
        session_unset();
        session_destroy();
        redirect(BASE_URL);
    }
    
    private function logActivity($userId, $action, $description) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $this->db->query(
            "INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)",
            [$userId, $action, $description, $ip]
        );
    }
}
