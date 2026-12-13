<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;

?>
<?php pageStart('Add class', 'dashboard'); ?>
<?php pageHeader('Add class', 'Add a group fitness class.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_addClassAction.php" method="POST">
            <?php echo csrfField(); ?>
            <div class="field">
                <label for="f-class">Class name</label>
                <input id="f-class" type="text" name="class_name" class="input" required>
            </div>
            <div class="field">
                <label for="f-desc">Description</label>
                <textarea id="f-desc" name="description" class="input" rows="4"></textarea>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editClass.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Add class</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
