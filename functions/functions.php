<?php
function dbLink(){
    $db_user = 'mri';
    $db_pass = 'password';
    $db_host = 'localhost';
    $db = 'gym';

    try{
        $db = new PDO("mysql:host=$db_host;dbname=$db", $db_user,$db_pass);
    } catch(Exception $e){
        echo "unable to access. ";
    }
    error_reporting(0);
    return $db;
}
$dbConnect = dbLink();

/* function to se the flow of connection*/
function showMem(){
        echo '<pre style="color: red;">';
        echo '<h3 style="color: red;">Post</h3>';
        print_r($_POST);
        echo '<h3 style="color: red;">Get</h3>';
        print_r($_GET);
        echo '<h3 style="color: red;">Session</h3>';
        print_r($_SESSION);
        echo '</pre>';
    }

//validate username and password function
// validation with no encription
/* function validateUser($dbConnect, $username, $pwd, $position){
    $sql = "SELECT * FROM users";
    foreach ($dbConnect->query($sql) as $row){
        if($username == $row['username'] && $pwd == $row['password'] && $position == $row['position']){
            //here is necessary to use the same of input tag from form!!!
                $_SESSION['username'] = $username;
                $_SESSION['pwd'] = $pwd;
                $_SESSION['position'] = $position;
                $_SESSION['userid'] = $row['id'];
                $_SESSION['authenticate'] = 'yes';
                return true;
            
        }
    }
    return false;
} */

// validation with encription    
function validateUser($dbConnect, $username, $pwd, $position){
    $sql = "SELECT * FROM users";
    foreach ($dbConnect->query($sql) as $row){
        if($username == $row['username'] && $pwd == password_verify($pwd,$row['password']) && $position == $row['position']){
            //here is necessary to use the same of input tag from form!!!
                $_SESSION['username'] = $username;
                $_SESSION['pwd'] = $pwd;
                $_SESSION['position'] = $position;
                $_SESSION['userid'] = $row['id'];
                $_SESSION['authenticate'] = 'yes';
                return true;
           
        }
    }
    return false;
}


//Admin Section !!!

 //ADMIN ADD USER
    // add user with no encription
    /* function addUser($dbConnect, $username, $pwd, $position){
        $q = "INSERT INTO USERS(id,username,password,position) VALUES (NULL,:un,:pwd,:pst)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":un",$username);
        $query->bindParam(":pwd",$pwd);
        $query->bindParam(":pst",$position);
        $result = $query->execute();
        return $result;

    } */
   
    //add user with encription
    function addUser($dbConnect, $username, $pwd, $position){
        $encpwd = password_hash($pwd, PASSWORD_DEFAULT);
        $q = "INSERT INTO USERS(id,username,password,position) VALUES (NULL,:un,:pwd,:pst)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":un",$username);
        $query->bindParam(":pwd",$encpwd);
        $query->bindParam(":pst",$position);
        $result = $query->execute();
        return $result;
 
    }
    

 //ADMIN EDIT AND CHECK USERS
 // here is necessary these three functions.
    function showUsersInfo($dbConnect){
        $sql = "SELECT * FROM users";
        foreach ($dbConnect->query($sql) as $row) {
            echo '
            <table class="updateTable">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Position</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>    
                <tr>
                    <td>' .$row['username']. '</td>
                    <td>' .$row['password']. '</td>
                    <td>' .$row['position']. ' </td>
                    <td> 
                    <a href="admin_updateUser.php?id=' .$row['id']. '  "> UPDATE </a>
                    <a style=" color:#FF0000;" href="admin_delUser.php?id=' .$row['id']. '  ">DELETE</a>
                    </td>
                </tr>
            </tbody>    
            </table>
            ';
        }
    }

    function returnUsersDetails($dbConnect, $id, $fieldName){
        $sql = "SELECT * FROM users";
        foreach($dbConnect->query($sql) as $row) {
            if ($id == $row['id']) {
                return $row[$fieldName];
            }
        }
    }

    function updateUsers($dbConnect, $id, $username, $password, $position){
        $sql = $dbConnect->prepare("UPDATE users SET 
         username = :un,
         password = :pwd,
         position = :pst
         WHERE id = :id");

         $sql->bindValue(':id', $id);
         $sql->bindValue(':un', $username);
         $sql->bindValue(':pwd', $password);
         $sql->bindValue(':pst', $position);

         $sql->execute();
    }

// ADMIN DELETE
    function delUser($dbConnect, $id){
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }

// ADMIN CLASSES SECTION

    //Admin add classes
    function addClass($dbConnect, $class_name, $description){
        $q = "INSERT INTO CLASSES (id,class_name,description) VALUES (NULL,:cn,:dsc)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":cn",$class_name);
        $query->bindParam(":dsc",$description);
        $result = $query->execute();
        return $result;

    }

    //ADMIN EDIT AND CHECK CLASSES
     function showClassInfo($dbConnect){
        $sql = "SELECT * FROM classes";
        foreach ($dbConnect->query($sql) as $row) {
            echo '
            <table class="updateTable">
            <thead>
                <tr>
                    <th>class_name</th>
                    <th>description</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>    
                <tr>
                    <td>' .$row['class_name']. '</td>
                    <td>' .$row['description']. '</td>
                    <td> 
                    <a href="admin_updateClass.php?id='.$row['id']. '  "> UPDATE </a>
                    <a style=" color:#FF0000;" href="admin_delClass.php?id='.$row['id']. '  ">DELETE</a>
                    </td>
                </tr>
            </tbody>    
            </table>
            ';
        }
    }

    function updateClass($dbConnect, $id, $class_name, $description){
        $sql = $dbConnect->prepare("UPDATE classes SET 
         class_name = :cn,
         description = :dsc
         WHERE id = :id");

         $sql->bindValue(':id', $id);
         $sql->bindValue(':cn', $class_name);
         $sql->bindValue(':dsc', $description);
       

         $sql->execute();
    }

    function returnClassDetails($dbConnect, $id, $fieldName){
        $sql = "SELECT * FROM classes";
        foreach($dbConnect->query($sql) as $row) {
            if ($id == $row['id']) {
                return $row[$fieldName];
            }
        }
    }

    

    //admin delete classes
    function delClass($dbConnect, $id){
        $sql = "DELETE FROM classes WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }

    //ADMIN ROUTINE SECTION
    //admin add routine
    
    function addRoutine($dbConnect,$exercises, $equipament, $sets, $reps ){
        $q = "INSERT INTO routines (id,exercises, equipament, sets, reps) VALUES (NULL,:exe,:eqp,:st,:rp)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":exe",$exercises);
        $query->bindParam(":eqp",$equipament);
        $query->bindParam(":st",$sets);
        $query->bindParam(":rp",$reps);
        $result = $query->execute();
        return $result;

    }

    //ADMIN EDIT AND CHECK USERS
 // here is necessary these three functions.
    function showRoutineInfo($dbConnect){
        $sql = "SELECT * FROM routines";
        foreach ($dbConnect->query($sql) as $row) {
            echo '
            <table class="updateTable">
            <thead>
                <tr>
                    <th>Exercises</th>
                    <th>equipament</th>
                    <th>sets</th>
                    <th>reps</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>    
                <tr>
                    <td>' .$row['exercises']. ' </td>
                    <td>' .$row['equipament']. '</td>
                    <td>' .$row['sets']. '</td>
                    <td>' .$row['reps']. ' </td>
                    <td> 
                    <a href="admin_updateRoutine.php?id=' .$row['id']. '  "> UPDATE </a>
                    <a style=" color:#FF0000;" href="admin_delRoutine.php?id=' .$row['id']. '  ">DELETE</a>
                    </td>
                </tr>
            </tbody>    
            </table>
            ';
        }
    }

    function updateRoutine($dbConnect, $id, $exercises, $equipament, $sets, $reps){
        $sql = $dbConnect->prepare("UPDATE routines SET 
         exercises = :exe,
         equipament = :eqp,
         sets = :st,
         reps = :rp
         WHERE id = :id");

         $sql->bindValue(':id', $id);
         $sql->bindValue(":exe",$exercises);
         $sql->bindValue(":eqp",$equipament);
         $sql->bindValue(":st",$sets);
         $sql->bindValue(":rp",$reps);
       
         $sql->execute();
    }

    function returnRoutineDetails($dbConnect, $id, $fieldName){
        $sql = "SELECT * FROM routines";
        foreach($dbConnect->query($sql) as $row) {
            if ($id == $row['id']) {
                return $row[$fieldName];
            }
        }
    }

     //admin delete Routines
    function delRoutine($dbConnect, $id){
        $sql = "DELETE FROM routines WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }

    //ADMIN TIME-TABLE SECTION
    // admin ADD time-table
    function addTimeTable($dbConnect, $image){
        $q = "INSERT INTO time_table (id,image) VALUES (NULL,:img)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":img",$image);
        $result = $query->execute();
        return $result;

    }

    //admin Update time table
    function showTimeTableInfo($dbConnect){
        $sql = "SELECT * FROM time_table";
        foreach ($dbConnect->query($sql) as $row) {
            echo '
            <table class="updateTable">
              
                <th>
                    
                    ' .$row['image']. '
                   
                    <a href="admin_updateTimeTable.php?id=' .$row['id']. '  "> UPDATE </a>
                    <a style=" color:#FF0000;" href="admin_delTimeTable.php?id=' .$row['id']. '  ">DELETE</a>
               </th>     
                 
            </table>
            ';
        }
    }

    function updateTimeTable($dbConnect, $id, $image){
        $sql = $dbConnect->prepare("UPDATE time_table SET 
         image = :img         
         WHERE id = :id");

         $sql->bindValue(':id', $id);
         $sql->bindValue(":img",$image);
         $sql->execute();
    }

    function returnTimeTableDetails($dbConnect, $id, $fieldName){
        $sql = "SELECT * FROM time_table";
        foreach($dbConnect->query($sql) as $row) {
            if ($id == $row['id']) {
                return $row[$fieldName];
            }
        }
    }

    //function to display Time-Table image
    function displayTimeTable($dbConnect){
        $sql = "SELECT * FROM time_table";
        foreach ($dbConnect->query($sql) as $row){
            echo '
                <img src="../images/'.$row['image'].'" alt="time-Table image">
            ';
        }
    }

    //admin delete time-table
    function delTimeTable($dbConnect, $id){
        $sql = "DELETE FROM time_table WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }

    //ADMIN LINK SECTION
    // admin link user to class
    function displayUser($dbConnect){
        $sql = "SELECT * FROM users";
        foreach ($dbConnect->query($sql) as $row) {
            
            
            echo '
                <td>
                    <h4 class="p-home">' . $row['username'] . ' - ' . $row['position'] . '</h4>
                </td>
                ';
        }
    }
    
    function displayClasses($dbConnect){
        $sql = "SELECT * FROM classes";
        foreach ($dbConnect->query($sql) as $row) {
            
            
            echo '
                <td>
                    <h4 class="p-home">' . $row['class_name'] .'</h4>
                </td>
                ';
        }
    }

    //function to link
    function addUserClass($dbConnect, $clientid, $classid){
        echo $clientid.' -- '.$classid;
        $q = "INSERT INTO user_class(id,userid,classid) VALUES (NULL,:clientid,:classid)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":clientid",$clientid);
        $query->bindParam(":classid",$classid);        
        $result = $query->execute();
        return $result;

    }

    // admin link from with dropdown

    function dropDownUser($dbConnect){
        $sql = "SELECT * FROM users";
        echo '<select name="username">';
        foreach ($dbConnect->query($sql) as $row) {
            echo '<option value="'.$row['id'].'">'.$row['username'].'</option>';
        }
        echo'</select>';
    }
    function dropDownClass($dbConnect){
        $sql = "SELECT * FROM classes";
        echo '<select name="class">';
        foreach ($dbConnect->query($sql) as $row) {
            echo '<option value="'.$row['id'].'">'.$row['class_name'].'</option>';
        }
        echo'</select>';
    }

    // display user to class table 
    function displayLinkUserClass($dbConnect){
        $sql="SELECT * FROM user_class";
        foreach ($dbConnect->query($sql) as $row) {
            $name = returnUsersDetails($dbConnect, $row['userid'], 'username');
            $class = returnClassDetails($dbConnect, $row['classid'], 'class_name');
            echo '
                <h4 class="p-home">'.$name.' attends the class: '.$class.'</h4>
                <a style=" color:#FF0000;" href="admin_delLinkUserClass.php?id=' .$row['id']. '">DELETE</a>
           ';

        }

    }

    //admin DELETE link user to class
    function delLinkUserClass($dbConnect, $id){
        $sql = "DELETE FROM user_class WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }


    // admin link user to Routine
    function displayRoutines($dbConnect){
        $sql = "SELECT * FROM routines";
        foreach ($dbConnect->query($sql) as $row) {
            
            
            echo '
                <td>
                    <h4 class="p-home">' . $row['exercises'].'<br>'.$row['equipament'].'<br>'.$row['sets'] .'<br>'.$row['reps'] .'</h4>
                </td>
                ';
        }
    }

    // admin link from with dropdown
    function dropDownRoutine($dbConnect){
        $sql = "SELECT * FROM routines";
        echo '<select name="routine">';
        foreach ($dbConnect->query($sql) as $row) {
            echo '<option value="'.$row['id'].'">'.$row['exercises'].'</option>';
        }
        echo'</select>';
    }

    //function to link
    function addUserRoutine($dbConnect, $clientid, $routineid){
        echo $clientid.' -- '.$routineid;
        $q = "INSERT INTO user_routine(id,userid,routineid) VALUES (NULL,:clientid,:routineid)";
        $query = $dbConnect->prepare($q);
        $query->bindParam(":clientid",$clientid);
        $query->bindParam(":routineid",$routineid);        
        $result = $query->execute();
        return $result;

    }

    // display user to routine table 
    function displayLinkUserRoutine($dbConnect){
        $sql="SELECT * FROM user_routine";
        foreach ($dbConnect->query($sql) as $row) {
            $name = returnUsersDetails($dbConnect, $row['userid'], 'username');
            $routine = returnRoutineDetails($dbConnect, $row['routineid'], 'exercises');
            $eqp = returnRoutineDetails($dbConnect, $row['routineid'], 'equipament');
            $st = returnRoutineDetails($dbConnect, $row['routineid'], 'sets');
            $rp = returnRoutineDetails($dbConnect, $row['routineid'], 'reps');
            echo '
                <h4 class="p-home">'.$name.' workout routine: '.$routine.' - '.$eqp.' - '.$st.' - '.$rp.'</h4>
                <a style=" color:#FF0000;" href="admin_delLinkUserRoutine.php?id=' .$row['id']. '">DELETE</a>
           ';

        }

    }

    //admin DELETE link user to routine
    function delLinkUserRoutine($dbConnect, $id){
        $sql = "DELETE FROM user_routine WHERE id = :id";
        $stmt = $dbConnect->prepare($sql);
        $stmt-> bindValue(':id', $id);
        $stmt->execute();
    }

    //function to display only classes that the user is linked
    function displayLinkedUserClasses($dbConnect, $userid){
        $sql = "SELECT * FROM user_class WHERE userid = :userid"; 
        $query = $dbConnect->prepare($sql);
        $query->bindParam(":userid", $userid);
        $query->execute();
        foreach($query as $row){
            $class = returnClassDetails($dbConnect, $row['classid'], 'class_name');
            echo '<h4 class="p-home">' .$class. '</h4>';
        }
    }

     //function to display only Routines that the user is linked
    function displayLinkedUserRoutine($dbConnect, $userid){
        
        $sql = "SELECT * FROM user_routine WHERE userid = :userid"; 
        $query = $dbConnect->prepare($sql);
        $query->bindParam(":userid", $userid);
        $query->execute();
        foreach($query as $row){
            $routine = returnRoutineDetails($dbConnect, $row['routineid'], 'exercises');
            $eqp = returnRoutineDetails($dbConnect, $row['routineid'], 'equipament');
            $st = returnRoutineDetails($dbConnect, $row['routineid'], 'sets');
            $rp = returnRoutineDetails($dbConnect, $row['routineid'], 'reps');
            echo '<h4 class="p-home"> * ' .$routine. '<br>  ' .$eqp. '<br> ' .$st. '<br> ' .$rp. '</h4>';
            
        }
    }

?>