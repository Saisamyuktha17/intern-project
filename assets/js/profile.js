$(document).ready(function() {
    // Check if user is logged in
    const userToken = localStorage.getItem('userToken');
    const userId = localStorage.getItem('userId');

    if (!userToken || !userId) {
        window.location.href = 'login.html';
        return;
    }

    // Load user profile data
    loadProfileData();

    // Handle profile form submission
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        // Get form data
        const profileData = {
            userId: userId,
            fullName: $('#fullName').val().trim(),
            age: $('#age').val(),
            dob: $('#dob').val(),
            contact: $('#contact').val().trim(),
            address: $('#address').val().trim()
        };

        // Basic validation
        if (!profileData.fullName || !profileData.age || !profileData.dob || !profileData.contact) {
            showMessage('All fields are required', 'danger');
            return;
        }

        // Send update request
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            headers: {
                'Authorization': 'Bearer ' + userToken
            },
            data: JSON.stringify(profileData),
            contentType: 'application/json',
            success: function(response) {
                if (response.success) {
                    showMessage('Profile updated successfully', 'success');
                } else {
                    showMessage(response.message || 'Update failed', 'danger');
                }
            },
            error: function() {
                showMessage('An error occurred. Please try again.', 'danger');
            }
        });
    });

    // Handle logout
    $('#logoutBtn').on('click', function() {
        // Clear localStorage
        localStorage.removeItem('userToken');
        localStorage.removeItem('userId');
        
        // Redirect to login page
        window.location.href = 'login.html';
    });

    // Function to load profile data
    function loadProfileData() {
        $.ajax({
            url: 'php/profile.php',
            type: 'GET',
            headers: {
                'Authorization': 'Bearer ' + userToken
            },
            data: { userId: userId },
            success: function(response) {
                if (response.success && response.data) {
                    // Populate form fields
                    $('#fullName').val(response.data.fullName || '');
                    $('#age').val(response.data.age || '');
                    $('#dob').val(response.data.dob || '');
                    $('#contact').val(response.data.contact || '');
                    $('#address').val(response.data.address || '');
                } else {
                    showMessage('Failed to load profile data', 'danger');
                }
            },
            error: function() {
                showMessage('An error occurred while loading profile data', 'danger');
            }
        });
    }

    // Helper function to show messages
    function showMessage(message, type) {
        const alertDiv = $('<div>')
            .addClass(`alert alert-${type} alert-dismissible fade show`)
            .attr('role', 'alert')
            .html(`
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `);

        // Insert alert before the form
        $('#profileForm').before(alertDiv);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            alertDiv.alert('close');
        }, 5000);
    }
});