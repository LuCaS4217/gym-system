<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Add user', 'dashboard'); ?>
<?php pageHeader('Add user', 'Create a login for a member, trainer or admin.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_addAction.php" method="POST">
            <?php echo csrfField(); ?>
            <div class="field">
                <label for="f-username">Username</label>
                <input id="f-username" type="text" name="username" class="input" autocomplete="off" required>
            </div>
            <div class="field">
                <label for="f-password">Password</label>
                <input id="f-password" type="password" name="password" class="input" autocomplete="new-password" required>
            </div>
            <div class="field">
                <label for="f-position">Position</label>
                <select id="f-position" name="position" class="input">
                    <option value="client">Member (client)</option>
                    <option value="staff">Staff / trainer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editUser.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Add user</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
