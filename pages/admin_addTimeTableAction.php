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
        flash('Please choose a JPG, PNG, GIF or WEBP image (max 5 MB).');
        redirect('admin_addTimeTable.php');
    }
    addTimeTable($dbConnect, $image);
    flash('Timetable image added.', 'success');
    redirect('time_table.php');
