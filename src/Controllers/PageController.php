<?php
namespace App\Controllers;

use App\Services\ViewService;
use App\Services\ValidationService;
use App\Services\MailService;

class PageController
{
    protected $viewService;
    protected $validator;
    protected $mailer;
    
    public function __construct()
    {
        $this->viewService = new ViewService();
        $this->validator = new ValidationService();
        $this->mailer = new MailService();
    }
    
    public function about()
    {
        $data = [
            'title' => 'About Us - ShoppingApp',
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('pages/about', $data);
    }
    
    public function showContactForm()
    {
        $data = [
            'title' => 'Contact Us - ShoppingApp',
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('pages/contact', $data);
    }
    
    public function submitContactForm()
    {
        $rules = [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'subject' => ['required'],
            'message' => ['required']
        ];
        
        if (!$this->validator->validate($_POST, $rules)) {
            $_SESSION['errors'] = $this->validator->getErrors();
            $_SESSION['old'] = $_POST;
            header('Location: /contact');
            return;
        }
        
        // Send email
        $success = $this->mailer->sendContactEmail(
            $_POST['email'],
            $_POST['name'],
            $_POST['subject'],
            $_POST['message']
        );
        
        if ($success) {
            $_SESSION['success'] = 'Thank you for your message. We will get back to you soon!';
        } else {
            $_SESSION['error'] = 'There was a problem sending your message. Please try again later.';
            $_SESSION['old'] = $_POST;
        }
        
        header('Location: /contact');
    }
    
    public function terms()
    {
        $data = [
            'title' => 'Terms & Conditions - ShoppingApp',
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('pages/terms', $data);
    }
    
    public function privacy()
    {
        $data = [
            'title' => 'Privacy Policy - ShoppingApp',
            'isLoggedIn' => isset($_SESSION['user_id']),
            'userName' => $_SESSION['user_name'] ?? null
        ];
        
        $this->viewService->render('pages/privacy', $data);
    }
}