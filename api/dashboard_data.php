<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';
require_once '../includes/roles.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $action = $_GET['action'] ?? '';
    $response = ['success' => false, 'data' => null, 'message' => ''];
    
    switch ($action) {
        case 'dashboard_overview':
            $response = getDashboardOverview($pdo);
            break;
            
        case 'learners':
            $response = getLearners($pdo, $_GET);
            break;
            
        case 'courses':
            $response = getCourses($pdo, $_GET);
            break;
            
        case 'hubs':
            $response = getHubs($pdo, $_GET);
            break;
            
        case 'users':
            $response = getUsers($pdo, $_GET);
            break;
            
        case 'attendance':
            $response = getAttendance($pdo, $_GET);
            break;
            
        case 'portfolios':
            $response = getPortfolios($pdo, $_GET);
            break;
            
        case 'analytics':
            $response = getAnalytics($pdo, $_GET);
            break;
            
        default:
            $response['message'] = 'Invalid action specified';
    }
    
    echo json_encode($response);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

function getDashboardOverview($pdo) {
    try {
        // Get learner status counts
        $stmt = $pdo->query("
            SELECT status, COUNT(*) as count 
            FROM learners 
            GROUP BY status
        ");
        $status_counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get hub distribution
        $stmt = $pdo->query("
            SELECT h.hub_name, COUNT(l.id) as learner_count
            FROM hubs h
            LEFT JOIN learners l ON h.id = l.hub_id
            GROUP BY h.id, h.hub_name
            ORDER BY learner_count DESC
        ");
        $hub_distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get course enrollment
        $stmt = $pdo->query("
            SELECT c.course_name, COUNT(l.id) as enrolled_count
            FROM courses c
            LEFT JOIN learners l ON c.id = l.course_id
            GROUP BY c.id, c.course_name
            ORDER BY enrolled_count DESC
        ");
        $course_enrollment = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get monthly registrations (last 6 months)
        $stmt = $pdo->query("
            SELECT 
                DATE_FORMAT(registration_date, '%Y-%m') as month,
                COUNT(*) as count
            FROM learners 
            WHERE registration_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(registration_date, '%Y-%m')
            ORDER BY month
        ");
        $monthly_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get total counts
        $total_learners = $pdo->query("SELECT COUNT(*) FROM learners")->fetchColumn();
        $total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $total_hubs = $pdo->query("SELECT COUNT(*) FROM hubs")->fetchColumn();
        $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        
        return [
            'success' => true,
            'data' => [
                'status_counts' => $status_counts,
                'hub_distribution' => $hub_distribution,
                'course_enrollment' => $course_enrollment,
                'monthly_data' => $monthly_data,
                'totals' => [
                    'learners' => $total_learners,
                    'courses' => $total_courses,
                    'hubs' => $total_hubs,
                    'users' => $total_users
                ]
            ]
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching dashboard overview: ' . $e->getMessage()];
    }
}

function getLearners($pdo, $params) {
    try {
        $page = isset($params['page']) ? (int)$params['page'] : 1;
        $limit = isset($params['limit']) ? (int)$params['limit'] : 10;
        $offset = ($page - 1) * $limit;
        
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['search'])) {
            $where_conditions[] = "(l.first_name LIKE ? OR l.last_name LIKE ? OR l.email LIKE ?)";
            $search_term = '%' . $params['search'] . '%';
            $query_params = array_merge($query_params, [$search_term, $search_term, $search_term]);
        }
        
        if (!empty($params['hub_filter'])) {
            $where_conditions[] = "h.hub_name = ?";
            $query_params[] = $params['hub_filter'];
        }
        
        if (!empty($params['status_filter'])) {
            $where_conditions[] = "l.status = ?";
            $query_params[] = $params['status_filter'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT l.*, h.hub_name, c.course_name
            FROM learners l
            LEFT JOIN hubs h ON l.hub_id = h.id
            LEFT JOIN courses c ON l.course_id = c.id
            $where_clause
            ORDER BY l.registration_date DESC
            LIMIT ? OFFSET ?
        ";
        
        $query_params[] = $limit;
        $query_params[] = $offset;
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $learners = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get total count for pagination
        $count_query = "
            SELECT COUNT(*)
            FROM learners l
            LEFT JOIN hubs h ON l.hub_id = h.id
            LEFT JOIN courses c ON l.course_id = c.id
            $where_clause
        ";
        
        $count_stmt = $pdo->prepare($count_query);
        $count_stmt->execute(array_slice($query_params, 0, -2));
        $total_count = $count_stmt->fetchColumn();
        
        return [
            'success' => true,
            'data' => [
                'learners' => $learners,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($total_count / $limit),
                    'total_count' => $total_count,
                    'per_page' => $limit
                ]
            ]
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching learners: ' . $e->getMessage()];
    }
}

function getCourses($pdo, $params) {
    try {
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['search'])) {
            $where_conditions[] = "(course_name LIKE ? OR description LIKE ?)";
            $search_term = '%' . $params['search'] . '%';
            $query_params = array_merge($query_params, [$search_term, $search_term]);
        }
        
        if (!empty($params['status_filter'])) {
            $where_conditions[] = "status = ?";
            $query_params[] = $params['status_filter'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT c.*, COUNT(l.id) as enrolled_count
            FROM courses c
            LEFT JOIN learners l ON c.id = l.course_id
            $where_clause
            GROUP BY c.id
            ORDER BY c.course_name
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $courses
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching courses: ' . $e->getMessage()];
    }
}

function getHubs($pdo, $params) {
    try {
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['search'])) {
            $where_conditions[] = "(hub_name LIKE ? OR region LIKE ? OR district LIKE ?)";
            $search_term = '%' . $params['search'] . '%';
            $query_params = array_merge($query_params, [$search_term, $search_term, $search_term]);
        }
        
        if (!empty($params['region_filter'])) {
            $where_conditions[] = "region = ?";
            $query_params[] = $params['region_filter'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT h.*, COUNT(l.id) as learner_count
            FROM hubs h
            LEFT JOIN learners l ON h.id = l.hub_id
            $where_clause
            GROUP BY h.id
            ORDER BY h.hub_name
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $hubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $hubs
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching hubs: ' . $e->getMessage()];
    }
}

function getUsers($pdo, $params) {
    try {
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['search'])) {
            $where_conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $search_term = '%' . $params['search'] . '%';
            $query_params = array_merge($query_params, [$search_term, $search_term, $search_term]);
        }
        
        if (!empty($params['role_filter'])) {
            $where_conditions[] = "r.role_name = ?";
            $query_params[] = $params['role_filter'];
        }
        
        if (!empty($params['status_filter'])) {
            $where_conditions[] = "u.status = ?";
            $query_params[] = $params['status_filter'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT u.*, r.role_name, h.hub_name
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.id
            LEFT JOIN hubs h ON u.hub_id = h.id
            $where_clause
            ORDER BY u.created_at DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $users
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching users: ' . $e->getMessage()];
    }
}

function getAttendance($pdo, $params) {
    try {
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['date'])) {
            $where_conditions[] = "DATE(a.date) = ?";
            $query_params[] = $params['date'];
        }
        
        if (!empty($params['hub'])) {
            $where_conditions[] = "h.hub_name = ?";
            $query_params[] = $params['hub'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT a.*, l.first_name, l.last_name, c.course_name, h.hub_name
            FROM attendance a
            LEFT JOIN learners l ON a.learner_id = l.id
            LEFT JOIN courses c ON l.course_id = c.id
            LEFT JOIN hubs h ON l.hub_id = h.id
            $where_clause
            ORDER BY a.date DESC, a.time_in
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $attendance
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching attendance: ' . $e->getMessage()];
    }
}

function getPortfolios($pdo, $params) {
    try {
        $where_conditions = [];
        $query_params = [];
        
        if (!empty($params['search'])) {
            $where_conditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
            $search_term = '%' . $params['search'] . '%';
            $query_params = array_merge($query_params, [$search_term, $search_term]);
        }
        
        if (!empty($params['type_filter'])) {
            $where_conditions[] = "p.portfolio_type = ?";
            $query_params[] = $params['type_filter'];
        }
        
        if (!empty($params['status_filter'])) {
            $where_conditions[] = "p.status = ?";
            $query_params[] = $params['status_filter'];
        }
        
        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
        
        $query = "
            SELECT p.*, l.first_name, l.last_name, c.course_name
            FROM portfolios p
            LEFT JOIN learners l ON p.learner_id = l.id
            LEFT JOIN courses c ON l.course_id = c.id
            $where_clause
            ORDER BY p.upload_date DESC
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($query_params);
        $portfolios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $portfolios
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching portfolios: ' . $e->getMessage()];
    }
}

function getAnalytics($pdo, $params) {
    try {
        $hub_filter = $params['hub'] ?? '';
        
        // Learner growth over time
        $learner_growth_query = "
            SELECT 
                DATE_FORMAT(registration_date, '%Y-%m') as month,
                COUNT(*) as count
            FROM learners 
            WHERE registration_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            " . ($hub_filter && $hub_filter !== 'All Hubs' ? "AND hub_id = (SELECT id FROM hubs WHERE hub_name = ?)" : "") . "
            GROUP BY DATE_FORMAT(registration_date, '%Y-%m')
            ORDER BY month
        ";
        
        $stmt = $pdo->prepare($learner_growth_query);
        if ($hub_filter && $hub_filter !== 'All Hubs') {
            $stmt->execute([$hub_filter]);
        } else {
            $stmt->execute();
        }
        $learner_growth = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Course performance
        $course_performance_query = "
            SELECT 
                c.course_name,
                COUNT(l.id) as enrolled_count,
                AVG(CASE WHEN l.status = 'Completed' THEN 1 ELSE 0 END) * 100 as completion_rate
            FROM courses c
            LEFT JOIN learners l ON c.id = l.course_id
            " . ($hub_filter && $hub_filter !== 'All Hubs' ? "WHERE l.hub_id = (SELECT id FROM hubs WHERE hub_name = ?)" : "") . "
            GROUP BY c.id, c.course_name
            ORDER BY enrolled_count DESC
        ";
        
        $stmt = $pdo->prepare($course_performance_query);
        if ($hub_filter && $hub_filter !== 'All Hubs') {
            $stmt->execute([$hub_filter]);
        } else {
            $stmt->execute();
        }
        $course_performance = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Hub distribution
        $hub_distribution_query = "
            SELECT 
                h.hub_name,
                COUNT(l.id) as learner_count,
                COUNT(DISTINCT l.course_id) as course_count
            FROM hubs h
            LEFT JOIN learners l ON h.id = l.hub_id
            " . ($hub_filter && $hub_filter !== 'All Hubs' ? "WHERE h.hub_name = ?" : "") . "
            GROUP BY h.id, h.hub_name
            ORDER BY learner_count DESC
        ";
        
        $stmt = $pdo->prepare($hub_distribution_query);
        if ($hub_filter && $hub_filter !== 'All Hubs') {
            $stmt->execute([$hub_filter]);
        } else {
            $stmt->execute();
        }
        $hub_distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Monthly attendance
        $monthly_attendance_query = "
            SELECT 
                DATE_FORMAT(a.date, '%Y-%m') as month,
                COUNT(DISTINCT a.learner_id) as present_count,
                COUNT(DISTINCT l.id) as total_learners,
                ROUND((COUNT(DISTINCT a.learner_id) / COUNT(DISTINCT l.id)) * 100, 1) as attendance_rate
            FROM attendance a
            LEFT JOIN learners l ON a.learner_id = l.id
            " . ($hub_filter && $hub_filter !== 'All Hubs' ? "WHERE l.hub_id = (SELECT id FROM hubs WHERE hub_name = ?)" : "") . "
            WHERE a.date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(a.date, '%Y-%m')
            ORDER BY month
        ";
        
        $stmt = $pdo->prepare($monthly_attendance_query);
        if ($hub_filter && $hub_filter !== 'All Hubs') {
            $stmt->execute([$hub_filter]);
        } else {
            $stmt->execute();
        }
        $monthly_attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => [
                'learner_growth' => $learner_growth,
                'course_performance' => $course_performance,
                'hub_distribution' => $hub_distribution,
                'monthly_attendance' => $monthly_attendance
            ]
        ];
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error fetching analytics: ' . $e->getMessage()];
    }
}
?>
