<?php
/**
 * Collaboration Request Submission Handler
 * Mingalar Mon - Partnership Inquiries
 */

// Set headers for JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (!isset($data['name']) || !isset($data['email']) || !isset($data['message'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

// Sanitize input
$name = filter_var(trim($data['name']), FILTER_SANITIZE_STRING);
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$phone = isset($data['phone']) ? filter_var(trim($data['phone']), FILTER_SANITIZE_STRING) : '';
$company = isset($data['company']) ? filter_var(trim($data['company']), FILTER_SANITIZE_STRING) : '';
$message = filter_var(trim($data['message']), FILTER_SANITIZE_STRING);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit();
}

// Validate name and message length
if (strlen($name) < 2 || strlen($message) < 10) {
    echo json_encode(['success' => false, 'message' => 'Name or message is too short']);
    exit();
}

// Database configuration
$DB_HOST = 'localhost';
$DB_NAME = 'your_database_name';
$DB_USER = 'your_database_user';
$DB_PASS = 'your_database_password';

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Insert collaboration request
    $stmt = $pdo->prepare("
        INSERT INTO collaboration_requests 
        (name, email, phone, company, message, created_at, ip_address, status) 
        VALUES (?, ?, ?, ?, ?, NOW(), ?, 'pending')
    ");
    
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt->execute([$name, $email, $phone, $company, $message, $ipAddress]);
    
    $requestId = $pdo->lastInsertId();
    
    // Send confirmation email to user
    sendUserConfirmation($name, $email, $requestId);
    
    // Send notification to admin
    sendAdminNotification($name, $email, $phone, $company, $message, $requestId);
    
    echo json_encode([
        'success' => true,
        'message' => 'Request submitted successfully! We will contact you within 24-48 hours.',
        'request_id' => $requestId
    ]);
    
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => 'Database error. Please try again later.'
    ]);
}

/**
 * Send confirmation email to user
 */
function sendUserConfirmation($name, $email, $requestId) {
    $subject = "We Received Your Collaboration Request - Mingalar Mon";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: 'Montserrat', Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #C29A54 0%, #D4AF78 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            .request-id { background: #fff; padding: 15px; border-left: 4px solid #C29A54; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🤝 Thank You for Your Interest!</h1>
            </div>
            <div class='content'>
                <h2>Hello $name,</h2>
                <p>Thank you for reaching out to Mingalar Mon regarding a potential collaboration!</p>
                
                <div class='request-id'>
                    <strong>Your Request ID:</strong> #" . str_pad($requestId, 6, '0', STR_PAD_LEFT) . "
                </div>
                
                <p>We have received your consultation request and our team will review it carefully. You can expect to hear from us within <strong>24-48 hours</strong>.</p>
                
                <h3>What happens next?</h3>
                <ol>
                    <li>Our team reviews your request</li>
                    <li>We schedule a consultation call</li>
                    <li>We discuss your vision and how we can collaborate</li>
                </ol>
                
                <p>In the meantime, feel free to learn more about our work:</p>
                <p>🌐 Website: https://mingalarmon.com<br>
                📞 Phone: +95 9761769097<br>
                📍 Office: Building 9, 5th Floor, MICT Park, Hlaing Township, Yangon</p>
                
                <p>We're excited about the possibility of working together!</p>
                
                <p>Best regards,<br>
                <strong>The Mingalar Mon Team</strong></p>
            </div>
            <div class='footer'>
                <p>&copy; 2026 Mingalar Mon. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Mingalar Mon <noreply@mingalarmon.com>" . "\r\n";
    
    @mail($email, $subject, $message, $headers);
}

/**
 * Send notification to admin
 */
function sendAdminNotification($name, $email, $phone, $company, $message, $requestId) {
    $adminEmail = "info@mingalarmon.com"; // Change to your admin email
    $subject = "New Collaboration Request #" . str_pad($requestId, 6, '0', STR_PAD_LEFT);
    
    $emailMessage = "
    <html>
    <body style='font-family: Montserrat, Arial, sans-serif;'>
        <h2>🤝 New Collaboration Request</h2>
        <p><strong>Request ID:</strong> #" . str_pad($requestId, 6, '0', STR_PAD_LEFT) . "</p>
        <hr>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> <a href='mailto:$email'>$email</a></p>
        <p><strong>Phone:</strong> " . ($phone ?: 'Not provided') . "</p>
        <p><strong>Company:</strong> " . ($company ?: 'Not provided') . "</p>
        <hr>
        <p><strong>Message:</strong></p>
        <p style='background: #f5f5f5; padding: 15px; border-left: 4px solid #C29A54;'>$message</p>
        <hr>
        <p><strong>Submitted:</strong> " . date('Y-m-d H:i:s') . "</p>
        <p><strong>IP Address:</strong> " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "</p>
        <p><strong>User Agent:</strong> " . ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown') . "</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Website <noreply@mingalarmon.com>" . "\r\n";
    $headers .= "Reply-To: $email" . "\r\n";
    
    @mail($adminEmail, $subject, $emailMessage, $headers);
}

/* 
 * Database Table Creation SQL (Run this once to create the table)
 * 
 * CREATE TABLE IF NOT EXISTS collaboration_requests (
 *     id INT AUTO_INCREMENT PRIMARY KEY,
 *     name VARCHAR(255) NOT NULL,
 *     email VARCHAR(255) NOT NULL,
 *     phone VARCHAR(50),
 *     company VARCHAR(255),
 *     message TEXT NOT NULL,
 *     status ENUM('pending', 'contacted', 'in_progress', 'completed', 'rejected') DEFAULT 'pending',
 *     created_at DATETIME NOT NULL,
 *     updated_at DATETIME ON UPDATE CURRENT_TIMESTAMP,
 *     ip_address VARCHAR(45),
 *     notes TEXT,
 *     INDEX idx_email (email),
 *     INDEX idx_status (status),
 *     INDEX idx_created_at (created_at)
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
 */
?>
