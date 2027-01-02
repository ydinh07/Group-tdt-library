<?php
$baseUrl = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
$h = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up | Eloria Library</title>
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
                <a class="auth-tab inactive" href="<?= $baseUrl ?>/auth/login">Log In</a>
                <a class="auth-tab active" href="<?= $baseUrl ?>/auth/register">Sign Up</a>
            </div>
            <?php if (isset($errors['form'])): ?>
                <div class="login-alert" role="alert"><?= $h($errors['form']) ?></div>
            <?php endif; ?>
            <form class="login-form register-form" action="<?= $baseUrl ?>/auth/register" method="post">
                <div class="field phone-field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" name="phone" type="tel" value="<?= $h($phone) ?>" placeholder="Enter your phone number" autocomplete="tel" required>
                    <?php if (isset($errors['phone'])): ?><small class="field-error"><?= $h($errors['phone']) ?></small><?php endif; ?>
                </div>
                <div class="field email-field">
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" value="<?= $h($email) ?>" placeholder="Enter your email" autocomplete="email" required>
                    <?php if (isset($errors['email'])): ?><small class="field-error"><?= $h($errors['email']) ?></small><?php endif; ?>
                </div>
                <div class="field password-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password" required>
                    <?php if (isset($errors['password'])): ?><small class="field-error"><?= $h($errors['password']) ?></small><?php endif; ?>
                </div>
                <button class="login-button" type="submit">Sign Up <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            <p class="signup-prompt">Already have an account? <a href="<?= $baseUrl ?>/auth/login">Log In</a></p>
        </section>
    </div>
</main>
<script src="https://kit.fontawesome.com/61c4a4816c.js" crossorigin="anonymous"></script>
</body>
</html>
