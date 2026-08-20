function showLogin() {
            document.getElementById('register-form').classList.remove('active');
            document.getElementById('login-form').classList.add('active');
        }
        function showRegister() {
            document.getElementById('login-form').classList.remove('active');
            document.getElementById('register-form').classList.add('active');
        }
        document.getElementById('login-form').addEventListener('submit', function(event) {
            event.preventDefault(); 
            setTimeout(function() {
                window.location.href = 'index.html';
            }, 1000);
        });