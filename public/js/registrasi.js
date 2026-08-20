function showRegister() {
            document.getElementById('login-form').classList.remove('active');
            document.getElementById('register-form').classList.add('active');
        }
        function showLogin() {
            document.getElementById('register-form').classList.remove('active');
            document.getElementById('login-form').classList.add('active');
        }
        document.getElementById('register-form').addEventListener('submit', function(event) {
            event.preventDefault(); 
            setTimeout(function() {
                window.location.href = 'login.html'; 
            }, 1000);
        });