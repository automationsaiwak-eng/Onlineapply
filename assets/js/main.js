// assets/js/main.js

document.addEventListener('DOMContentLoaded', function() {
    console.log('Government Portal JS Loaded');

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Form confirmation for application submission
    const applyForm = document.querySelector('form[action="apply.php"]');
    if (applyForm) {
        applyForm.addEventListener('submit', function(e) {
            const confirmed = confirm('Are you sure you want to submit this application? This cannot be undone.');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    }

    // Dynamic search filter for tables (simple)
    const searchInput = document.querySelector('#tableSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    }
});
