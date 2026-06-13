<?php


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $host = "localhost";
    $username = "root"; 
    
    $password = "admin@123"; 
    
    $database = "factory_inventory";

    // Attempt the connection
    $conn = new mysqli($host, $username, $password, $database);
    
} catch (mysqli_sql_exception $e) {
    // If it fails, print the exact error to the screen
    die("<h2>🚨 DATABASE CONNECTION FAILED:</h2> <p style='color:red; font-size:18px;'>" . $e->getMessage() . "</p>");
}
?>