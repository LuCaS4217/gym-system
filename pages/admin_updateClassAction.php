<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $id          = (int)($_POST['id'] ?? 0);
    $class_name  = trim($_POST['class_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($id <= 0 || $class_name === '') {
        exit('Please enter a class name. <a href="admin_editClass.php">Back</a>');
    }
    updateClass($dbConnect, $id, $class_name, $description);
    redirect('admin_editClass.php');
