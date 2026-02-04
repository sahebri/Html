<?php
$hostname="localhost";
$username="root";
$password="";
$dbname="rest";
$con = mysqli_connect($hostname,$username,$password,$dbname);

if (mysqli_connect_error())
{
    echo mysqli_connect_error() ;
    exit;
}
?>