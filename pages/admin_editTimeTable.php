<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Timetable images', 'dashboard'); ?>
<?php pageHeader('Timetable images', 'Images shown on the public timetable page.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <div class="toolbar">
            <a class="btn btn-ghost-dark" href="dashboard.php">&larr; Dashboard</a>
            <a class="btn btn-primary" href="admin_addTimeTable.php"><?php echo icon('plus'); ?>Add image</a>
        </div>
        <?php showTimeTableInfo($dbConnect); ?>
    </div>
</section>
<?php pageEnd(); ?>
