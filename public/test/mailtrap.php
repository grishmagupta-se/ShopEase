<?php
// Define the application path
define('APP_PATH', dirname(dirname(__DIR__)));

// Load Composer autoloader
require APP_PATH . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(APP_PATH);
$dotenv->load();

// Start session
session_start();

// Include the MailService
require_once APP_PATH . '/src/Services/MailService.php';

use App\Services\MailService;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mailService = new MailService();
    
    $result = $mailService->sendTestEmail($_POST['email'], $_POST['name']);
    
    if ($result) {
        $_SESSION['success'] = 'Test email sent successfully! Check your Mailtrap inbox.';
    } else {
        $_SESSION['error'] = 'Failed to send test email: ' . $mailService->getLastError();
    }
    
    $_SESSION['debug'] = [
        'result' => $result,
        'error' => $mailService->getLastError(),
        'config' => [
            'host' => $_ENV['MAIL_HOST'],
            'port' => $_ENV['MAIL_PORT'],
            'username' => $_ENV['MAIL_USERNAME'],
            'encryption' => $_ENV['MAIL_ENCRYPTION'],
            'from_address' => $_ENV['MAIL_FROM_ADDRESS'],
            'from_name' => $_ENV['MAIL_FROM_NAME']
        ]
    ];
    
    header('Location: /test/mailtrap.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mailtrap Test - ShoppingApp</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <style>
        .debug-info {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-family: monospace;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mailtrap Test</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['debug'])): ?>
            <div class="debug-info">
                <h3>Email Debug Information</h3>
                <pre><?php print_r($_SESSION['debug']); unset($_SESSION['debug']); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <h2>Mailtrap Information</h2>
            <p>Mailtrap is a fake SMTP server for development teams to test, view and share emails without spamming real customers.</p>
            <p>After sending a test email, check your Mailtrap inbox at <a href="https://mailtrap.io/inboxes" target="_blank">https://mailtrap.io/inboxes</a> to see if it was received.</p>
        </div>
        
        <form action="/test/mailtrap.php" method="post">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="test@example.com" required>
            </div>
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="Test User" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Send Test Email</button>
            </div>
        </form>
        
        <div class="current-config">
            <h2>Current Email Configuration</h2>
            <pre>
MAIL_HOST: <?php echo $_ENV['MAIL_HOST']; ?>
MAIL_PORT: <?php echo $_ENV['MAIL_PORT']; ?>
MAIL_USERNAME: <?php echo $_ENV['MAIL_USERNAME']; ?>
MAIL_ENCRYPTION: <?php echo $_ENV['MAIL_ENCRYPTION']; ?>
MAIL_FROM_ADDRESS: <?php echo $_ENV['MAIL_FROM_ADDRESS']; ?>
MAIL_FROM_NAME: <?php echo $_ENV['MAIL_FROM_NAME']; ?>
            </pre>
        </div>
    </div>
</body>
</html>
