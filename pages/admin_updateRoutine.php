<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;


     //MEMORY that show the details the data selected 
     // these will return the details from specified filds of database.
    $id = (int)($_GET['id'] ?? 0);
    $exercises= returnRoutineDetails($dbConnect, $id, 'exercises');
    $equipament = returnRoutineDetails($dbConnect, $id, 'equipament');
    $sets = returnRoutineDetails($dbConnect, $id, 'sets');
    $reps = returnRoutineDetails($dbConnect, $id, 'reps');
    if ($exercises === null) {
        redirect('admin_editRoutine.php');
    }
    
?>
<?php pageStart('Edit routine', 'dashboard'); ?>
<?php pageHeader('Edit routine', 'Update the exercises, equipment, sets or reps.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_updateRoutineAction.php" method="POST">
            <?php echo csrfField(); ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="field">
                <label for="f-exercises">Exercises</label>
                <textarea id="f-exercises" name="exercises" class="input" rows="3" required><?php echo e($exercises); ?></textarea>
            </div>
            <div class="field">
                <label for="f-equipment">Equipment</label>
                <input id="f-equipment" type="text" name="equipament" class="input" value="<?php echo e($equipament); ?>">
            </div>
            <div class="field-row">
            <div class="field">
                <label for="f-sets">Sets</label>
                <input id="f-sets" type="text" name="sets" class="input" inputmode="numeric" value="<?php echo e($sets); ?>">
            </div>
            <div class="field">
                <label for="f-reps">Reps</label>
                <input id="f-reps" type="text" name="reps" class="input" value="<?php echo e($reps); ?>">
                <p class="hint">For example: 8, 10, 12</p>
            </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editRoutine.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
