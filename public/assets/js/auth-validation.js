$(document).ready(function() {
    // Common function to display error messages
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

    // Common function to clear error messages
    function clearError(element) {
        const errorElement = element.next('.error-message');
        if (errorElement.length > 0) {
            errorElement.remove();
        }
    }

    // Validate email format
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Validate phone number format
    function isValidPhone(phone) {
        const phoneRegex = /^\d{10,15}$/;
        return phoneRegex.test(phone.replace(/[-()\s]/g, ''));
    }

    // Login form validation
    if ($("#identifier").length > 0) {
        // Real-time validation for identifier (email or phone)
        $("#identifier").on('blur', function() {
            const identifier = $(this).val().trim();
            if (!identifier) {
                showError($(this), "Email or phone number is required");
            } else {
                clearError($(this));
            }
        });

        // Real-time validation for password
        $("#password").on('blur', function() {
            const password = $(this).val();
            if (!password) {
                showError($(this), "Password is required");
            } else {
                clearError($(this));
            }
        });

        // Form submission with AJAX
        $("form[action='/login']").submit(function(e) {
            let isValid = true;
            const identifier = $("#identifier").val().trim();
            const password = $("#password").val();

            // Validate identifier
            if (!identifier) {
                showError($("#identifier"), "Email or phone number is required");
                isValid = false;
            } else {
                clearError($("#identifier"));
            }

            // Validate password
            if (!password) {
                showError($("#password"), "Password is required");
                isValid = false;
            } else {
                clearError($("#password"));
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            // If validation passes, submit via AJAX
            e.preventDefault();
            
            $.ajax({
                type: "POST",
                url: "/login",
                data: $(this).serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect || "/";
                    } else {
                        // Show error at the top of the form
                        const alertDiv = $('<div class="alert alert-danger"></div>').text(response.message);
                        $("form[action='/login']").prepend(alertDiv);
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        const alertDiv = $('<div class="alert alert-danger"></div>').text(response.message);
                        $("form[action='/login']").prepend(alertDiv);
                    } catch (e) {
                        const alertDiv = $('<div class="alert alert-danger"></div>').text("An error occurred. Please try again.");
                        $("form[action='/login']").prepend(alertDiv);
                    }
                }
            });
        });
    }

    // Registration form validation
    if ($("#registration-form").length > 0) {
        // Real-time validation for first name
        $("#firstname").on('blur', function() {
            const firstname = $(this).val().trim();
            if (!firstname) {
                showError($(this), "First name is required");
            } else {
                clearError($(this));
            }
        });

        // Real-time validation for last name
        $("#lastname").on('blur', function() {
            const lastname = $(this).val().trim();
            if (!lastname) {
                showError($(this), "Last name is required");
            } else {
                clearError($(this));
            }
        });

        // Real-time validation for email
        $("#email").on('blur', function() {
            const email = $(this).val().trim();
            if (!email) {
                showError($(this), "Email is required");
            } else if (!isValidEmail(email)) {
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
            } else if (!isValidPhone(phone)) {
                showError($(this), "Please enter a valid phone number");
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
            } else if (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9!@#$%^&*]/.test(password)) {
                showError($(this), "Password must include uppercase, lowercase, and a number or special character");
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
            }
            
            // Validate last name
            const lastname = $("#lastname").val().trim();
            if (!lastname) {
                showError($("#lastname"), "Last name is required");
                isValid = false;
            }
            
            // Validate email
            const email = $("#email").val().trim();
            if (!email) {
                showError($("#email"), "Email is required");
                isValid = false;
            } else if (!isValidEmail(email)) {
                showError($("#email"), "Please enter a valid email address");
                isValid = false;
            }
            
            // Validate phone
            const phone = $("#phone").val().trim();
            if (!phone) {
                showError($("#phone"), "Phone number is required");
                isValid = false;
            } else if (!isValidPhone(phone)) {
                showError($("#phone"), "Please enter a valid phone number");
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
            } else if (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9!@#$%^&*]/.test(password)) {
                showError($("#password"), "Password must include uppercase, lowercase, and a number or special character");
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
            const file = $("#identity_document")[0].files[0];
            if (!file) {
                showError($("#identity_document"), "Identity document is required");
                isValid = false;
            } else {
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
                        window.location.href = response.redirect || "/login";
                    } else {
                        // Show error at the top of the form
                        const alertDiv = $('<div class="alert alert-danger"></div>').text(response.message);
                        $("#registration-form").prepend(alertDiv);
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        const alertDiv = $('<div class="alert alert-danger"></div>').text(response.message);
                        $("#registration-form").prepend(alertDiv);
                    } catch (e) {
                        const alertDiv = $('<div class="alert alert-danger"></div>').text("An error occurred. Please try again.");
                        $("#registration-form").prepend(alertDiv);
                    }
                }
            });
        });
    }
});