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
    <title>About</title>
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
                About
            </h1>
        </div>
        <div class="abt_box">
            <div class="p-abt">
                Bull Power makes you feel welcome & gives you the results you expect at an affordable price!
                Bull Power has plenty of room and a great atmosphere. Unlike other Gold Coast Gym’s, we wont make
                you feel self conscious or out of place. Our friendly staff, personal trainers and members are what help
                make us one of the best Health Club.

                Bull Power specialises in weight loss, body shaping, body building and general fitness. Enjoy our
                fully equipped gym in air conditioned comfort, beautiful natural light, equipped with state-of-the-art
                equipment and plenty of Group Fitness classes to choose from
            </div>
            <!-- <img class="abt-img" src="../images/about_section.jpg" alt="woman trainning"> -->
            <div class="p-abt">
                We provide the latest strength and functional fitness machines. With a broad selection of easy to use
                equipment, our cardio zone is awesome; with Soft Deck Treadmills, Cross Trainers, Steppers, Rowers,
                Seated & Upright Bikes. As you can see, at Bull Power Health Club, we cater for all lifestyles and fitness
                levels.
            </div>
            <img class="abt-img" src="../images/about_section.jpg" alt="woman trainning">
        </div>
        
    </main>
    <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer>
</body>

</html>