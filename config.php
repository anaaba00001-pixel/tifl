<?php
session_start(); // Start session for CSRF and auth state

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change to your DB user
define('DB_PASS', '');     // Change to your DB password
define('DB_NAME', 'tafl_auth');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// SMTP Configuration for Real Email (غير هذه البيانات ببياناتك الحقيقية)
define('SMTP_HOST', 'smtp.gmail.com');      // e.g., smtp.gmail.com
define('SMTP_PORT', 587);                   // 587 for TLS, 465 for SSL
define('SMTP_USER', 'your.email@gmail.com'); // Your email
define('SMTP_PASS', 'your-app-password');   // App Password (not regular password)
define('SMTP_FROM_NAME', 'نظام طفل');       // Sender name
define('SITE_URL', 'http://localhost/your-project'); // Your site URL for reset links

// PHPMailer Setup (افترض Composer؛ إذا يدوي، غير require كما شرحت)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // إذا Composer؛ إلا: require 'lib/Exception.php'; require 'lib/PHPMailer.php'; require 'lib/SMTP.php';

// Function to send real email using PHPMailer
function sendEmail($to, $subject, $message, $isHtml = false) {
    $mail = new PHPMailer(true); // true for exceptions

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS; غير إلى ENCRYPTION_SMTPS لـ SSL
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8'; // دعم العربية

        // Recipients
        $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);
        $mail->addAddress($to);

        // Content
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $isHtml ? $message : nl2br($message); // إذا HTML، استخدم $message كـ HTML

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error (بدلاً من إيقاف التنفيذ)
        error_log("PHPMailer Error: {$mail->ErrorInfo}");
        return false; // فشل في الإرسال
    }
}

// Generate 6-digit code
function generateCode() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

// Clean expired records
function cleanExpired($pdo, $table, $expiryCol = 'expiry') {
    $stmt = $pdo->prepare("DELETE FROM $table WHERE $expiryCol < NOW()");
    $stmt->execute();
}
?>