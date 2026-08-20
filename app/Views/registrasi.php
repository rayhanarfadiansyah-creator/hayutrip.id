<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYUTRIP.ID - Registrasi</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styleregister.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="registration">
        <form action="<?= base_url('register/save') ?>" method="post">
            <div class="registration-box">
                <div class="registration-header">
                    <h2>Registrasi</h2>
                </div>
                <div class="input-box">
                    <input
                        type="text"
                        name="nama"
                        class="input-field"
                        placeholder="Full Name"
                        required>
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
                        type="text"
                        name="no_hp"
                        class="input-field"
                        placeholder="Nomor HP"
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
                <div class="input-box">
                    <input
                        type="password"
                        name="confirm_password"
                        class="input-field"
                        placeholder="Confirm Password"
                        required>
                </div>
                <div class="terms">
                    <section>
                        <input
                            type="checkbox"
                            id="agree"
                            required>
                        <label for="agree">
                            I agree to the
                            <a href="#">Terms & Conditions</a>
                        </label>
                    </section>
                </div>
                <div class="input-submit">
                    <button
                        type="submit"
                        class="submit-btn">
                        Register
                    </button>
                </div>
                <div class="sign-up-link">
                    <p>
                        Already have an account?
                        <a href="<?= base_url('login') ?>">
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </form>
    </div>
    <script src="<?= base_url('js/registrasi.js') ?>"></script>
</body>
</html>