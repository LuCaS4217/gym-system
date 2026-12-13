<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;


     //MEMORY that show the details the data selected 
     // these will return the details from specified filds of database.
    $id = (int)($_GET['id'] ?? 0);
    $username = returnUsersDetails($dbConnect, $id, 'username');
    $position = returnUsersDetails($dbConnect, $id, 'position');
    if ($username === null) {
        redirect('admin_editUser.php');
    }
?>
<?php pageStart('Edit user', 'dashboard'); ?>
<?php pageHeader('Edit user', 'Change the username, password or position.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_updateAction.php" method="POST">
            <?php echo csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="field">
                <label for="f-username">Username</label>
                <input id="f-username" type="text" name="username" class="input" value="<?php echo e($username); ?>" autocomplete="off" required>
            </div>
            <div class="field">
                <label for="f-password">New password</label>
                <input id="f-password" type="password" name="password" class="input" autocomplete="new-password" aria-describedby="f-password-hint">
                <p class="hint"><span id="f-password-hint">Leave blank to keep the current password.</span></p>
            </div>
            <div class="field">
                <label for="f-position">Position</label>
                <select id="f-position" name="position" class="input">
                    <option value="client" <?php echo $position === 'client' ? 'selected' : ''; ?>>Member (client)</option>
                    <option value="staff" <?php echo $position === 'staff' ? 'selected' : ''; ?>>Staff / trainer</option>
                    <option value="admin" <?php echo $position === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editUser.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
