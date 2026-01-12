<?php
require_once "config.php";


if(isset($_POST["register_btn"])){
    
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"]; 

    
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    
    if($stmt = $conn->prepare($sql)){
        $stmt->bind_param("sss", $param_username, $param_email, $param_password);
        
        $param_username = $username;
        $param_email = $email;
        
        $param_password = password_hash($password, PASSWORD_DEFAULT); 
        
        if($stmt->execute()){
         
            header("location: login.html?status=success_reg");
        } else{
            
            if ($conn->errno == 1062) {
                echo "<p class='error'>Error: This username or email is already taken.</p>";
            } else {
                echo "Oops! Something went wrong. Please try again later. " . $stmt->error;
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>
<p><a href="register.html">Go back to registration</a></p>