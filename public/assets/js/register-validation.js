$(document).ready(function() {
    // Only run if we're on the registration page
    if ($("#registration-form").length === 0) {
        return;
    }

    // Function to display error messages
    function showError(element, message) {
        // Check if error element already exists
        let errorElement = element.next('.error-message');
        if (errorElement.length === 0) {
            // Create new error element if it doesn't exist
            errorElement = $('<div class="error-message"></div>');
            element.after(errorElement);
        }
        errorElement.text(message);
    }

    // Function to clear error messages
    function clearError(element) {
        const errorElement = element.next('.error-message');
        if (errorElement.length > 0) {
            errorElement.remove();
        }
    }

    // Real-time validation for first name
    $("#firstname").on('blur', function() {
        const firstname = $(this).val().trim();
        if (!firstname) {
            showError($(this), "First name is required");
        } else if (firstname.length < 2) {
            showError($(this), "First name must be at least 2 characters");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for last name
    $("#lastname").on('blur', function() {
        const lastname = $(this).val().trim();
        if (!lastname) {
            showError($(this), "Last name is required");
        } else if (lastname.length < 2) {
            showError($(this), "Last name must be at least 2 characters");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for email
    $("#email").on('blur', function() {
        const email = $(this).val().trim();
        if (!email) {
            showError($(this), "Email is required");
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showError($(this), "Please enter a valid email address");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for phone
    $("#phone").on('blur', function() {
        const phone = $(this).val().trim();
        if (!phone) {
            showError($(this), "Phone number is required");
        } else if (!/^[0-9]{10,15}$/.test(phone)) {
            showError($(this), "Please enter a valid phone number (10-15 digits)");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for password
    $("#password").on('blur', function() {
        const password = $(this).val();
        if (!password) {
            showError($(this), "Password is required");
        } else if (password.length < 8) {
            showError($(this), "Password must be at least 8 characters");
        } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(password)) {
            showError($(this), "Password must include uppercase, lowercase, number, and special character");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for password confirmation
    $("#password_confirmation").on('blur', function() {
        const confirmPassword = $(this).val();
        const password = $("#password").val();
        if (!confirmPassword) {
            showError($(this), "Please confirm your password");
        } else if (password !== confirmPassword) {
            showError($(this), "Passwords do not match");
        } else {
            clearError($(this));
        }
    });

    // Real-time validation for identity document
    $("#identity_document").on('change', function() {
        const file = this.files[0];
        if (!file) {
            showError($(this), "Identity document is required");
            return;
        }
        
        // Check file type
        const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!validTypes.includes(file.type)) {
            showError($(this), "File must be JPG, PNG, or PDF");
            return;
        }
        
        // Check file size (5MB max)
        const maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if (file.size > maxSize) {
            showError($(this), "File size must be less than 5MB");
            return;
        }
        
        clearError($(this));
    });

    // Form submission with AJAX
    $("#registration-form").submit(function(e) {
        let isValid = true;
        
        // Validate first name
        const firstname = $("#firstname").val().trim();
        if (!firstname) {
            showError($("#firstname"), "First name is required");
            isValid = false;
        } else if (firstname.length < 2) {
            showError($("#firstname"), "First name must be at least 2 characters");
            isValid = false;
        }
        
        // Validate last name
        const lastname = $("#lastname").val().trim();
        if (!lastname) {
            showError($("#lastname"), "Last name is required");
            isValid = false;
        } else if (lastname.length < 2) {
            showError($("#lastname"), "Last name must be at least 2 characters");
            isValid = false;
        }
        
        // Validate email
        const email = $("#email").val().trim();
        if (!email) {
            showError($("#email"), "Email is required");
            isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showError($("#email"), "Please enter a valid email address");
            isValid = false;
        }
        
        // Validate phone
        const phone = $("#phone").val().trim();
        if (!phone) {
            showError($("#phone"), "Phone number is required");
            isValid = false;
        } else if (!/^[0-9]{10,15}$/.test(phone)) {
            showError($("#phone"), "Please enter a valid phone number (10-15 digits)");
            isValid = false;
        }
        
        // Validate password
        const password = $("#password").val();
        if (!password) {
            showError($("#password"), "Password is required");
            isValid = false;
        } else if (password.length < 8) {
            showError($("#password"), "Password must be at least 8 characters");
            isValid = false;
        } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(password)) {
            showError($("#password"), "Password must include uppercase, lowercase, number, and special character");
            isValid = false;
        }
        
        // Validate password confirmation
        const confirmPassword = $("#password_confirmation").val();
        if (!confirmPassword) {
            showError($("#password_confirmation"), "Please confirm your password");
            isValid = false;
        } else if (password !== confirmPassword) {
            showError($("#password_confirmation"), "Passwords do not match");
            isValid = false;
        }
        
        // Validate identity document
        const fileInput = document.getElementById('identity_document');
        if (fileInput.files.length === 0) {
            showError($("#identity_document"), "Identity document is required");
            isValid = false;
        } else {
            const file = fileInput.files[0];
            
            // Check file type
            const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!validTypes.includes(file.type)) {
                showError($("#identity_document"), "File must be JPG, PNG, or PDF");
                isValid = false;
            }
            
            // Check file size (5MB max)
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes
            if (file.size > maxSize) {
                showError($("#identity_document"), "File size must be less than 5MB");
                isValid = false;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            return false;
        }
        
        // If validation passes, submit via AJAX
        e.preventDefault();
        
        // Show loading indicator
        const submitBtn = $(this).find('button[type="submit"]');
        const originalBtnText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Processing...');
        
        // Remove any existing alerts
        $(".alert").remove();
        
        // Create FormData object for file upload
        const formData = new FormData(this);
        
        $.ajax({
            type: "POST",
            url: "/register",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    // Show success message
                    const successAlert = $('<div class="alert alert-success"></div>').text(response.message || 'Registration successful!');
                    $("#registration-form").before(successAlert);
                    
                    // Redirect after a short delay
                    setTimeout(function() {
                        window.location.href = response.redirect || "/login";
                    }, 1500);
                } else {
                    // Show error message
                    const errorAlert = $('<div class="alert alert-danger"></div>').text(response.message || 'Registration failed. Please try again.');
                    $("#registration-form").before(errorAlert);
                    
                    // Reset button
                    submitBtn.prop('disabled', false).text(originalBtnText);
                    
                    // If there are field-specific errors
                    if (response.errors) {
                        for (const field in response.errors) {
                            if (response.errors.hasOwnProperty(field)) {
                                showError($("#" + field), response.errors[field][0]);
                            }
                        }
                    }
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred. Please try again.';
                
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMessage = response.message;
                    }
                } catch (e) {
                    // Use default error message
                }
                
                const errorAlert = $('<div class="alert alert-danger"></div>').text(errorMessage);
                $("#registration-form").before(errorAlert);
                
                // Reset button
                submitBtn.prop('disabled', false).text(originalBtnText);
            }
        });
    });
});