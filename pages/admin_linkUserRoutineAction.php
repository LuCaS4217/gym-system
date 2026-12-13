<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin', 'staff');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $clientid  = (int)($_POST['username'] ?? 0);
    $routineid = (int)($_POST['routine'] ?? 0);
    if ($clientid > 0 && $routineid > 0) {
        addUserRoutine($dbConnect, $clientid, $routineid);
    }
    flash('User linked to the routine.', 'success');
    redirect('admin_linkUserRoutine.php');
