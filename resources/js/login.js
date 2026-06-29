
document.addEventListener('DOMContentLoaded', function () {
    const togglePassword = document.querySelector('#toggle-password');
    const passwordField = document.querySelector('#password-field');
    const eyeIcon = document.querySelector('#eye-icon');

    if (togglePassword && passwordField) {
        togglePassword.addEventListener('click', function () {
            
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            
        
            if (type === 'text') {
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        });
    }
});