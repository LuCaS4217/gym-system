<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can do this
    requireRole('admin');
    // Only accept form submissions (POST) that carry a valid CSRF token
    requirePost();

    $image = saveUploadedImage($_FILES['image'] ?? null);
    if ($image === null) {
        exit('Please choose a JPG, PNG, GIF or WEBP image (max 5 MB). <a href="admin_addTimeTable.php">Back</a>');
    }
    addTimeTable($dbConnect, $image);
    redirect('time_table.php');
