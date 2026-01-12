<?php

session_start();

require_once "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Result</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <div class="container">
        <?php
        $username = $password = "";

    
        if(isset($_POST["login_btn"])){
            
            $username = trim($_POST["username"]);
            $password = $_POST["password"];

           
            $sql = "SELECT id, username, password FROM users WHERE username = ?";
            
            if($stmt = $conn->prepare($sql)){
                $stmt->bind_param("s", $param_username);
                $param_username = $username;
                
                if($stmt->execute()){
                    $stmt->store_result();
                    
                    if($stmt->num_rows == 1){                    
                        $stmt->bind_result($id, $username, $hashed_password);
                        if($stmt->fetch()){
                         
                       
                        if(password_verify($password, $hashed_password)){
    
   
                             session_regenerate_id(true); 
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            

                               
                                header("location: welcome.php");
                                exit;
                            } else{
                               
                                echo "<h2>Login Failed</h2>";
                                echo "<p class='error'>The password you entered was not valid.</p>";
                            }
                        }
                    } else{
                       
                        echo "<h2>Login Failed</h2>";
                        echo "<p class='error'>No account found with that username.</p>";
                    }
                } else{
                    echo "<h2>System Error</h2>";
                    echo "<p class='error'>Oops! Something went wrong. Please try again later. " . $stmt->error . "</p>";
                }
                $stmt->close();
            }
            $conn->close();
        } else {
          
            echo "<h2>Access Denied</h2>";
            echo "<p class='error'>Please use the login form to access this page.</p>";
        }
        ?>

        <p class="mt-20"><a href="login.html">Go back to login</a></p>
    </div>
</body>
</html>