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
    $class_name = returnClassDetails($dbConnect, $id, 'class_name');
    $description = returnClassDetails($dbConnect, $id, 'description');
    if ($class_name === null) {
        redirect('admin_editClass.php');
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Update Class</title>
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
                Update class
            </h1>
        </div><br><br>
        <form class="login_form" action="admin_updateClassAction.php" method="POST">
                    <?php echo csrfField(); ?>
                    <p class="p-home">Update Class</p><br>
                    <input type="hidden" name="id" class="ipt-form" value="<?php echo $id; ?>"><BR>     
                    <input type="text" name="class_name" class="ipt-form" value="<?php echo e($class_name); ?>" required><BR>
                    <input type="text" name="description" class="ipt-form" value="<?php echo e($description); ?>"><BR><br>
                    <input type="submit" class="send" value="Update">
                    
        </form>            
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>