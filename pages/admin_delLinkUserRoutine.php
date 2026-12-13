<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin', 'staff');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        delLinkUserRoutine($dbConnect, $id);
    }
    flash('Link removed.', 'success');
    redirect('admin_linkUserRoutine.php');
