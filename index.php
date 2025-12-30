<?php
// Load configuration
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';

// Load core files
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/core/Helper.php';

// Initialize session
initSession();

// Create router instance
$router = new Router('/ats-system');

// Auth routes
$router->get('/', 'AuthController', 'index');
$router->get('/admin/login', 'AuthController', 'adminLogin');
$router->post('/admin/login', 'AuthController', 'adminLoginProcess');
$router->get('/employee/login', 'AuthController', 'employeeLogin');
$router->post('/employee/login', 'AuthController', 'employeeLoginProcess');
$router->get('/candidate/login', 'AuthController', 'candidateLogin');
$router->post('/candidate/login', 'AuthController', 'candidateLoginProcess');
$router->get('/candidate/register', 'AuthController', 'candidateRegister');
$router->post('/candidate/register', 'AuthController', 'candidateRegisterProcess');
$router->get('/logout', 'AuthController', 'logout');

// Admin routes
$router->get('/admin/dashboard', 'AdminController', 'dashboard');
$router->get('/admin/employees', 'AdminController', 'employees');
$router->post('/admin/employees/create', 'AdminController', 'createEmployee');
$router->get('/admin/jobs', 'AdminController', 'jobs');
$router->post('/admin/jobs/create', 'AdminController', 'createJob');
$router->post('/admin/assign-job', 'AdminController', 'assignJob');
$router->get('/admin/analytics', 'AdminController', 'analytics');
$router->get('/admin/reports', 'AdminController', 'reports');

// Employee routes
$router->get('/employee/dashboard', 'EmployeeController', 'dashboard');
$router->get('/employee/my-jobs', 'EmployeeController', 'myJobs');
$router->post('/employee/job/update', 'EmployeeController', 'addJobUpdate');
// $router->get('/employee/applications/{job_id}', 'EmployeeController', 'viewApplications');
$router->get('/employee/applications/{id}', 'EmployeeController', 'viewApplications');
$router->post('/employee/application/status', 'EmployeeController', 'updateApplicationStatus');
$router->post('/employee/jobs/create', 'EmployeeController', 'createJob');

// Candidate routes
$router->get('/candidate/dashboard', 'CandidateController', 'dashboard');
$router->get('/candidate/jobs', 'CandidateController', 'browseJobs');
$router->get('/candidate/job/{id}', 'CandidateController', 'viewJob');
$router->post('/candidate/apply', 'CandidateController', 'applyJob');
$router->get('/candidate/applications', 'CandidateController', 'myApplications');
$router->get('/candidate/profile', 'CandidateController', 'profile');

// API routes for charts
$router->get('/api/admin/chart-data', 'AdminController', 'getChartData');
$router->get('/api/employee/chart-data', 'EmployeeController', 'getChartData');

// Dispatch the route
$router->dispatch();
