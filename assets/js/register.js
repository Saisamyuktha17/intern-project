$(document).ready(function() {
    // Handle registration form submission
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        // Get form data
        const userData = {
            username: $('#username').val().trim(),
            email: $('#email').val().trim(),
            password: $('#password').val(),
            confirmPassword: $('#confirmPassword').val()
        };

        // Basic validation
        if (!userData.username || !userData.email || !userData.password) {
            showError('All fields are required');
            return;
        }

        if (userData.password !== userData.confirmPassword) {
            showError('Passwords do not match');
            return;
        }

        // Send registration request
        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: JSON.stringify(userData),
            contentType: 'application/json',
            success: function(response) {
                if (response.success) {
                    // Show success message and redirect to login
                    alert('Registration successful! Please login.');
                    window.location.href = 'login.html';
                } else {
                    showError(response.message || 'Registration failed');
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
        $('#registerForm').before(alertDiv);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.alert('close');
        }, 5000);
    }
});