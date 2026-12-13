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
        exit('Please fill in username, password and position. <a href="admin_addUser.php">Back</a>');
    }
    $check = $dbConnect->prepare("SELECT COUNT(*) FROM users WHERE username = :un");
    $check->execute([':un' => $username]);
    if ($check->fetchColumn() > 0) {
        exit('That username is already taken. <a href="admin_addUser.php">Back</a>');
    }
    addUser($dbConnect, $username, $pwd, $position);
    redirect('admin_editUser.php');
