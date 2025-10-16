<?php
namespace App\Controllers;

use App\Services\ValidationService;
use App\Models\Newsletter;
use App\Services\MailService;

class NewsletterController
{
    protected $validator;
    protected $newsletter;
    protected $mailer;
    public function __construct()
    {
        global $db;
        $this->validator = new ValidationService();
        $this->newsletter = new Newsletter($db);
        $this->mailer = new MailService();
    }
    public function subscribe()
    {
        $rules = [
            'email' => ['required', 'email']
        ];
        if (!$this->validator->validate($_POST, $rules)) {
            $_SESSION['newsletter_error'] = $this->validator->getFirstError();
            header('Location: ' . $_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }
        $email = $_POST['email'];
        // Check if already subscribed
        if ($this->newsletter->isSubscribed($email)) {
            $_SESSION['newsletter_success'] = 'You are already subscribed to our newsletter.';
            header('Location: ' . $_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }
        // Add to subscribers
            if ($this->newsletter->subscribe($email)) {
                // Send confirmation email
                $this->mailer->sendNewsletterConfirmation($email);
                // Set success message in session
                $_SESSION['newsletter_success'] = 'Thank you for subscribing to our newsletter!';
            } else {
                $_SESSION['newsletter_error'] = 'Failed to subscribe. Please try again.';
            }
            header('Location: ' . $_SERVER['HTTP_REFERER'] ?? '/');
        }
}
