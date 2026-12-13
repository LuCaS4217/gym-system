<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;


     //MEMORY that show the details the data selected 
     // these will return the details from specified filds of database.
    $id = (int)($_GET['id'] ?? 0);
    $exercises= returnRoutineDetails($dbConnect, $id, 'exercises');
    $equipament = returnRoutineDetails($dbConnect, $id, 'equipament');
    $sets = returnRoutineDetails($dbConnect, $id, 'sets');
    $reps = returnRoutineDetails($dbConnect, $id, 'reps');
    if ($exercises === null) {
        redirect('admin_editRoutine.php');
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
                Update Routine
            </h1>
        </div><br><br>
        <form class="login_form" action="admin_updateRoutineAction.php" method="POST">
                    <?php echo csrfField(); ?>
                    <p class="p-home">Update Routine</p><br>
                    <input type="hidden" name="id" class="ipt-form" value="<?php echo $id; ?>"><BR>     
                    <textarea name="exercises" class="ipt-form" required><?php echo e($exercises); ?></textarea><BR><br>
                    <input type="text" name="equipament" class="ipt-form" value="<?php echo e($equipament); ?>"><BR>
                    <input type="text" name="sets" class="ipt-form" value="<?php echo e($sets); ?>"><BR>
                    <input type="text" name="reps" class="ipt-form" value="<?php echo e($reps); ?>"><BR><br>
                    <input type="submit" class="send" value="Update">
                    
        </form>            
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>