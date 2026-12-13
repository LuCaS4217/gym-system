<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin', 'staff');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $clientid = (int)($_POST['username'] ?? 0);
    $classid  = (int)($_POST['class'] ?? 0);
    if ($clientid > 0 && $classid > 0) {
        addUserClass($dbConnect, $clientid, $classid);
    }
    flash('User linked to the class.', 'success');
    redirect('admin_linkUserClass.php');
