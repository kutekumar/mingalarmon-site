<?php
/**
 * VIP Waitlist Submission Handler
 * Mingalar Mon - VIP Email Collection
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

// Validate input
if (!isset($data['name']) || !isset($data['email']) || !isset($data['interest'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

// Sanitize input
$name = filter_var(trim($data['name']), FILTER_SANITIZE_STRING);
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
$interest = filter_var(trim($data['interest']), FILTER_SANITIZE_STRING);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit();
}

// Validate name (at least 2 characters)
if (strlen($name) < 2) {
    echo json_encode(['success' => false, 'message' => 'Name is too short']);
    exit();
}

// Interest options validation
$validInterests = ['royal-plate', 'gems-link', 'fashion-hub', 'all'];
if (!in_array($interest, $validInterests)) {
    echo json_encode(['success' => false, 'message' => 'Invalid interest selection']);
    exit();
}

// Database configuration (update these with your actual database credentials)
// For Hostinger, you typically get these from your hosting control panel
$DB_HOST = 'localhost'; // Usually 'localhost' on shared hosting
$DB_NAME = 'your_database_name';
$DB_USER = 'your_database_user';
$DB_PASS = 'your_database_password';

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM vip_waitlist WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit();
    }
    
    // Insert new record
    $stmt = $pdo->prepare("
        INSERT INTO vip_waitlist (name, email, interest, created_at, ip_address) 
        VALUES (?, ?, ?, NOW(), ?)
    ");
    
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt->execute([$name, $email, $interest, $ipAddress]);
    
    // Success response
    $response = [
        'success' => true,
        'message' => 'Successfully joined VIP waitlist!'
    ];
    
    // Send confirmation email (optional)
    sendConfirmationEmail($name, $email, $interest);
    
    // Send notification to admin (optional)
    sendAdminNotification($name, $email, $interest);
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    // Log error (in production, don't expose database errors)
    error_log('Database error: ' . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'message' => 'Database error. Please try again later.'
    ]);
}

/**
 * Send confirmation email to user
 */
function sendConfirmationEmail($name, $email, $interest) {
    $subject = "Welcome to Mingalar Mon VIP Waitlist! 🌟";
    
    $interestMap = [
        'royal-plate' => 'Royal Plate - Dining',
        'gems-link' => 'GEMS LINK - Jewelry',
        'fashion-hub' => 'Fashion Hub - Fashion',
        'all' => 'All Platforms'
    ];
    
    $interestText = $interestMap[$interest] ?? 'All Platforms';
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: 'Montserrat', Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #C29A54 0%, #D4AF78 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #C29A54 0%, #D4AF78 100%); color: white; text-decoration: none; border-radius: 25px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Welcome to Our VIP Waitlist!</h1>
            </div>
            <div class='content'>
                <h2>Thank You, $name!</h2>
                <p>We're thrilled to have you join our exclusive VIP waitlist for <strong>$interestText</strong>.</p>
                
                <p>As a VIP member, you'll receive:</p>
                <ul>
                    <li>⚡ Early access to our platforms before public launch</li>
                    <li>🎁 Exclusive benefits and premium features</li>
                    <li>⭐ Priority customer support</li>
                    <li>💎 Special promotional offers</li>
                </ul>
                
                <p>We'll keep you updated on our progress and notify you as soon as we're ready to launch!</p>
                
                <p>Stay connected with us:</p>
                <p>📞 Phone: +95 9761769097<br>
                📍 Location: MICT Park, Yangon, Myanmar</p>
                
                <div style='text-align: center;'>
                    <a href='https://mingalarmon.com' class='btn'>Visit Our Website</a>
                </div>
            </div>
            <div class='footer'>
                <p>&copy; 2026 Mingalar Mon. All rights reserved.<br>
                Building smart, human-friendly technology for local businesses.</p>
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
function sendAdminNotification($name, $email, $interest) {
    $adminEmail = "info@mingalarmon.com"; // Change this to your admin email
    $subject = "New VIP Waitlist Signup: $name";
    
    $message = "
    <html>
    <body style='font-family: Montserrat, Arial, sans-serif;'>
        <h2>New VIP Waitlist Registration</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Interest:</strong> $interest</p>
        <p><strong>Time:</strong> " . date('Y-m-d H:i:s') . "</p>
        <p><strong>IP Address:</strong> " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Website <noreply@mingalarmon.com>" . "\r\n";
    
    @mail($adminEmail, $subject, $message, $headers);
}

/* 
 * Database Table Creation SQL (Run this once to create the table)
 * 
 * CREATE TABLE IF NOT EXISTS vip_waitlist (
 *     id INT AUTO_INCREMENT PRIMARY KEY,
 *     name VARCHAR(255) NOT NULL,
 *     email VARCHAR(255) NOT NULL UNIQUE,
 *     interest VARCHAR(50) NOT NULL,
 *     created_at DATETIME NOT NULL,
 *     ip_address VARCHAR(45),
 *     INDEX idx_email (email),
 *     INDEX idx_created_at (created_at)
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
 */
?>
