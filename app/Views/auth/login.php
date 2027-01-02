<?php
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$h = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In | Eloria Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/public/assets/css/auth.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/public/assets/css/auth-extra.css">
</head>
<body>
<main class="login-shell">
    <div class="login-card">
        <section class="welcome-panel">
            <img src="<?= $baseUrl ?>/public/assets/images/login-library.png" alt="Eloria Library">
        </section>
        <section class="form-panel">
            <div class="auth-tabs">
                <a class="auth-tab active" href="<?= $baseUrl ?>/auth/login">Log In</a>
                <a class="auth-tab inactive" href="<?= $baseUrl ?>/auth/register">Sign Up</a>
            </div>
            <?php if (!empty($success)): ?>
                <div class="login-alert login-success" role="status"><?= $h($success) ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="login-alert" role="alert"><?= $h($error) ?></div>
            <?php endif; ?>
            <form class="login-form" action="<?= $baseUrl ?>/auth/login" method="post">
                <div class="field email-field">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" value="<?= $h($email) ?>" placeholder="Enter your email" autocomplete="username" required>
                </div>
                <div class="field password-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <div class="form-options">
                    <label class="remember-option"><input type="checkbox"><span>Remember me</span></label>
                    <span class="forgot-label">Forgot password?</span>
                </div>
                <button class="login-button" type="submit">Log In <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            <p class="signup-prompt">Don’t have an account? <a href="<?= $baseUrl ?>/auth/register">Sign Up</a></p>
        </section>
    </div>
</main>
<script src="https://kit.fontawesome.com/61c4a4816c.js" crossorigin="anonymous"></script>
</body>
</html>
