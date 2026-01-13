-- Database Setup for Mingalar Mon Website
-- Run these SQL commands in your Hostinger phpMyAdmin or MySQL interface

-- =====================================================
-- VIP Waitlist Table
-- =====================================================
CREATE TABLE IF NOT EXISTS vip_waitlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    interest VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_interest (interest)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Collaboration Requests Table
-- =====================================================
CREATE TABLE IF NOT EXISTS collaboration_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    company VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('pending', 'contacted', 'in_progress', 'completed', 'rejected') DEFAULT 'pending',
    created_at DATETIME NOT NULL,
    updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    notes TEXT,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Optional: Create views for reporting
-- =====================================================

-- View for VIP waitlist statistics
CREATE OR REPLACE VIEW vip_statistics AS
SELECT 
    interest,
    COUNT(*) as total_signups,
    DATE(created_at) as signup_date
FROM vip_waitlist
GROUP BY interest, DATE(created_at)
ORDER BY signup_date DESC;

-- View for collaboration request summary
CREATE OR REPLACE VIEW collaboration_summary AS
SELECT 
    status,
    COUNT(*) as total_requests,
    DATE(created_at) as request_date
FROM collaboration_requests
GROUP BY status, DATE(created_at)
ORDER BY request_date DESC;

-- =====================================================
-- Sample queries for admin panel
-- =====================================================

-- Get all pending collaboration requests
-- SELECT * FROM collaboration_requests WHERE status = 'pending' ORDER BY created_at DESC;

-- Get VIP signups for a specific platform
-- SELECT * FROM vip_waitlist WHERE interest = 'royal-plate' ORDER BY created_at DESC;

-- Get total VIP signups by interest
-- SELECT interest, COUNT(*) as total FROM vip_waitlist GROUP BY interest;

-- Get recent activity (last 7 days)
-- SELECT * FROM vip_waitlist WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY);
