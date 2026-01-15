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
$dbname = "app_database";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
mysqli_set_charset($conn, "utf8");
$sql = "CREATE TABLE Aithousa (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
name VARCHAR(30) NOT NULL,
movie VARCHAR(30),
moviedate DATE,
movietime TIME,
open BOOLEAN
)";
if ($conn->query($sql) === TRUE) {
    echo "Table Aithousa created successfully";
} else {    echo "Error creating table: " . $conn->error; } $conn->close(); ?>
