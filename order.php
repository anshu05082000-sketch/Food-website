<?php

    $name=$_POST['name'];
    $email=$_POST['email'];
    $number=$_POST['number'];
    $how_much=$_POST['how_much'];
    $your_order=$_POST['your_order'];
    $address=$_POST['address'];
    // connect database
    $conn=mysqli_connect('localhost','root','') or die(mysqli_error);
    // select database
    $select_db=mysqli_select_db($conn,'food-order') or die(mysqli_error);
?>