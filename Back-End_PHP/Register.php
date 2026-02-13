<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel = "stylesheet" type="text/css" 
            href="../Style-css/Validation-Messege.css" >
</head>

<body>
    
<?php

//require_once('../HTML_Page/Register.html');
require_once('../HTML_Page/RegisterPHP.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $Host = "127.0.0.1";
    $DB_username = "aiondatabase";
    $DB_password = "root";
    $DB_name = "server_46_ls";


    $Username = $Email = $Password = "";
    $Username = $_POST['name'];
    $Email = $_POST['email'];
    $Password = $_POST['password'];
    $Password = base64_encode(sha1($Password, true));
    

    $conn = new mysqli ( $Host , $DB_username , $DB_password , $DB_name );

    $changes = mysqli_query($conn , "ALTER TABLE account_data AUTO_INCREMENT = 0");

    $userQuery = mysqli_query($conn,"SELECT * FROM account_data WHERE name = '$Username' ");
    $mailQuery = mysqli_query($conn,"SELECT * FROM account_data WHERE email = '$Email' ");

    if ($conn -> connect_errno) {
        echo "Server Connection Failed" . $conn -> connect_error;
        exit();
    }
    else{
            
                    if(!isset($Username) && !isset($Email) && !isset($Password)){
                        $Username = $Email = $Password = "";
                    }

                    else if(isset($_POST['name']) && strlen($_POST['name']) == 0 ){
                        echo '<span class="Valid_Mess">Username cannot be Empty! <br></span> ';
                        exit();
                    }
                    
                    else if(isset($_POST['name']) && strlen($_POST['name']) < 8 && strlen($_POST['name']) != 0 ){
                        echo '<span class="Valid_Mess">Your Username is Weak! Must contain at least 8 characters. <br></span>';
                        exit();
                    }
                    
                    else if(mysqli_num_rows($userQuery) > 0){
                        // header("Location:../HTML_Page/Register.html");
                        echo '<span class="Valid_Mess">This Username already exist. </span>' ;
                        exit();
                    }
                    
                    else if(isset($_POST['email']) && strlen($_POST['email']) == 0 ){
                        echo '<span class="Valid_Mess">Email cannot be Empty! <br></span>';
                        exit();
                    }
                    
                    else if(isset($_POST['email']) && strlen($_POST['email']) < 8 && strlen($_POST['email']) != 0 ){
                        echo '<span class="Valid_Mess">This Email is not Valid ! <br></span>';
                        exit();
                    }
                    
                    else if(mysqli_num_rows($mailQuery) > 0){
                        // header("Location:../HTML_Page/Register.html");
                        echo '<span class="Valid_Mess">This Email already exist. </span>';
                        exit();
                    }
                    
                    else if(strlen($_POST['password']) == 0){
                        echo '<span class="Valid_Mess">Password cannot be Empty! <br></span>';
                        exit();
                    }
                    
                    else if(isset($_POST['password']) && isset($_POST['Confirm_Password']) && $_POST['password'] != $_POST['Confirm_Password']){
                        echo '<span class="Valid_Mess">Your Password is Not Confirmed! <br></span> ';
                        exit();
                    }
                    
                    else if(isset($_POST['password']) && strlen($_POST['password']) < 8 && strlen($_POST['password']) != 0 ){
                        echo '<span class="Valid_Mess">Your Password is Weak! Must contain at least 8 characters. <br></span>';
                        exit();
                    }
                
                
                    else{
                        // header("Location:../HTML_Page/Register.html");
                        // echo 'Password Confirmed! <br>';
                        // echo 'Username Confirmed! <br>';
                        // echo 'Email Confirmed! <br>';

                        $stmt = $conn->prepare("INSERT INTO account_data (name , email , password ) VALUES ( ? , ? , ? )");
                        $stmt -> bind_param("sss" , $Username , $Email , $Password );
                        $stmt -> execute();
                        echo '<span class="Valid_Mess" id="Succeed">Your account has been created successfully! <br></span>';
                        $stmt -> close();
                        $conn -> close();
                    }

                    
        }
}
?>

</body>
</html>

