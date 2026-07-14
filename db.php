<?php
    $serverName="localhost";
    $username="root";
    $password="";
    
    $db=new mysqli($serverName, $username, $password);
    
    $createDB = "CREATE DATABASE `tea_palace`";
    $db->query($createDB);

    $dbname="tea_palace";
    $conn=new mysqli($serverName,$username,$password,$dbname);
    
    $teaTable = "CREATE TABLE `tea` (photo VARCHAR(255), tea_name VARCHAR(255), details VARCHAR(255), price INT(6))";
    $loginTable = "CREATE TABLE `login` (name VARCHAR(255), email VARCHAR(255), password varchar(15))";
    $feedbackTable = "CREATE TABLE `feedback` (name VARCHAR(255), email VARCHAR(255), number INT(10), message VARCHAR(255))";
    $conn->query($teaTable);
    $conn->query($loginTable);
    $conn->query($feedbackTable);
    
    $intea1 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-1.png', 'Chai Tea', 'largely depends on the ingredients used, but tends to have a spicy and sweet flavor', 30)";
    $conn->query($intea1);
    $intea2 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-2.png', 'Rooibos Tea', 'Rooibos tea is cultivated exclusively in the high Cederberg Mountains of South Africa. The tea plant is known locally as the red bush plant, indicative of its vibrant red leaves.', 40)";
    $conn->query($intea2);
    $intea3 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-3.png', 'Hibiscus Tea', 'Hibiscus tea is made from the vibrant petals of the hibiscus plant. Popular in the Caribbean and Hawaii, this tea is known for its magenta hue and flavor that is similar to cranberries.', 10)";
    $conn->query($intea3);
    $intea4 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-4.png', 'White Tea', 'White tea is the least processed of the true teas, which include green tea, oolong tea, pu-erh tea, and black tea. It offers soft, floral flavor and a nuanced flavor profile that is perfect for experienced palettes.', 45)";
    $conn->query($intea4);
    $intea5 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-5.png', 'Peppermint Tea', 'Peppermint tea is a classic tea lovers favorite. This tea is made from a variety of mint plants and offers a refreshing tea drinking experience.', 15)";
    $conn->query($intea5);
    $intea6 = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('menu-6.png', 'Butterfly Pea Flower Tea', 'Butterfly pea flower tea is a Thai tea that changes color when elements are added to the brew. The tea is made from petals of the butterfly pea flower plant and brews into a deep blue hue.', 50)";
    $conn->query($intea6);

?>