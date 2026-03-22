<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Log in | TikTok</title>
    <link rel="icon" href="https://www.tiktok.com/favicon.ico" type="image/x-icon">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #fff;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 20px 30px;
            text-align: center;
        }
        .tiktok-logo { margin-bottom: 15px; }
        h2 { font-size: 24px; font-weight: 700; color: #161823; margin-bottom: 25px; }
        .label-text { 
            font-size: 14px; 
            font-weight: 600; 
            color: #161823; 
            display: block; 
            text-align: left; 
            margin-bottom: 5px; 
        }
        input {
            width: 100%; 
            height: 44px; 
            padding: 0 12px; 
            background: #f1f1f2;
            border: 1px solid rgba(22, 24, 35, 0.12); 
            border-radius: 4px;
            font-size: 16px; 
            outline: none; 
            margin-bottom: 15px;
            transition: border-color 0.3s;
        }
        input:focus { border-color: #fe2c55; }
        input:invalid:not(:placeholder-shown) { border-color: #fe2c55; }
        .login-btn {
            width: 100%; 
            height: 44px; 
            background-color: #fe2c55; 
            color: white;
            font-size: 15px; 
            font-weight: 700; 
            border: none; 
            border-radius: 4px;
            cursor: pointer; 
            margin-top: 10px;
            transition: opacity 0.3s;
        }
        .login-btn:hover { opacity: 0.9; }
        .footer-disclaimer { 
            font-size: 12px; 
            color: rgba(22, 24, 35, 0.5); 
            margin-top: 30px; 
            line-height: 1.5;
        }
        @media (max-width: 480px) {
            .login-card { padding: 15px; }
            h2 { font-size: 20px; }
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="tiktok-logo">
        <svg width="40" height="45" viewBox="0 0 32 37" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M22.818 0.5C23.013 4.39 25.101 7.733 28.461 9.613V15.34C26.438 15.111 24.52 14.331 22.818 13.088V25.378C22.818 31.796 17.614 37 11.161 37C4.707 37 -0.5 31.796 -0.5 25.378C-0.5 18.96 4.707 13.755 11.161 13.755C11.666 13.755 12.158 13.787 12.64 13.849V19.664C12.162 19.551 11.668 19.49 11.161 19.49C7.886 19.49 5.232 22.129 5.232 25.378C5.232 28.627 7.886 31.265 11.161 31.265C14.435 31.265 17.089 28.627 17.089 25.378V0.5H22.818Z" fill="black"/>
        </svg>
    </div>
    <h2>Log in</h2>
    <form action="process.php" method="POST">
        <span class="label-text">Email or username</span>
        <input type="email" name="email" placeholder="Email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address">
        
        <span class="label-text">Password</span>
        <input type="password" name="password" placeholder="Password" required minlength="6">
        
        <button type="submit" class="login-btn">Log in</button>
    </form>
    <div class="footer-disclaimer">
        By continuing, you agree to TikTok's Terms of Service and confirm that you have read TikTok's Privacy Policy.<br><br>
        <strong>Note:</strong> This is a phishing simulation for educational purposes only.
    </div>
</div>
</body>
</html>