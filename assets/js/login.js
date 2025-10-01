$(document).ready(function() {
    // Check if user is already logged in
    if (localStorage.getItem('userToken')) {
        window.location.href = 'profile.html';
        return;
    }

    // Handle login form submission
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        // Get form data
        const loginData = {
            email: $('#email').val().trim(),
            password: $('#password').val()
        };

        // Basic validation
        if (!loginData.email || !loginData.password) {
            showError('All fields are required');
            return;
        }

        // Send login request
        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: JSON.stringify(loginData),
            contentType: 'application/json',
            success: function(response) {
                if (response.success) {
                    // Store token in localStorage
                    localStorage.setItem('userToken', response.token);
                    localStorage.setItem('userId', response.userId);
                    
                    // Redirect to profile page
                    window.location.href = 'profile.html';
                } else {
                    showError(response.message || 'Login failed');
                }
            },
            error: function() {
                showError('An error occurred. Please try again.');
            }
        });
    });

    // Helper function to show error messages
    function showError(message) {
        const alertDiv = $('<div>')
            .addClass('alert alert-danger alert-dismissible fade show')
            .attr('role', 'alert')
            .html(`
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `);

        // Insert alert before the form
        $('#loginForm').before(alertDiv);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.alert('close');
        }, 5000);
    }
});