<?php
// ---------------------------------------------------------------------------
// DATABASE
// ---------------------------------------------------------------------------

// Read a setting from the environment, or use the local default.
function env($name, $default){
    $value = getenv($name);
    return ($value === false || $value === '') ? $default : $value;
}

// One shared PDO connection. Stops the page with a clear message if the database is down.
// Locally it uses MAMP's MySQL. Online, environment settings point it at Postgres (Supabase):
// DB_DRIVER=pgsql, DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS.
function dbLink(){
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $driver  = env('DB_DRIVER', 'mysql');
    $db_host = env('DB_HOST', 'localhost');
    $db_name = env('DB_NAME', 'gym');
    $db_user = env('DB_USER', 'mri');
    $db_pass = env('DB_PASS', 'password');

    if ($driver === 'pgsql') {
        $db_port = env('DB_PORT', '5432');
        $dsn = "pgsql:host=$db_host;port=$db_port;dbname=$db_name;sslmode=require";
    } else {
        $db_port = env('DB_PORT', '3306');
        $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4";
    }

    try {
        $pdo = new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Unable to connect to the database. Please try again later.');
    }
    return $pdo;
}
$dbConnect = dbLink();

require_once __DIR__ . '/layout.php';

// ---------------------------------------------------------------------------
// HELPERS
// ---------------------------------------------------------------------------

// Escape text before printing it into HTML (prevents XSS).
function e($value){
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Send the browser to another page and stop.
function redirect($url){
    header('Location: ' . $url);
    exit;
}

// Accept only POST requests that carry a valid CSRF token.
function requirePost(){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        exit('Invalid or expired form. Please go back, reload the page and try again.');
    }
}

function csrfToken(){
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Hidden input to put inside every form that changes data.
function csrfField(){
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

// Small POST form used for every DELETE button.
function deleteButton($action, $id){
    return '<form class="inline-form" action="' . e($action) . '" method="POST" onsubmit="return confirm(\'Delete this item? This cannot be undone.\');">'
        . csrfField()
        . '<input type="hidden" name="id" value="' . (int)$id . '">'
        . '<button type="submit" class="btn btn-danger btn-sm">' . icon('trash') . 'Delete</button>'
        . '</form>';
}

// "Edit" button used in the admin tables
function editButton($url, $label = 'Edit'){
    return '<a class="btn btn-outline btn-sm" href="' . e($url) . '">' . icon('edit') . e($label) . '</a>';
}

// Friendly message when a list has nothing in it yet
function emptyState($text){
    return '<p class="empty-state">' . e($text) . '</p>';
}

// Number of rows in one of the app's tables (for dashboard tiles)
function countRows($dbConnect, $table){
    $allowed = ['users', 'classes', 'routines', 'time_table', 'user_class', 'user_routine'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }
    // No quotes around the name: works in both MySQL and Postgres (it is checked against the list above)
    return (int)$dbConnect->query("SELECT COUNT(*) FROM $table")->fetchColumn();
}

// ---------------------------------------------------------------------------
// LOGIN / ACCESS CONTROL
// ---------------------------------------------------------------------------

function isLoggedIn(){
    return ($_SESSION['authenticate'] ?? '') === 'yes';
}

// Stop the page unless the logged-in user has one of the given positions.
function requireRole(...$roles){
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    if (!in_array($_SESSION['position'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('You do not have permission to open this page. <a href="dashboard.php">Back to dashboard</a>');
    }
}

// Check username, password and position. On success, start a fresh logged-in session.
function validateUser($dbConnect, $username, $pwd, $position){
    if ($username === null || $pwd === null || $position === null || $username === '' || $pwd === '') {
        return false;
    }
    $stmt = $dbConnect->prepare("SELECT id, username, password, position FROM users WHERE username = :un AND position = :pst LIMIT 1");
    $stmt->execute([':un' => $username, ':pst' => $position]);
    $row = $stmt->fetch();

    if ($row && password_verify($pwd, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['username']     = $row['username'];
        $_SESSION['position']     = $row['position'];
        $_SESSION['userid']       = (int)$row['id'];
        $_SESSION['authenticate'] = 'yes';
        return true;
    }
    return false;
}

$validPositions = ['admin', 'staff', 'client'];

// ---------------------------------------------------------------------------
// USERS (admin)
// ---------------------------------------------------------------------------

function addUser($dbConnect, $username, $pwd, $position){
    $encpwd = password_hash($pwd, PASSWORD_DEFAULT);
    $query = $dbConnect->prepare("INSERT INTO users (username, password, position) VALUES (:un, :pwd, :pst)");
    return $query->execute([':un' => $username, ':pwd' => $encpwd, ':pst' => $position]);
}

function showUsersInfo($dbConnect){
    $rows = $dbConnect->query("SELECT id, username, position FROM users ORDER BY position, username")->fetchAll();
    if (!$rows) {
        echo emptyState('No users yet.');
        return;
    }
    echo '<div class="table-card"><table class="data-table">
        <thead><tr><th scope="col">Username</th><th scope="col">Position</th><th scope="col" class="actions-col">Actions</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>
            <td data-label="Username"><strong>' . e($row['username']) . '</strong></td>
            <td data-label="Position"><span class="badge badge-' . e($row['position']) . '">' . e($row['position']) . '</span></td>
            <td class="actions">' . editButton('admin_updateUser.php?id=' . (int)$row['id']) . deleteButton('admin_delUser.php', $row['id']) . '</td>
        </tr>';
    }
    echo '</tbody></table></div>';
}

// Return one column of one row, looked up by id.
function returnRowField($dbConnect, $table, $id, $fieldName){
    static $allowed = [
        'users'      => ['id', 'username', 'password', 'position'],
        'classes'    => ['id', 'class_name', 'description'],
        'routines'   => ['id', 'exercises', 'equipament', 'sets', 'reps'],
        'time_table' => ['id', 'image'],
    ];
    if (!isset($allowed[$table]) || !in_array($fieldName, $allowed[$table], true)) {
        return null;
    }
    $stmt = $dbConnect->prepare("SELECT $fieldName FROM $table WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => (int)$id]);
    $value = $stmt->fetchColumn();
    return $value === false ? null : $value;
}

function returnUsersDetails($dbConnect, $id, $fieldName){
    return returnRowField($dbConnect, 'users', $id, $fieldName);
}

// Leave the password blank to keep the current one.
function updateUsers($dbConnect, $id, $username, $password, $position){
    if ($password === null || $password === '') {
        $sql = $dbConnect->prepare("UPDATE users SET username = :un, position = :pst WHERE id = :id");
        return $sql->execute([':id' => $id, ':un' => $username, ':pst' => $position]);
    }
    $sql = $dbConnect->prepare("UPDATE users SET username = :un, password = :pwd, position = :pst WHERE id = :id");
    return $sql->execute([
        ':id'  => $id,
        ':un'  => $username,
        ':pwd' => password_hash($password, PASSWORD_DEFAULT),
        ':pst' => $position,
    ]);
}

// Deleting a user also removes their class and routine links.
function delUser($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM user_class WHERE userid = :id")->execute([':id' => $id]);
    $dbConnect->prepare("DELETE FROM user_routine WHERE userid = :id")->execute([':id' => $id]);
    $dbConnect->prepare("DELETE FROM users WHERE id = :id")->execute([':id' => $id]);
}

// ---------------------------------------------------------------------------
// CLASSES (admin)
// ---------------------------------------------------------------------------

function addClass($dbConnect, $class_name, $description){
    $query = $dbConnect->prepare("INSERT INTO classes (class_name, description) VALUES (:cn, :dsc)");
    return $query->execute([':cn' => $class_name, ':dsc' => $description]);
}

function showClassInfo($dbConnect){
    $rows = $dbConnect->query("SELECT * FROM classes ORDER BY class_name")->fetchAll();
    if (!$rows) {
        echo emptyState('No classes yet.');
        return;
    }
    echo '<div class="table-card"><table class="data-table">
        <thead><tr><th scope="col">Class</th><th scope="col">Description</th><th scope="col" class="actions-col">Actions</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>
            <td data-label="Class"><strong>' . e($row['class_name']) . '</strong></td>
            <td data-label="Description" class="muted">' . e($row['description']) . '</td>
            <td class="actions">' . editButton('admin_updateClass.php?id=' . (int)$row['id']) . deleteButton('admin_delClass.php', $row['id']) . '</td>
        </tr>';
    }
    echo '</tbody></table></div>';
}

function updateClass($dbConnect, $id, $class_name, $description){
    $sql = $dbConnect->prepare("UPDATE classes SET class_name = :cn, description = :dsc WHERE id = :id");
    return $sql->execute([':id' => $id, ':cn' => $class_name, ':dsc' => $description]);
}

function returnClassDetails($dbConnect, $id, $fieldName){
    return returnRowField($dbConnect, 'classes', $id, $fieldName);
}

function delClass($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM user_class WHERE classid = :id")->execute([':id' => $id]);
    $dbConnect->prepare("DELETE FROM classes WHERE id = :id")->execute([':id' => $id]);
}

// ---------------------------------------------------------------------------
// ROUTINES (admin + staff)
// ---------------------------------------------------------------------------

function addRoutine($dbConnect, $exercises, $equipament, $sets, $reps){
    $query = $dbConnect->prepare("INSERT INTO routines (exercises, equipament, sets, reps) VALUES (:exe, :eqp, :st, :rp)");
    return $query->execute([':exe' => $exercises, ':eqp' => $equipament, ':st' => $sets, ':rp' => $reps]);
}

function showRoutineInfo($dbConnect){
    $rows = $dbConnect->query("SELECT * FROM routines ORDER BY id")->fetchAll();
    if (!$rows) {
        echo emptyState('No routines yet.');
        return;
    }
    echo '<div class="table-card"><table class="data-table">
        <thead><tr><th scope="col">Exercises</th><th scope="col">Equipment</th><th scope="col">Sets</th><th scope="col">Reps</th><th scope="col" class="actions-col">Actions</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        echo '<tr>
            <td data-label="Exercises"><strong>' . e($row['exercises']) . '</strong></td>
            <td data-label="Equipment" class="muted">' . e($row['equipament']) . '</td>
            <td data-label="Sets">' . e($row['sets']) . '</td>
            <td data-label="Reps">' . e($row['reps']) . '</td>
            <td class="actions">' . editButton('admin_updateRoutine.php?id=' . (int)$row['id']) . deleteButton('admin_delRoutine.php', $row['id']) . '</td>
        </tr>';
    }
    echo '</tbody></table></div>';
}

function updateRoutine($dbConnect, $id, $exercises, $equipament, $sets, $reps){
    $sql = $dbConnect->prepare("UPDATE routines SET exercises = :exe, equipament = :eqp, sets = :st, reps = :rp WHERE id = :id");
    return $sql->execute([':id' => $id, ':exe' => $exercises, ':eqp' => $equipament, ':st' => $sets, ':rp' => $reps]);
}

function returnRoutineDetails($dbConnect, $id, $fieldName){
    return returnRowField($dbConnect, 'routines', $id, $fieldName);
}

function delRoutine($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM user_routine WHERE routineid = :id")->execute([':id' => $id]);
    $dbConnect->prepare("DELETE FROM routines WHERE id = :id")->execute([':id' => $id]);
}

// ---------------------------------------------------------------------------
// TIME-TABLE (admin)
// ---------------------------------------------------------------------------

// Save an uploaded image into /images. Returns the new file name, or null if it is not a valid image.
function saveUploadedImage($file){
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !isset($types[$info[2]])) {
        return null;
    }
    $name = 'timetable_' . bin2hex(random_bytes(6)) . '.' . $types[$info[2]];
    $target = __DIR__ . '/../images/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }
    return $name;
}

function addTimeTable($dbConnect, $image){
    $query = $dbConnect->prepare("INSERT INTO time_table (image) VALUES (:img)");
    return $query->execute([':img' => $image]);
}

function showTimeTableInfo($dbConnect){
    $rows = $dbConnect->query("SELECT * FROM time_table ORDER BY id")->fetchAll();
    if (!$rows) {
        echo emptyState('No timetable images yet.');
        return;
    }
    echo '<div class="card-grid">';
    foreach ($rows as $row) {
        echo '<figure class="card media-card">
            <img src="../images/' . e(basename($row['image'])) . '" alt="Timetable image" loading="lazy">
            <figcaption>
                <span class="muted">' . e($row['image']) . '</span>
                <span class="actions">' . editButton('admin_updateTimeTable.php?id=' . (int)$row['id'], 'Replace') . deleteButton('admin_delTimeTable.php', $row['id']) . '</span>
            </figcaption>
        </figure>';
    }
    echo '</div>';
}

function updateTimeTable($dbConnect, $id, $image){
    $sql = $dbConnect->prepare("UPDATE time_table SET image = :img WHERE id = :id");
    return $sql->execute([':id' => $id, ':img' => $image]);
}

function returnTimeTableDetails($dbConnect, $id, $fieldName){
    return returnRowField($dbConnect, 'time_table', $id, $fieldName);
}

function displayTimeTable($dbConnect){
    foreach ($dbConnect->query("SELECT * FROM time_table ORDER BY id") as $row) {
        echo '<img class="timetable-img" src="../images/' . e(basename($row['image'])) . '" alt="Group fitness class timetable">';
    }
}

function delTimeTable($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM time_table WHERE id = :id")->execute([':id' => $id]);
}

// ---------------------------------------------------------------------------
// LINK USERS TO CLASSES / ROUTINES (admin + staff)
// ---------------------------------------------------------------------------

function displayUser($dbConnect){
    foreach ($dbConnect->query("SELECT username, position FROM users") as $row) {
        echo '<td><h4 class="p-home">' . e($row['username']) . ' - ' . e($row['position']) . '</h4></td>';
    }
}

function displayClasses($dbConnect){
    foreach ($dbConnect->query("SELECT class_name FROM classes") as $row) {
        echo '<td><h4 class="p-home">' . e($row['class_name']) . '</h4></td>';
    }
}

function addUserClass($dbConnect, $clientid, $classid){
    $query = $dbConnect->prepare("INSERT INTO user_class (userid, classid) VALUES (:clientid, :classid)");
    return $query->execute([':clientid' => $clientid, ':classid' => $classid]);
}

function dropDownUser($dbConnect){
    echo '<select name="username" id="link-user" class="input" required>';
    foreach ($dbConnect->query("SELECT id, username, position FROM users ORDER BY username") as $row) {
        echo '<option value="' . (int)$row['id'] . '">' . e($row['username']) . ' (' . e($row['position']) . ')</option>';
    }
    echo '</select>';
}

function dropDownClass($dbConnect){
    echo '<select name="class" id="link-class" class="input" required>';
    foreach ($dbConnect->query("SELECT id, class_name FROM classes ORDER BY class_name") as $row) {
        echo '<option value="' . (int)$row['id'] . '">' . e($row['class_name']) . '</option>';
    }
    echo '</select>';
}

function displayLinkUserClass($dbConnect){
    $sql = "SELECT uc.id, u.username, c.class_name
            FROM user_class uc
            JOIN users u ON u.id = uc.userid
            JOIN classes c ON c.id = uc.classid
            ORDER BY u.username, c.class_name";
    $rows = $dbConnect->query($sql)->fetchAll();
    if (!$rows) {
        echo emptyState('Nobody is linked to a class yet.');
        return;
    }
    echo '<ul class="link-list">';
    foreach ($rows as $row) {
        echo '<li><span><strong>' . e($row['username']) . '</strong> ' . icon('arrow', 'icon icon-muted') . ' ' . e($row['class_name']) . '</span>'
            . deleteButton('admin_delLinkUserClass.php', $row['id']) . '</li>';
    }
    echo '</ul>';
}

function delLinkUserClass($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM user_class WHERE id = :id")->execute([':id' => $id]);
}

function displayRoutines($dbConnect){
    foreach ($dbConnect->query("SELECT * FROM routines") as $row) {
        echo '<td><h4 class="p-home">' . e($row['exercises']) . '<br>' . e($row['equipament']) . '<br>'
            . e($row['sets']) . '<br>' . e($row['reps']) . '</h4></td>';
    }
}

function dropDownRoutine($dbConnect){
    echo '<select name="routine" id="link-routine" class="input" required>';
    foreach ($dbConnect->query("SELECT id, exercises FROM routines ORDER BY exercises") as $row) {
        echo '<option value="' . (int)$row['id'] . '">' . e($row['exercises']) . '</option>';
    }
    echo '</select>';
}

function addUserRoutine($dbConnect, $clientid, $routineid){
    $query = $dbConnect->prepare("INSERT INTO user_routine (userid, routineid) VALUES (:clientid, :routineid)");
    return $query->execute([':clientid' => $clientid, ':routineid' => $routineid]);
}

function displayLinkUserRoutine($dbConnect){
    $sql = "SELECT ur.id, u.username, r.exercises, r.sets, r.reps
            FROM user_routine ur
            JOIN users u ON u.id = ur.userid
            JOIN routines r ON r.id = ur.routineid
            ORDER BY u.username, r.exercises";
    $rows = $dbConnect->query($sql)->fetchAll();
    if (!$rows) {
        echo emptyState('Nobody is linked to a routine yet.');
        return;
    }
    echo '<ul class="link-list">';
    foreach ($rows as $row) {
        echo '<li><span><strong>' . e($row['username']) . '</strong> ' . icon('arrow', 'icon icon-muted') . ' ' . e($row['exercises'])
            . ' <span class="muted">(' . e($row['sets']) . ' sets &times; ' . e($row['reps']) . ')</span></span>'
            . deleteButton('admin_delLinkUserRoutine.php', $row['id']) . '</li>';
    }
    echo '</ul>';
}

function delLinkUserRoutine($dbConnect, $id){
    $dbConnect->prepare("DELETE FROM user_routine WHERE id = :id")->execute([':id' => $id]);
}

// ---------------------------------------------------------------------------
// DASHBOARD: what the logged-in user is linked to
// ---------------------------------------------------------------------------

function displayLinkedUserClasses($dbConnect, $userid){
    $query = $dbConnect->prepare("SELECT c.class_name, c.description FROM user_class uc JOIN classes c ON c.id = uc.classid WHERE uc.userid = :userid ORDER BY c.class_name");
    $query->execute([':userid' => $userid]);
    $rows = $query->fetchAll();
    if (!$rows) {
        echo emptyState('No classes yet. Ask a trainer to book you in.');
        return;
    }
    echo '<ul class="item-list">';
    foreach ($rows as $row) {
        echo '<li><strong>' . e($row['class_name']) . '</strong>'
            . ($row['description'] !== '' ? '<span class="muted">' . e($row['description']) . '</span>' : '') . '</li>';
    }
    echo '</ul>';
}

function displayLinkedUserRoutine($dbConnect, $userid){
    $query = $dbConnect->prepare("SELECT r.exercises, r.equipament, r.sets, r.reps FROM user_routine ur JOIN routines r ON r.id = ur.routineid WHERE ur.userid = :userid ORDER BY r.id");
    $query->execute([':userid' => $userid]);
    $rows = $query->fetchAll();
    if (!$rows) {
        echo emptyState('No routines yet. Ask a trainer to set one up for you.');
        return;
    }
    echo '<ul class="item-list">';
    foreach ($rows as $row) {
        echo '<li><strong>' . e($row['exercises']) . '</strong>'
            . '<span class="muted">' . e($row['equipament']) . '</span>'
            . '<span class="pill">' . e($row['sets']) . ' sets &times; ' . e($row['reps']) . ' reps</span></li>';
    }
    echo '</ul>';
}
