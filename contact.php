<!-- <?php
$conn = mysqli_connect("sql301.infinityfree.com", "if0_40530061", "otY8pkAnv6", "if0_40530061_shop2026");

if(isset($_POST['send'])){
    $name = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO messages(fullname,phone,address,message) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$name,$phone,$address,$msg);
    $stmt->execute();

    echo "<script>alert('Message sent!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3>Contact Us</h3>
    <form method="POST" class="card p-4">
        <input class="form-control mb-3" name="fullname" placeholder="Full Name" required>
        <input class="form-control mb-3" name="phone" placeholder="Phone Number" required>
        <input class="form-control mb-3" name="address" placeholder="Address" required>
        <button class="btn btn-primary w-100" name="send">Send</button>
    </form>
</div>

</body>
</html> -->
