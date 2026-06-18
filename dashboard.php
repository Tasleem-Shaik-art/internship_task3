<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

<style>
.dashboard{
    width:450px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    border-radius:20px;
    padding:40px;
    text-align:center;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

.dashboard h1{
    margin-bottom:15px;
    font-size:32px;
}

.dashboard h2{
    margin:20px 0;
    color:#00e5ff;
}

.dashboard p{
    font-size:18px;
    margin-bottom:30px;
}

.logout-btn{
    display:inline-block;
    padding:12px 30px;
    background:#ff3b30;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:18px;
    transition:0.3s;
}

.logout-btn:hover{
    background:#d63031;
}
</style>

</head>

<body>

<div class="container">

    <div class="dashboard">

        <h1>🎉 Welcome</h1>

        <h2><?php echo $_SESSION['user']; ?></h2>

        <p><strong>Role:</strong> <?php echo $_SESSION['role']; ?></p>

        <p>You have successfully logged into the Security Enhancement System.</p>

        <a href="logout.php" class="logout-btn">Logout</a>

    </div>

</div>

</body>
</html>