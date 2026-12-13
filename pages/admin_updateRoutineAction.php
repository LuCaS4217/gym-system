<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin', 'staff');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $id         = (int)($_POST['id'] ?? 0);
    $exercises  = trim($_POST['exercises'] ?? '');
    $equipament = trim($_POST['equipament'] ?? '');
    $sets       = trim($_POST['sets'] ?? '');
    $reps       = trim($_POST['reps'] ?? '');

    if ($id <= 0 || $exercises === '') {
        flash('Please enter the exercises.');
        redirect('admin_editRoutine.php');
    }
    updateRoutine($dbConnect, $id, $exercises, $equipament, $sets, $reps);
    flash('Routine updated.', 'success');
    redirect('admin_editRoutine.php');
