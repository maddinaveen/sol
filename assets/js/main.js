// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for delete actions
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if(!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
    
    // Water level calculator helper
    const currentLevel = document.querySelector('input[name="current_level"]');
    const normalLevel = document.querySelector('input[name="normal_level"]');
    
    if(currentLevel && normalLevel) {
        normalLevel.addEventListener('change', function() {
            if(currentLevel.value && normalLevel.value) {
                const percentage = (currentLevel.value / normalLevel.value) * 100;
                let status;
                if(percentage < 50) {
                    status = 'Critical';
                } else if(percentage < 80) {
                    status = 'Low';
                } else {
                    status = 'Normal';
                }
                console.log(`Water level status: ${status} (${percentage.toFixed(1)}% of normal)`);
            }
        });
    }
});