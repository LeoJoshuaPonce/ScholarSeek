const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirmPassword');
document.getElementById('showPassword').addEventListener('change', function() {
    password.type = this.checked ? 'text': 'password';
});

document.getElementById('showConfirmPassword').addEventListener('change', function() {
    confirmPassword.type = this.checked ? 'text': 'password';
});