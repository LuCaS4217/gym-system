<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;

?>
<?php pageStart('Routines', 'dashboard'); ?>
<?php pageHeader('Routines', 'Workout routines you can assign to members.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
            <a class="btn btn-primary" href="admin_addRoutine.php"><?php echo icon('plus'); ?>Add routine</a>
        </div>
        <?php showRoutineInfo($dbConnect); ?>
    </div>
</section>
<?php pageEnd(); ?>
