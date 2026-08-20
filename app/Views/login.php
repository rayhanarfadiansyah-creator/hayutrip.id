<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYUTRIP.ID - Login</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/stylelogin.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="login">
        <form action="<?= base_url('login') ?>" method="post">
            <div class="login-box">
                <div class="login-header">
                    <h2>Login</h2>
                </div>
                <div class="input-box">
                    <input
                        type="email"
                        name="email"
                        class="input-field"
                        placeholder="Email"
                        required>
                </div>
                <div class="input-box">
                    <input
                        type="password"
                        name="password"
                        class="input-field"
                        placeholder="Password"
                        required>
                </div>
                <div class="forgot">
                    <section>
                        <input type="checkbox" id="check">
                        <label for="check">Remember me</label>
                    </section>
                    <section>
                        <a href="#">Forgot Password?</a>
                    </section>
                </div>
                <div class="input-submit">
                    <button type="submit" class="submit-btn">
                        Login
                    </button>
                </div>
                <div class="sign-up-link">
                    <p>
                        Don't have an account?
                        <a href="<?= base_url('register') ?>">
                            Register here
                        </a>
                    </p>
                </div>
            </div>
        </form>
    </div>
    <script src="<?= base_url('js/login.js') ?>"></script>
</body>
</html>