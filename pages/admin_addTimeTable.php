<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Add timetable image', 'dashboard'); ?>
<?php pageHeader('Add timetable image', 'Upload a new class timetable image.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_addTimeTableAction.php" method="POST" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            <div class="field">
                <label for="f-image">Image</label>
                <input id="f-image" type="file" name="image" class="input" accept="image/*" required>
                <p class="hint">JPG, PNG, GIF or WEBP, up to 5 MB.</p>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editTimeTable.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
