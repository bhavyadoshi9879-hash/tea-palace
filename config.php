<?php 
    $serverName="localhost";
    $username="root";
    $password="";
    $dbname="tea_palace";

    $db=new mysqli($serverName, $username, $password);
    $conn=new mysqli($serverName,$username,$password,$dbname);
    if ($conn->connect_error) {
        die("Connection failed: ".$conn->connect_error);
    }
?>