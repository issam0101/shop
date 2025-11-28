<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
include ('config.php');


if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? AND password=?");
    $stmt->bind_param("ss",$user,$pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user'] = $user;
        header("Location: admin_panel.php");
        exit;
    } else {
        $error = "Wrong username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animated Form Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="container">
    <i style="--clr: #ce4b0e;"></i>
    <i style="--clr: #ffffff;"></i>
    <i style="--clr: #056e13;"></i>

    <div class="login">
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form action="" method="POST">
            <center>
            <h2>Login Form</h2>
            </center>
            <br>

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
            </div>
  <br>
            <div class="input-box">
                <input type="password" name="password" placeholder="Enter Password" id="password" required>
            </div>
            <br>

            <div class="input-box">
                <input type="submit" name="login" value="Login">
            </div>
        </form>
    </div>
</div>

</body>
</html>

