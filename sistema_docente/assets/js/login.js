$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        const email = $('#email').val();
        const password = $('#password').val();

        if (!email || !password) {
            e.preventDefault();
            alert('Por favor complete todos los campos');
            return false;
        }
    });
});