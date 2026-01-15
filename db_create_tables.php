<?php
$servername = "localhost";
$username = "root";
$password = "";
$conn = new mysqli($servername, $username, $password);
// Έλεγχος connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}  
echo "Connected successfully"; 
$sql = "CREATE DATABASE app_database";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully";
} else {    echo "Error creating database: " . $conn->error; }
$conn->close();
$dbname = "app_database";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
mysqli_set_charset($conn, "utf8");
$sql = "CREATE TABLE Customers (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
firstname VARCHAR(30) NOT NULL,
lastname VARCHAR(30) NOT NULL,
email VARCHAR(50),
username VARCHAR(30),
passcode VARCHAR(20),
mobile BIGINT,
birthdate DATE
)";
if ($conn->query($sql) === TRUE) {
    echo "Table Employees created successfully";
} else {    echo "Error creating table: " . $conn->error; } $conn->close(); ?>
