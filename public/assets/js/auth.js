$(document).ready(function() {
    // Login form validation and submission
    $("#loginForm").submit(function(e) {
        e.preventDefault();
        
        // Reset previous error messages
        $(".error-message").remove();
        
        // Validate email
        const email = $("#email").val().trim();
        if (!email) {
            $("#email").after('<div class="error-message">Email is required</div>');
            return false;
        }
        
        // Validate password
        const password = $("#password").val();
        if (!password) {
            $("#password").after('<div class="error-message">Password is required</div>');
            return false;
        }
        
        // If validation passes, submit via AJAX
        $.ajax({
            type: "POST",
            url: "/login",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    window.location.href = response.redirect || "/";
                } else {
                    $("#loginForm").prepend('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    $("#loginForm").prepend('<div class="alert alert-danger">' + response.message + '</div>');
                } catch (e) {
                    $("#loginForm").prepend('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                }
            }
        });
    });
    
    // Registration form validation and submission
    $("#registerForm").submit(function(e) {
        e.preventDefault();
        
        // Reset previous error messages
        $(".error-message").remove();
        
        // Validate name
        const name = $("#name").val().trim();
        if (!name) {
            $("#name").after('<div class="error-message">Name is required</div>');
            return false;
        }
        
        // Validate email
        const email = $("#email").val().trim();
        if (!email) {
            $("#email").after('<div class="error-message">Email is required</div>');
            return false;
        } else if (!isValidEmail(email)) {
            $("#email").after('<div class="error-message">Please enter a valid email address</div>');
            return false;
        }
        
        // Validate password
        const password = $("#password").val();
        if (!password) {
            $("#password").after('<div class="error-message">Password is required</div>');
            return false;
        } else if (password.length < 8) {
            $("#password").after('<div class="error-message">Password must be at least 8 characters</div>');
            return false;
        }
        
        // Validate password confirmation
        const confirmPassword = $("#confirm_password").val();
        if (!confirmPassword) {
            $("#confirm_password").after('<div class="error-message">Please confirm your password</div>');
            return false;
        } else if (password !== confirmPassword) {
            $("#confirm_password").after('<div class="error-message">Passwords do not match</div>');
            return false;
        }
        
        // If validation passes, submit via AJAX
        $.ajax({
            type: "POST",
            url: "/register",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    window.location.href = response.redirect || "/login";
                } else {
                    $("#registerForm").prepend('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    $("#registerForm").prepend('<div class="alert alert-danger">' + response.message + '</div>');
                } catch (e) {
                    $("#registerForm").prepend('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                }
            }
        });
    });
    
    // Helper function to validate email format
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});