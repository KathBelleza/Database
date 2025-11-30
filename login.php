<?php
$conn = mysqli_connect("localhost", "root", "", "itpc2");

if (!$conn) {
    die("Connection Failed");
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

$results = mysqli_query($conn, $sql);

if (mysqli_num_rows($results) > 0) {
    echo "Success";
    exit();
} else {
    echo "Failed";
}
mysqli_close($conn);
?>