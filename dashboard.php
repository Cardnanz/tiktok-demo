<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$admin_user = "admin";
$admin_pass = "admin123";

// Login
if (isset($_POST['login'])) {
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['admin'] = true;
    } else {
        $error = "Invalid Login Credentials";
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: dashboard.php");
    exit();
}

// Clear logs
if (isset($_POST['clear_logs'])) {
    $conn->query("TRUNCATE TABLE attempts");
    header("Location: dashboard.php");
    exit();
}

// Statistics
$total_attempts = $conn->query("SELECT COUNT(*) as total FROM attempts")->fetch_assoc()['total'];
$unique_emails = $conn->query("SELECT COUNT(DISTINCT email) as unique_emails FROM attempts")->fetch_assoc()['unique_emails'];
$today_attempts = $conn->query("SELECT COUNT(*) as today FROM attempts WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['today'];
$this_week = $conn->query("SELECT COUNT(*) as week FROM attempts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch_assoc()['week'];

// Chart data (last 7 days)
$chart_data = [];
$chart_labels = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $count = $conn->query("SELECT COUNT(*) as count FROM attempts WHERE DATE(created_at) = '$date'")->fetch_assoc()['count'];
    $chart_labels[] = date('M d', strtotime($date));
    $chart_data[] = $count;
}

// Recent attempts
$result = $conn->query("SELECT * FROM attempts ORDER BY created_at DESC LIMIT 100");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phishing Demo Dashboard</title>
    <link rel="icon" href="https://www.tiktok.com/favicon.ico" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0b0f1a;
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }
        #binary-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        .container {
            position: relative;
            z-index: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        .login {
            width: 100%;
            max-width: 400px;
            margin: 100px auto;
            background: rgba(0, 0, 0, 0.8);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid #00ff99;
            box-shadow: 0 0 30px rgba(0, 255, 150, 0.3);
        }
        .login h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #00ff99;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #00ff99;
            color: white;
            border-radius: 5px;
            font-size: 16px;
        }
        input:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 255, 150, 0.5);
        }
        button {
            padding: 12px 24px;
            background: #fe2c55;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s;
        }
        button:hover {
            background: #ff4066;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(254, 44, 85, 0.4);
        }
        .logout {
            background: #333;
            float: right;
        }
        .logout:hover { background: #555; }
        .nav-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .nav-links {
            display: flex;
            gap: 10px;
        }
        .nav-btn {
            background: #00ff99;
            color: #0b0f1a;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .nav-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 150, 0.4);
        }
        h2 { margin-bottom: 20px; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .stat-card {
            background: rgba(0, 255, 150, 0.1);
            border: 1px solid #00ff99;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 255, 150, 0.2);
        }
        .stat-number {
            font-size: 48px;
            font-weight: bold;
            color: #00ff99;
            margin: 10px 0;
        }
        .stat-label {
            font-size: 14px;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .chart-container {
            background: rgba(0, 0, 0, 0.5);
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            border: 1px solid rgba(0, 255, 150, 0.3);
        }
        .chart-title {
            text-align: center;
            margin-bottom: 20px;
            color: #00ff99;
        }
        .table-container {
            background: rgba(0, 0, 0, 0.5);
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            border: 1px solid rgba(0, 255, 150, 0.3);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        th {
            background: rgba(0, 0, 0, 0.7);
            color: #00ff99;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .pass {
            font-family: 'Courier New', monospace;
            color: #fe2c55;
            border: none;
            background: transparent;
            width: 150px;
        }
        .show-btn {
            padding: 5px 10px;
            font-size: 12px;
            margin-left: 10px;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .danger-btn {
            background: #e74c3c;
            margin-top: 20px;
        }
        .danger-btn:hover {
            background: #c0392b;
        }
        @media (max-width: 768px) {
            .container { padding: 15px; }
            .nav-bar { flex-direction: column; align-items: stretch; }
            .nav-links { justify-content: center; }
            .stat-number { font-size: 36px; }
        }
    </style>
    <script>
        function togglePassword(id) {
            let p = document.getElementById(id);
            let btn = event.target;
            if (p.type === "password") {
                p.type = "text";
                btn.textContent = "Hide";
            } else {
                p.type = "password";
                btn.textContent = "Show";
            }
        }
    </script>
</head>
<body>

<?php if (!isset($_SESSION['admin'])) { ?>

<div class="login">
    <h2>🔐 Admin Login</h2>
    <?php if (isset($error)) echo "<p style='color:#fe2c55;text-align:center;margin-bottom:20px;'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" style="width:100%;margin-top:20px;">Login</button>
    </form>
    <p style="text-align:center;margin-top:20px;color:#666;font-size:14px;">
        Default: admin / admin123
    </p>
</div>

<?php } else { ?>

<canvas id="binary-bg"></canvas>

<div class="container">
    <div class="nav-bar">
        <div class="nav-links">
            <a href="email_sender.php" class="nav-btn">📧 Send Emails</a>
            <a href="index.php" target="_blank" class="nav-btn">👁️ View Fake Page</a>
        </div>
        <a href="?logout=1"><button class="logout">Logout</button></a>
    </div>

    <h2>📊 Phishing Simulation Dashboard</h2>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Attempts</div>
            <div class="stat-number"><?php echo $total_attempts; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Unique Victims</div>
            <div class="stat-number"><?php echo $unique_emails; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Today's Attempts</div>
            <div class="stat-number"><?php echo $today_attempts; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">This Week</div>
            <div class="stat-number"><?php echo $this_week; ?></div>
        </div>
    </div>

    <!-- Chart -->
    <div class="chart-container">
        <h3 class="chart-title">📈 Attempts Over Last 7 Days</h3>
        <div style="height: 300px;">
            <canvas id="attemptsChart"></canvas>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h3>🎯 Captured Credentials</h3>
            <form method="POST" onsubmit="return confirm('Are you sure? This will delete ALL data!');">
                <button type="submit" name="clear_logs" class="danger-btn">🗑️ Clear All Data</button>
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>IP Address</th>
                    <th>Date/Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $id = $row['id'];
                        echo "<tr>";
                        echo "<td>#{$id}</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>
                            <input type='password' id='p{$id}' class='pass' value='" . htmlspecialchars($row['password']) . "' readonly>
                            <button class='show-btn' onclick=\"togglePassword('p{$id}')\">Show</button>
                        </td>";
                        echo "<td>" . htmlspecialchars($row['ip_address']) . "</td>";
                        echo "<td>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='no-data'>No data captured yet. Send some phishing emails first!</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script>
    const ctx = document.getElementById('attemptsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Phishing Attempts',
                data: <?php echo json_encode($chart_data); ?>,
                borderColor: '#00ff99',
                backgroundColor: 'rgba(0, 255, 153, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#00ff99',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    labels: { color: 'white', font: { size: 14 } } 
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        color: 'white',
                        stepSize: 1
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: {
                    ticks: { color: 'white' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });
</script>

<!-- Matrix Animation -->
<script>
    const canvas = document.getElementById('binary-bg');
    const ctx2 = canvas.getContext('2d');

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    const binary = "01";
    const fontSize = 16;
    let columns = Math.floor(canvas.width / fontSize);
    let drops = [];

    for (let x = 0; x < columns; x++) {
        drops[x] = { 
            y: Math.random() * canvas.height, 
            speed: Math.random() * 3 + 1 
        };
    }

    function drawMatrix() {
        ctx2.fillStyle = "rgba(11, 15, 26, 0.05)";
        ctx2.fillRect(0, 0, canvas.width, canvas.height);
        ctx2.font = fontSize + "px monospace";

        const colors = ["#ff9999", "#ffcc99", "#ffff99", "#99ff99", "#99ccff", "#cc99ff", "#ff99ff"];

        for (let i = 0; i < drops.length; i++) {
            const text = binary.charAt(Math.floor(Math.random() * binary.length));
            const color = colors[Math.floor(Math.random() * colors.length)];
            
            ctx2.fillStyle = color;
            ctx2.shadowColor = color;
            ctx2.shadowBlur = 2;
            ctx2.fillText(text, i * fontSize, drops[i].y);
            
            drops[i].y += drops[i].speed;

            if (drops[i].y > canvas.height && Math.random() > 0.975) {
                drops[i].y = 0;
                drops[i].speed = Math.random() * 3 + 1;
            }
        }
    }
    setInterval(drawMatrix, 50);
</script>

<?php } ?>

</body>
</html>