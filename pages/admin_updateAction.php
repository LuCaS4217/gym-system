<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $id       = (int)($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';   // blank = keep the current password
    $position = $_POST['position'] ?? '';

    if ($id <= 0 || $username === '' || !in_array($position, $validPositions, true)) {
        flash('Please fill in username and position.');
        redirect('admin_editUser.php');
    }
    $check = $dbConnect->prepare("SELECT COUNT(*) FROM users WHERE username = :un AND id <> :id");
    $check->execute([':un' => $username, ':id' => $id]);
    if ($check->fetchColumn() > 0) {
        flash('That username is already taken.');
        redirect('admin_updateUser.php?id=' . $id);
    }
    updateUsers($dbConnect, $id, $username, $password, $position);
    flash('User updated.', 'success');
    redirect('admin_editUser.php');
