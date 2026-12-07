<?php include("../views/res/navbar.php");
require_once "../db/dbconnect.php";

$email = $_POST['email'];
$fn = $_POST['firstname'];
$ln = $_POST['lastname'];
$pass = $_POST['password'];
$cpass = $_POST['Cpassword'];

$sql = "INSERT INTO account (email, firstname, lastname, password, cpassword)
        VALUES ('$email', '$fn', '$ln', '$pass', '$cpass')";
        
   $con->query($sql);
   $con->close();
  
header("location:../login.php");
?>