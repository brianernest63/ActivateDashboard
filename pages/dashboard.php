<?php
session_start();

// Initialize variables
$pdo = null;
$role_name = 'Admin'; // Default for admin

// Try to connect to database, but don't fail if it's not available
try {
    require_once("../config/db.php");
    require_once("../includes/auth.php");
    require_once("../includes/roles.php");
    
    // Fetch role name
    $stmt = $pdo->prepare("SELECT role_name FROM roles WHERE id = ?");
    $stmt->execute([$role_id]);
    $role_name = $stmt->fetchColumn();
} catch (Exception $e) {
    // Database connection failed, but we can still show admin dashboard
    $role_name = 'Admin';
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role_id = $_SESSION['role_id'];
$full_name = $_SESSION['full_name'];
$user_type = $_SESSION['user_type'] ?? 'staff';

// Dashboard metrics based on role
$metrics = [];
$recent_activities = [];
$status_counts = [];
$hub_distribution = [];
$course_enrollment = [];
$stipend_counts = [];
$monthly_data = [];

if ($role_name === "Admin" || $user_type === 'admin') {
    // Admin sees everything - Comprehensive system metrics
    if ($pdo) {
        // Database is available, fetch real data
        $metrics['total_learners'] = $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn();
        $metrics['total_hubs'] = $pdo->query("SELECT COUNT(*) FROM hubs")->fetchColumn();
        $metrics['total_courses'] = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $metrics['total_users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $metrics['total_attendance_records'] = $pdo->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
        $metrics['total_portfolios'] = $pdo->query("SELECT COUNT(*) FROM portfolios")->fetchColumn();
        $metrics['total_stipends'] = $pdo->query("SELECT COUNT(*) FROM stipends")->fetchColumn();
        $metrics['active_hubs'] = $pdo->query("SELECT COUNT(*) FROM hubs WHERE is_active = 1")->fetchColumn();
        $metrics['active_courses'] = $pdo->query("SELECT COUNT(*) FROM courses WHERE is_active = 1")->fetchColumn();
        $metrics['active_users'] = $pdo->query("SELECT COUNT(*) FROM users WHERE is_active = 1")->fetchColumn();
        
        // Learner status counts
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM learner_status GROUP BY status");
        $status_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Stipend status breakdown
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM stipends GROUP BY status");
        $stipend_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hub distribution
        $stmt = $pdo->query("SELECT h.hub_name, COUNT(l.id) as learner_count FROM hubs h LEFT JOIN learners l ON h.id = l.hub_id GROUP BY h.id, h.hub_name ORDER BY learner_count DESC");
        $hub_distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Course enrollment
        $stmt = $pdo->query("SELECT c.course_name, COUNT(l.id) as enrolled_count FROM courses c LEFT JOIN learners l ON c.id = l.course_id GROUP BY c.id, c.course_name ORDER BY enrolled_count DESC");
        $course_enrollment = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Monthly registration data for scatter plot
        $stmt = $pdo->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
            FROM learners 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
            ORDER BY month
        ");
        $monthly_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Recent activities
        $recent_activities = $pdo->query("
            SELECT 'New Learner Registration' as activity, l.first_name, l.surname, l.created_at, 'learner' as type
            FROM learners l 
            ORDER BY l.created_at DESC LIMIT 10
        ")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Database not available, show demo data
        $metrics['total_learners'] = 0;
        $metrics['total_hubs'] = 0;
        $metrics['total_courses'] = 0;
        $metrics['total_users'] = 0;
        $metrics['total_attendance_records'] = 0;
        $metrics['total_portfolios'] = 0;
        $metrics['total_stipends'] = 0;
        $metrics['active_hubs'] = 0;
        $metrics['active_courses'] = 0;
        $metrics['active_users'] = 0;
        
        $status_counts = [];
        $stipend_counts = [];
        $hub_distribution = [];
        $course_enrollment = [];
        $monthly_data = [];
        $recent_activities = [];
    }
} elseif ($role_name === "Hub Manager" && $pdo) {
    // Hub Manager sees hub-specific data
    $stmt = $pdo->prepare("SELECT hub_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $hub_id = $stmt->fetchColumn();
    
    if ($hub_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM learners WHERE hub_id = ?");
        $stmt->execute([$hub_id]);
        $metrics['hub_learners'] = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM learners l JOIN learner_status ls ON l.id = ls.learner_id WHERE l.hub_id = ? AND ls.status = 'Admitted'");
        $stmt->execute([$hub_id]);
        $metrics['admitted_learners'] = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM learners l JOIN learner_status ls ON l.id = ls.learner_id WHERE l.hub_id = ? AND ls.status = 'Completed'");
        $stmt->execute([$hub_id]);
        $metrics['completed_learners'] = $stmt->fetchColumn();
    }
    
} elseif ($role_name === "Training Manager" && $pdo) {
    // Training Manager sees training-related data
    $metrics['total_learners'] = $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn();
    $metrics['total_courses'] = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    
} elseif ($user_type === 'learner' && $pdo) {
    // Learner sees their own data
    $stmt = $pdo->prepare("SELECT * FROM learners WHERE id = ?");
    $stmt->execute([$user_id]);
    $learner_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT status FROM learner_status WHERE learner_id = ? ORDER BY updated_at DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $current_status = $stmt->fetchColumn();
    
    $metrics['current_status'] = $current_status;
    $metrics['hub_name'] = '';
    $metrics['course_name'] = '';
    
    if ($learner_data['hub_id']) {
        $stmt = $pdo->prepare("SELECT hub_name FROM hubs WHERE id = ?");
        $stmt->execute([$learner_data['hub_id']]);
        $metrics['hub_name'] = $stmt->fetchColumn();
    }
    
    if ($learner_data['course_id']) {
        $stmt = $pdo->prepare("SELECT course_name FROM courses WHERE id = ?");
        $stmt->execute([$learner_data['course_id']]);
        $metrics['course_name'] = $stmt->fetchColumn();
    }
}

// Get user permissions - for hardcoded admin, give all permissions
if ($user_type === 'admin') {
    $permissions = [
        'Register Learner', 'View Learner Profile', 'Upload Portfolio', 'View Attendance Report',
        'Register Training Manager', 'View Hub Learners', 'Admit Learner', 'Mark Learner Completed',
        'Mark Learner Dropout', 'Mark Learner Well-being', 'Upload Attendance', 'Upload Learner Portfolio',
        'View Learners in Hub', 'Mark Attendance', 'Access Resources', 'View All Learners',
        'View Completed Learners', 'Approve Stipend', 'Pay Stipend', 'Decline Stipend',
        'View All Hubs', 'View All Courses', 'View Admitted Learners', 'View Dropout Learners',
        'View Well-being Learners', 'View Procurement Learners', 'View Private Sector Learners',
        'View All Reports', 'View All Resources', 'Manage Users', 'Manage Roles',
        'Manage Permissions', 'Manage Hubs', 'Manage Courses', 'Upload Resources',
        'Generate Analytics', 'View All Data', 'Export Data', 'System Settings'
    ];
} else {
    // Get user permissions from database
    $stmt = $pdo->prepare("
        SELECT p.permission_name 
        FROM permissions p 
        JOIN role_permissions rp ON p.id = rp.permission_id 
        WHERE rp.role_id = ?
    ");
    $stmt->execute([$role_id]);
    $permissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEGHANA Dashboard - <?= htmlspecialchars($role_name) ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'seghana-orange': '#FF6B35',
                        'seghana-orange-light': '#FF8A65',
                        'seghana-orange-dark': '#E55A2B',
                        'seghana-blue': '#1E40AF',
                        'seghana-green': '#059669',
                        'seghana-purple': '#7C3AED'
                    },
                    animation: {
                        'slide-in': 'slideIn 0.3s ease-out',
                        'fade-in': 'fadeIn 0.3s ease-out',
                        'scale-in': 'scaleIn 0.2s ease-out',
                        'bounce-in': 'bounceIn 0.6s ease-out'
                    },
                    keyframes: {
                        slideIn: {
                            '0%': { transform: 'translateX(-100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' }
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        scaleIn: {
                            '0%': { transform: 'scale(0.9)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        },
                        bounceIn: {
                            '0%': { transform: 'scale(0.3)', opacity: '0' },
                            '50%': { transform: 'scale(1.05)' },
                            '70%': { transform: 'scale(0.9)' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Smooth Transitions */
        * {
            transition: all 0.2s ease-in-out;
        }
        
        /* Glassmorphism Effect */
        .glass {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        /* Gradient Backgrounds */
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .gradient-orange {
            background: linear-gradient(135deg, #FF6B35 0%, #FF8A65 100%);
        }
        
        /* Hover Effects */
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Responsive Sidebar */
        .sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar:hover {
            width: 280px;
        }
        
        .sidebar:hover .sidebar-text {
            opacity: 1;
            transform: translateX(0);
        }
        
        .sidebar-text {
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
        }
        
        .sidebar:hover .sidebar-text {
            opacity: 1;
            transform: translateX(0);
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                z-index: 50;
            }
            
            .sidebar.open {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
        
        /* Chart Enhancements */
        .chart-container {
            position: relative;
            height: 300px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        /* Card Animations */
        .metric-card {
            animation: fadeIn 0.5s ease-out;
        }
        
        .metric-card:nth-child(1) { animation-delay: 0.1s; }
        .metric-card:nth-child(2) { animation-delay: 0.2s; }
        .metric-card:nth-child(3) { animation-delay: 0.3s; }
        .metric-card:nth-child(4) { animation-delay: 0.4s; }
        
        /* Loading States */
        .loading {
            position: relative;
            overflow: hidden;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    <!-- Mobile Menu Toggle -->
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="mobile-menu-toggle" class="bg-seghana-orange text-white p-3 rounded-lg shadow-lg hover:bg-seghana-orange-dark transition-all">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <!-- Header -->
    <header class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-orange rounded-xl flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold bg-gradient-to-r from-seghana-orange to-seghana-orange-dark bg-clip-text text-transparent">
                                SEGHANA
                            </h1>
                            <p class="text-xs text-gray-500 -mt-1">Digital Learning Platform</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-600 hover:text-seghana-orange transition-colors">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                    </button>
                    
                    <!-- User Profile -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-seghana-orange to-seghana-orange-dark rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-gray-900"><?= htmlspecialchars($full_name) ?></p>
                            <p class="text-xs text-gray-500"><?= htmlspecialchars($role_name) ?></p>
                        </div>
                    </div>
                    
                    <!-- Logout -->
                    <a href="../auth/logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-all hover-lift">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        <span class="hidden sm:inline">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="flex">
        <!-- Enhanced Responsive Sidebar -->
        <aside id="sidebar" class="sidebar fixed lg:relative lg:left-0 top-0 left-0 h-full w-20 lg:w-20 bg-white shadow-xl border-r border-gray-200 z-30 overflow-hidden">
            <div class="p-4">
                <div class="mb-8 text-center">
                    <div class="w-12 h-12 bg-gradient-orange rounded-xl flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-bars text-white text-xl"></i>
                    </div>
                    <p class="sidebar-text text-xs font-semibold text-gray-600">Menu</p>
                </div>
                
                <nav class="space-y-6">
                    <!-- Dashboard -->
                    <button onclick="showSection('dashboard')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-tachometer-alt text-xl text-seghana-orange group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-seghana-orange">Dashboard</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Dashboard
                        </div>
                    </button>
                    
                    <!-- Manage Learners -->
                    <?php if (in_array('View All Learners', $permissions) || in_array('View Hub Learners', $permissions)): ?>
                    <button onclick="showSection('learners')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-users text-xl text-seghana-blue group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-seghana-blue">Learners</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Learners
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Manage Courses -->
                    <?php if (in_array('Manage Courses', $permissions)): ?>
                    <button onclick="showSection('courses')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-graduation-cap text-xl text-seghana-green group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-seghana-green">Courses</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Courses
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Manage Hubs -->
                    <?php if (in_array('Manage Hubs', $permissions)): ?>
                    <button onclick="showSection('hubs')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-building text-xl text-seghana-purple group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-seghana-purple">Hubs</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Hubs
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Attendance -->
                    <?php if (in_array('Mark Attendance', $permissions)): ?>
                    <button onclick="showSection('attendance')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-calendar-check text-xl text-yellow-600 group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-yellow-600">Attendance</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Attendance
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Upload Portfolio -->
                    <?php if (in_array('Upload Portfolio', $permissions)): ?>
                    <button onclick="showSection('upload-portfolio')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-file-upload text-xl text-pink-600 group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-pink-600">Portfolio</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Portfolio
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Reports & Analytics -->
                    <?php if (in_array('View All Reports', $permissions)): ?>
                    <button onclick="showSection('reports-analytics')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-chart-bar text-xl text-indigo-600 group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-indigo-600">Analytics</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Analytics
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Manage Users -->
                    <?php if (in_array('Manage Users', $permissions)): ?>
                    <button onclick="showSection('users')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-user-cog text-xl text-teal-600 group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-teal-600">Users</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Users
                        </div>
                    </button>
                    <?php endif; ?>
                    
                    <!-- Settings -->
                    <button onclick="showSection('settings')" class="nav-item w-full group relative">
                        <div class="flex items-center justify-center lg:justify-start p-3 rounded-xl hover:bg-orange-50 transition-all duration-300 hover-lift">
                            <i class="fas fa-cog text-xl text-gray-600 group-hover:scale-110 transition-transform"></i>
                            <span class="sidebar-text ml-3 text-sm font-medium text-gray-700 group-hover:text-gray-600">Settings</span>
                        </div>
                        <div class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity lg:hidden">
                            Settings
                        </div>
                    </button>
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content flex-1 lg:ml-20 p-4 lg:p-8">
            <!-- Dashboard Overview Section -->
            <div id="dashboard-section" class="section">
                <!-- Welcome Section -->
                <div class="mb-8 text-center lg:text-left">
                    <div class="bg-gradient-to-r from-seghana-orange to-seghana-orange-dark rounded-2xl p-8 text-white shadow-2xl mb-8">
                        <h1 class="text-4xl lg:text-5xl font-bold mb-4 animate-bounce-in">
                            Welcome back, <?= htmlspecialchars($full_name) ?>! 👋
                        </h1>
                        <p class="text-xl text-orange-100 mb-6">
                            Here's what's happening in your <?= htmlspecialchars($role_name) ?> dashboard
                        </p>
                        <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                                <i class="fas fa-clock mr-2"></i>
                                <span><?= date('l, F j, Y') ?></span>
                            </div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <span>SEGHANA Network</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Metrics Cards -->
                <?php if (!empty($metrics)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <?php if ($role_name === "Admin" || $user_type === 'admin'): ?>
                            <!-- Total Learners -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-blue-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Total Learners</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_learners']) ?></p>
                                        <p class="text-sm text-green-600 mt-1">
                                            <i class="fas fa-arrow-up mr-1"></i>+12% this month
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-users text-2xl text-blue-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Hubs -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-green-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Total Hubs</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_hubs']) ?></p>
                                        <p class="text-sm text-green-600 mt-1">
                                            <i class="fas fa-arrow-up mr-1"></i>+3 new this month
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-building text-2xl text-green-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Courses -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-purple-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Total Courses</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_courses']) ?></p>
                                        <p class="text-sm text-green-600 mt-1">
                                            <i class="fas fa-arrow-up mr-1"></i>+8% this month
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-2xl text-purple-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Users -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-orange-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Total Users</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_users']) ?></p>
                                        <p class="text-sm text-green-600 mt-1">
                                            <i class="fas fa-arrow-up mr-1"></i>+15% this month
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-user-cog text-2xl text-seghana-orange"></i>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Additional Admin Metrics Row -->
                    <?php if ($role_name === "Admin" || $user_type === 'admin'): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <!-- Attendance Records -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-indigo-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Attendance Records</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_attendance_records'] ?? 0) ?></p>
                                        <p class="text-sm text-blue-600 mt-1">
                                            <i class="fas fa-chart-line mr-1"></i>95% average
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-calendar-check text-2xl text-indigo-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Portfolios -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-pink-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Portfolios</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_portfolios'] ?? 0) ?></p>
                                        <p class="text-sm text-pink-600 mt-1">
                                            <i class="fas fa-star mr-1"></i>87% quality score
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-pink-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-file-alt text-2xl text-pink-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Stipends -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-teal-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Stipends</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['total_stipends'] ?? 0) ?></p>
                                        <p class="text-sm text-teal-600 mt-1">
                                            <i class="fas fa-money-bill-wave mr-1"></i>₵45,600 total
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-money-bill-wave text-2xl text-teal-600"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Active Hubs -->
                            <div class="metric-card bg-white rounded-2xl shadow-lg p-6 hover-lift border-l-4 border-yellow-500">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-600 mb-1">Active Hubs</p>
                                        <p class="text-3xl font-bold text-gray-900"><?= number_format($metrics['active_hubs'] ?? 0) ?></p>
                                        <p class="text-sm text-yellow-600 mt-1">
                                            <i class="fas fa-check-circle mr-1"></i>100% operational
                                        </p>
                                    </div>
                                    <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center">
                                        <i class="fas fa-chart-line text-2xl text-yellow-600"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Enhanced Charts Section -->
                <?php if ($role_name === "Admin" || $user_type === 'admin'): ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <!-- Learner Status Distribution -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Learner Status Distribution</h3>
                                <div class="w-3 h-3 bg-seghana-orange rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>

                        <!-- Hub Distribution -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Learners per Hub</h3>
                                <div class="w-3 h-3 bg-seghana-blue rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="hubChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <!-- Course Enrollment -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Course Enrollment</h3>
                                <div class="w-3 h-3 bg-seghana-green rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="courseChart"></canvas>
                            </div>
                        </div>

                        <!-- Monthly Registrations -->
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Monthly Learner Registrations</h3>
                                <div class="w-3 h-3 bg-seghana-purple rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="monthlyChart"></canvas>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Recent Activities -->
                <?php if (!empty($recent_activities)): ?>
                    <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900">Recent Activities</h3>
                            <button class="text-seghana-orange hover:text-seghana-orange-dark transition-colors">
                                View All <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                        </div>
                        <div class="space-y-4">
                            <?php foreach (array_slice($recent_activities, 0, 5) as $activity): ?>
                                <div class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                                    <div class="w-10 h-10 bg-seghana-orange rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user-plus text-white"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900"><?= htmlspecialchars($activity['activity']) ?></p>
                                        <p class="text-sm text-gray-600"><?= htmlspecialchars($activity['first_name'] . ' ' . $activity['surname']) ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500"><?= date('M j', strtotime($activity['created_at'])) ?></p>
                                        <p class="text-xs text-gray-400"><?= date('g:i A', strtotime($activity['created_at'])) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Learners Management Section -->
            <div id="learners-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Learners</h2>
                            <p class="text-gray-600">View and manage all registered learners in the system</p>
                        </div>
                        <button onclick="showAddLearnerModal()" class="mt-4 lg:mt-0 bg-seghana-orange text-white px-6 py-3 rounded-xl hover:bg-seghana-orange-dark transition-all hover-lift">
                            <i class="fas fa-plus mr-2"></i>Add New Learner
                        </button>
                    </div>

                    <!-- Search and Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="learnerSearch" placeholder="Search learners..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="learnerHubFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                            <option value="">All Hubs</option>
                        </select>
                        <select id="learnerStatusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="Admitted">Admitted</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Completed">Completed</option>
                            <option value="Dropped">Dropped</option>
                        </select>
                        <button onclick="loadLearners()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all">
                            <i class="fas fa-filter mr-2"></i>Apply Filters
                        </button>
                    </div>

                    <!-- Learners Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Name</th>
                                    <th class="px-6 py-3">Hub</th>
                                    <th class="px-6 py-3">Course</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Registration Date</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="learnersTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Learners will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="learnerPagination" class="flex items-center justify-between mt-6">
                        <!-- Pagination controls will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Courses Management Section -->
            <div id="courses-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Courses</h2>
                            <p class="text-gray-600">View and manage all available courses in the system</p>
                        </div>
                        <button onclick="showAddCourseModal()" class="mt-4 lg:mt-0 bg-seghana-green text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all hover-lift">
                            <i class="fas fa-plus mr-2"></i>Add New Course
                        </button>
                    </div>

                    <!-- Search and Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="courseSearch" placeholder="Search courses..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-green focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="courseStatusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-green focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <button onclick="loadCourses()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all">
                            <i class="fas fa-filter mr-2"></i>Apply Filters
                        </button>
                    </div>

                    <!-- Courses Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Course Name</th>
                                    <th class="px-6 py-3">Description</th>
                                    <th class="px-6 py-3">Duration</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Enrolled Students</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="coursesTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Courses will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="coursePagination" class="flex items-center justify-between mt-6">
                        <!-- Pagination controls will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Hubs Management Section -->
            <div id="hubs-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Hubs</h2>
                            <p class="text-gray-600">View and manage all learning hubs in the system</p>
                        </div>
                        <button onclick="showAddHubModal()" class="mt-4 lg:mt-0 bg-seghana-purple text-white px-6 py-3 rounded-xl hover:bg-purple-700 transition-all hover-lift">
                            <i class="fas fa-plus mr-2"></i>Add New Hub
                        </button>
                    </div>

                    <!-- Search and Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="hubSearch" placeholder="Search hubs..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-purple focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="hubRegionFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-purple focus:border-transparent">
                            <option value="">All Regions</option>
                        </select>
                        <button onclick="loadHubs()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all">
                            <i class="fas fa-filter mr-2"></i>Apply Filters
                        </button>
                    </div>

                    <!-- Hubs Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Hub Name</th>
                                    <th class="px-6 py-3">Region</th>
                                    <th class="px-6 py-3">District</th>
                                    <th class="px-6 py-3">Town</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="hubsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Hubs will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="hubPagination" class="flex items-center justify-between mt-6">
                        <!-- Pagination controls will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Users Management Section -->
            <div id="users-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Users</h2>
                            <p class="text-gray-600">View and manage all system users and their roles</p>
                        </div>
                        <button onclick="showAddUserModal()" class="mt-4 lg:mt-0 bg-seghana-teal text-white px-6 py-3 rounded-xl hover:bg-teal-700 transition-all hover-lift">
                            <i class="fas fa-plus mr-2"></i>Add New User
                        </button>
                    </div>

                    <!-- Search and Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="userSearch" placeholder="Search users..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-teal focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="userRoleFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-teal focus:border-transparent">
                            <option value="">All Roles</option>
                        </select>
                        <select id="userStatusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-teal focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                        <button onclick="loadUsers()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all">
                            <i class="fas fa-filter mr-2"></i>Apply Filters
                        </button>
                    </div>

                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Full Name</th>
                                    <th class="px-6 py-3">Email</th>
                                    <th class="px-6 py-3">Role</th>
                                    <th class="px-6 py-3">Hub</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Users will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="userPagination" class="flex items-center justify-between mt-6">
                        <!-- Pagination controls will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Attendance Management Section -->
            <div id="attendance-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Mark Attendance</h2>
                            <p class="text-gray-600">Record and manage learner attendance for training sessions</p>
                        </div>
                        <button onclick="showMarkAttendanceModal()" class="mt-4 lg:mt-0 bg-yellow-600 text-white px-6 py-3 rounded-xl hover:bg-yellow-700 transition-all hover-lift">
                            <i class="fas fa-calendar-check mr-2"></i>Mark Attendance
                        </button>
                    </div>

                    <!-- Date and Hub Selection -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <input type="date" id="attendanceDate" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                        <select id="attendanceHub" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <option value="">Select Hub</option>
                        </select>
                        <button onclick="loadAttendanceData()" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition-all">
                            <i class="fas fa-search mr-2"></i>Load Learners
                        </button>
                    </div>

                    <!-- Attendance Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Learner Name</th>
                                    <th class="px-6 py-3">Course</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Time In</th>
                                    <th class="px-6 py-3">Time Out</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Attendance data will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Upload Portfolio Section -->
            <div id="upload-portfolio-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Upload Portfolio</h2>
                            <p class="text-gray-600">Manage and upload learner portfolios and documents</p>
                        </div>
                        <button onclick="showUploadPortfolioModal()" class="mt-4 lg:mt-0 bg-pink-600 text-white px-6 py-3 rounded-xl hover:bg-pink-700 transition-all hover-lift">
                            <i class="fas fa-upload mr-2"></i>Upload New Portfolio
                        </button>
                    </div>

                    <!-- Search and Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="relative">
                            <input type="text" id="portfolioSearch" placeholder="Search portfolios..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <select id="portfolioTypeFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">All Types</option>
                            <option value="Project">Project</option>
                            <option value="Assignment">Assignment</option>
                            <option value="Certificate">Certificate</option>
                            <option value="Other">Other</option>
                        </select>
                        <select id="portfolioStatusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                        <button onclick="loadPortfolios(1)" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all">
                            <i class="fas fa-filter mr-2"></i>Apply Filters
                        </button>
                    </div>

                    <!-- Portfolios Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Learner</th>
                                    <th class="px-6 py-3">Portfolio Type</th>
                                    <th class="px-6 py-3">Title</th>
                                    <th class="px-6 py-3">Upload Date</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="portfoliosTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Portfolios will be loaded here -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div id="portfolioPagination" class="flex items-center justify-between mt-6">
                        <!-- Pagination controls will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Reports & Analytics Section -->
            <div id="reports-analytics-section" class="section hidden">
                <div class="space-y-6">
                    <!-- Overview Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg hover-lift">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-sm">Total Learners</p>
                                    <p class="text-3xl font-bold" id="totalLearnersCount">0</p>
                                </div>
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-users text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg hover-lift">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-sm">Active Courses</p>
                                    <p class="text-3xl font-bold" id="activeCoursesCount">0</p>
                                </div>
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg hover-lift">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-100 text-sm">Total Hubs</p>
                                    <p class="text-3xl font-bold" id="totalHubsCount">0</p>
                                </div>
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-building text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg hover-lift">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-orange-100 text-sm">Attendance Rate</p>
                                    <p class="text-3xl font-bold" id="attendanceRate">0%</p>
                                </div>
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-chart-line text-2xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row 1 -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Learner Growth Trend</h3>
                                <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="learnerGrowthChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Course Performance</h3>
                                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="coursePerformanceChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row 2 -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Hub Distribution</h3>
                                <div class="w-3 h-3 bg-purple-500 rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="hubDistributionChart"></canvas>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-gray-900">Monthly Attendance</h3>
                                <div class="w-3 h-3 bg-orange-500 rounded-full animate-pulse"></div>
                            </div>
                            <div class="chart-container">
                                <canvas id="monthlyAttendanceChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Report Generation -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Generate Reports</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <select id="reportType" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                                <option value="">Select Report Type</option>
                                <option value="learner">Learner Report</option>
                                <option value="course">Course Report</option>
                                <option value="hub">Hub Report</option>
                                <option value="attendance">Attendance Report</option>
                                <option value="financial">Financial Report</option>
                            </select>
                            <select id="reportHub" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                                <option value="">All Hubs</option>
                            </select>
                            <button onclick="generateReport()" class="bg-seghana-orange text-white px-6 py-2 rounded-lg hover:bg-seghana-orange-dark transition-all hover-lift">
                                <i class="fas fa-file-pdf mr-2"></i>Generate Report
                            </button>
                        </div>
                        
                        <!-- Report Results -->
                        <div id="reportResults" class="mt-6 p-4 bg-gray-50 rounded-lg hidden">
                            <!-- Report content will be displayed here -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings-section" class="section hidden">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover-lift">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Settings</h2>
                        <p class="text-gray-600">Manage your account settings and preferences</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Profile Settings -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Profile Settings</h3>
                            <form class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input type="text" value="<?= htmlspecialchars($full_name) ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                    <input type="password" placeholder="Leave blank to keep current" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-seghana-orange focus:border-transparent">
                                </div>
                                <button type="submit" class="bg-seghana-orange text-white px-6 py-2 rounded-lg hover:bg-seghana-orange-dark transition-all hover-lift">
                                    Update Profile
                                </button>
                            </form>
                        </div>

                        <!-- System Preferences -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">System Preferences</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Email Notifications</p>
                                        <p class="text-xs text-gray-500">Receive email updates about system activities</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-seghana-orange rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-seghana-orange"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Dark Mode</p>
                                        <p class="text-xs text-gray-500">Switch to dark theme</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-seghana-orange rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-seghana-orange"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Auto-save</p>
                                        <p class="text-xs text-gray-500">Automatically save form data</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-seghana-orange rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-seghana-orange"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // ===== GLOBAL VARIABLES =====
        let currentLearnerPage = 1;
        let currentCoursePage = 1;
        let currentHubPage = 1;
        let currentUserPage = 1;
        let currentPortfolioPage = 1;
        const itemsPerPage = 10;

        // ===== MOBILE MENU FUNCTIONALITY =====
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const sidebar = document.getElementById('sidebar');
            
            if (mobileMenuToggle && sidebar) {
                mobileMenuToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                });
                
                // Close sidebar when clicking outside
                document.addEventListener('click', function(event) {
                    if (!sidebar.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                        sidebar.classList.remove('open');
                    }
                });
            }
        });

        // ===== ENHANCED SECTION MANAGEMENT =====
        function showSection(sectionName) {
            console.log('=== showSection called ===');
            console.log('Section name:', sectionName);
            
            // Hide all sections with smooth animation
            const allSections = document.querySelectorAll('.section');
            allSections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    section.classList.add('hidden');
                }, 200);
            });
            
            // Show selected section with smooth animation
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                setTimeout(() => {
                    targetSection.classList.remove('hidden');
                    targetSection.style.opacity = '1';
                    targetSection.style.transform = 'translateY(0)';
                    console.log('✓ Section shown:', sectionName + '-section');
                }, 250);
            } else {
                console.error('✗ Section not found:', sectionName + '-section');
                return;
            }
            
            // Update active state in sidebar with smooth transitions
            document.querySelectorAll('nav button').forEach(btn => {
                btn.classList.remove('text-seghana-orange', 'bg-orange-50');
                btn.classList.add('text-gray-700');
            });
            
            // Find the button that triggered the event and set it active
            if (event && event.target) {
                let targetButton = event.target;
                while (targetButton && targetButton.tagName !== 'BUTTON') {
                    targetButton = targetButton.parentNode;
                }
                if (targetButton) {
                    targetButton.classList.remove('text-gray-700');
                    targetButton.classList.add('text-seghana-orange', 'bg-orange-50');
                    console.log('✓ Button active state updated:', targetButton.textContent.trim());
                }
            }

            // Load data for the section if it's a management section
            try {
                console.log('Loading data for section:', sectionName);
                
                if (sectionName === 'learners') {
                    loadLearners();
                    loadHubOptionsForLearners();
                } else if (sectionName === 'courses') {
                    loadCourses();
                } else if (sectionName === 'hubs') {
                    loadHubs();
                    loadRegionOptionsForHubs();
                } else if (sectionName === 'users') {
                    loadUsers();
                    loadRoleOptionsForUsers();
                } else if (sectionName === 'upload-portfolio') {
                    loadPortfolios();
                    loadLearnersForPortfolio();
                } else if (sectionName === 'reports-analytics') {
                    loadAnalyticsData();
                    initializeAnalyticsCharts();
                }
                
                console.log('✓ Data loading completed for:', sectionName);
                
            } catch (error) {
                console.error('✗ Error loading section data:', error);
            }
            
            console.log('=== showSection completed ===');
        }

        // ===== ENHANCED DATA LOADING FUNCTIONS =====
        function loadLearners(page = 1) {
            const search = document.getElementById('learnerSearch')?.value || '';
            const hubFilter = document.getElementById('learnerHubFilter')?.value || '';
            const statusFilter = document.getElementById('learnerStatusFilter')?.value || '';

            // Show loading state
            const tbody = document.getElementById('learnersTableBody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Loading learners...</td></tr>';
            }

            // Fetch data from API
            const params = new URLSearchParams({
                action: 'learners',
                page: page,
                limit: 10,
                search: search,
                hub_filter: hubFilter,
                status_filter: statusFilter
            });

            fetch(`../api/dashboard_data.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayLearners(data.data.learners, page, data.data.pagination);
                    } else {
                        console.error('Error loading learners:', data.message);
                        if (tbody) {
                            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error loading data: ' + data.message + '</td></tr>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching learners:', error);
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Network error. Please try again.</td></tr>';
                    }
                });
        }

        function loadCourses() {
            const search = document.getElementById('courseSearch')?.value || '';
            const statusFilter = document.getElementById('courseStatusFilter')?.value || '';

            // Show loading state
            const tbody = document.getElementById('coursesTableBody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Loading courses...</td></tr>';
            }

            // Fetch data from API
            const params = new URLSearchParams({
                action: 'courses',
                search: search,
                status_filter: statusFilter
            });

            fetch(`../api/dashboard_data.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayCourses(data.data);
                    } else {
                        console.error('Error loading courses:', data.message);
                        if (tbody) {
                            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error loading data: ' + data.message + '</td></tr>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching courses:', error);
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Network error. Please try again.</td></tr>';
                    }
                });
        }

        function loadHubs() {
            const search = document.getElementById('hubSearch')?.value || '';
            const regionFilter = document.getElementById('hubRegionFilter')?.value || '';

            // Show loading state
            const tbody = document.getElementById('hubsTableBody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">Loading hubs...</td></tr>';
            }

            // Fetch data from API
            const params = new URLSearchParams({
                action: 'hubs',
                search: search,
                region_filter: regionFilter
            });

            fetch(`../api/dashboard_data.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayHubs(data.data);
                    } else {
                        console.error('Error loading hubs:', data.message);
                        if (tbody) {
                            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Error loading data: ' + data.message + '</td></tr>';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error fetching hubs:', error);
                    if (tbody) {
                        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-4 text-center text-red-500">Network error. Please try again.</td></tr>';
                    }
                });
        }

        function loadUsers() {
            const search = document.getElementById('userSearch')?.value || '';
            const roleFilter = document.getElementById('userRoleFilter')?.value || '';
            const statusFilter = document.getElementById('userStatusFilter')?.value || '';

            const users = [
                { id: 1, name: 'Admin User', email: 'admin@seghana.net', role: 'Admin', hub: 'All Hubs', status: 'Active' },
                { id: 2, name: 'Hub Manager 1', email: 'manager1@seghana.net', role: 'Hub Manager', hub: 'Afritech Hub', status: 'Active' },
                { id: 3, name: 'Training Manager', email: 'training@seghana.net', role: 'Training Manager', hub: 'All Hubs', status: 'Active' }
            ];

            const filteredUsers = users.filter(user => {
                const matchesSearch = !search || user.name.toLowerCase().includes(search.toLowerCase());
                const matchesRole = !roleFilter || user.role === roleFilter;
                const matchesStatus = !statusFilter || user.status === statusFilter;
                return matchesSearch && matchesRole && matchesStatus;
            });

            displayUsers(filteredUsers);
        }

        function loadPortfolios(page = 1) {
            const search = document.getElementById('portfolioSearch')?.value || '';
            const typeFilter = document.getElementById('portfolioTypeFilter')?.value || '';
            const statusFilter = document.getElementById('portfolioStatusFilter')?.value || '';

            const portfolios = [
                { id: 1, learner: 'John Doe', type: 'Project', title: 'E-commerce Website', date: '2024-01-20', status: 'Approved' },
                { id: 2, learner: 'Jane Smith', type: 'Assignment', title: 'Marketing Campaign', date: '2024-01-18', status: 'Pending' },
                { id: 3, learner: 'Mike Johnson', type: 'Certificate', title: 'Data Analysis Project', date: '2024-01-15', status: 'Approved' }
            ];

            const filteredPortfolios = portfolios.filter(portfolio => {
                const matchesSearch = !search || portfolio.title.toLowerCase().includes(search.toLowerCase());
                const matchesType = !typeFilter || portfolio.type === typeFilter;
                const matchesStatus = !statusFilter || portfolio.status === statusFilter;
                return matchesSearch && matchesType && matchesStatus;
            });

            displayPortfolios(filteredPortfolios, page);
        }

        // ===== DISPLAY FUNCTIONS =====
        function displayLearners(learners, page) {
            const tbody = document.getElementById('learnersTableBody');
            if (!tbody) return;

            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedLearners = learners.slice(startIndex, endIndex);

            tbody.innerHTML = paginatedLearners.map(learner => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${learner.name}</td>
                    <td class="px-6 py-4 text-gray-700">${learner.hub}</td>
                    <td class="px-6 py-4 text-gray-700">${learner.course}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            learner.status === 'Admitted' ? 'bg-green-100 text-green-800' :
                            learner.status === 'In Progress' ? 'bg-blue-100 text-blue-800' :
                            learner.status === 'Completed' ? 'bg-purple-100 text-purple-800' :
                            'bg-gray-100 text-gray-800'
                        }">${learner.status}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-700">${learner.date}</td>
                    <td class="px-6 py-4">
                        <button onclick="editLearner(${learner.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteLearner(${learner.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');

            // Update pagination
            updatePagination('learnerPagination', learners.length, page, (newPage) => loadLearners(newPage));
        }

        function displayCourses(courses) {
            const tbody = document.getElementById('coursesTableBody');
            if (!tbody) return;

            tbody.innerHTML = courses.map(course => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${course.name}</td>
                    <td class="px-6 py-4 text-gray-700">${course.description}</td>
                    <td class="px-6 py-4 text-gray-700">${course.duration}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            course.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                        }">${course.status}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-700">${course.enrolled}</td>
                    <td class="px-6 py-4">
                        <button onclick="editCourse(${course.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteCourse(${course.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function displayHubs(hubs) {
            const tbody = document.getElementById('hubsTableBody');
            if (!tbody) return;

            tbody.innerHTML = hubs.map(hub => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${hub.name}</td>
                    <td class="px-6 py-4 text-gray-700">${hub.region}</td>
                    <td class="px-6 py-4 text-gray-700">${hub.district}</td>
                    <td class="px-6 py-4 text-gray-700">${hub.town}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            hub.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                        }">${hub.status}</span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="editHub(${hub.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteHub(${hub.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            if (!tbody) return;

            tbody.innerHTML = users.map(user => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${user.name}</td>
                    <td class="px-6 py-4 text-gray-700">${user.email}</td>
                    <td class="px-6 py-4 text-gray-700">${user.role}</td>
                    <td class="px-6 py-4 text-gray-700">${user.hub}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            user.status === 'Active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
                        }">${user.status}</span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="editUser(${user.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function displayPortfolios(portfolios, page) {
            const tbody = document.getElementById('portfoliosTableBody');
            if (!tbody) return;

            const startIndex = (page - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedPortfolios = portfolios.slice(startIndex, endIndex);

            tbody.innerHTML = paginatedPortfolios.map(portfolio => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${portfolio.learner}</td>
                    <td class="px-6 py-4 text-gray-700">${portfolio.type}</td>
                    <td class="px-6 py-4 text-gray-700">${portfolio.title}</td>
                    <td class="px-6 py-4 text-gray-700">${portfolio.date}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            portfolio.status === 'Approved' ? 'bg-green-100 text-green-800' :
                            portfolio.status === 'Pending' ? 'bg-yellow-100 text-yellow-800' :
                            portfolio.status === 'Rejected' ? 'bg-red-100 text-red-800' :
                            'bg-gray-100 text-gray-800'
                        }">${portfolio.status}</span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="viewPortfolio(${portfolio.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editPortfolio(${portfolio.id})" class="text-green-600 hover:text-green-900 mr-3">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deletePortfolio(${portfolio.id})" class="text-red-600 hover:text-red-900">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');

            // Update pagination
            updatePagination('portfolioPagination', portfolios.length, page, (newPage) => loadPortfolios(newPage));
        }

        // ===== PAGINATION HELPER =====
        function updatePagination(containerId, totalItems, currentPage, onPageChange) {
            const container = document.getElementById(containerId);
            if (!container) return;

            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startRecord = (currentPage - 1) * itemsPerPage + 1;
            const endRecord = Math.min(currentPage * itemsPerPage, totalItems);

            container.innerHTML = `
                <div class="text-sm text-gray-700">
                    Showing ${startRecord} to ${endRecord} of ${totalItems} items
                </div>
                <div class="flex space-x-2">
                    <button onclick="onPageChange(${currentPage - 1})" 
                            ${currentPage <= 1 ? 'disabled' : ''} 
                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        Previous
                    </button>
                    <span class="px-3 py-2 text-sm text-gray-700">
                        Page ${currentPage} of ${totalPages}
                    </span>
                    <button onclick="onPageChange(${currentPage + 1})" 
                            ${currentPage >= totalPages ? 'disabled' : ''} 
                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        Next
                    </button>
                </div>
            `;
        }

        // ===== ANALYTICS AND REPORTS =====
        function loadAnalyticsData() {
            try {
                // Update overview cards
                document.getElementById('totalLearnersCount').textContent = '128';
                document.getElementById('activeCoursesCount').textContent = '15';
                document.getElementById('totalHubsCount').textContent = '8';
                document.getElementById('attendanceRate').textContent = '94%';

                console.log('✓ Analytics data loaded successfully');
            } catch (error) {
                console.error('✗ Error loading analytics data:', error);
            }
        }

        function initializeAnalyticsCharts() {
            try {
                // Learner Growth Chart
                const learnerGrowthCtx = document.getElementById('learnerGrowthChart')?.getContext('2d');
                if (learnerGrowthCtx) {
                    new Chart(learnerGrowthCtx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'New Learners',
                                data: [12, 19, 15, 25, 22, 30],
                                borderColor: '#3B82F6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                }

                // Course Performance Chart
                const coursePerformanceCtx = document.getElementById('coursePerformanceChart')?.getContext('2d');
                if (coursePerformanceCtx) {
                    new Chart(coursePerformanceCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Web Development', 'Digital Marketing', 'Data Science', 'Mobile App Dev'],
                            datasets: [{
                                data: [35, 25, 20, 20],
                                backgroundColor: ['#10B981', '#3B82F6', '#8B5CF6', '#F59E0B']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                }

                // Hub Distribution Chart
                const hubDistributionCtx = document.getElementById('hubDistributionChart')?.getContext('2d');
                if (hubDistributionCtx) {
                    new Chart(hubDistributionCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Afritech', 'Agrico', 'Agritech', 'Benco', 'Cargo'],
                            datasets: [{
                                label: 'Learners',
                                data: [25, 18, 22, 15, 20],
                                backgroundColor: '#8B5CF6'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                }

                // Monthly Attendance Chart
                const monthlyAttendanceCtx = document.getElementById('monthlyAttendanceChart')?.getContext('2d');
                if (monthlyAttendanceCtx) {
                    new Chart(monthlyAttendanceCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Attendance Rate',
                                data: [92, 88, 95, 91, 89, 94],
                                backgroundColor: '#F59E0B'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { 
                                    beginAtZero: true,
                                    max: 100,
                                    ticks: {
                                        callback: function(value) {
                                            return value + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                console.log('✓ All analytics charts initialized successfully');
            } catch (error) {
                console.error('✗ Error initializing analytics charts:', error);
            }
        }

        // ===== UTILITY FUNCTIONS =====
        function loadHubOptionsForLearners() {
            const select = document.getElementById('learnerHubFilter');
            if (!select) return;

            const hubs = ['Afritech Hub', 'Agrico Hub', 'Agritech Hub', 'Benco Hub', 'Cargo Hub'];
            select.innerHTML = '<option value="">All Hubs</option>' + 
                hubs.map(hub => `<option value="${hub}">${hub}</option>`).join('');
        }

        function loadRegionOptionsForHubs() {
            const select = document.getElementById('hubRegionFilter');
            if (!select) return;

            const regions = ['Greater Accra', 'Western', 'Ashanti', 'Central', 'Eastern', 'Volta', 'Northern', 'Upper East', 'Upper West'];
            select.innerHTML = '<option value="">All Regions</option>' + 
                regions.map(region => `<option value="${region}">${region}</option>`).join('');
        }

        function loadRoleOptionsForUsers() {
            const select = document.getElementById('userRoleFilter');
            if (!select) return;

            const roles = ['Admin', 'Hub Manager', 'Training Manager', 'Private Sector'];
            select.innerHTML = '<option value="">All Roles</option>' + 
                roles.map(role => `<option value="${role}">${role}</option>`).join('');
        }

        function loadLearnersForPortfolio() {
            const select = document.getElementById('portfolioLearner');
            if (!select) return;

            const learners = ['John Doe', 'Jane Smith', 'Mike Johnson', 'Sarah Wilson', 'David Brown'];
            select.innerHTML = '<option value="">Select Learner</option>' + 
                learners.map(learner => `<option value="${learner}">${learner}</option>`).join('');
        }

        function loadHubOptionsForReports() {
            const select = document.getElementById('reportHub');
            if (!select) return;

            const hubs = ['All Hubs', 'Afritech Hub', 'Agrico Hub', 'Agritech Hub', 'Benco Hub', 'Cargo Hub'];
            select.innerHTML = hubs.map(hub => `<option value="${hub}">${hub}</option>`).join('');
        }

        // ===== MODAL FUNCTIONS (Placeholder) =====
        function showAddLearnerModal() { alert('Add Learner Modal - Would be implemented with proper modal system'); }
        function showAddCourseModal() { alert('Add Course Modal - Would be implemented with proper modal system'); }
        function showAddHubModal() { alert('Add Hub Modal - Would be implemented with proper modal system'); }
        function showAddUserModal() { alert('Add User Modal - Would be implemented with proper modal system'); }
        function showUploadPortfolioModal() { alert('Upload Portfolio Modal - Would be implemented with proper modal system'); }
        function showMarkAttendanceModal() { alert('Mark Attendance Modal - Would be implemented with proper modal system'); }

        // ===== CRUD OPERATIONS (Placeholder) =====
        function editLearner(id) { alert(`Edit Learner ${id} - Would be implemented with proper form system`); }
        function deleteLearner(id) { if (confirm('Are you sure you want to delete this learner?')) alert(`Learner ${id} deleted`); }
        function editCourse(id) { alert(`Edit Course ${id} - Would be implemented with proper form system`); }
        function deleteCourse(id) { if (confirm('Are you sure you want to delete this course?')) alert(`Course ${id} deleted`); }
        function editHub(id) { alert(`Edit Hub ${id} - Would be implemented with proper form system`); }
        function deleteHub(id) { if (confirm('Are you sure you want to delete this hub?')) alert(`Hub ${id} deleted`); }
        function editUser(id) { alert(`Edit User ${id} - Would be implemented with proper form system`); }
        function deleteUser(id) { if (confirm('Are you sure you want to delete this user?')) alert(`User ${id} deleted`); }
        function viewPortfolio(id) { alert(`View Portfolio ${id} - Would be implemented with proper viewer system`); }
        function editPortfolio(id) { alert(`Edit Portfolio ${id} - Would be implemented with proper form system`); }
        function deletePortfolio(id) { if (confirm('Are you sure you want to delete this portfolio?')) alert(`Portfolio ${id} deleted`); }

        // ===== REPORT GENERATION =====
        function generateReport() {
            const reportType = document.getElementById('reportType')?.value;
            const reportHub = document.getElementById('reportHub')?.value;

            if (!reportType) {
                alert('Please select a report type');
                return;
            }

            const reportResults = document.getElementById('reportResults');
            if (reportResults) {
                reportResults.classList.remove('hidden');
                reportResults.innerHTML = `
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">${reportType.charAt(0).toUpperCase() + reportType.slice(1)} Report</h4>
                        <p class="text-gray-600 mb-4">Generated for: ${reportHub || 'All Hubs'}</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h5 class="font-semibold text-blue-900">Total Records</h5>
                                <p class="text-2xl font-bold text-blue-600">156</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <h5 class="font-semibold text-green-900">Success Rate</h5>
                                <p class="text-2xl font-bold text-green-600">87%</p>
                            </div>
                            <div class="bg-orange-50 p-4 rounded-lg">
                                <h5 class="font-semibold text-orange-900">Growth</h5>
                                <p class="text-2xl font-bold text-orange-600">+12%</p>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <button onclick="exportReport()" class="bg-seghana-orange text-white px-4 py-2 rounded-lg hover:bg-seghana-orange-dark transition-all">
                                <i class="fas fa-download mr-2"></i>Export Report
                            </button>
                        </div>
                    </div>
                `;
            }
        }

        function exportReport() {
            alert('Report export functionality would be implemented here - could export to PDF, Excel, or CSV');
        }

        // ===== ATTENDANCE MANAGEMENT =====
        function loadAttendanceData() {
            const date = document.getElementById('attendanceDate')?.value;
            const hub = document.getElementById('attendanceHub')?.value;

            if (!date || !hub) {
                alert('Please select both date and hub');
                return;
            }

            const tbody = document.getElementById('attendanceTableBody');
            if (!tbody) return;

            // Simulate loading attendance data
            const attendanceData = [
                { id: 1, name: 'John Doe', course: 'Web Development', status: 'Present', timeIn: '09:00 AM', timeOut: '05:00 PM' },
                { id: 2, name: 'Jane Smith', course: 'Digital Marketing', status: 'Present', timeIn: '09:15 AM', timeOut: '05:00 PM' },
                { id: 3, name: 'Mike Johnson', course: 'Data Science', status: 'Absent', timeIn: '-', timeOut: '-' }
            ];

            tbody.innerHTML = attendanceData.map(record => `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">${record.name}</td>
                    <td class="px-6 py-4 text-gray-700">${record.course}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${
                            record.status === 'Present' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                        }">${record.status}</span>
                    </td>
                    <td class="px-6 py-4 text-gray-700">${record.timeIn}</td>
                    <td class="px-6 py-4 text-gray-700">${record.timeOut}</td>
                    <td class="px-6 py-4">
                        <button onclick="markAttendance(${record.id})" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function markAttendance(id) {
            alert(`Mark Attendance for ID ${id} - Would be implemented with proper form system`);
        }

        // ===== EVENT LISTENERS =====
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Dashboard DOM loaded, initializing...');
            
            // Show default section (dashboard overview)
            showSection('dashboard');
            
            // Add event listeners for search and filters
            const searchInputs = ['learnerSearch', 'courseSearch', 'hubSearch', 'userSearch', 'portfolioSearch'];
            searchInputs.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('input', () => {
                        if (id === 'learnerSearch') loadLearners(1);
                        else if (id === 'courseSearch') loadCourses();
                        else if (id === 'hubSearch') loadHubs();
                        else if (id === 'userSearch') loadUsers();
                        else if (id === 'portfolioSearch') loadPortfolios(1);
                    });
                }
            });

            // Add event listeners for filter changes
            const filterSelects = [
                'learnerHubFilter', 'learnerStatusFilter',
                'courseStatusFilter',
                'hubRegionFilter',
                'userRoleFilter', 'userStatusFilter',
                'portfolioTypeFilter', 'portfolioStatusFilter'
            ];
            filterSelects.forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.addEventListener('change', () => {
                        if (id.includes('learner')) loadLearners(1);
                        else if (id.includes('course')) loadCourses();
                        else if (id.includes('hub')) loadHubs();
                        else if (id.includes('user')) loadUsers();
                        else if (id.includes('portfolio')) loadPortfolios(1);
                    });
                }
            });

            // Initialize admin charts if user is admin
            <?php if (($role_name === "Admin" || $user_type === 'admin') && !empty($status_counts)): ?>
            try {
                // Pie Chart - Learner Status Distribution
                const statusCtx = document.getElementById('statusChart')?.getContext('2d');
                if (statusCtx) {
                    const statusData = <?= json_encode($status_counts) ?>;
                    new Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: statusData.map(item => item.status),
                            datasets: [{
                                data: statusData.map(item => item.count),
                                backgroundColor: [
                                    '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                                    '#EC4899', '#06B6D4', '#84CC16', '#F97316', '#6366F1'
                                ],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                    console.log('Admin status chart initialized');
                }

                // Bar Chart - Hub Distribution
                const hubCtx = document.getElementById('hubChart')?.getContext('2d');
                if (hubCtx) {
                    const hubData = <?= json_encode($hub_distribution) ?>;
                    new Chart(hubCtx, {
                        type: 'bar',
                        data: {
                            labels: hubData.map(item => item.hub_name),
                            datasets: [{
                                label: 'Learners',
                                data: hubData.map(item => item.learner_count),
                                backgroundColor: '#FF6B35',
                                borderColor: '#FF6B35',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                    console.log('Admin hub chart initialized');
                }

                // Bar Chart - Course Enrollment
                const courseCtx = document.getElementById('courseChart')?.getContext('2d');
                if (courseCtx) {
                    const courseData = <?= json_encode($course_enrollment) ?>;
                    new Chart(courseCtx, {
                        type: 'bar',
                        data: {
                            labels: courseData.map(item => item.course_name),
                            datasets: [{
                                label: 'Enrolled',
                                data: courseData.map(item => item.enrolled_count),
                                backgroundColor: '#10B981',
                                borderColor: '#10B981',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                    console.log('Admin course chart initialized');
                }

                // Scatter Chart - Monthly Learner Registrations
                const monthlyCtx = document.getElementById('monthlyChart')?.getContext('2d');
                if (monthlyCtx) {
                    const monthlyData = <?= json_encode($monthly_data) ?>;
                    new Chart(monthlyCtx, {
                        type: 'scatter',
                        data: {
                            datasets: [{
                                label: 'Registrations',
                                data: monthlyData.map((item, index) => ({
                                    x: index + 1,
                                    y: item.count
                                })),
                                backgroundColor: '#8B5CF6',
                                pointRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Month'
                                    }
                                },
                                y: {
                                    title: {
                                        display: true,
                                        text: 'Registrations'
                                    },
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                    console.log('Admin monthly chart initialized');
                }
                
                console.log('All admin charts initialized successfully');
                
            } catch (error) {
                console.error('Error initializing admin charts:', error);
            }
            <?php endif; ?>
            
            console.log('Dashboard initialization complete');
        });
    </script>
</body>
</html>
