<?php
// send_email.php - PHPMailer function for sending phishing simulation emails

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Check if vendor autoload exists
if (!file_exists('vendor/autoload.php')) {
    die("Error: vendor/autoload.php not found. Please run: composer require phpmailer/phpmailer");
}

require 'vendor/autoload.php';

/**
 * Send phishing simulation email
 * 
 * @param string $targetEmail Recipient email address
 * @param string $targetName Recipient name
 * @param string $phishingLink Link to fake login page
 * @return bool|string True on success, error message on failure
 */
function sendPhishingEmail($targetEmail, $targetName, $phishingLink) {
    
    // Validate inputs
    if (empty($targetEmail) || empty($targetName) || empty($phishingLink)) {
        return "Error: All fields are required";
    }
    
    if (!filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
        return "Error: Invalid email format - $targetEmail";
    }
    
    if (!filter_var($phishingLink, FILTER_VALIDATE_URL)) {
        return "Error: Invalid URL format - $phishingLink";
    }
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        
        // IMPORTANT: Change these to your actual Gmail credentials
        $mail->Username = 'your-email@gmail.com';      // CHANGE THIS
        $mail->Password = 'your-app-password';          // CHANGE THIS - Use App Password, not regular password
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        // Timeout settings
        $mail->Timeout = 10;
        $mail->SMTPKeepAlive = true;
        
        // Disable debug output for production (set to 2 for debugging)
        $mail->SMTPDebug = 0;
        
        // Recipients
        $mail->setFrom('security@tiktok-alerts.com', 'TikTok Security Team');
        $mail->addReplyTo('no-reply@tiktok-alerts.com', 'No Reply');
        $mail->addAddress($targetEmail, $targetName);
        
        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        
        // Fix subject encoding for emojis
        $mail->Subject = '=?UTF-8?B?' . base64_encode('⚠️ Action Required: Your TikTok account has been locked') . '?=';
        
        // Current time for email
        $currentTime = date('F j, Y, g:i A');
        
        // Email body with TikTok branding
        $mail->Body = '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>TikTok Security Alert</title>
        </head>
        <body style="margin:0;padding:0;font-family:Arial,sans-serif;background-color:#f4f4f4;">
            <table role="presentation" style="width:100%;border-collapse:collapse;">
                <tr>
                    <td align="center" style="padding:20px 0;">
                        <table role="presentation" style="width:600px;border-collapse:collapse;background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 4px 6px rgba(0,0,0,0.1);">
                            <!-- Header -->
                            <tr>
                                <td style="background:#000000;padding:30px;text-align:center;">
                                    <span style="color:white;font-size:24px;font-weight:bold;">TikTok</span>
                                </td>
                            </tr>
                            
                            <!-- Alert Banner -->
                            <tr>
                                <td style="background:#fe2c55;padding:20px;text-align:center;">
                                    <h1 style="color:#ffffff;margin:0;font-size:24px;">⚠️ Security Alert</h1>
                                </td>
                            </tr>
                            
                            <!-- Content -->
                            <tr>
                                <td style="padding:40px 30px;">
                                    <p style="font-size:16px;color:#333;line-height:1.6;margin-bottom:20px;">
                                        Hello <strong>' . htmlspecialchars($targetName, ENT_QUOTES, 'UTF-8') . '</strong>,
                                    </p>
                                    
                                    <p style="font-size:16px;color:#333;line-height:1.6;margin-bottom:20px;">
                                        We detected unusual login activity on your TikTok account from an unrecognized device.
                                    </p>
                                    
                                    <div style="background:#f8f9fa;border-left:4px solid #fe2c55;padding:20px;margin:20px 0;">
                                        <p style="margin:5px 0;font-size:14px;color:#555;"><strong>📍 Location:</strong> Manila, Philippines</p>
                                        <p style="margin:5px 0;font-size:14px;color:#555;"><strong>🕐 Time:</strong> ' . $currentTime . '</p>
                                        <p style="margin:5px 0;font-size:14px;color:#555;"><strong>📱 Device:</strong> Unknown Device</p>
                                        <p style="margin:5px 0;font-size:14px;color:#555;"><strong>🌐 IP Address:</strong> 192.168.***.***</p>
                                    </div>
                                    
                                    <p style="font-size:16px;color:#333;line-height:1.6;margin-bottom:20px;">
                                        <strong style="color:#fe2c55;">Your account has been temporarily locked</strong> to protect your privacy and security.
                                    </p>
                                    
                                    <div style="text-align:center;margin:30px 0;">
                                        <a href="' . htmlspecialchars($phishingLink, ENT_QUOTES, 'UTF-8') . '" 
                                           style="display:inline-block;background:#fe2c55;color:#ffffff;text-decoration:none;padding:15px 40px;border-radius:4px;font-weight:bold;font-size:16px;text-transform:uppercase;letter-spacing:1px;">
                                            Verify Account Now
                                        </a>
                                    </div>
                                    
                                    <p style="font-size:14px;color:#666;line-height:1.6;margin-bottom:20px;">
                                        <strong>⚡ Urgent:</strong> You must verify your identity within <strong>24 hours</strong> to prevent permanent account suspension.
                                    </p>
                                    
                                    <div style="background:#fff3cd;border:1px solid #ffc107;color:#856404;padding:15px;border-radius:5px;margin:20px 0;">
                                        <p style="margin:0;font-size:14px;">
                                            <strong>Note:</strong> Failure to verify may result in permanent deletion of your videos, followers, and account data per our Community Guidelines.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Footer -->
                            <tr>
                                <td style="background:#f8f9fa;padding:30px;text-align:center;border-top:1px solid #e9ecef;">
                                    <p style="font-size:12px;color:#666;margin:0;">
                                        This email was sent to ' . htmlspecialchars($targetEmail, ENT_QUOTES, 'UTF-8') . '<br>
                                        © ' . date('Y') . ' TikTok Inc. All rights reserved.<br>
                                        Los Angeles, CA 90017
                                    </p>
                                    <p style="font-size:12px;color:#999;margin-top:10px;">
                                        <a href="#" style="color:#999;text-decoration:none;">Privacy Policy</a> | 
                                        <a href="#" style="color:#999;text-decoration:none;">Terms of Service</a> | 
                                        <a href="#" style="color:#999;text-decoration:none;">Help Center</a>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>';
        
        // Plain text alternative
        $mail->AltBody = "TikTok Security Alert\n\n"
            . "Hello $targetName,\n\n"
            . "We detected unusual login activity on your TikTok account.\n\n"
            . "Location: Manila, Philippines\n"
            . "Time: $currentTime\n"
            . "Device: Unknown Device\n\n"
            . "Your account has been temporarily locked.\n\n"
            . "Verify now: $phishingLink\n\n"
            . "You have 24 hours to verify before permanent suspension.\n\n"
            . "© " . date('Y') . " TikTok Inc.";
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        return "Failed to send email: " . $mail->ErrorInfo;
    }
}

/**
 * Send batch emails to multiple recipients
 * 
 * @param array $recipients Array of ['email' => '...', 'name' => '...']
 * @param string $phishingLink Link to fake login page
 * @return array Results with success/failed counts
 */
function sendBatchEmails($recipients, $phishingLink) {
    $results = [
        'success' => 0,
        'failed' => 0,
        'errors' => []
    ];
    
    foreach ($recipients as $recipient) {
        $result = sendPhishingEmail(
            $recipient['email'], 
            $recipient['name'], 
            $phishingLink
        );
        
        if ($result === true) {
            $results['success']++;
        } else {
            $results['failed']++;
            $results['errors'][] = [
                'email' => $recipient['email'],
                'error' => $result
            ];
        }
        
        // Small delay to avoid rate limiting
        usleep(100000); // 0.1 second
    }
    
    return $results;
}

// Test function (for debugging)
function testEmailConfig() {
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@gmail.com';  // Change this
        $mail->Password = 'your-app-password';      // Change this
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->SMTPDebug = 2; // Debug mode
        
        $mail->setFrom('test@example.com', 'Test');
        $mail->addAddress('test@example.com');
        $mail->Subject = 'Test';
        $mail->Body = 'Test';
        
        // Just connect, don't send
        $mail->smtpConnect();
        $mail->smtpClose();
        
        return "SMTP Connection successful!";
        
    } catch (Exception $e) {
        return "SMTP Connection failed: " . $mail->ErrorInfo;
    }
}
?>