<?php
    include"config.php";
    
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $name = $_POST['name'];
        $number = $_POST['number'];
        $message = $_POST['message'];

        $sql="INSERT INTO `feedback` VALUES ('$name','$email','$number','$message')";
        $result=$conn->query($sql);
    }

    // if ($_SERVER['REQUEST_METHOD'] == 'GET')
        include 'index.php';
        exit;
?>