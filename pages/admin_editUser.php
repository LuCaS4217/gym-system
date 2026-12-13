<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Users', 'dashboard'); ?>
<?php pageHeader('Users', 'Everyone who can log in.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
            <a class="btn btn-primary" href="admin_addUser.php"><?php echo icon('plus'); ?>Add user</a>
        </div>
        <?php showUsersInfo($dbConnect); ?>
    </div>
</section>
<?php pageEnd(); ?>
