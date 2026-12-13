<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin');
    $validate = true;


     //MEMORY that show the details the data selected 
     // these will return the details from specified filds of database.
    $id = (int)($_GET['id'] ?? 0);
    $username = returnUsersDetails($dbConnect, $id, 'username');
    $position = returnUsersDetails($dbConnect, $id, 'position');
    if ($username === null) {
        redirect('admin_editUser.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Update User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="nav">
            <div class="logo_box">
                <a href="../index.php"><img class="logpic" src="../images/Logo2.png" alt="logo image"></a>
            </div>
            <div class="nav">
                <a href="about.php" class="nav_btn">About</a>
                <a href="equipament.php" class="nav_btn">Equipament</a>
                <a href="time_table.php" class="nav_btn">Time-Table</a>
                <a href="contact.php" class="nav_btn">Contact</a>
                <?php
                    if($validate){
                        echo '<a href="logout.php?logout=logout" class="nav_btn">Logout</a>';
                        echo '<a href="dashboard.php" class="nav_btn">dashboard</a>';
                    }else{
                        echo '<a href="login.php" class="nav_btn">Login</a>';
                    }
                ?>
            </div>
        </div>
    </header>
    <main>
        <div class="banner_box">
            <h1 class="h1-banner">
                Update User
            </h1>
        </div><br><br>
        <form class="login_form" action="admin_updateAction.php" method="POST">
                    <?php echo csrfField(); ?>
                    <p class="p-home">Update</p><br>
                    <input type="hidden" name="id" class="ipt-form" value="<?php echo $id; ?>"><BR>     
                    <input type="text" name="username" class="ipt-form" value="<?php echo e($username); ?>" required><BR>
                    <input type="password" name="password" class="ipt-form" placeholder="New password (optional)" title="Leave blank to keep the current password" autocomplete="new-password"><BR><br>
                    <select name="position">
                        <option value="admin" <?php echo $position === 'admin' ? 'selected' : ''; ?>>admin</option>
                        <option value="client" <?php echo $position === 'client' ? 'selected' : ''; ?>>client</option>
                        <option value="staff" <?php echo $position === 'staff' ? 'selected' : ''; ?>>Staff</option>
                    </select>
                    <input type="submit" class="send" value="Update">
                    
        </form>            
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>