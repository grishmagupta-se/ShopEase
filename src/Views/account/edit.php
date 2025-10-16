<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Edit Account - ShopEase' ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>

<div class="container">
    <h1>Edit Account</h1>
    
    <form action="/account/update" method="post">
        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($user['firstname'] ?? '') ?>" required>
            <?php if (isset($errors['firstname'])): ?>
                <div class="error"><?= htmlspecialchars($errors['firstname']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['lastname'] ?? '') ?>" required>
            <?php if (isset($errors['lastname'])): ?>
                <div class="error"><?= htmlspecialchars($errors['lastname']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
            <?php if (isset($errors['email'])): ?>
                <div class="error"><?= htmlspecialchars($errors['email']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone Number (optional)</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            <?php if (isset($errors['phone'])): ?>
                <div class="error"><?= htmlspecialchars($errors['phone']) ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn">Update Account</button>
            <a href="/account" class="btn" style="background-color: #6c757d;">Cancel</a>
        </div>
    </form>
    
    <div style="margin-top: 30px;">
        <h2>Change Password</h2>
        <p>To change your password, <a href="/account/change-password">click here</a>.</p>
    </div>
</div>


</body>
</html>