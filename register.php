<!DOCTYPE HTML>  
<html>
<head>
<style>
.error {color: #FF0000;}
</style>
</head>
<body>  

<?php
// define variables and set to empty values
$nameErr = $emailErr = $genderErr = $websiteErr = "";
$mobile=$bdate = $sentence = $result = $lname = $fname = $gender = $comment = $website = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myDB1";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8");
  if (empty($_POST["fname"]) || empty($_POST["lname"])) {
    $nameErr = "First Name and last password are required";
  } else {
    $lname = test_input($_POST["lname"]);
	$fname = test_input($_POST["fname"]);
	$email = $_POST["email"];
	$bdate = $_POST["bdate"];
	$mobile = $_POST["mobile"];
	 $sql = "INSERT INTO Employees (firstname, lastname, email, mobile, birthdate)
VALUES ('$fname', '$lname', '$email', '$mobile', '$bdate')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
	$sentence = $fname. " ".$lname. " ". $email;
} 
else {    echo "Error: " . $sql . "<br>" . $conn->error; }
  }
    
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

<h2>Add new customer</h2>
<p><span class="error">* required field</span></p>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">  
  Last Name: <input type="text" name="lname" >
  <span class="error">* <?php echo $nameErr;?></span>
  <br><br>
  First Name: <input type="text" name="fname">
  <span class="error">* <?php echo $emailErr;?></span>
  <br><br>
  e-mail: <input type="text" name="email">
  <br><br>
  mobile phone: <input type="number" name="mobile">
  <br><br>
  birth date: <input type="date" name="bdate">
  <br><br>
  <input type="submit" name="submit" value="Add">
<br>  
</form>

<?php
echo "<h2>Your Input:</h2>";
//echo $name;
echo "<br>";
//$row = $result->fetch_assoc();
//echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
echo $sentence;
?>

</body>
</html>