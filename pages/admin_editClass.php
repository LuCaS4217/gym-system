<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Classes', 'dashboard'); ?>
<?php pageHeader('Classes', 'Group fitness classes.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
            <a class="btn btn-primary" href="admin_addClass.php"><?php echo icon('plus'); ?>Add class</a>
        </div>
        <?php showClassInfo($dbConnect); ?>
    </div>
</section>
<?php pageEnd(); ?>
