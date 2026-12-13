<?php
    session_start();
    include_once('../functions/functions.php');
    
    /* if($dbConnect) echo '<h1 style="color: red;">connected</h1><br>'; */
   
    //showMem();

    // this is the control programing responsable logout!!!
    if($_GET['logout'] == 'logout'){
        session_unset();
        session_destroy();

        //session_unset - tell to browser remove the actual session
        //session_destroy - inform to browser to clean the cache of section.
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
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
        <div class="login_form">
            
            <h1 class="h1-banner">
                LOGOUT SECCESSFULL
            </h1>
           <!--  <h2 class="h1-home">LOGOUT SECCESSFULL!!!</h2> -->

        </div>
    </main>
   
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>