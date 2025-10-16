<?php
namespace App\Controllers;

use App\Services\ViewService;
use App\Models\User;
use App\Models\Address;
use App\Services\ValidationService;

class AccountController
{
    protected $viewService;
    protected $user;
    protected $address;
    protected $validator;
    
    public function __construct()
    {
        global $db;
        $this->viewService = new ViewService();
        $this->user = new User($db);
        $this->address = new Address($db);
        $this->validator = new ValidationService();
        
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Please login to access your account.';
            header('Location: /login');
            exit;
        }
    }
    
    public function index()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->user->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /logout');
            exit;
        }
        
        $data = [
            'title' => 'My Account - ShoppingApp',
            'user' => $user
        ];
        
        $this->viewService->render('account/index', $data);
    }
    
    public function addresses()
    {
        $userId = $_SESSION['user_id'];
        $addresses = $this->address->getAddressesByUserId($userId);
        
        $data = [
            'title' => 'My Addresses - ShoppingApp',
            'addresses' => $addresses
        ];
        
        $this->viewService->render('account/addresses', $data);
    }
    
    public function addAddress()
    {
        $userId = $_SESSION['user_id'];
        
        $rules = [
            'address_line1' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'country' => ['required'],
            'postcode' => ['required'],
            'phone' => ['required', ['regex', '/^[0-9]{10,15}$/']]
        ];
        
        if (!$this->validator->validate($_POST, $rules)) {
            $_SESSION['errors'] = $this->validator->getErrors();
            $_SESSION['old'] = $_POST;
            header('Location: /account/addresses');
            return;
        }
        
        $addressData = [
            'user_id' => $userId,
            'address_line1' => $_POST['address_line1'],
            'address_line2' => $_POST['address_line2'] ?? '',
            'city' => $_POST['city'],
            'state' => $_POST['state'],
            'country' => $_POST['country'],
            'postcode' => $_POST['postcode'],
            'phone' => $_POST['phone'],
            'is_default' => isset($_POST['is_default']) ? 1 : 0
        ];
        
        // If this is set as default, unset any existing default
        if ($addressData['is_default']) {
            $this->address->unsetDefaultForUser($userId);
        }
        
        if ($this->address->create($addressData)) {
            $_SESSION['success'] = 'Address added successfully.';
        } else {
            $_SESSION['error'] = 'Failed to add address. Please try again.';
        }
        
        header('Location: /account/addresses');
    }
    
    public function updateAddress($id)
    {
        $userId = $_SESSION['user_id'];
        
        // Check if address belongs to user
        $address = $this->address->getAddressById($id);
        if (!$address || $address['user_id'] != $userId) {
            $_SESSION['error'] = 'Address not found or you do not have permission to edit it.';
            header('Location: /account/addresses');
            return;
        }
        
        $rules = [
            'address_line1' => ['required'],
            'city' => ['required'],
            'state' => ['required'],
            'country' => ['required'],
            'postcode' => ['required'],
            'phone' => ['required', ['regex', '/^[0-9]{10,15}$/']]
        ];
        
        if (!$this->validator->validate($_POST, $rules)) {
            $_SESSION['errors'] = $this->validator->getErrors();
            $_SESSION['old'] = $_POST;
            header('Location: /account/addresses');
            return;
        }
        
        $addressData = [
            'id' => $id,
            'address_line1' => $_POST['address_line1'],
            'address_line2' => $_POST['address_line2'] ?? '',
            'city' => $_POST['city'],
            'state' => $_POST['state'],
            'country' => $_POST['country'],
            'postcode' => $_POST['postcode'],
            'phone' => $_POST['phone'],
            'is_default' => isset($_POST['is_default']) ? 1 : 0
        ];
        
        // If this is set as default, unset any existing default
        if ($addressData['is_default']) {
            $this->address->unsetDefaultForUser($userId);
        }
        
        if ($this->address->update($addressData)) {
            $_SESSION['success'] = 'Address updated successfully.';
        } else {
            $_SESSION['error'] = 'Failed to update address. Please try again.';
        }
        
        header('Location: /account/addresses');
    }
    
    public function deleteAddress($id)
    {
        $userId = $_SESSION['user_id'];
        
        // Check if address belongs to user
        $address = $this->address->getAddressById($id);
        if (!$address || $address['user_id'] != $userId) {
            $_SESSION['error'] = 'Address not found or you do not have permission to delete it.';
            header('Location: /account/addresses');
            return;
        }
        
        if ($this->address->delete($id)) {
            $_SESSION['success'] = 'Address deleted successfully.';
        } else {
            $_SESSION['error'] = 'Failed to delete address. Please try again.';
        }
        
        header('Location: /account/addresses');
    }

    /**
     * Show the edit account form
     */
    public function edit()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'You must be logged in to edit your account.';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $user = $this->user->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /logout');
            exit;
        }
        
        $data = [
            'title' => 'Edit Account - ShoppingApp',
            'user' => $user,
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('account/edit', $data);
    }

    /**
     * Update account information
     */
    public function update()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'You must be logged in to update your account.';
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $firstname = $_POST['firstname'] ?? '';
        $lastname = $_POST['lastname'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        // Validate input
        $errors = [];
        
        if (empty($firstname)) {
            $errors['firstname'] = 'First name is required';
        }
        
        if (empty($lastname)) {
            $errors['lastname'] = 'Last name is required';
        }
        
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            // Check if email is already in use by another user
            $existingUser = $this->user->findByEmail($email);
            
            if ($existingUser && $existingUser['id'] != $userId) {
                $errors['email'] = 'Email is already in use by another account';
            }
        }
        
        if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
            $errors['phone'] = 'Phone number must be 10 digits';
        }
        
        // If there are validation errors, show the form again
        if (!empty($errors)) {
            $user = $this->user->findById($userId);
            
            $data = [
                'title' => 'Edit Account - ShoppingApp',
                'user' => $user,
                'errors' => $errors,
                'isLoggedIn' => true,
                'userName' => $_SESSION['user_name'] ?? null
            ];
            
            $this->viewService->render('account/edit', $data);
            return;
        }
        
        // Update user in database
        $this->user->update($userId, [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'phone' => $phone
        ]);
        
        // Update session data
        $_SESSION['user_name'] = $firstname . ' ' . $lastname;
        $_SESSION['user_email'] = $email;
        
        $_SESSION['success'] = 'Your account has been updated successfully.';
        header('Location: /account');
        exit;
    }

    /**
     * Show the change password form
     */
    public function showChangePasswordForm()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->user->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /logout');
            exit;
        }
        
        $data = [
            'title' => 'Change Password - ShoppingApp',
            'user' => $user
        ];
        
        $this->viewService->render('account/change-password', $data);
    }

    /**
     * Process password change
     */
    public function changePassword()
    {
        $userId = $_SESSION['user_id'];
        $user = $this->user->findById($userId);
        
        if (!$user) {
            $_SESSION['error'] = 'User not found.';
            header('Location: /logout');
            exit;
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate input
        $errors = [];
        
        if (empty($currentPassword)) {
            $errors['current_password'] = 'Current password is required';
        } else {
            // Verify current password
            if (!password_verify($currentPassword, $user['password'])) {
                $errors['current_password'] = 'Current password is incorrect';
            }
        }
        
        if (empty($newPassword)) {
            $errors['new_password'] = 'New password is required';
        } elseif (strlen($newPassword) < 8) {
            $errors['new_password'] = 'New password must be at least 8 characters';
        } elseif (!preg_match('/[A-Z]/', $newPassword) || 
                  !preg_match('/[a-z]/', $newPassword) || 
                  !preg_match('/[0-9]/', $newPassword) || 
                  !preg_match('/[^A-Za-z0-9]/', $newPassword)) {
            $errors['new_password'] = 'New password must include uppercase, lowercase, number, and special character';
        }
        
        if (empty($confirmPassword)) {
            $errors['confirm_password'] = 'Please confirm your new password';
        } elseif ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        // If there are validation errors, show the form again
        if (!empty($errors)) {
            $data = [
                'title' => 'Change Password - ShoppingApp',
                'user' => $user,
                'errors' => $errors
            ];
            
            $this->viewService->render('account/change-password', $data);
            return;
        }
        
        // Update password
        $success = $this->user->updatePassword($userId, $newPassword);
        
        if ($success) {
            $_SESSION['success'] = 'Your password has been updated successfully.';
            header('Location: /account');
            exit;
        } else {
            $_SESSION['error'] = 'There was a problem updating your password. Please try again.';
            header('Location: /account/change-password');
            exit;
        }
    }

    public function orders()
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        // Get user orders
        $orderModel = new \App\Models\Order();
        $orders = $orderModel->getByUserId($userId);
        
        $data = [
            'title' => 'My Orders - ShoppingApp',
            'orders' => $orders
        ];
        
        $this->viewService->render('account/orders', $data);
    }
}