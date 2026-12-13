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
    if ($id === (int)$_SESSION['userid']) {
        flash('You cannot delete your own account while you are logged in.');
    } elseif ($id > 0) {
        delUser($dbConnect, $id);
        flash('User deleted.', 'success');
    }
    redirect('admin_editUser.php');
