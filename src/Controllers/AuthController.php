<?php
namespace App\Controllers;

use App\Models\User;
use App\Services\ValidationService;
use App\Services\MailService;

class AuthController
{
    private $db;
    private $user;
    private $validator;
    private $mailer;
    
    public function __construct()
    {
        global $db;
        $this->db = $db;
        $this->user = new User($db);
        $this->validator = new ValidationService();
        $this->mailer = new MailService();
    }
    
    public function showRegisterForm()
    {
        include APP_PATH . '/src/Views/auth/register.php';
    }
    
    public function register()
    {
        // Check if it's an AJAX request
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        // Debug file uploads
        $fileDebug = [];
        $fileDebug['FILES'] = $_FILES;
        $fileDebug['POST'] = $_POST;
        
        $rules = [
            'firstname' => ['required', ['min', 2]],
            'lastname' => ['required', ['min', 2]],
            'email' => ['required', 'email'],
            'phone' => ['required', ['regex', '/^[0-9]{10,15}$/']],
            'password' => ['required', ['min', 8], ['regex', '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/']],
            'password_confirmation' => ['required', ['matches', 'password']],
            'identity_document' => ['required', ['file', ['image/jpeg', 'image/png', 'application/pdf']], ['max_size', 5 * 1024 * 1024]] // 5MB max
        ];
        
        if (!$this->validator->validate($_POST, $rules)) {
            $_SESSION['errors'] = $this->validator->getErrors();
            $_SESSION['old'] = $_POST;
            $_SESSION['file_debug'] = $fileDebug;
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $this->validator->getErrors()
                ]);
                exit;
            } else {
                header('Location: /register');
                return;
            }
        }
        
        // Check if email already exists
        if ($this->user->findByEmail($_POST['email'])) {
            $_SESSION['error'] = 'Email address is already registered.';
            $_SESSION['old'] = $_POST;
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Email already registered'
                ]);
                exit;
            } else {
                header('Location: /register');
                return;
            }
        }
        
        // Check if phone already exists
        if ($this->user->findByPhone($_POST['phone'])) {
            $_SESSION['error'] = 'Phone number is already registered.';
            $_SESSION['old'] = $_POST;
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Phone already registered'
                ]);
                exit;
            } else {
                header('Location: /register');
                return;
            }
        }
        
        // Handle file upload
        $uploadDir = APP_PATH . '/public/uploads/identity-documents/';
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['identity_document']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        $fileDebug['upload_dir'] = $uploadDir;
        $fileDebug['upload_path'] = $uploadPath;
        $fileDebug['is_dir'] = is_dir($uploadDir);
        $fileDebug['is_writable'] = is_writable($uploadDir);
        
        if (!move_uploaded_file($_FILES['identity_document']['tmp_name'], $uploadPath)) {
            $fileDebug['move_error'] = error_get_last();
            $_SESSION['error'] = 'Failed to upload identity document. Please try again.';
            $_SESSION['old'] = $_POST;
            $_SESSION['file_debug'] = $fileDebug;
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'File upload failed'
                ]);
                exit;
            } else {
                header('Location: /register');
                return;
            }
        }
        
        // Generate verification token - use URL-safe base64 encoding
        $randomBytes = random_bytes(32);
        $verificationToken = rtrim(strtr(base64_encode($randomBytes), '+/', '-_'), '=');
        
        // Create user
        $userData = [
            'firstname' => $_POST['firstname'],
            'lastname' => $_POST['lastname'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'password' => $_POST['password'],
            'identity_document_path' => 'uploads/identity-documents/' . $fileName,
            'verification_token' => $verificationToken
        ];
        
        if ($this->user->create($userData)) {
            // Send verification email
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            $verificationUrl = $protocol . '://' . $host . '/verify-email/' . $verificationToken;
            $this->mailer->sendVerificationEmail(
                $_POST['email'],
                $_POST['firstname'] . ' ' . $_POST['lastname'],
                $verificationToken
            );
            
            $_SESSION['success'] = 'Registration successful! Please check your email to verify your account.';
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'redirect' => '/login',
                    'message' => 'Registration successful'
                ]);
                exit;
            } else {
                header('Location: /login');
                return;
            }
        }
        
        $_SESSION['error'] = 'Failed to create account. Please try again.';
        $_SESSION['old'] = $_POST;
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Registration failed'
            ]);
            exit;
        } else {
            header('Location: /register');
        }
    }
    
    public function showLoginForm()
    {
        include APP_PATH . '/src/Views/auth/login.php';
    }
    
    public function login()
    {
        // Check if it's an AJAX request
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        $identifier = $_POST['identifier'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($identifier) || empty($password)) {
            $_SESSION['error'] = 'Please provide both email/phone and password.';
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Credentials missing'
                ]);
                exit;
            } else {
                header('Location: /login');
                return;
            }
        }
        
        // Check if identifier is email or phone
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL);
        
        // Find user by email or phone
        $user = $isEmail ? $this->user->findByEmail($identifier) : $this->user->findByPhone($identifier);
        
        if (!$user) {
            $_SESSION['error'] = 'Invalid credentials.';
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ]);
                exit;
            } else {
                header('Location: /login');
                return;
            }
        }
        
        // Check if email is verified
        if (!$user['email_verified']) {
            $_SESSION['error'] = 'Please verify your email before logging in.';
            $_SESSION['old']['email'] = $identifier;
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Email not verified'
                ]);
                exit;
            } else {
                header('Location: /login');
                return;
            }
        }
        
        // Verify password
        if (!password_verify($password, $user['password'])) {
            $_SESSION['error'] = 'Invalid credentials.';
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ]);
                exit;
            } else {
                header('Location: /login');
                return;
            }
        }
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];
        $_SESSION['user_email'] = $user['email'];
        
        // Redirect to account page
        $_SESSION['success'] = 'You have been successfully logged in.';
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'redirect' => '/',
                'message' => 'Login successful'
            ]);
            exit;
        } else {
            header('Location: /account');
        }
    }
    
    public function logout()
    {
        // Clear user session
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_email']);
        
        $_SESSION['success'] = 'You have been logged out.';
        header('Location: /login');
    }
    
    /**
     * Verify user's email with the provided token
     */
    public function verifyEmail($token)
    {
        // Validate token
        if (empty($token)) {
            $_SESSION['error'] = 'Invalid verification token.';
            error_log('Email verification failed: Empty token');
            header('Location: /login');
            exit;
        }
        
        try {
            // Log the received token for debugging
            error_log('Received verification token: ' . $token);
            
            // Find user with this token
            $stmt = $this->db->prepare('SELECT * FROM users WHERE verification_token = :token');
            $stmt->execute(['token' => $token]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$user) {
                // Log the failure
                error_log('No user found with token: ' . $token);
                
                // Try with URL decoded token as fallback
                $decodedToken = urldecode($token);
                error_log('Trying with decoded token: ' . $decodedToken);
                
                $stmt = $this->db->prepare('SELECT * FROM users WHERE verification_token = :token');
                $stmt->execute(['token' => $decodedToken]);
                $user = $stmt->fetch(\PDO::FETCH_ASSOC);
                
                if (!$user) {
                    error_log('No user found with decoded token either');
                    $_SESSION['error'] = 'Invalid or expired verification token.';
                    header('Location: /login');
                    exit;
                }
            }
            
            // Check if already verified
            if ($user['email_verified']) {
                $_SESSION['success'] = 'Your email is already verified. You can log in now.';
                header('Location: /login');
                exit;
            }
            
            // Update user to verified
            $updateStmt = $this->db->prepare('UPDATE users SET email_verified = 1, verification_token = NULL WHERE id = :id');
            $result = $updateStmt->execute(['id' => $user['id']]);
            
            if ($result) {
                $_SESSION['success'] = 'Email verified successfully! You can now log in.';
                
                // Set the is_verified session variable if the user is logged in
                if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']) {
                    $_SESSION['is_verified'] = 1;
                }
            } else {
                $_SESSION['error'] = 'Failed to verify email. Please try again later.';
            }
            
            header('Location: /login');
            exit;
        } catch (\PDOException $e) {
            error_log('PDO Exception during verification: ' . $e->getMessage());
            $_SESSION['error'] = 'An error occurred during verification. Please try again later.';
            header('Location: /login');
            exit;
        } catch (\Exception $e) {
            error_log('Exception during verification: ' . $e->getMessage());
            $_SESSION['error'] = 'An error occurred during verification. Please try again later.';
            header('Location: /login');
            exit;
        }
    }

    /**
     * Show the resend verification email form
     */
    public function showResendVerificationForm()
    {
        // If user is already logged in and verified, redirect to home
        if (isset($_SESSION['user_id']) && isset($_SESSION['is_verified']) && $_SESSION['is_verified']) {
            header('Location: /');
            exit;
        }
        
        include APP_PATH . '/src/Views/auth/resend-verification.php';
    }

    /**
     * Process the resend verification email request
     */
    public function resendVerification()
    {
        // Validate email
        if (empty($_POST['email'])) {
            $_SESSION['error'] = 'Email is required.';
            header('Location: /resend-verification');
            exit;
        }
        
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Please enter a valid email address.';
            header('Location: /resend-verification');
            exit;
        }
        
        error_log('Attempting to resend verification email to: ' . $email);
        
        try {
            // Find user with this email
            $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$user) {
                error_log('Resend verification failed: No user found with email: ' . $email);
                // Don't reveal that the email doesn't exist for security reasons
                $_SESSION['success'] = 'If your email exists in our system, a verification link has been sent.';
                header('Location: /login');
                exit;
            }
            
            error_log('User found for resend verification: ID=' . $user['id'] . ', Email=' . $user['email']);
            
            // Check if already verified
            if ($user['email_verified']) {
                error_log('User already verified: ID=' . $user['id'] . ', Email=' . $user['email']);
                $_SESSION['success'] = 'Your email is already verified. You can log in now.';
                header('Location: /login');
                exit;
            }
            
            // Generate new token if needed
            $token = $user['verification_token'];
            if (empty($token)) {
                $randomBytes = random_bytes(32);
                $token = rtrim(strtr(base64_encode($randomBytes), '+/', '-_'), '=');
                $updateStmt = $this->db->prepare('UPDATE users SET verification_token = :token WHERE id = :id');
                $updateStmt->execute([
                    'token' => $token,
                    'id' => $user['id']
                ]);
                error_log('Generated new verification token for user: ID=' . $user['id'] . ', Email=' . $user['email']);
            } else {
                error_log('Using existing verification token for user: ID=' . $user['id'] . ', Email=' . $user['email']);
            }
            
            // Use the user's full name from firstname and lastname fields
            $userName = $user['firstname'] . ' ' . $user['lastname'];
            
            // Use the existing mailer instance
            // Change this line to use the correct method
            $result = $this->mailer->resendVerificationEmail($email, $userName, $token);
            
            if ($result) {
                error_log('Successfully sent verification email to: ' . $email);
                $_SESSION['success'] = 'A new verification link has been sent to your email address.';
            } else {
                error_log('Failed to send verification email to: ' . $email . ' - Error: ' . $this->mailer->getLastError());
                $_SESSION['error'] = 'Failed to send verification email. Please try again later.';
            }
            
            header('Location: /login');
            exit;
        } catch (\PDOException $e) {
            // Log the error with more details
            error_log('Database error during resend verification: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            $_SESSION['error'] = 'An error occurred. Please try again later.';
            header('Location: /resend-verification');
            exit;
        } catch (\Exception $e) {
            // Log the error with more details
            error_log('Error during resend verification: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            $_SESSION['error'] = 'An error occurred. Please try again later.';
            header('Location: /resend-verification');
            exit;
        }
    }

    /**
     * Show the edit account form
     */
    public function showEditAccountForm()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'You must be logged in to edit your account.';
            header('Location: /login');
            exit;
        }
        
        // Get user data from database
        $userId = $_SESSION['user_id'];
        $user = $this->db->query("SELECT * FROM users WHERE id = ?", [$userId])->fetch();
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /account');
            exit;
        }
        
        $data = [
            'title' => 'Edit Account - ShoppingApp',
            'user' => $user,
            'isLoggedIn' => true,
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('auth/edit-account', $data);
    }

    /**
     * Update account information
     */
    public function updateAccount()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'You must be logged in to update your account.';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        // Validate input
        $errors = [];
        
        if (empty($name)) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            // Check if email is already in use by another user
            $existingUser = $this->db->query(
                "SELECT id FROM users WHERE email = ? AND id != ?", 
                [$email, $userId]
            )->fetch();
            
            if ($existingUser) {
                $errors['email'] = 'Email is already in use by another account';
            }
        }
        
        if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10 digits';
        }
        
        // If there are validation errors, show the form again
        if (!empty($errors)) {
            $user = $this->db->query("SELECT * FROM users WHERE id = ?", [$userId])->fetch();
            
            $data = [
                'title' => 'Edit Account - ShoppingApp',
                'user' => $user,
                'errors' => $errors,
                'isLoggedIn' => true,
                'userName' => $_SESSION['user_name'] ?? null
            ];
            
            $this->viewService->render('auth/edit-account', $data);
            return;
        }
        
        // Update user in database
        $this->db->query(
            "UPDATE users SET name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?",
            [$name, $email, $phone, $userId]
        );
        
        // Update session data
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        
        $_SESSION['success'] = 'Your account has been updated successfully.';
        header('Location: /account');
        exit;
    }
}
