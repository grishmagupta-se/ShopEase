<div class="container">
    <div class="contact-page">
        <h1>Contact ShopEase</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="contact-container">
            <div class="contact-info">
                <div class="info-section">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h3>Our Location</h3>
                        <p>456 ShopEase Avenue</p>
                        <p>Suite 101</p>
                        <p>Bangalore, Karnataka 560001</p>
                        <p>India</p>
                    </div>
                </div>
                
                <div class="info-section">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="info-content">
                        <h3>Phone</h3>
                        <p>Customer Service: +91 80 1234 5678</p>
                        <p>Support: +91 80 8765 4321</p>
                        <p>Hours: Mon-Fri, 10am-7pm IST</p>
                    </div>
                </div>
                
                <div class="info-section">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p>General Inquiries: info@shopease.com</p>
                        <p>Customer Support: support@shopease.com</p>
                        <p>Business Opportunities: business@shopease.com</p>
                    </div>
                </div>
                
                <div class="info-section">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h3>Business Hours</h3>
                        <p>Monday - Friday: 10:00 AM - 7:00 PM</p>
                        <p>Saturday: 10:00 AM - 5:00 PM</p>
                        <p>Sunday: Closed</p>
                    </div>
                </div>
                
                <div class="social-links">
                    <h3>Connect With Us</h3>
                    <div class="social-icons">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-container">
                <h2>We'd Love to Hear From You!</h2>
                <p>Got questions, feedback, or need help? Fill out the form below, and our team will respond promptly.</p>
                
                <form action="/contact" method="post" class="contact-form" novalidate>
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" value="<?= $_SESSION['old']['name'] ?? '' ?>" pattern="[A-Za-z ]{3,50}" title="Name should be 3-50 characters long and contain only letters and spaces" required>
                        <?php if (isset($_SESSION['errors']['name'])): ?>
                            <div class="error"><?= $_SESSION['errors']['name'][0] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" name="email" value="<?= $_SESSION['old']['email'] ?? '' ?>" pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email address" required>
                        <?php if (isset($_SESSION['errors']['email'])): ?>
                            <div class="error"><?= $_SESSION['errors']['email'][0] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="<?= $_SESSION['old']['subject'] ?? '' ?>" pattern=".{5,100}" title="Subject should be between 5 and 100 characters" required>
                        <?php if (isset($_SESSION['errors']['subject'])): ?>
                            <div class="error"><?= $_SESSION['errors']['subject'][0] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" minlength="10" maxlength="500" title="Message should be between 10 and 500 characters" required><?= $_SESSION['old']['message'] ?? '' ?></textarea>
                        <?php if (isset($_SESSION['errors']['message'])): ?>
                            <div class="error"><?= $_SESSION['errors']['message'][0] ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="faq-section">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How can I track my order?</h3>
                        <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Track your ShopEase order by logging into your account and checking the "My Orders" section for real-time updates.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What is your return policy?</h3>
                        <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>ShopEase offers a 15-day return policy for most items. Ensure products are unused with original packaging. Restrictions apply to certain categories like innerwear.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How long does shipping take?</h3>
                        <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>Standard shipping within India takes 2-5 business days. Express options are available for faster delivery.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you ship internationally?</h3>
                        <span class="faq-toggle"><i class="fas fa-plus"></i></span>
                    </div>
                    <div class="faq-answer">
                        <p>ShopEase currently ships within India only. We're expanding soon – stay tuned!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Updated CSS for Myntra-like UI: Clean, modern, sans-serif fonts, neutral colors with accent, responsive layout */
    body {
        font-family: 'Assistant', sans-serif; /* Myntra uses similar clean fonts */
        color: #3e4152;
        background-color: #f5f5f6;
    }
    
    .contact-page {
        padding: 40px 0;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .contact-page h1 {
        text-align: left;
        margin-bottom: 30px;
        color: #282c3f;
        font-size: 28px;
        font-weight: 700;
    }
    
    .contact-container {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        margin-bottom: 40px;
    }
    
    .contact-info {
        flex: 1;
        min-width: 300px;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(40,44,63,.15);
    }
    
    .info-section {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eaeaec;
    }
    
    .info-section:last-child {
        border-bottom: none;
    }
    
    .info-icon {
        font-size: 1.2em;
        color: #ff3f6c; /* Myntra's accent color */
        margin-right: 15px;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .info-content h3 {
        margin-bottom: 8px;
        color: #282c3f;
        font-size: 16px;
        font-weight: 600;
    }
    
    .info-content p {
        margin: 4px 0;
        color: #535766;
        font-size: 14px;
    }
    
    .social-links {
        margin-top: 20px;
    }
    
    .social-links h3 {
        margin-bottom: 10px;
        color: #282c3f;
        font-size: 16px;
    }
    
    .social-icons {
        display: flex;
        gap: 12px;
    }
    
    .social-icons a {
        width: 32px;
        height: 32px;
        background-color: #eaeaec;
        color: #282c3f;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    
    .social-icons a:hover {
        background-color: #ff3f6c;
        color: #fff;
    }
    
    .contact-form-container {
        flex: 1;
        min-width: 300px;
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(40,44,63,.15);
    }
    
    .contact-form-container h2 {
        color: #282c3f;
        margin-bottom: 10px;
        font-size: 20px;
        font-weight: 600;
    }
    
    .contact-form-container p {
        margin-bottom: 20px;
        color: #535766;
        font-size: 14px;
    }
    
    .contact-form .form-group {
        margin-bottom: 20px;
    }
    
    .contact-form label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #282c3f;
        font-size: 14px;
    }
    
    .contact-form input,
    .contact-form textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #eaeaec;
        border-radius: 4px;
        font-size: 14px;
        background-color: #fff;
        color: #282c3f;
    }
    
    .contact-form textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .contact-form input:focus,
    .contact-form textarea:focus {
        border-color: #ff3f6c;
        outline: none;
    }
    
    .contact-form .error {
        color: #f16565;
        font-size: 12px;
        margin-top: 4px;
    }
    
    .btn-primary {
        background-color: #ff3f6c;
        color: #fff;
        padding: 12px 24px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background-color 0.3s;
        width: 100%;
    }
    
    .btn-primary:hover {
        background-color: #e7355f;
    }
    
    .faq-section {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(40,44,63,.15);
    }
    
    .faq-section h2 {
        color: #282c3f;
        margin-bottom: 20px;
        font-size: 20px;
        font-weight: 600;
    }
    
    .faq-container {
        max-width: 100%;
    }
    
    .faq-item {
        margin-bottom: 10px;
        border-bottom: 1px solid #eaeaec;
    }
    
    .faq-question {
        padding: 15px 0;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .faq-question h3 {
        margin: 0;
        font-size: 14px;
        color: #282c3f;
        font-weight: 600;
    }
    
    .faq-toggle {
        color: #ff3f6c;
        font-size: 12px;
    }
    
    .faq-answer {
        padding: 0 0 15px 0;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out, padding 0.3s ease-out;
    }
    
    .faq-answer p {
        color: #535766;
        font-size: 14px;
        margin: 0;
    }
    
    .faq-item.active .faq-answer {
        max-height: 200px;
        padding: 0 0 15px 0;
    }
    
    .faq-item.active .faq-toggle i {
        transform: rotate(45deg);
    }
    
    @media (max-width: 768px) {
        .contact-container {
            flex-direction: column;
        }
        
        .contact-page {
            padding: 20px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // FAQ toggle functionality
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', () => {
                // Toggle active class on clicked item
                item.classList.toggle('active');
                const icon = item.querySelector('.faq-toggle i');
                icon.className = item.classList.contains('active') ? 'fas fa-minus' : 'fas fa-plus';
            });
        });
        
        // Client-side form validation enhancement (optional, since HTML5 patterns are added)
        const form = document.querySelector('.contact-form');
        form.addEventListener('submit', function(e) {
            // You can add custom JS validation here if needed, but HTML5 handles basics
        });
    });
</script>
