<?php
session_start();
include 'db.php';
include 'send_email.php';

if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$messageType = '';

// Handle single email send
if (isset($_POST['send_single'])) {
    $email = trim($_POST['target_email']);
    $name = trim($_POST['target_name']);
    $link = trim($_POST['phishing_link']);
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result = sendPhishingEmail($email, $name, $link);
        if ($result === true) {
            $message = "✅ Email successfully sent to $email!";
            $messageType = "success";
            
            // Log to database
            $stmt = $conn->prepare("INSERT INTO email_logs (recipient_email, recipient_name, sent_at, status) VALUES (?, ?, NOW(), 'sent')");
            $stmt->bind_param("ss", $email, $name);
            $stmt->execute();
        } else {
            $message = "❌ Error: $result";
            $messageType = "error";
        }
    } else {
        $message = "❌ Invalid email address!";
        $messageType = "error";
    }
}

// Handle batch upload (CSV)
if (isset($_POST['send_batch']) && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    $link = trim($_POST['batch_link']);
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        $success = 0;
        $failed = 0;
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if (count($data) >= 2) {
                $email = trim($data[0]);
                $name = trim($data[1]);
                
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $result = sendPhishingEmail($email, $name, $link);
                    if ($result === true) {
                        $success++;
                    } else {
                        $failed++;
                    }
                    usleep(100000); // Rate limiting
                } else {
                    $failed++;
                }
            }
        }
        fclose($handle);
        
        $message = "📊 Batch complete: $success sent, $failed failed";
        $messageType = $failed > 0 ? "warning" : "success";
    }
}

// Get email history
$email_logs = $conn->query("SELECT * FROM email_logs ORDER BY sent_at DESC LIMIT 20");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Sender - Phishing Demo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0b0f1a;
            color: white;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .back-link {
            color: #00ff99;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .back-link:hover { text-decoration: underline; }
        h2 {
            color: #fe2c55;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #aaa;
            margin-bottom: 30px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        .alert-success {
            background: rgba(0, 255, 150, 0.1);
            border-color: #00ff99;
            color: #00ff99;
        }
        .alert-error {
            background: rgba(254, 44, 85, 0.1);
            border-color: #fe2c55;
            color: #fe2c55;
        }
        .alert-warning {
            background: rgba(255, 193, 7, 0.1);
            border-color: #ffc107;
            color: #ffc107;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        .card {
            background: rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(0, 255, 150, 0.3);
            padding: 30px;
            border-radius: 10px;
        }
        .card h3 {
            color: #00ff99;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #aaa;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="url"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #00ff99;
            color: white;
            border-radius: 5px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 255, 150, 0.3);
        }
        button {
            background: #fe2c55;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: all 0.3s;
        }
        button:hover {
            background: #ff4066;
            transform: translateY(-2px);
        }
        .info-box {
            background: rgba(0, 255, 150, 0.1);
            border: 1px solid #00ff99;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .info-box h4 {
            color: #00ff99;
            margin-bottom: 10px;
        }
        .info-box ul {
            margin-left: 20px;
            color: #ccc;
            line-height: 1.8;
        }
        .template-preview {
            background: #f4f4f4;
            color: #333;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            max-height: 300px;
            overflow-y: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        th {
            color: #00ff99;
            font-weight: 600;
        }
        .status-sent { color: #00ff99; }
        .status-failed { color: #fe2c55; }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <h2>📧 Phishing Email Sender</h2>
        <p class="subtitle">Send educational phishing simulation emails to participants</p>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid">
            <!-- Single Email -->
            <div class="card">
                <h3>📨 Send Single Email</h3>
                <form method="POST">
                    <label>Target Email Address:</label>
                    <input type="email" name="target_email" placeholder="participant@example.com" required>
                    
                    <label>Target Name:</label>
                    <input type="text" name="target_name" placeholder="Juan Dela Cruz" required>
                    
                    <label>Phishing Link (Your fake login page):</label>
                    <input type="url" name="phishing_link" placeholder="http://localhost/phishing-demo/index.php" required>
                    
                    <button type="submit" name="send_single">Send Email</button>
                </form>
            </div>
            
            <!-- Batch Upload -->
            <div class="card">
                <h3>📁 Batch Upload (CSV)</h3>
                <form method="POST" enctype="multipart/form-data">
                    <label>CSV File (Format: email,name):</label>
                    <input type="file" name="csv_file" accept=".csv" required>
                    
                    <label>Phishing Link:</label>
                    <input type="url" name="batch_link" placeholder="http://localhost/phishing-demo/index.php" required>
                    
                    <button type="submit" name="send_batch">Send Batch Emails</button>
                </form>
                
                <div class="info-box">
                    <h4>📋 CSV Format:</h4>
                    <code style="background:rgba(0,0,0,0.3);padding:10px;display:block;border-radius:5px;margin:10px 0;">
                        email,name<br>
                        juan@example.com,Juan Cruz<br>
                        maria@example.com,Maria Santos<br>
                        pedro@example.com,Pedro Reyes
                    </code>
                </div>
            </div>
        </div>
        
        <!-- Instructions -->
        <div class="card">
            <h3>⚙️ Setup Instructions</h3>
            <div class="info-box">
                <h4>Before sending emails:</h4>
                <ul>
                    <li>Install PHPMailer: <code>composer require phpmailer/phpmailer</code></li>
                    <li>Update <code>send_email.php</code> with your Gmail credentials</li>
                    <li>Generate App Password from Google Account (not your regular password)</li>
                    <li>Enable "Less secure app access" or use App Passwords</li>
                    <li>Test with your own email first before sending to others</li>
                </ul>
            </div>
            
            <div class="template-preview">
                <strong>Email Template Preview:</strong><br><br>
                Subject: ⚠️ Action Required: Your TikTok account has been locked<br><br>
                Includes TikTok branding, security alert styling, fake login details (Manila, PH), 
                urgency messaging, and professional footer. The email looks authentic but is clearly 
                marked for educational purposes in the system logs.
            </div>
        </div>
        
        <!-- Email History -->
        <?php if ($email_logs && $email_logs->num_rows > 0): ?>
        <div class="card" style="margin-top: 30px;">
            <h3>📜 Recent Email History</h3>
            <table>
                <thead>
                    <tr>
                        <th>Recipient</th>
                        <th>Name</th>
                        <th>Sent At</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($log = $email_logs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($log['recipient_email']); ?></td>
                        <td><?php echo htmlspecialchars($log['recipient_name']); ?></td>
                        <td><?php echo date('M d, Y H:i', strtotime($log['sent_at'])); ?></td>
                        <td class="status-<?php echo $log['status']; ?>">
                            <?php echo ucfirst($log['status']); ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>