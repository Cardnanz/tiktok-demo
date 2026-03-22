-- ============================================
-- Phishing Awareness Simulation Database
-- ============================================

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS email_logs;
DROP TABLE IF EXISTS attempts;

-- ============================================
-- 1. ATTEMPTS TABLE - Captured credentials
-- ============================================

CREATE TABLE attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    username VARCHAR(255),
    password VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. EMAIL LOGS TABLE - Track sent emails
-- ============================================

CREATE TABLE email_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_email VARCHAR(255) NOT NULL,
    recipient_name VARCHAR(255) NOT NULL,
    phishing_link TEXT,
    status VARCHAR(50) DEFAULT 'sent',
    error_message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    opened_at TIMESTAMP NULL,
    clicked_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. SAMPLE DATA (Optional - for testing)
-- ============================================

-- Insert sample attempt (fake data for testing)
-- INSERT INTO attempts (email, username, password, ip_address, user_agent) VALUES
-- ('test@gmail.com', 'testuser', 'fakepassword123', '127.0.0.1', 'Mozilla/5.0 Test');

-- Insert sample email log
-- INSERT INTO email_logs (recipient_email, recipient_name, phishing_link, status) VALUES
-- ('test@example.com', 'Test User', 'http://localhost/phishing-demo/index.php', 'sent');

-- ============================================
-- 4. USEFUL INDEXES (for faster queries)
-- ============================================

CREATE INDEX idx_attempts_email ON attempts(email);
CREATE INDEX idx_attempts_created ON attempts(created_at);
CREATE INDEX idx_email_logs_recipient ON email_logs(recipient_email);
CREATE INDEX idx_email_logs_sent ON email_logs(sent_at);

-- ============================================
-- 5. VIEW FOR STATISTICS (optional)
-- ============================================

-- Create view for daily statistics
CREATE OR REPLACE VIEW daily_stats AS
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_attempts,
    COUNT(DISTINCT email) as unique_emails
FROM attempts
GROUP BY DATE(created_at)
ORDER BY date DESC;