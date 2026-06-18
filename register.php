<?php
include "db.php";

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();

    $result = $check->get_result();

    if($result->num_rows > 0){
        $message = "Email Already Exists!";
    }else{

        $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){
            $message = "Registration Successful!";
        }else{
            $message = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">

        <h2>Create Account</h2>

        <?php
        if($message != ""){
            echo "<p style='color:yellow;'>$message</p>";
        }
        ?>

        <form method="POST">

            <input type="text" name="name" placeholder="Enter Full Name" required>

            <input type="email" name="email" placeholder="Enter Email" required>

            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit" name="register">Register</button>

        </form>
        
        <br>

        <p>Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>
</div>

</body>
</html>