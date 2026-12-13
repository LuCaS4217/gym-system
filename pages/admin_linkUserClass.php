<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;


     
        
?>
<?php pageStart('Link users to classes', 'dashboard'); ?>
<?php pageHeader('Link users to classes', 'Book members into group fitness classes.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
        </div>
        <div class="split split-top">
            <form class="form-card" action="admin_linkUserClassAction.php" method="POST">
                <?php echo csrfField(); ?>
                <h2 class="form-title">New link</h2>
                <div class="field">
                    <label for="link-user">User</label>
                    <?php dropDownUser($dbConnect); ?>
                </div>
                <div class="field">
                    <label for="link-class">Class</label>
                    <?php dropDownClass($dbConnect); ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo icon('link'); ?>Link</button>
                </div>
            </form>
            <div class="card list-card">
                <h2 class="form-title">Current links</h2>
                <?php displayLinkUserClass($dbConnect); ?>
            </div>
        </div>
    </div>
</section>
<?php pageEnd(); ?>
