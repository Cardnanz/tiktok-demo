<?php
session_start();
$email = $_SESSION['victim_email'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phishing Awareness - Educational</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .warning-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        h1 {
            color: #e74c3c;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
        }
        .alert-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }
        .alert-box strong { color: #e74c3c; }
        .checklist {
            text-align: left;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        .checklist h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .checklist ul {
            list-style: none;
        }
        .checklist li {
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: flex-start;
            font-size: 16px;
            line-height: 1.5;
        }
        .checklist li:last-child { border-bottom: none; }
        .check-icon {
            background: #27ae60;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
            font-weight: bold;
        }
        .red-flag-section {
            background: #ffeaea;
            border-left: 5px solid #e74c3c;
            padding: 25px;
            margin: 20px 0;
            text-align: left;
            border-radius: 5px;
        }
        .red-flag-section h4 {
            color: #e74c3c;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .red-flag-section ul {
            margin-left: 20px;
            line-height: 2;
        }
        .red-flag-section li {
            color: #555;
        }
        .stats-box {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .stats-box h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }
        .countdown {
            background: #3498db;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .countdown p {
            margin: 5px 0;
        }
        #timer {
            font-size: 24px;
            font-weight: bold;
        }
        .email-highlight {
            background: #e74c3c;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        @media (max-width: 600px) {
            .container { padding: 25px; }
            h1 { font-size: 24px; }
            .checklist { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="warning-icon">🎣</div>
    <h1>This was a Phishing Simulation!</h1>
    <p class="subtitle">Hello <span class="email-highlight"><?php echo htmlspecialchars($email); ?></span>, you just experienced how easy it is to fall for a phishing attack.</p>
    
    <div class="alert-box">
        <strong>⚠️ Important:</strong> In a real phishing attack, your credentials would now be stolen! 
        Fortunately, this is only an educational simulation for your cybersecurity awareness.
    </div>

    <div class="stats-box">
        <h3>📊 Cybersecurity Statistics 2026</h3>
        <p>• 90% of data breaches start with phishing attacks</p>
        <p>• 3.4 billion phishing emails sent daily worldwide</p>
        <p>• 30% of phishing messages are opened by targeted users</p>
        <p>• Average cost of a data breach: $4.45 million</p>
    </div>

    <div class="checklist">
        <h3>🛡️ How to Protect Yourself from Phishing:</h3>
        <ul>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>Check the URL carefully</strong> - Look for "https://" and correct spelling. Phishing sites often use misspelled domains.</div>
            </li>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>Verify the security lock icon</strong> - Click the padlock in your browser to verify the certificate.</div>
            </li>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>Inspect the sender's email address</strong> - Don't trust the display name; check the actual email domain.</div>
            </li>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>Hover before clicking</strong> - Hover over links to see the real destination URL.</div>
            </li>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>Enable Two-Factor Authentication (2FA)</strong> - Adds an extra layer of security even if password is stolen.</div>
            </li>
            <li>
                <span class="check-icon">✓</span>
                <div><strong>When in doubt, verify directly</strong> - Contact the company through official channels, not via email links.</div>
            </li>
        </ul>
    </div>

    <div class="red-flag-section">
        <h4>🚩 Common Phishing Red Flags:</h4>
        <ul>
            <li><strong>Urgency:</strong> "Your account will be locked in 24 hours!"</li>
            <li><strong>Threats:</strong> "You will lose all your data!"</li>
            <li><strong>Too good to be true:</strong> "You won an iPhone 15!"</li>
            <li><strong>Spelling and grammar errors</strong></li>
            <li><strong>Generic greetings:</strong> "Dear User" instead of your actual name</li>
            <li><strong>Suspicious attachments</strong> or unexpected download requests</li>
        </ul>
    </div>

    <div class="countdown">
        <p>You are being redirected to the official TikTok website in:</p>
        <p id="timer">10</p>
        <p style="font-size: 14px; opacity: 0.9;">for your security and convenience</p>
    </div>
</div>

<script>
    // Countdown timer
    let timeLeft = 10;
    const timerElement = document.getElementById('timer');
    
    const countdown = setInterval(function() {
        timeLeft--;
        timerElement.textContent = timeLeft;
        
        if (timeLeft <= 0) {
            clearInterval(countdown);
            window.location.href = "https://www.tiktok.com";
        }
    }, 1000);
</script>

</body>
</html>