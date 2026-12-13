<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();

    // Only logged-in users with the right position can open this page
    requireRole('admin', 'staff');
    $validate = true;


     
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin link user to Routine</title>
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
                Link User to Class
            </h1>
        </div>
        <div class="dashlist">
                                    
            <h4 class="subh">Users</h4><br>
            <?php
                displayUser($dbConnect);
            ?>

        </div>
                            
            <form class="dashlist" action="admin_linkUserRoutineAction.php" method="POST">
                    <?php echo csrfField(); ?>
                    <p class="p-home">LINK</p><br>                     
                    <?php 
                        echo '<h4 class="subh">Users</h4><br> ';
                        dropDownUser($dbConnect);
                        echo '<br><br> <h4 class="subh">Routines</h4><br>';
                        dropDownRoutine($dbConnect);
                        echo '<br><br>';
                    ?>    
                    <input type="submit" class="send" value="Link">
                    
            </form>

        
        <div class="dashlist">
                                    
            <h4 class="subh">Routines</h4><br>
            <?php
                displayRoutines($dbConnect)
            ?>
            

        </div>
        <div class="dashlist">
                                    
            <h4 class="subh">Links</h4>
            
            <?php 
                displayLinkUserRoutine($dbConnect);
            ?>

        </div>
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>