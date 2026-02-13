<?php
    $Host = "localhost";
    $DB_username = "aiondatabase";
    $DB_password = "root";
    $DB_name = "nextgen_retail_account";
    
    $conn = new mysqli("$Host","$DB_username","$DB_password","$DB_name");
    
    if ($conn -> connect_errno) {
        echo "Failed to connect to MySQL: " . $conn -> connect_error;
        exit();
      }
    else{
        echo "Welcome";
    }
    
    // if(isset($_POST['Username']) && isset($POST_['Password']))
    //     $Username = $_POST['Username'];
    //     $Password = $_POST["Password"];
    
?>