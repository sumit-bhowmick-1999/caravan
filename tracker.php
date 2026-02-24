<?php
class VisitTracker {
    private $conn;
    private $session_id;
    private $is_new_session = false;
    
  public function __construct($db_host, $db_user, $db_pass, $db_name, $exclude_admin = false) {
    // Database connection
    $this->conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($this->conn->connect_error) {
        die("Connection failed: " . $this->conn->connect_error);
    }
    
    // Check if we should skip tracking for admin pages
    $current_page = basename($_SERVER['PHP_SELF']);
    $exclude_pages = ['admin_report.php', 'export.php']; // Add more pages to exclude
    
    if ($exclude_admin && in_array($current_page, $exclude_pages)) {
        return; // Don't track admin pages
    }
    
    // Start session
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Get or create session ID
    $this->session_id = session_id();
    
    // Check if this is a new session
    $this->checkSession();
    
    // Track the visit
    $this->trackVisit();
}
    
    private function checkSession() {
        // Check if session tracking cookie exists
        if (!isset($_SESSION['visit_tracked'])) {
            $this->is_new_session = true;
            $_SESSION['visit_tracked'] = true;
        }
    }
    
    private function trackVisit() {
        $ip = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $page_url = $_SERVER['REQUEST_URI'];
        
        // Detect device and browser
        $device_type = $this->detectDevice($user_agent);
        $browser_name = $this->detectBrowser($user_agent);
        
        // Insert visit record
        $stmt = $this->conn->prepare("
            INSERT INTO visits (session_id, ip_address, user_agent, referer, page_url, is_unique_session, device_type, browser_name) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("sssssiss", 
            $this->session_id, 
            $ip, 
            $user_agent, 
            $referer, 
            $page_url, 
            $this->is_new_session,
            $device_type,
            $browser_name
        );
        
        $stmt->execute();
        $stmt->close();
        
        // Update daily stats
        $this->updateDailyStats();
    }
    
    private function detectDevice($user_agent) {
        $user_agent = strtolower($user_agent);
        
        if (strpos($user_agent, 'mobile') !== false) {
            return 'Mobile';
        } elseif (strpos($user_agent, 'tablet') !== false) {
            return 'Tablet';
        } elseif (strpos($user_agent, 'ipad') !== false) {
            return 'Tablet';
        } else {
            return 'Desktop';
        }
    }
    
    private function detectBrowser($user_agent) {
        $user_agent = strtolower($user_agent);
        
        if (strpos($user_agent, 'chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($user_agent, 'firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($user_agent, 'safari') !== false && strpos($user_agent, 'chrome') === false) {
            return 'Safari';
        } elseif (strpos($user_agent, 'edge') !== false) {
            return 'Edge';
        } elseif (strpos($user_agent, 'opera') !== false) {
            return 'Opera';
        } else {
            return 'Other';
        }
    }
    
    private function updateDailyStats() {
        $today = date('Y-m-d');
        
        // Check if today's stats exist
        $stmt = $this->conn->prepare("SELECT id FROM daily_stats WHERE stat_date = ?");
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing stats
            $updateStmt = $this->conn->prepare("
                UPDATE daily_stats SET 
                total_visits = total_visits + 1,
                page_views = page_views + 1,
                unique_visits = unique_visits + ?
                WHERE stat_date = ?
            ");
            $unique_increment = $this->is_new_session ? 1 : 0;
            $updateStmt->bind_param("is", $unique_increment, $today);
            $updateStmt->execute();
            $updateStmt->close();
        } else {
            // Insert new daily stats
            $insertStmt = $this->conn->prepare("
                INSERT INTO daily_stats (stat_date, total_visits, unique_visits, page_views) 
                VALUES (?, 1, ?, 1)
            ");
            $unique_visits = $this->is_new_session ? 1 : 0;
            $insertStmt->bind_param("si", $today, $unique_visits);
            $insertStmt->execute();
            $insertStmt->close();
        }
        
        $stmt->close();
    }
    
    public function getTotalVisits() {
        $result = $this->conn->query("SELECT COUNT(*) as total FROM visits");
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    public function getTodayStats() {
        $today = date('Y-m-d');
        return $this->getDateStats($today);
    }
    
    public function getYesterdayStats() {
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        return $this->getDateStats($yesterday);
    }
    
    public function getThisWeekStats() {
        $week_start = date('Y-m-d', strtotime('monday this week'));
        $week_end = date('Y-m-d');
        
        $stmt = $this->conn->prepare("
            SELECT 
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits,
                COUNT(*) as page_views
            FROM visits 
            WHERE DATE(visit_time) BETWEEN ? AND ?
        ");
        $stmt->bind_param("ss", $week_start, $week_end);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getThisMonthStats() {
        $month_start = date('Y-m-01');
        $month_end = date('Y-m-d');
        
        $stmt = $this->conn->prepare("
            SELECT 
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits,
                COUNT(*) as page_views
            FROM visits 
            WHERE DATE(visit_time) BETWEEN ? AND ?
        ");
        $stmt->bind_param("ss", $month_start, $month_end);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    private function getDateStats($date) {
        $stmt = $this->conn->prepare("
            SELECT 
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits,
                COUNT(*) as page_views
            FROM visits 
            WHERE DATE(visit_time) = ?
        ");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getDeviceStats($period = 'all') {
        $where_clause = $this->getPeriodWhereClause($period);
        
        $query = "
            SELECT 
                device_type,
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits
            FROM visits 
            $where_clause
            GROUP BY device_type
            ORDER BY total_visits DESC
        ";
        
        $result = $this->conn->query($query);
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        return $stats;
    }
    
    public function getBrowserStats($period = 'all') {
        $where_clause = $this->getPeriodWhereClause($period);
        
        $query = "
            SELECT 
                browser_name,
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits
            FROM visits 
            $where_clause
            GROUP BY browser_name
            ORDER BY total_visits DESC
        ";
        
        $result = $this->conn->query($query);
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        return $stats;
    }
    
    public function getRefreshStats($period = 'all') {
        $where_clause = $this->getPeriodWhereClause($period);
        
        $query = "
            SELECT 
                session_id,
                COUNT(*) as visit_count,
                MAX(visit_time) as last_visit,
                GROUP_CONCAT(DATE_FORMAT(visit_time, '%H:%i:%s')) as visit_times
            FROM visits 
            $where_clause
            GROUP BY session_id
            HAVING visit_count > 1
            ORDER BY visit_count DESC
            LIMIT 50
        ";
        
        $result = $this->conn->query($query);
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        return $stats;
    }
    
    public function getHourlyStats($date = null) {
        $date = $date ?: date('Y-m-d');
        
        $stmt = $this->conn->prepare("
            SELECT 
                HOUR(visit_time) as hour,
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits
            FROM visits 
            WHERE DATE(visit_time) = ?
            GROUP BY HOUR(visit_time)
            ORDER BY hour
        ");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[] = $row;
        }
        return $stats;
    }
    
    private function getPeriodWhereClause($period) {
        switch ($period) {
            case 'today':
                return "WHERE DATE(visit_time) = CURDATE()";
            case 'yesterday':
                return "WHERE DATE(visit_time) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
            case 'week':
                return "WHERE YEARWEEK(visit_time, 1) = YEARWEEK(CURDATE(), 1)";
            case 'month':
                return "WHERE MONTH(visit_time) = MONTH(CURDATE()) AND YEAR(visit_time) = YEAR(CURDATE())";
            default:
                return "";
        }
    }
    
    public function getDailyReport($days = 30) {
        $stmt = $this->conn->prepare("
            SELECT 
                DATE(visit_time) as date,
                COUNT(*) as total_visits,
                COUNT(DISTINCT session_id) as unique_visits
            FROM visits 
            WHERE visit_time >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
            GROUP BY DATE(visit_time)
            ORDER BY date DESC
        ");
        $stmt->bind_param("i", $days);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $report = [];
        while ($row = $result->fetch_assoc()) {
            $report[] = $row;
        }
        return $report;
    }
    
    public function __destruct() {
        $this->conn->close();
    }
}
?>