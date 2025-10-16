<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShopEase</title>
    <!-- <link rel="stylesheet" href="/assets/css/styles.css">
    <link rel="stylesheet" href="/assets/css/auth.css"> -->
</head>


<?php
$title = 'Login - ShopEase';
include APP_PATH . '/src/Views/partials/header.php';
?>

<div class="auth-container neon-glass">
    <div class="auth-header">
        <h1 class="neon-text">Login to Your Account</h1>
    </div>
    
    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger neon-alert">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success neon-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <form action="/login" method="post" class="neon-form">
        <div class="form-group neon-form-group">
            <label for="identifier" class="neon-label">Email Address or Phone Number</label>
            <input type="text" id="identifier" name="identifier" 
                value="<?php echo htmlspecialchars($_SESSION['old']['identifier'] ?? '', ENT_QUOTES); ?>" 
                required class="neon-input">
        </div>
        
        <div class="form-group neon-form-group">
            <label for="password" class="neon-label">Password</label>
            <input type="password" id="password" name="password" required class="neon-input">
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-glow btn-lg">Login</button>
        </div>
    </form>
    
    <div class="auth-links neon-links">
        <p>Didn't receive verification email? <a href="/resend-verification" class="neon-link">Resend it</a></p>
        <p>Don't have an account? <a href="/register" class="neon-link">Register</a></p>
    </div>
</div>

<?php include APP_PATH . '/src/Views/partials/footer.php'; ?>
<style>
body {
    background: #ffffff; /* Clean white background */
    font-family: 'Montserrat', 'Segoe UI', sans-serif;
    color: #282c3f; /* Dark text color */
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

.auth-container {
    max-width: 400px;
    margin: 5vw auto 0 auto;
    padding: 40px 30px;
    border-radius: 12px;
    background: #f9f9f9; /* Light grey container background */
    box-shadow: 0 4px 20px rgba(255, 63, 108, 0.15); /* Soft pink shadow */
}

.auth-header h1 {
    font-family: 'Montserrat', sans-serif;
    font-size: 2.4rem;
    letter-spacing: 2px;
    color: #ff3f6c; /* Myntra pink */
    text-align: center;
    margin-bottom: 32px;
    font-weight: 700;
    text-shadow: none;
}

.neon-label {
    color: #535766; /* Soft grey */
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 1rem;
    text-shadow: none;
}

.neon-input {
    width: 100%;
    padding: 14px 16px;
    border-radius: 8px;
    background: #ffffff;
    border: 1.5px solid #eaeaec; /* Light border */
    color: #282c3f;
    font-size: 1rem;
    margin-bottom: 18px;
    box-shadow: none;
    outline: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.neon-input:focus {
    border-color: #ff3f6c; /* Pink border on focus */
    box-shadow: 0 0 10px rgba(255, 63, 108, 0.3);
}

.btn.btn-glow.btn-lg {
    width: 100%;
    padding: 14px 0;
    font-size: 1.25rem;
    border-radius: 12px;
    background-color: #ff3f6c;
    color: #ffffff;
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    box-shadow: 0 6px 20px rgba(255, 63, 108, 0.4);
    margin-top: 12px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

.btn.btn-glow.btn-lg:hover {
    background-color: #e0345a;
    box-shadow: 0 8px 26px rgba(224, 52, 90, 0.6);
    color: #ffffff;
}

.auth-links {
    margin-top: 24px;
    text-align: center;
    color: #535766;
    font-size: 1rem;
}

.auth-links a {
    color: #ff3f6c;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.25s ease;
}

.auth-links a:hover {
    color: #e0345a;
    text-decoration: underline;
}

.neon-alert, .neon-success {
    padding: 12px 16px;
    margin-bottom: 20px;
    border-radius: 12px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.neon-alert {
    background: #ffe3f1;
    color: #e0345a;
    border: 1px solid #ff3f6c;
}

.neon-success {
    background: #e3fff8;
    color: #009879;
    border: 1px solid #00b388;
}

.neon-error {
    color: #e0345a;
    font-size: 0.99rem;
    margin: 8px 0 4px;
}

@media (max-width: 600px) {
    .auth-container {
        margin: 40px 12px;
        padding: 24px 20px;
        max-width: 95vw;
    }
    .auth-header h1 {
        font-size: 1.8rem;
    }
}

</style>
<script src="/assets/js/auth-validation.js"></script>