    </div> <!-- End of container -->
    
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Subscribe to Our Newsletter</h3>
                    <p>Get the latest updates, offers and special announcements.</p>
                    <form action="/subscribe" method="post" class="newsletter-form">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your email address" required>
                            <button type="submit" class="btn">Subscribe</button>
                        </div>
                    </form>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="/about">About Us</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                        <li><a href="/terms">Terms & Conditions</a></li>
                        <li><a href="/privacy">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 164, Silver County Road, Banglore, Karnataka</p>                 
                    <p><i class="fas fa-phone"></i> +91 6562507401</p>
                    <p><i class="fas fa-envelope"></i> shopeaseinfo.com</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> ShopEase. All rights reserved.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer>
    
    <style>
    .site-footer {
        background-color: #f8f8f8; /* Light background instead of dark */
        color: #333; /* Dark text for better readability */
        padding: 40px 0 20px;
        margin-top: 40px;
    }
    
    .site-footer .container {
        box-shadow: none;
        background: transparent;
        padding: 0 15px;
    }
    
    .footer-content {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 30px;
    }
    
    .footer-section {
        flex: 1;
        min-width: 250px;
        margin-bottom: 20px;
        padding: 0 15px;
    }
    
    .footer-section h3 {
        color: #333; /* Dark headings */
        margin-bottom: 15px;
        font-size: 1.2em;
    }
    
    .newsletter-form .form-group {
        display: flex;
        flex-wrap: wrap;
    }
    
    .newsletter-form input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        min-width: 200px;
        margin-bottom: 10px;
        background-color: #fff;
    }
    
    .newsletter-form .btn {
        padding: 8px 12px; /* Adjust button padding to make it smaller */
        width: auto; /* Remove fixed width */
        border: none;
        border-radius: 4px;
        cursor: pointer;
        background-color: #ff3f6c;
        color: white;
    }
    
    @media (max-width: 768px) {
        .newsletter-form .btn {
            padding: 10px 15px; /* Adjust button padding for smaller screens */
        }
    }
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 10px;
    }
    
    .footer-links a {
        color: #666; /* Medium gray links */
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .footer-links a:hover {
        color: #ff3f6c; /* Hover with Myntra pink */
    }
    
    .footer-section p {
        color: #666; /* Medium gray text */
        margin-bottom: 10px;
    }
    
    .footer-section i {
        margin-right: 10px;
        color: #ff3f6c; /* Icon color matching Myntra accents */
    }
    
    .footer-bottom {
        border-top: 1px solid #ddd; /* Light border */
        padding-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .social-icons a {
        color: #333; /* Dark social icons */
        margin-left: 15px;
        font-size: 1.2em;
        transition: color 0.3s;
    }
    
    .social-icons a:hover {
        color: #ff3f6c; /* Hover with Myntra pink */
    }
    
    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
        }
        
        .footer-section {
            width: 100%;
            padding: 0;
        }
        
        .footer-bottom {
            flex-direction: column;
            text-align: center;
        }
        
        .social-icons {
            margin-top: 15px;
        }
        
        .social-icons a {
            margin: 0 8px;
        }
        
        .newsletter-form .form-group {
            flex-direction: column;
        }
        
        .newsletter-form input {
            width: 100%;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        
        .newsletter-form .btn {
            width: 100%;
            border-radius: 4px;
        }
    }
</style>

    
    <!-- Add your JavaScript files here -->
   <script src="/assets/js/validation.js"></script>
</body>
</html>