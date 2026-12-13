<?php
session_start();
include_once('../functions/functions.php');

//showMem();

$dbConnect = dbLink();
if ($dbConnect){
  // echo "connection established.";
};

//POST_MEMORY
$username = $_POST['username'];   
$pwd = $_POST['pwd'];  
$position = $_POST['position'];  


//validate username and password!!
if($_SESSION['authenticate'] != 'yes'){
    if($_SESSION['username'] != NULL){
        $username = $SESSION['username'];
        $pwd = $SESSION['pwd'];

        // Find user position
        switch ($_SESSION['position']) {
            case 'admin':
                $position = 'admin';
                break;
            case 'staff':
                $position = 'staff';
                break;
            case 'client':
                $position = 'client';
                break;
        }
      
    } else {
        $username = $_POST['username'];
        $pwd = $_POST['pwd'];       
        $position = $_POST['position'];
    }

    $validate = validateUser($dbConnect, $username, $pwd, $position);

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

 // memory
$username = $_SESSION['username'];
$userid = $_SESSION['userid'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
                Dashboard
            </h1>
        </div>

        <!-- users navigation -->
        <?php
            if($_SESSION['authenticate'] == 'yes'){
                switch($_SESSION['position']){

                    /* Here show whatever you want to the ADMIN*/
                    case 'admin':
                        echo '
                            <h3 class="hdash"> Welcome ' .$username.'!</h3>
                            <div class="equip_box">
                                <div class="dashlist">
                                    
                                    <h4 class="subh">Users</h4><br>
                                    <a href="admin_addUser.php" class="dash-btn">ADD</a><br>
                                    <a href="admin_editUser.php" class="dash-btn">EDIT</a><br>
                                    <a href="admin_delUser.php" class="dash-btn">DELETE</a><br><br>
                                    
                                    <h4 class="subh">Classes</h4><br>
                                    <a href="admin_addclass.php" class="dash-btn">ADD</a><br>
                                    <a href="admin_editClass.php" class="dash-btn">EDIT</a><br>
                                    <a href="admin_delClass.php" class="dash-btn">DELETE</a><br><br>

                                </div>
                                
                                <div class="dashlist">
                                    <h4 class="subh">Routine</h4><br>
                                    <a href="admin_addRoutine.php" class="dash-btn">ADD</a><br>
                                    <a href="admin_editRoutine.php" class="dash-btn">EDIT</a><br>
                                    <a href="admin_delRoutine.php" class="dash-btn">DELETE</a><br><br>
                                    
                                    <h4 class="subh">Time-Table</h4><br>
                                    <a href="admin_addTimeTable.php" class="dash-btn">ADD</a><br>
                                    <a href="admin_editTimeTable.php" class="dash-btn">EDIT</a><br>
                                    <a href="admin_editTimeTable.php" class="dash-btn">DELETE</a><br><br>

                                </div>

                                <div class="dashlist_two">
                                    <h4 class="subh">Link User to Classes</h4><br>
                                    <a href="admin_linkUserClass.php" class="dash-btn">LINK</a><br>
                                    <a href="admin_linkUserClass.php" class="dash-btn">DELETE</a><br><br>
                                </div>

                                <div class="dashlist_two">                        
                                    <h4 class="subh">Link User to Routine</h4><br>
                                    <a href="admin_linkUserRoutine.php" class="dash-btn">LINK</a><br>
                                    <a href="admin_linkUserRoutine.php" class="dash-btn">DELETE</a><br><br>
                                </div>
                            </div>

                           
                        
                        ';
                    break;

                    /* Here show whatever you want to the STAFF*/
                    case 'staff':
                        echo '
                            <h3 class="hdash"> Welcome ' .$username.'!</h3>
                            <div class="equip_box">
                                                                
                                 <div class="dashlist_two">                        
                                    <h4 class="subh">Link User to Routine</h4><br>
                                        <a href="admin_linkUserRoutine.php" class="dash-btn">LINK</a><br>
                                        <a href="admin_linkUserRoutine.php" class="dash-btn">DELETE</a><br><br>
                                                                                 
                                </div>
                                <div class="dashlist_two">
                                    <h4 class="subh">Link User to Classes</h4><br>
                                    <a href="admin_linkUserClass.php" class="dash-btn">LINK</a><br>
                                    <a href="admin_linkUserClass.php" class="dash-btn">DELETE</a><br><br>
                                </div>
                                <div class="dashlist_two">                        
                                    <h4 class="subh">'.$username.' Classes</h4><br>';
                                            displayLinkedUserClasses($dbConnect, $userid);
                                    
                            echo ' </div>
                                  
                                <div class="dashlist">
                                    <h4 class="subh">Routine</h4><br>
                                    <a href="admin_addRoutine.php" class="dash-btn">ADD</a><br>
                                    <a href="admin_editRoutine.php" class="dash-btn">EDIT</a><br>
                                    <a href="admin_delRoutine.php" class="dash-btn">DELETE</a><br><br>
                                </div>    
                        
                            ';
                            
                    break;

                    //* Here show whatever you want to the CLIENT*/
                    case 'client':
                        echo '
                            <h3 class="hdash"> Welcome ' .$username.'!</h3>
                            <div class="equip_box">
                                                                
                                
                                <div class="dashlist_two">                        
                                    <h4 class="subh">'.$username.' Classes</h4><br>';
                                    
                                        displayLinkedUserClasses($dbConnect, $userid);
                                    
                        echo ' </div>
                                <div class="dashlist">                        
                                        <h4 class="subh">'.$username.' Routines</h4><br>';
                                        
                                            displayLinkedUserRoutine($dbConnect, $userid);
                                        
                        echo ' </div>
                        ';    
                    break;

                    default:
                    echo 'Anonymus access';
                }
            }else{
                echo '
                    <div class="banner_boxTwo">
                        <h1 class="h1-banner">
                            Incorrect Username or Password!!
                        </h1>
                    </div>
                ';
            }            
        ?>    
   </main>
   <footer>
        <img class="f_Logo" src="../images/footerlogo.png" alt="footer logo">
    </footer> 
</body>
</html>