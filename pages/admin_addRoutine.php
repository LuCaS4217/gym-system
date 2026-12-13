<?php
    session_start();
    include_once('../functions/functions.php');
    $dbConnect = dbLink();
    if($dbConnect){
        echo '<!-- Connection established -->';
    }

   //FUNCTION TO HOLD THE LOGIN (SHOULD GO IN ALL PAGES)
    if($_SESSION['authenticate'] == 'yes'){
        $validate = true;
    } else{
        $validate = validateUser($dbConnect, $username, $pwd, $position);
    }

    // login status
    /* if ($validate) {
            echo '<p style="color:green;">Susccesfull login</p>'; 
        } else {
            echo '<p style="color:red;">Login failed</p>';  
        }  */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Add routines</title>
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
                ADD Routine
            </h1>
        </div>
        <form class="login_form" action="admin_addRoutineAction.php" method="POST">
                    <p class="p-home">ADD</p><br>     
                    <textarea type="text" name="exercises" class="ipt-form" placeholder=" Add exercises"></textarea><BR>                 
                    <input type="text" name="equipament" class="ipt-form" placeholder=" Add equipaments"><BR>
                    <input type="text" name="sets" class="ipt-form" placeholder="Add sets"><BR>
                    <input type="text" name="reps" class="ipt-form" placeholder=" Add reps"><BR>
                    <input type="submit" class="send" value="ADD">
                    
        </form>
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>
</html>