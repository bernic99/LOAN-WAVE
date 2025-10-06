<?php  
//db connection
 // Store to database
        $conn = new mysqli("localhost", "master", "newday56", "loan_wave");
//check if connection is successful
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }




?>