<?php
    $serverName = "localhost";
    $username = "root";
    $password = "";
    
    // Connect to MySQL server
    $db = new mysqli($serverName, $username, $password);
    
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
    }
    
    echo "Connected to MySQL server successfully!<br>";
    
    // Create database
    $createDB = "CREATE DATABASE IF NOT EXISTS `tea_palace`";
    if ($db->query($createDB)) {
        echo "Database 'tea_palace' created or already exists.<br>";
    } else {
        echo "Error creating database: " . $db->error . "<br>";
    }
    
    // Connect to the database
    $dbname = "tea_palace";
    $conn = new mysqli($serverName, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection to database failed: " . $conn->connect_error);
    }
    
    // Create tea table
    $teaTable = "CREATE TABLE IF NOT EXISTS `tea` (
        photo VARCHAR(255),
        tea_name VARCHAR(255),
        details VARCHAR(255),
        price INT(6)
    )";
    if ($conn->query($teaTable)) {
        echo "Table 'tea' created successfully.<br>";
    } else {
        echo "Error creating tea table: " . $conn->error . "<br>";
    }
    
    // Create login table
    $loginTable = "CREATE TABLE IF NOT EXISTS `login` (
        name VARCHAR(255),
        email VARCHAR(255),
        password varchar(15)
    )";
    if ($conn->query($loginTable)) {
        echo "Table 'login' created successfully.<br>";
    } else {
        echo "Error creating login table: " . $conn->error . "<br>";
    }
    
    // Create feedback table
    $feedbackTable = "CREATE TABLE IF NOT EXISTS `feedback` (
        name VARCHAR(255),
        email VARCHAR(255),
        number INT(10),
        message VARCHAR(255)
    )";
    if ($conn->query($feedbackTable)) {
        echo "Table 'feedback' created successfully.<br>";
    } else {
        echo "Error creating feedback table: " . $conn->error . "<br>";
    }
    
    // Insert tea menu items
    $teaItems = [
        ["menu-1.png", "Chai Tea", "largely depends on the ingredients used, but tends to have a spicy and sweet flavor", 30],
        ["menu-2.png", "Rooibos Tea", "Rooibos tea is cultivated exclusively in the high Cederberg Mountains of South Africa. The tea plant is known locally as the red bush plant, indicative of its vibrant red leaves.", 40],
        ["menu-3.png", "Hibiscus Tea", "Hibiscus tea is made from the vibrant petals of the hibiscus plant. Popular in the Caribbean and Hawaii, this tea is known for its magenta hue and flavor that is similar to cranberries.", 10],
        ["menu-4.png", "White Tea", "White tea is the least processed of the true teas, which include green tea, oolong tea, pu-erh tea, and black tea. It offers soft, floral flavor and a nuanced flavor profile that is perfect for experienced palettes.", 45],
        ["menu-5.png", "Peppermint Tea", "Peppermint tea is a classic tea lovers favorite. This tea is made from a variety of mint plants and offers a refreshing tea drinking experience.", 15],
        ["menu-6.png", "Butterfly Pea Flower Tea", "Butterfly pea flower tea is a Thai tea that changes color when elements are added to the brew. The tea is made from petals of the butterfly pea flower plant and brews into a deep blue hue.", 50]
    ];
    
    $inserted = 0;
    foreach ($teaItems as $item) {
        list($photo, $tea_name, $details, $price) = $item;
        $sql = "INSERT INTO `tea` (`photo`, `tea_name`, `details`, `price`) VALUES ('$photo', '$tea_name', '$details', $price)";
        if ($conn->query($sql)) {
            $inserted++;
        }
    }
    
    echo "<br>Inserted $inserted tea items into the database.<br>";
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "You can now access your Tea Palace application at <a href='http://localhost:8000'>http://localhost:8000</a>";
?>
