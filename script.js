document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('repair-form');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const device = document.getElementById('device').value.trim();
            const service = document.getElementById('service').value;
            
            // Email validation regex
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            // Phone validation regex (basic)
            const phoneRegex = /^[0-9]{10}$/;
            
            let isValid = true;
            let errorMessage = '';
            
            if (!name) {
                errorMessage += 'Please enter your name\n';
                isValid = false;
            }
            
            if (!phone || !phoneRegex.test(phone)) {
                errorMessage += 'Please enter a valid 10-digit phone number\n';
                isValid = false;
            }
            
            if (!email || !emailRegex.test(email)) {
                errorMessage += 'Please enter a valid email address\n';
                isValid = false;
            }
            
            if (!device) {
                errorMessage += 'Please enter your device details\n';
                isValid = false;
            }
            
            if (!service) {
                errorMessage += 'Please select a service\n';
                isValid = false;
            }
            
            if (!isValid) {
                alert(errorMessage);
                return;
            }
            
            // If validation passes, submit the form
            form.submit();
        });
    }
});