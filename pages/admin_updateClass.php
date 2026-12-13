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
    $class_name = returnClassDetails($dbConnect, $id, 'class_name');
    $description = returnClassDetails($dbConnect, $id, 'description');
    if ($class_name === null) {
        redirect('admin_editClass.php');
    }
    
?>
<?php pageStart('Edit class', 'dashboard'); ?>
<?php pageHeader('Edit class', 'Update the class name or description.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_updateClassAction.php" method="POST">
            <?php echo csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="field">
                <label for="f-class">Class name</label>
                <input id="f-class" type="text" name="class_name" class="input" value="<?php echo e($class_name); ?>" required>
            </div>
            <div class="field">
                <label for="f-desc">Description</label>
                <textarea id="f-desc" name="description" class="input" rows="4"><?php echo e($description); ?></textarea>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editClass.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
