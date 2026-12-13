<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;

?>
<?php pageStart('Add routine', 'dashboard'); ?>
<?php pageHeader('Add routine', 'Create a workout routine you can assign to members.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
        <form class="form-card form-narrow" action="admin_addRoutineAction.php" method="POST">
            <?php echo csrfField(); ?>
            <div class="field">
                <label for="f-exercises">Exercises</label>
                <textarea id="f-exercises" name="exercises" class="input" rows="3" required></textarea>
            </div>
            <div class="field">
                <label for="f-equipment">Equipment</label>
                <input id="f-equipment" type="text" name="equipament" class="input">
            </div>
            <div class="field-row">
            <div class="field">
                <label for="f-sets">Sets</label>
                <input id="f-sets" type="text" name="sets" class="input" inputmode="numeric">
            </div>
            <div class="field">
                <label for="f-reps">Reps</label>
                <input id="f-reps" type="text" name="reps" class="input">
                <p class="hint">For example: 8, 10, 12</p>
            </div>
            </div>

            <div class="form-actions">
                <a class="btn btn-ghost-dark" href="admin_editRoutine.php">Cancel</a>
                <button type="submit" class="btn btn-primary">Add routine</button>
            </div>
        </form>
    </div>
</section>
<?php pageEnd(); ?>
