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
    if ($validate) {
            echo '<p style="color:green;">Susccesfull login</p>'; 
        } else {
            echo '<p style="color:red;">Login failed</p>';  
     }

     //MEMORY that show the details the data selected 
     // these will return the details from specified filds of database.
     
    $id= $_POST['id'];
    $exercises = $_POST['exercises']; 
    $equipament = $_POST['equipament'];
    $sets = $_POST['sets'];
    $reps = $_POST['reps'];
    

    updateRoutine($dbConnect, $id, $exercises, $equipament, $sets, $reps);

    
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update Routines</title>
</head>
<body onload="bounce()">
    <script>
        function bounce(){
            window.location.href = "admin_editRoutine.php";
        }
    </script>
</body>
</html>