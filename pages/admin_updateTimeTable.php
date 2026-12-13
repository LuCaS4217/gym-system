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
    $image = returnTimeTableDetails($dbConnect, $id, 'image');
    if ($image === null) {
        redirect('admin_editTimeTable.php');
    }
    
    
?>
<?php pageStart('Replace timetable image', 'dashboard'); ?>
<?php pageHeader('Replace timetable image', 'Upload a new image to replace the current one.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_updateTimeTableAction.php" method="POST" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <figure class="current-image"><img src="../images/<?php echo e(basename($image)); ?>" alt="Current timetable image"><figcaption class="hint">Current image</figcaption></figure>
            <div class="field">
                <label for="f-image">New image</label>
                <input id="f-image" type="file" name="image" class="input" accept="image/*" required>
                <p class="hint">JPG, PNG, GIF or WEBP, up to 5 MB.</p>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editTimeTable.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Replace image</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
