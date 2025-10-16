<div class="container neon-glass">
    <h1 class="neon-text auth-header">Create an Account</h1>
    
   <?php if (isset($_SESSION['error'])) : ?>
    <div class="alert alert-danger neon-alert">
        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif;   ?>


    <?php if (isset($_SESSION['file_debug'])) : ?>
        <div class="debug-info neon-debug">
            <h3>File Upload Debug Information</h3>
            <pre><?php print_r($_SESSION['file_debug']); unset($_SESSION['file_debug']); ?></pre>
        </div>
    <?php endif; ?>
    
    <form action="/register" method="post" enctype="multipart/form-data" id="registration-form" class="neon-form">
        <div class="form-group neon-form-group">
            <label for="firstname" class="neon-label">First Name</label>
            <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($_SESSION['old']['firstname'] ?? ''); ?>" class="neon-input" required>
            <?php if (isset($_SESSION['errors']['firstname'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['firstname'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="lastname" class="neon-label">Last Name</label>
            <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($_SESSION['old']['lastname'] ?? ''); ?>" class="neon-input" required>
            <?php if (isset($_SESSION['errors']['lastname'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['lastname'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="email" class="neon-label">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['old']['email'] ?? ''); ?>" class="neon-input" required>
            <?php if (isset($_SESSION['errors']['email'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['email'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="phone" class="neon-label">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_SESSION['old']['phone'] ?? ''); ?>" class="neon-input" required>
            <?php if (isset($_SESSION['errors']['phone'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['phone'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="password" class="neon-label">Password</label>
            <input type="password" id="password" name="password" class="neon-input" required minlength="8">
            <div class="password-strength-meter neon-meter">
                <div class="meter-bar"></div>
            </div>
            <div class="password-requirements neon-text">
                Password must be at least 8 characters and include uppercase, lowercase, number, and special character.
            </div>
            <?php if (isset($_SESSION['errors']['password'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['password'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="password_confirmation" class="neon-label">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="neon-input" required>
            <?php if (isset($_SESSION['errors']['password_confirmation'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['password_confirmation'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group neon-form-group">
            <label for="identity_document" class="neon-label">Identity Document (JPG, PNG, or PDF)</label>
            <input type="file" id="identity_document" name="identity_document" accept=".jpg,.jpeg,.png,.pdf" class="neon-input">
            <div class="file-requirements neon-text">
                Upload a valid ID document (passport, driver's license, etc.). Max size: 5MB.
            </div>
            <?php if (isset($_SESSION['errors']['identity_document'])) : ?>
                <div class="error neon-error"><?php echo htmlspecialchars($_SESSION['errors']['identity_document'][0]); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <button type="submit" id="submit-btn" class="btn btn-glow btn-lg">Register</button>
        </div>
        
        <p class="auth-links neon-text">Already have an account? <a href="/login" class="neon-link">Login</a></p>
    </form>

    <?php 
    // Clear session errors and old input after display to prevent duplication on reload
    unset($_SESSION['errors']);
    unset($_SESSION['old']);
    ?>
</div>

<style>
/* Dark neon styles for register page */
body {
    background: #ffffff; /* Clean white background */
    font-family: 'Montserrat', 'Segoe UI', sans-serif;
    color: #282c3f; /* Dark text color for readability */
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

.container {
    max-width: 420px;
    background: #f9f9f9; /* Light grey container background */
    margin: 42px auto 40px;
    border-radius: 16px;
    padding: 40px 30px;
    box-shadow: 0 4px 20px rgba(255, 63, 108, 0.15); /* Soft pink shadow */
}

.auth-header, h1 {
    font-family: 'Montserrat', sans-serif;
    font-size: 2.4rem;
    color: #ff3f6c; /* Myntra pink */
    text-align: center;
    margin-bottom: 30px;
    letter-spacing: 2px;
    font-weight: 700;
    text-shadow: none;
}

label {
    display: block;
    color: #535766; /* Soft grey text */
    font-family: 'Montserrat', sans-serif;
    font-size: 1rem;
    margin-bottom: 8px;
    font-weight: 600;
    text-shadow: none;
}

.neon-input,
input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"] {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1.5px solid #eaeaec; /* Light border */
    background: #ffffff;
    color: #282c3f;
    font-size: 1rem;
    outline: none;
    box-shadow: none;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.neon-input:focus,
input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus,
input[type="tel"]:focus {
    border-color: #ff3f6c; /* Pink on focus */
    box-shadow: 0 0 10px rgba(255, 63, 108, 0.3);
}

button.btn,
.btn {
    width: 100%;
    border-radius: 12px;
    background-color: #ff3f6c;
    color: #ffffff;
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 1.25rem;
    padding: 14px 0;
    margin-top: 20px;
    box-shadow: 0 6px 20px rgba(255, 63, 108, 0.4);
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

button.btn:hover,
.btn:hover {
    background-color: #e0345a;
    box-shadow: 0 8px 26px rgba(224, 52, 90, 0.6);
    color: #ffffff;
}

.password-requirements,
.file-requirements {
    color: #535766;
    font-size: 0.95em;
    margin-top: -7px;
    margin-bottom: 10px;
    font-style: italic;
    text-shadow: none;
}

input[type="file"] {
    background: transparent;
    color: #999999;
    border: none;
    margin-top: 9px;
}

.error {
    color: #e0345a;
    font-size: 1rem;
    margin-top: 5px;
    margin-bottom: 10px; /* Increased to prevent overlap */
    display: block; /* Ensure single block display */
}

.password-strength-meter {
    height: 6px;
    background: #f0f0f0;
    margin-bottom: 15px;
    border-radius: 3px;
    overflow: hidden;
}

.meter-bar {
    height: 100%;
    width: 0;
    background: linear-gradient(90deg, #ff477d, #ffce2b, #3cbc65);
    transition: width 0.3s, background-color 0.3s;
    border-radius: 3px;
}

.auth-links {
    text-align: center;
    font-size: 1rem;
    margin-top: 22px;
    color: #535766;
}

.auth-links a {
    color: #ff3f6c;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.25s;
}

.auth-links a:hover {
    color: #e0345a;
    text-decoration: underline;
}

@media (max-width: 600px) {
    .container {
        margin: 40px 12px;
        padding: 24px 20px;
        max-width: 95vw;
    }
    .auth-header, h1 {
        font-size: 1.8rem;
    }
}
</style>

<?php include APP_PATH . '/src/Views/partials/footer.php'; ?>

<script src="/assets/js/validation.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password strength meter
    const passwordInput = document.getElementById('password');
    const meterBar = document.querySelector('.meter-bar');
    
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        
        // Length check
        if (password.length >= 8) strength += 25;
        
        // Uppercase check
        if (/[A-Z]/.test(password)) strength += 25;
        
        // Lowercase check
        if (/[a-z]/.test(password)) strength += 25;
        
        // Number or special char check
        if (/[0-9!@#$%^&*]/.test(password)) strength += 25;
        
        // Update meter
        meterBar.style.width = strength + '%';
        
        // Update color based on strength
        if (strength < 50) {
            meterBar.style.backgroundColor = '#ff0000'; // Red
        } else if (strength < 75) {
            meterBar.style.backgroundColor = '#ffaa00'; // Orange
        } else {
            meterBar.style.backgroundColor = '#00cc00'; // Green
        }
    });

    // Prevent multiple submissions
    const form = document.getElementById('registration-form');
    const submitBtn = document.getElementById('submit-btn');
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Registering...';
    });
});
</script>

<!-- Remove this CSS link if it's causing style conflicts with errors -->
<!-- <link rel="stylesheet" href="/assets/css/form-validation.css"> -->
