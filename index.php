<?php
    session_start();
    include_once('functions/functions.php');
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
        } */ 
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <div class="nav">
            <div class="logo_box">
                <a href="index.php"><img class="logpic" src="images/Logo2.png" alt="logo image"></a>
                
            </div>
            <div class="nav">
                <a href="pages/about.php" class="nav_btn">About</a>
                <a href="pages/equipament.php" class="nav_btn">Equipament</a>
                <a href="pages/time_table.php" class="nav_btn">Time-Table</a>
                <a href="pages/contact.php" class="nav_btn">Contact</a>
                <?php
                    if($validate){
                        echo '<a href="pages/logout.php?logout=logout" class="nav_btn">Logout</a>';
                        echo '<a href="pages/dashboard.php" class="nav_btn">dashboard</a>';
                    }else{
                        echo '<a href="pages/login.php" class="nav_btn">Login</a>';
                    }
                ?>
            </div>
        </div>
    </header>
    <main>
        <div class="banner_box">
            <h1 class="h1-banner">
                Build your body
            </h1>
        </div>
        <div class="box">
            <!-- <div class="inner-Box"> -->
                <img class="inner-img" src="./images/peck-deck-5.jpg" alt="a man doing pack deck">
            <!-- </div> -->
            <div class="inner-Box">
                <h1 class="h1-home">Power Bull Gym</h1>
                <p class="p-home">
                    The best gym on the Gold Coast having. Enjoy affordable Memberships
                    and a friendly vibe from $9.95 per week; Includes free Group Fitness Classes, heaps of new equipment and
                    free parking 20 metres from the entrance! Open 24 hours a day!
                </p>
            </div>
        </div>
    </main>
    <footer>
        <img class="f_Logo" src="images/footerlogo.png" alt="footer logo">
    </footer>

</body>

</html>