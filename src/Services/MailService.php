<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    protected $mailer;
    private $lastError = null;
    
    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        
        // Configure SMTP settings
        $this->mailer->isSMTP();
        $this->mailer->Host = $_ENV['MAIL_HOST'] ?? 'smtp.mailtrap.io';
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $_ENV['MAIL_USERNAME'] ?? '';
        $this->mailer->Password = $_ENV['MAIL_PASSWORD'] ?? '';
        $this->mailer->SMTPSecure = $_ENV['MAIL_ENCRYPTION'] ?? 'tls';
        $this->mailer->Port = $_ENV['MAIL_PORT'] ?? 2525;
        
        // Set default sender
        $this->mailer->setFrom($_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@shoppingapp.com', $_ENV['MAIL_FROM_NAME'] ?? 'ShoppingApp');
    }
    
    /**
     * Send verification email to a new user
     */
    public function sendVerificationEmail($to, $name, $token)
    {
        try {
            // Clear all recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            
            // Recipients
            $this->mailer->addAddress($to, $name);
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Verify Your Email Address';
            
            // Use HTTP_HOST from $_SERVER if available, otherwise use a default
            $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
            
            // Check if we're using HTTPS
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
            
            // Important: Do NOT URL encode the token here - pass it as is
            // The URL encoding will happen automatically when the link is created
            $verificationUrl = $protocol . '://' . $host . '/verify-email/' . $token;
            
            $this->mailer->Body = "
                <h1>Email Verification</h1>
                <p>Hello {$name},</p>
                <p>Thank you for registering. Please click the link below to verify your email address:</p>
                <p><a href=\"{$verificationUrl}\">{$verificationUrl}</a></p>
                <p>If you did not register for this account, please ignore this email.</p>
            ";
            
            $this->mailer->AltBody = "
                Hello {$name},
                
                Thank you for registering. Please visit the following link to verify your email address:
                
                {$verificationUrl}
                
                If you did not register for this account, please ignore this email.
            ";
            
            $result = $this->mailer->send();
            return $result;
        } catch (Exception $e) {
            $this->lastError = $this->mailer->ErrorInfo;
            error_log("Send verification email failed: " . $this->lastError);
            return false;
        }
    }
    
    public function sendContactEmail($from, $name, $subject, $message)
    {
        try {
            // Reset recipients
            $this->mailer->clearAddresses();
            
            // Set recipient to admin email
            $this->mailer->addAddress($_ENV['ADMIN_EMAIL'] ?? 'admin@shopease.com', 'shopease Admin');
            
            // Set reply-to as the sender's email
            $this->mailer->addReplyTo($from, $name);
            
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Contact Form: ' . $subject;
            
            $this->mailer->Body = "
                <h2>New Contact Form Submission</h2>
                <p><strong>Name:</strong> {$name}</p>
                <p><strong>Email:</strong> {$from}</p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Message:</strong></p>
                <div style='background-color: #f5f5f5; padding: 15px; border-radius: 5px;'>
                    " . nl2br(htmlspecialchars($message)) . "
                </div>
            ";
            
            $this->mailer->AltBody = "
                New Contact Form Submission
                
                Name: {$name}
                Email: {$from}
                Subject: {$subject}
                
                Message:
                {$message}
            ";
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log('Error sending contact email: ' . $e->getMessage());
            return false;
        }
    }
    
    public function sendTestEmail($to, $name)
    {
        try {
            // Clear all recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            
            // Recipients
            $this->mailer->addAddress($to, $name);
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Test Email from ShoppingApp';
            
            $this->mailer->Body = "
                <h1>Test Email</h1>
                <p>Hello {$name},</p>
                <p>This is a test email from ShoppingApp.</p>
                <p>If you received this email, your email configuration is working correctly.</p>
            ";
            
            $this->mailer->AltBody = "
                Hello {$name},
                
                This is a test email from ShoppingApp.
                
                If you received this email, your email configuration is working correctly.
            ";
            
            $result = $this->mailer->send();
            return $result;
        } catch (Exception $e) {
            $this->lastError = $this->mailer->ErrorInfo;
            error_log("Test email sending failed: " . $this->lastError);
            return false;
        }
    }
    
    public function getLastError()
    {
        return $this->lastError;
    }

    /**
     * Resend verification email
     */
    public function resendVerificationEmail($to, $name, $token)
    {
        try {
            // Clear all recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            
            // Recipients
            $this->mailer->addAddress($to, $name);
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Verify Your Email Address - Resent';
            
            // Use HTTP_HOST from $_SERVER if available, otherwise use a default
            $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
            
            // Check if we're using HTTPS
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
            
            // Important: Do NOT URL encode the token here - pass it as is
            // The URL encoding will happen automatically when the link is created
            $verificationUrl = $protocol . '://' . $host . '/verify-email/' . $token;
            
            $this->mailer->Body = "
                <h1>Email Verification</h1>
                <p>Hello {$name},</p>
                <p>You requested a new verification link. Please click the link below to verify your email address:</p>
                <p><a href=\"{$verificationUrl}\">{$verificationUrl}</a></p>
                <p>If you did not request this email, please ignore it or contact support.</p>
            ";
            
            $this->mailer->AltBody = "
                Hello {$name},
                
                You requested a new verification link. Please visit the following link to verify your email address:
                
                {$verificationUrl}
                
                If you did not request this email, please ignore it or contact support.
            ";
            
            $result = $this->mailer->send();
            return $result;
        } catch (Exception $e) {
            $this->lastError = $this->mailer->ErrorInfo;
            error_log("Resend verification email failed: " . $this->lastError);
            return false;
        }
    }
    
    public function sendNewsletterConfirmation($to)
    {
        try {
            // Reset recipients
            $this->mailer->clearAddresses();
            
            $this->mailer->addAddress($to);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Newsletter Subscription Confirmation';
            
            $this->mailer->Body = "
                <h1>Thank You for Subscribing!</h1>
                <p>You have successfully subscribed to the ShoppingApp newsletter.</p>
                <p>You'll now receive updates on our latest products, promotions, and news.</p>
                <p>If you did not subscribe to our newsletter, please contact us.</p>
            ";
            
            $this->mailer->AltBody = "
                Thank You for Subscribing!
                
                You have successfully subscribed to the ShoppingApp newsletter.
                You'll now receive updates on our latest products, promotions, and news.
                
                If you did not subscribe to our newsletter, please contact us.
            ";
            
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log('Error sending newsletter confirmation: ' . $e->getMessage());
            return false;
        }
    }






        /**
     * Send a general email
     * 
     * @param string $to Recipient email address
     * @param string $subject Email subject
     * @param string $body HTML email body
     * @param string $altBody Plain text alternative body (optional)
     * @return bool True on success, false on failure
     */
    public function send($to, $subject, $body, $altBody = '')
    {
        try {
            // Clear all recipients and attachments
            $this->mailer->clearAllRecipients();
            $this->mailer->clearAttachments();
            
            // Add recipient
            $this->mailer->addAddress($to);
            
            // Set content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            
            // Set alternative body if provided, otherwise generate from HTML
            if (!empty($altBody)) {
                $this->mailer->AltBody = $altBody;
            } else {
                // Simple HTML to text conversion
                $this->mailer->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $body));
            }
            
            $result = $this->mailer->send();
            return $result;
        } catch (Exception $e) {
            $this->lastError = $this->mailer->ErrorInfo;
            error_log("Email sending failed: " . $this->lastError);
            return false;
        }
    }
}
