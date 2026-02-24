<?php
require_once 'config.php';
require_once 'tracker.php';

// Initialize tracker without tracking admin page visits
$tracker = new VisitTracker(DB_HOST, DB_USER, DB_PASS, DB_NAME, true);

// Get updated statistics
$today = $tracker->getTodayStats();
$yesterday = $tracker->getYesterdayStats();
$this_week = $tracker->getThisWeekStats();
$this_month = $tracker->getThisMonthStats();

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'summary' => [
        'total_visits' => $tracker->getTotalVisits()
    ],
    'today' => $today,
    'yesterday' => $yesterday,
    'week' => $this_week,
    'month' => $this_month,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>