document.getElementById('registerForm').addEventListener('submit', function(event) {
    var password = document.getElementById('password').value;
    var confirmPassword = document.getElementById('confirm_password').value;
    var username = document.getElementById('username').value;
    var email = document.getElementById('email').value;
    var errors = document.querySelectorAll('.error-message');

        for (var i = 0; i < errors.length; i++) {
            errors[i].style.display = 'none';
        }
    var hasError = false;
    if (username.length < 3) {
        document.getElementById('usernameError').textContent = 'Username must be at least 3 characters long.'; 
        document.getElementById('usernameError').style.display = 'block';
        hasError = true;
    }    

    if (password.length < 8) {
        document.getElementById('passwordError').textContent = 'Password must be at least 8 characters long.';
        document.getElementById('passwordError').style.display = 'block';
        hasError = true;
    }
    if (password !== confirmPassword) {
        document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
        document.getElementById('confirmPasswordError').style.display = 'block';
        hasError = true;
    }
    if (hasError) {
        event.preventDefault(); 
        this.submit(); 
    }
}