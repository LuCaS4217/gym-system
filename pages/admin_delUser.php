<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $id = (int)($_POST['id'] ?? 0);
    // An admin cannot delete their own account while logged in
    if ($id > 0 && $id !== (int)$_SESSION['userid']) {
        delUser($dbConnect, $id);
    }
    redirect('admin_editUser.php');
