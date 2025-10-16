document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    if (form) {
        form.addEventListener('submit', function(event) {
            let hasErrors = false;
            
            // Clear previous errors
            document.querySelectorAll('.error').forEach(function(error) {
                error.remove();
            });
            
            // Validate first name
            const firstname = document.getElementById('firstname');
            if (firstname && !firstname.value.trim()) {
                showError(firstname, 'First name is required');
                hasErrors = true;
            }
            
            // Validate last name
            const lastname = document.getElementById('lastname');
            if (lastname && !lastname.value.trim()) {
                showError(lastname, 'Last name is required');
                hasErrors = true;
            }
            
            // Validate email
            const email = document.getElementById('email');
            if (email) {
                if (!email.value.trim()) {
                    showError(email, 'Email is required');
                    hasErrors = true;
                } else if (!isValidEmail(email.value)) {
                    showError(email, 'Please enter a valid email address');
                    hasErrors = true;
                }
            }
            
            // Validate phone
            const phone = document.getElementById('phone');
            if (phone) {
                if (!phone.value.trim()) {
                    showError(phone, 'Phone number is required');
                    hasErrors = true;
                } else if (!isValidPhone(phone.value)) {
                    showError(phone, 'Please enter a valid phone number');
                    hasErrors = true;
                }
            };
        
            // Phone number validation

                const phoneInput = document.getElementById('phone');
                const phoneError = document.querySelector('.phone-error');
            
                phoneInput.addEventListener('input', function() {
                    const phone = this.value;
            
                    if (!/^\d{10}$/.test(phone)) {
                        phoneError.textContent = 'Please enter a valid 10-digit phone number.';
                        phoneError.style.display = 'block';
                    } else {
                        phoneError.style.display = 'none';
                    }
                });
            
              
        
          // Validate password
            const password = document.getElementById('password');
            if (password) {
                if (!password.value) {
                    showError(password, 'Password is required');
                    hasErrors = true;
                } else if (password.value.length < 8) {
                    showError(password, 'Password must be at least 8 characters');
                    hasErrors = true;
                }
            }
            
            // Validate password confirmation
            const passwordConfirmation = document.getElementById('password_confirmation');
            if (passwordConfirmation && password) {
                if (!passwordConfirmation.value) {
                    showError(passwordConfirmation, 'Please confirm your password');
                    hasErrors = true;
                } else if (passwordConfirmation.value !== password.value) {
                    showError(passwordConfirmation, 'Passwords do not match');
                    hasErrors = true;
                }
            }
            
            // Validate identity document
            const identityDocument = document.getElementById('identity_document');
            if (identityDocument && identityDocument.files.length === 0) {
                showError(identityDocument, 'Please upload an identity document');
                hasErrors = true;
            }
            
            if (hasErrors) {
                event.preventDefault();
            }
        });
    }
    
    function showError(element, message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error';
        errorDiv.textContent = message;
        element.parentNode.appendChild(errorDiv);
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function isValidPhone(phone) {
        const re = /^[0-9]{10,15}$/;
        return re.test(phone);
    }
});
