<?php
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8');
$safeError = $error ? htmlspecialchars($error, ENT_QUOTES, 'UTF-8') : '';
$csrfToken = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf3e9">
    <title>Log In | Eloria Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/public/assets/css/auth.css">
</head>
<body>
<main class="login-shell">
    <div class="login-card">
        <section class="welcome-panel" aria-label="Eloria Library">
            <img src="<?= $baseUrl ?>/public/assets/images/login-library.png" alt="Eloria Library — Discover. Borrow. Grow.">
        </section>

        <section class="form-panel" aria-label="Log in to Eloria Library">
            <div class="auth-tabs" aria-label="Account access">
                <span class="auth-tab active" aria-current="page">Log In</span>
                <span class="auth-tab inactive">Sign Up</span>
            </div>

            <?php if ($safeError !== ''): ?>
                <div class="alert login-alert" role="alert"><?= $safeError ?></div>
            <?php endif; ?>

            <form class="login-form" action="<?= $baseUrl ?>/auth/login" method="post">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                <div class="field email-field">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" value="<?= $safeEmail ?>" placeholder="Enter your email" autocomplete="username" required autofocus>
                </div>

                <div class="field password-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>

                <div class="form-options">
                    <label class="remember-option" for="remember-me">
                        <input id="remember-me" type="checkbox">
                        <span>Remember me</span>
                    </label>
                    <span class="forgot-label">Forgot password?</span>
                </div>

                <button class="login-button" type="submit">Log In <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </form>

            <p class="signup-prompt">Don’t have an account? <span>Sign Up</span></p>
        </section>
    </div>
</main>
<script src="https://kit.fontawesome.com/61c4a4816c.js" crossorigin="anonymous"></script>
</body>
</html>
