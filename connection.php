<?php
    // Database connection details
    $servername = "localhost"; // Server (localhost in this case)
    $username = "da";          // Database username
    $password = "da123456";     // Database password
    $dbname = "hmsp";           // Database name

    // Create connection
    $database = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($database->connect_error) {
        die("Connection failed: " . $database->connect_error);
    } else {
        echo "Connected successfully";
    }
?>
