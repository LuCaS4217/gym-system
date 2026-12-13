<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;


     
        
?>
<?php pageStart('Link users to routines', 'dashboard'); ?>
<?php pageHeader('Link users to routines', 'Give members a workout routine.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
        </div>
        <div class="split split-top">
            <form class="form-card" action="admin_linkUserRoutineAction.php" method="POST">
                <?php echo csrfField(); ?>
                <h2 class="form-title">New link</h2>
                <div class="field">
                    <label for="link-user">User</label>
                    <?php dropDownUser($dbConnect); ?>
                </div>
                <div class="field">
                    <label for="link-routine">Routine</label>
                    <?php dropDownRoutine($dbConnect); ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo icon('link'); ?>Link</button>
                </div>
            </form>
            <div class="card list-card">
                <h2 class="form-title">Current links</h2>
                <?php displayLinkUserRoutine($dbConnect); ?>
            </div>
        </div>
    </div>
</section>
<?php pageEnd(); ?>
