<?php
// run once in browser to create admin user, then delete this file for security
if(!$conn) die("DB connect error");
include ('config.php');

$username = "admin";
$password_plain = "ayoub123"; // غيّرها بعد الإنشاء
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins(username, password) VALUES(?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password_hash);
if(mysqli_stmt_execute($stmt)){
    echo "Admin created: username = $username , password = $password_plain";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
