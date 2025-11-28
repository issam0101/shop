<?php
session_start();
if(empty($_SESSION['admin_logged'])) { header("Location: login.php"); exit; }

include ('config.php');

if(!isset($_GET['id'])) die("Missing ID!");

$id = intval($_GET['id']);
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if(!$p) die("Product not found!");

for($i=1;$i<=3;$i++){
    $img = $p["image$i"];
    if(!empty($img) && file_exists($img)){
        unlink($img);
    }
}

mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: admin_panel.php");
exit;
