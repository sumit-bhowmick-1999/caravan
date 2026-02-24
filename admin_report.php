<?php
require_once 'config.php';
require_once 'tracker.php';

// Initialize tracker without tracking admin page visits
$tracker = new VisitTracker(DB_HOST, DB_USER, DB_PASS, DB_NAME, true);

// Initial data load
$today = $tracker->getTodayStats();
$yesterday = $tracker->getYesterdayStats();
$this_week = $tracker->getThisWeekStats();
$this_month = $tracker->getThisMonthStats();
$device_stats = $tracker->getDeviceStats('all');
$browser_stats = $tracker->getBrowserStats('all');
$refresh_stats = $tracker->getRefreshStats('all');
$hourly_stats = $tracker->getHourlyStats(date('Y-m-d'));
$daily_report = $tracker->getDailyReport(30);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitors Tracking Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .section { margin: 30px 0; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; margin-top: 0; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .stat-card h3 { margin-top: 0; font-size: 16px; opacity: 0.9; }
        .stat-value { font-size: 28px; font-weight: bold; margin: 10px 0; }
        .stat-label { font-size: 12px; opacity: 0.8; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; position: sticky; top: 0; }
        tr:hover { background-color: #f9f9f9; }
        .highlight { background-color: #e8f5e9; }
        .live-badge { 
            background: #ff4757; 
            color: white; 
            padding: 2px 8px; 
            border-radius: 12px; 
            font-size: 12px; 
            animation: pulse 2s infinite;
            margin-left: 10px;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        .last-updated { 
            float: right; 
            font-size: 12px; 
            color: #666;
            margin-top: 10px;
        }
        .refresh-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            float: right;
        }
        .refresh-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Official Website Visitors Tracking Report <span class="live-badge" id="liveStatus">LIVE</span></h1>
        <div class="last-updated" id="lastUpdated">Last refreshed: <span id="updateTime"><?php echo date('H:i:s'); ?></span></div>
        
        <!-- Summary Section -->
        <div class="section">
  <button class="refresh-btn" onclick="location.reload();">🔄 Refresh</button>
<br><br><br>

            <div class="stats-grid" id="summaryGrid">
                <div class="stat-card">
                    <h3>Life time Total</h3>
                    <div class="stat-value" id="totalVisits"><?php echo $tracker->getTotalVisits(); ?></div>
                   
                </div>
                <div class="stat-card">
                    <h3>Today</h3>
                    <div class="stat-value" id="todayTotal"><?php echo $today['total_visits'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>This Week</h3>
                    <div class="stat-value" id="weekTotal"><?php echo $this_week['total_visits'] ?? 0; ?></div>
                </div>
                <div class="stat-card">
                    <h3>This Month</h3>
                    <div class="stat-value" id="monthTotal"><?php echo $this_month['total_visits'] ?? 0; ?></div>
                </div>
            </div>
        </div>
        
        <!-- Time-based Comparison -->
        <div class="section">
            <h2>🕒 Most-recent Statistics</h2>
            <table id="timeComparison">
                <tr>
                    <th>Period</th>
                    <th>Total Visits</th>
                </tr>
                <tr class="highlight">
                    <td>Today (<?php echo date('Y-m-d'); ?>)</td>
                    <td id="todayCompTotal"><?php echo $today['total_visits'] ?? 0; ?></td>
                </tr>
                <tr>
                    <td>Yesterday (<?php echo date('Y-m-d', strtotime('-1 day')); ?>)</td>
                    <td id="yesterdayCompTotal"><?php echo $yesterday['total_visits'] ?? 0; ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Device Statistics -->
        <div class="section">
            <h2>📱 Life Time Device Statistics</h2>
            <table id="deviceTable">
                <tr>
                    <th>Device Type</th>
                    <th>Total Visits</th>
                </tr>
                <?php 
                $device_total = array_sum(array_column($device_stats, 'total_visits'));
                foreach ($device_stats as $device): 
                    $percentage = $device_total > 0 ? round(($device['total_visits'] / $device_total) * 100, 2) : 0;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($device['device_type']); ?></td>
                    <td><?php echo $device['total_visits']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        
        <!-- Refresh/Repeat Visits 
        <div class="section">
            <h2>🔄 Refresh & Repeat Visits Report</h2>
            <p>Showing sessions with multiple visits (refreshes/revisits):</p>
            <table id="refreshTable">
                <tr>
                    <th>Session ID</th>
                    <th>Visit Count</th>
                    <th>Last Visit</th>
                    
                </tr>
                <?php foreach ($refresh_stats as $refresh): ?>
                <tr>
                    <td><?php echo substr($refresh['session_id'], 0, 10) . '...'; ?></td>
                    <td><?php echo $refresh['visit_count']; ?></td>
                    <td><?php echo $refresh['last_visit']; ?></td>
                    
                </tr>
                <?php endforeach; ?>
                <?php if (empty($refresh_stats)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No repeat visits found in selected period</td>
                </tr>
                <?php endif; ?>
            </table>
        </div> -->
        
        <!-- Hourly Distribution -->
        <div class="section">
            <h2>⏰ Hourly Statistics (Today)</h2>
            <table id="hourlyTable">
                <tr>
                    <th>Hour</th>
                    <th>Total Visits</th>
                </tr>
                <?php foreach ($hourly_stats as $hour): ?>
                <tr>
                    <td><?php echo sprintf('%02d:00', $hour['hour']); ?></td>
                    <td><?php echo $hour['total_visits']; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($hourly_stats)): ?>
                <tr>
                    <td colspan="3" style="text-align: center;">No visits recorded today yet</td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
        
        <!-- 30-Day Daily Report -->
        <div class="section">
            <h2> Last 30 Days Daily Report</h2>
            <table id="dailyTable">
                <tr>
                    <th>Date</th>
                    <th>Total Visits</th>
                </tr>
                <?php foreach ($daily_report as $day): ?>
                <tr>
                    <td><?php echo $day['date']; ?></td>
                    <td><?php echo $day['total_visits']; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <script>
    // Auto-refresh every 10 seconds
    let refreshInterval = setInterval(refreshData, 10000);
    
    async function refreshData() {
        try {
            document.getElementById('liveStatus').textContent = 'UPDATING...';
            document.getElementById('liveStatus').style.background = '#ffa502';
            
            const response = await fetch('ajax_refresh.php');
            const data = await response.json();
            
            if (data.success) {
                // Update summary stats
                document.getElementById('totalVisits').textContent = data.summary.total_visits;
                document.getElementById('todayTotal').textContent = data.today.total_visits;
                document.getElementById('todayUnique').textContent = data.today.unique_visits;
                document.getElementById('todayViews').textContent = data.today.page_views;
                document.getElementById('weekTotal').textContent = data.week.total_visits;
                document.getElementById('weekUnique').textContent = data.week.unique_visits;
                document.getElementById('monthTotal').textContent = data.month.total_visits;
                document.getElementById('monthUnique').textContent = data.month.unique_visits;
                
                // Update time comparison
                document.getElementById('todayCompTotal').textContent = data.today.total_visits;
                document.getElementById('todayCompUnique').textContent = data.today.unique_visits;
                document.getElementById('todayCompViews').textContent = data.today.page_views;
                document.getElementById('yesterdayCompTotal').textContent = data.yesterday.total_visits;
                document.getElementById('yesterdayCompUnique').textContent = data.yesterday.unique_visits;
                document.getElementById('yesterdayCompViews').textContent = data.yesterday.page_views;
                
                // Update last updated time
                document.getElementById('updateTime').textContent = new Date().toLocaleTimeString();
                
                // Show success status
                document.getElementById('liveStatus').textContent = 'LIVE';
                document.getElementById('liveStatus').style.background = '#ff4757';
                
                console.log('Data updated successfully');
            }
        } catch (error) {
            console.error('Error refreshing data:', error);
            document.getElementById('liveStatus').textContent = 'ERROR';
            document.getElementById('liveStatus').style.background = '#ff3838';
            
            // Retry in 5 seconds on error
            setTimeout(refreshData, 5000);
        }
    }
    
    // Manual refresh button
    function refreshData() {
        clearInterval(refreshInterval);
        refreshData();
        refreshInterval = setInterval(refreshData, 10000);
    }
    
    // Initial animation for updated values
    function animateValue(element, newValue) {
        const oldValue = parseInt(element.textContent) || 0;
        const diff = newValue - oldValue;
        
        if (diff > 0) {
            element.style.color = '#27ae60';
            setTimeout(() => {
                element.style.color = '';
            }, 1000);
        }
        
        element.textContent = newValue;
    }
    </script>
</body>
</html>