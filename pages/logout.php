<?php
    session_start();
    include_once('../functions/functions.php');

    // Log out: clear the session data, remove the session cookie and end the session
    if (($_GET['logout'] ?? '') === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
    $validate = false;
?>
<?php pageStart('Logged out', ''); ?>
<section class="section">
    <div class="container">
        <div class="card notice-card">
            <span class="notice-icon"><?php echo icon('check'); ?></span>
            <h1>You've been logged out</h1>
            <p class="muted">Thanks for training with us. See you next time!</p>
            <div class="form-actions form-actions-center">
                <a class="btn btn-outline" href="../index.php">Back to home</a>
                <a class="btn btn-primary" href="login.php"><?php echo icon('login'); ?>Log in again</a>
            </div>
        </div>
    </div>
</section>
<?php pageEnd(); ?>
