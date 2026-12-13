<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    $validate = isLoggedIn();
    // Already logged in: go straight to the dashboard
    if ($validate) {
        redirect('dashboard.php');
    }

?>
<?php pageStart('Member login', ''); ?>
<?php pageHeader('Member login', 'Log in to see your classes, routines and dashboard.'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="dashboard.php" method="POST">
            <div class="field">
                <label for="login-username">Username</label>
                <input id="login-username" type="text" name="username" class="input" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="login-password">Password</label>
                <input id="login-password" type="password" name="pwd" class="input" autocomplete="current-password" required>
            </div>
            <div class="field">
                <label for="login-position">I am a</label>
                <select id="login-position" name="position" class="input">
                    <option value="client">Member (client)</option>
                    <option value="staff">Staff / trainer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block"><?php echo icon('login'); ?>Log in</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
