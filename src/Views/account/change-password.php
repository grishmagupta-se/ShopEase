<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Change Password - ShopEase' ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>


<div class="container">
    <h1>Change Password</h1>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <form action="/account/change-password" method="post">
        <div class="form-group">
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" required>
            <?php if (isset($errors['current_password'])): ?>
                <div class="error"><?= htmlspecialchars($errors['current_password']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" required>
            <div class="password-requirements">
                Password must be at least 8 characters and include uppercase, lowercase, number, and special character.
            </div>
            <?php if (isset($errors['new_password'])): ?>
                <div class="error"><?= htmlspecialchars($errors['new_password']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <?php if (isset($errors['confirm_password'])): ?>
                <div class="error"><?= htmlspecialchars($errors['confirm_password']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn">Change Password</button>
            <a href="/account" class="btn" style="background-color: #6c757d;">Cancel</a>
        </div>
    </form>
</div>



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password strength validation
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const password = newPasswordInput.value;
        
        // Check password requirements
        if (password.length < 8) {
            isValid = false;
        }
        
        if (!/[A-Z]/.test(password) || 
            !/[a-z]/.test(password) || 
            !/[0-9]/.test(password) || 
            !/[^A-Za-z0-9]/.test(password)) {
            isValid = false;
        }
        
        // Check if passwords match
        if (password !== confirmPasswordInput.value) {
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Please make sure your password meets all requirements and both passwords match.');
        }
    });
});
</script>
</body>
</html>