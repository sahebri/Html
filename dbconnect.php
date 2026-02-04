<?php

$con = mysqli_connect("localhost","root","","rest");

if (mysqli_connect_error())
{
    echo mysqli_connect_error() ;
    exit;
}
?>