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

    //showMem();

    //MEMORY
    $id= $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $position = $_POST['position']; 
    updateUsers($dbConnect, $id, $username, $password, $position);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>action</title>
</head>
<body onload="bounce()">
    <script>
            function bounce(){
                window.location.href="admin_editUser.php";
            }
    </script>
</body>
</html>