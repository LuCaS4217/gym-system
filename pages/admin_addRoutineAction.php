<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin', 'staff');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $exercises  = trim($_POST['exercises'] ?? '');
    $equipament = trim($_POST['equipament'] ?? '');
    $sets       = trim($_POST['sets'] ?? '');
    $reps       = trim($_POST['reps'] ?? '');

    if ($exercises === '') {
        flash('Please enter the exercises.');
        redirect('admin_addRoutine.php');
    }
    addRoutine($dbConnect, $exercises, $equipament, $sets, $reps);
    flash('Routine added.', 'success');
    redirect('admin_editRoutine.php');
