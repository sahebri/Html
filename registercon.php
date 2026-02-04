<?php
include("dbconnect.php");
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$pass=md5($password);
$sql="INSERT INTO `customer`( `name`, `email`, `password`) VALUES ('$name','$email','$pass')";
if(mysqli_query($con, $sql)){
    echo "<script>
    alert('Registration Succesfull');
    window.location.href = 'Login.php';
    </script>";
}else{
    echo"<script>
         alert('Registration failed. Please try again.');
         </script>";
}
?>