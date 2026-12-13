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
    <title>Time Table</title>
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
        <div class="time_box">
            <?php
                displayTimeTable($dbConnect);   
            ?>
            <br><br>        
            <!-- <img src="../images/timetable.png" alt="time table image"><br><br> -->
            <h1 class="h1-home">FITBLAST</h1>
            <p class="p-home">
                This class focuses on multiple stations dedicated to specific areas of the body (i.e., shoulders, core,
                glutes) giving you maximum burn in a short amount of time!
            </p><br><br>
            <h1 class="h1-home">ZUMBA</h1>
            <p class="p-home">
                Zumba Fitness is a Latin-inspired cardio-dance workout that uses music and choreographed steps to form a
                fitness party atmosphere. While many of the types of dance and music featured in the program are Latin
                American inspired, classes can also contain everything from jazz to African beats to country to hip-hop
                and pop.
            </p><br><br>
            <h1 class="h1-home">HIIT & SLIM</h1>
            <p class="p-home">
                Each exercise in each HIIT workout lasts only four minutes, but it’s likely to be one of the longest
                four minutes you’ve ever endured.<br>

                HIIT is great to get a quick workout in if you’re short on time, you need to switch up your routine, or
                you want improve endurance and speed. Incorporate this type of workout into your fitness routine and
                produce results.
            </p><br><br>
            <h1 class="h1-home">YOGA</h1>
            <p class="p-home">
                Yoga cultivates health and wellbeing (physical, emotional, mental and social) through the regular
                practice of a range of many different techniques, including postures and movement, breath awareness and
                breathing exercises, relaxation and concentration, self-inquiry and meditation.<br>

                Yoga is an approach to life that values appropriate effort, based on balance and harmony, within each
                person and with each other.
            </p><br><br>
        </div>
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>

</html>