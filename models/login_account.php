<?php
session_start();
require_once "../db/dbconnect.php";

$email = $_POST['email'];
$pass  = $_POST['password'];

$sql = "SELECT * FROM account WHERE email='$email' AND password='$pass'";

$result=$con->query($sql);

if(mysqli_num_rows($result)==1){
    $row=mysqli_fetch_assoc($result);
    $_SESSION['aid'] = $row['a_id'];
    $_SESSION['firstname'] = $row['firstname'];
    $_SESSION['lastname'] = $row['lastname'];
    $_SESSION['password'] = $row['password'];  
    $_SESSION['email'] = $row ['email'];
    +
    header("location:../profile.php");
}
else {
    header("location:../login.php?err=1");
}
$con->close();