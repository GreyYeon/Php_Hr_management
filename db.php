<?php
    $con=mysqli_connect("localhost", "root","root");
    if(!$con){
        die("Not connect:"). mysqli_connect_error();
    }
    else{
        mysqli_select_db($con,"hrdb");
    }
?>