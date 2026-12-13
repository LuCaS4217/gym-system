<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $username = trim($_POST['username'] ?? '');
    $pwd      = $_POST['password'] ?? '';
    $position = $_POST['position'] ?? '';

    if ($username === '' || $pwd === '' || !in_array($position, $validPositions, true)) {
        flash('Please fill in username, password and position.');
        redirect('admin_addUser.php');
    }
    $check = $dbConnect->prepare("SELECT COUNT(*) FROM users WHERE username = :un");
    $check->execute([':un' => $username]);
    if ($check->fetchColumn() > 0) {
        flash('That username is already taken.');
        redirect('admin_addUser.php');
    }
    addUser($dbConnect, $username, $pwd, $position);
    flash('User added.', 'success');
    redirect('admin_editUser.php');
