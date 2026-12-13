<?php
session_start();
include_once('../functions/functions.php');
$dbConnect = dbLink();

// The login form posts here. Check the details, then reload with a normal GET
// (so refreshing the dashboard does not resubmit the password).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isLoggedIn()) {
    $ok = validateUser(
        $dbConnect,
        trim($_POST['username'] ?? ''),
        $_POST['pwd'] ?? '',
        $_POST['position'] ?? ''
    );
    if ($ok) {
        redirect('dashboard.php');
    }
    flash('Incorrect username, password or position. Please try again.');
    redirect('login.php');
}

if (!isLoggedIn()) {
    redirect('login.php');
}

$username = $_SESSION['username'] ?? '';
$userid   = $_SESSION['userid'] ?? 0;
$position = $_SESSION['position'] ?? '';

// One dashboard tile: icon, title, count and buttons
function tile($icon, $title, $count, $countLabel, $actions){
    $buttons = '';
    foreach ($actions as [$label, $url, $style, $btnIcon]) {
        $buttons .= '<a class="btn ' . $style . ' btn-sm" href="' . e($url) . '">' . ($btnIcon ? icon($btnIcon) : '') . e($label) . '</a>';
    }
    return '<div class="card tile">
        <div class="tile-head"><span class="tile-icon">' . icon($icon) . '</span><h3>' . e($title) . '</h3></div>
        <p class="tile-count"><strong>' . (int)$count . '</strong> ' . e($countLabel) . '</p>
        <div class="tile-actions">' . $buttons . '</div>
    </div>';
}

$roleLabel = ['admin' => 'Admin', 'staff' => 'Staff / trainer', 'client' => 'Member'][$position] ?? $position;
?>
<?php pageStart('Dashboard', 'dashboard'); ?>
<?php pageHeader('Welcome, ' . $username . '!', 'Logged in as ' . $roleLabel . '.', 'Dashboard'); ?>
<section class="section">
    <div class="container">
<?php if ($position === 'admin'): ?>
        <div class="card-grid card-grid-3">
            <?php
                echo tile('users', 'Users', countRows($dbConnect, 'users'), 'accounts', [
                    ['Manage', 'admin_editUser.php', 'btn-outline', 'edit'], ['Add', 'admin_addUser.php', 'btn-primary', 'plus']]);
                echo tile('calendar', 'Classes', countRows($dbConnect, 'classes'), 'group classes', [
                    ['Manage', 'admin_editClass.php', 'btn-outline', 'edit'], ['Add', 'admin_addClass.php', 'btn-primary', 'plus']]);
                echo tile('dumbbell', 'Routines', countRows($dbConnect, 'routines'), 'workout routines', [
                    ['Manage', 'admin_editRoutine.php', 'btn-outline', 'edit'], ['Add', 'admin_addRoutine.php', 'btn-primary', 'plus']]);
                echo tile('image', 'Timetable', countRows($dbConnect, 'time_table'), 'timetable images', [
                    ['Manage', 'admin_editTimeTable.php', 'btn-outline', 'edit'], ['Add', 'admin_addTimeTable.php', 'btn-primary', 'plus']]);
                echo tile('link', 'Class bookings', countRows($dbConnect, 'user_class'), 'users linked to classes', [
                    ['Manage links', 'admin_linkUserClass.php', 'btn-outline', 'link']]);
                echo tile('link', 'Assigned routines', countRows($dbConnect, 'user_routine'), 'users linked to routines', [
                    ['Manage links', 'admin_linkUserRoutine.php', 'btn-outline', 'link']]);
            ?>
        </div>

<?php elseif ($position === 'staff'): ?>
        <div class="card-grid card-grid-3">
            <?php
                echo tile('dumbbell', 'Routines', countRows($dbConnect, 'routines'), 'workout routines', [
                    ['Manage', 'admin_editRoutine.php', 'btn-outline', 'edit'], ['Add', 'admin_addRoutine.php', 'btn-primary', 'plus']]);
                echo tile('link', 'Class bookings', countRows($dbConnect, 'user_class'), 'users linked to classes', [
                    ['Manage links', 'admin_linkUserClass.php', 'btn-outline', 'link']]);
                echo tile('link', 'Assigned routines', countRows($dbConnect, 'user_routine'), 'users linked to routines', [
                    ['Manage links', 'admin_linkUserRoutine.php', 'btn-outline', 'link']]);
            ?>
        </div>
        <div class="card-grid card-grid-2 section-gap">
            <div class="card list-card">
                <h2 class="form-title"><?php echo icon('calendar'); ?>My classes</h2>
                <?php displayLinkedUserClasses($dbConnect, $userid); ?>
            </div>
            <div class="card list-card">
                <h2 class="form-title"><?php echo icon('dumbbell'); ?>My routines</h2>
                <?php displayLinkedUserRoutine($dbConnect, $userid); ?>
            </div>
        </div>

<?php else: ?>
        <div class="card-grid card-grid-2">
            <div class="card list-card">
                <h2 class="form-title"><?php echo icon('calendar'); ?>My classes</h2>
                <?php displayLinkedUserClasses($dbConnect, $userid); ?>
                <a class="btn btn-outline btn-sm" href="time_table.php">See the timetable</a>
            </div>
            <div class="card list-card">
                <h2 class="form-title"><?php echo icon('dumbbell'); ?>My routines</h2>
                <?php displayLinkedUserRoutine($dbConnect, $userid); ?>
            </div>
        </div>
<?php endif; ?>
    </div>
</section>
<?php pageEnd(); ?>
