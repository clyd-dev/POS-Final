<?php
$base = BASE_URL;
$authAssets = $base . '/assets/auth';
$landingAssets = $base . '/assets/landing';
$postedUsername = isset($_POST['username'])
    ? htmlspecialchars(trim((string) $_POST['username']), ENT_QUOTES, 'UTF-8')
    : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Login — Feane POS</title>
    <meta name="description" content="Sign in to the Feane POS staff dashboard.">
    <meta name="theme-color" content="#0b1118">
    <link rel="icon" type="image/png" href="<?php echo $base; ?>/assets/feane/images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $authAssets; ?>/css/login.css">
</head>
<body class="auth-page">
<div class="auth-shell">

    <!-- Brand / visual panel -->
    <aside class="auth-visual">
        <div class="auth-visual-bg" aria-hidden="true">
            <img src="<?php echo $landingAssets; ?>/images/restaurant-interior.jpg" alt="">
        </div>

        <a class="auth-brand" href="<?php echo $base; ?>/" aria-label="Feane POS home">
            <span class="brand-mark"><i class="fas fa-utensils"></i></span>
            <span class="brand-text">Feane<em>POS</em></span>
        </a>

        <div class="auth-visual-body">
            <span class="auth-kicker"><span class="dot"></span> Restaurant Point of Sale</span>
            <h2>Welcome back to <span>the pass.</span></h2>
            <p>Sign in to manage orders, menu, stock and sales — everything your team needs for a smooth service, on one screen.</p>

            <ul class="auth-features">
                <li class="auth-feature">
                    <span class="feat-ic"><i class="fas fa-bolt"></i></span>
                    Fast, tap-friendly orders &amp; checkout
                </li>
                <li class="auth-feature">
                    <span class="feat-ic"><i class="fas fa-boxes-stacked"></i></span>
                    Live inventory that updates with every order
                </li>
                <li class="auth-feature">
                    <span class="feat-ic"><i class="fas fa-chart-line"></i></span>
                    Clear daily sales reports &amp; order history
                </li>
            </ul>
        </div>

        <div class="auth-visual-foot">
            <span>&copy; <?php echo date('Y'); ?> Feane POS</span>
            <a href="<?php echo $base; ?>/customer/menu">View customer menu <i class="fas fa-arrow-right"></i></a>
        </div>
    </aside>

    <!-- Login form -->
    <main class="auth-panel">
        <div class="auth-card">
            <a class="auth-mobile-brand" href="<?php echo $base; ?>/" aria-label="Feane POS home">
                <span class="brand-mark"><i class="fas fa-utensils"></i></span>
                <span class="brand-text">Feane<em>POS</em></span>
            </a>

            <div class="auth-card-head">
                <span class="auth-badge"><i class="fas fa-shield-halved"></i> Staff portal</span>
                <h1>Sign in</h1>
                <p>Enter your staff credentials to open the POS dashboard.</p>
            </div>

            <?php if (isset($_SESSION['error']) && $_SESSION['error']): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-circle-exclamation"></i>
                    <div><?php echo htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['error']); ?></div>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-circle-exclamation"></i>
                    <div>
                        <ul>
                            <?php foreach ($_SESSION['errors'] as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php unset($_SESSION['errors']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['success']) && $_SESSION['success']): ?>
                <div class="alert alert-success" role="status">
                    <i class="fas fa-circle-check"></i>
                    <div><?php echo htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['success']); ?></div>
                </div>
            <?php endif; ?>

            <form action="<?php echo $base; ?>/auth/login" method="post">
                <div class="field">
                    <label for="username">Username</label>
                    <div class="control">
                        <i class="fas fa-user control-icon" aria-hidden="true"></i>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?php echo $postedUsername; ?>"
                            placeholder="admin"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="control has-toggle">
                        <i class="fas fa-lock control-icon" aria-hidden="true"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="admin123"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password" aria-pressed="false">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-signin">
                    Sign in to POS <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="demo-box">
                <div>
                    <div class="demo-box-title"><i class="fas fa-key"></i> Demo credentials</div>
                    <div class="demo-creds">
                        <span>Username <code>admin</code></span>
                        <span>Password <code>admin123</code></span>
                    </div>
                </div>
                <button type="button" class="demo-fill" id="fillDemo">Fill in demo login</button>
            </div>

            <div class="auth-links">
                <a href="<?php echo $base; ?>/"><i class="fas fa-arrow-left"></i> Back to home</a>
                <a class="primary-link" href="<?php echo $base; ?>/customer/menu">Customer menu <i class="fas fa-arrow-right"></i></a>
            </div>

            <p class="auth-copyright">Protected staff area · Feane POS</p>
        </div>
    </main>
</div>

<script>
(function () {
    'use strict';

    var password = document.getElementById('password');
    var toggle = document.getElementById('togglePassword');

    if (password && toggle) {
        toggle.addEventListener('click', function () {
            var show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.innerHTML = show
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';
            password.focus();
        });
    }

    var fill = document.getElementById('fillDemo');

    if (fill) {
        fill.addEventListener('click', function () {
            var username = document.getElementById('username');

            if (username) {
                username.value = 'admin';
            }

            if (password) {
                password.value = 'admin123';
            }

            var submit = document.querySelector('.btn-signin');

            if (submit) {
                submit.focus();
            } else if (password) {
                password.focus();
            }
        });
    }
})();
</script>
</body>
</html>
