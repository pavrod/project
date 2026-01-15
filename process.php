<?php
session_start();
$_SESSION["username"] = "";
?>
<!DOCTYPE HTML>  
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #333;
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

li a:hover:not(.active) {
  background-color: #111;
}

.active {
  background-color: #04AA6D;
}

.error {color: #FF0000;}
</style>
</head>
<body>  

<?php
// define variables and set to empty values
$nameErr = $emailErr = $genderErr = $websiteErr = "";
$sentence = $result = $name = $passwd = $gender = $comment = $website = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8");
  if (empty($_POST["name"]) || empty($_POST["password"])) {
    echo "Name and password are required", "</br>";
	header("refresh:5;url = http://localhost/site/form_loginn.php");
  } else {
    $name = test_input($_POST["name"]);
	$passwd = $_POST["password"];
	if (($name == "admin") && ($passwd == "1234")) { 
	$_SESSION["username"] = $name;
         echo "Welcome! " ,$_SESSION["username"]; ?>
		<ul>
  <li><a class="active" href="#home">Home</a></li>
  <li><a href="#reservations">Κρατήσεις</a></li>
  <li><a href="#edit">Διαχείριση θεαμάτων</a></li>
  <li><a href="#Πληροφορίες">About</a></li>
</ul>
<?php
	} else{
	 $sql = "SELECT id, firstname, lastname FROM Customers WHERE username = '$name' and passcode = '$passwd'";
      $result = $conn->query($sql);
      $row = $result->fetch_assoc();
      //$active = $row['active'];
      
      //$count = mysqli_num_rows($result);
	  if ($result->num_rows > 0) {
		 $_SESSION["username"] = $name;
         echo "Welcome! " ,$_SESSION["username"]; ?>
		 <ul>
  <li><a class="active" href="#home">Home</a></li>
  <li><a href="#reserv">Κράτηση</a></li>
  <li><a href="#movies">Θεάματα</a></li>
  <li><a href="#Πληροφορίες">About</a></li>
</ul>
		<?php $sentence = "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"];
		 echo "<br>";
		 echo $sentence;
		 
      } else {
         echo "Your Login Name or Password is invalid";
		 header("refresh:5;url = http://localhost/site/form_loginn.php");
	}
	}
  }
} 
	

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>



</body>
</html>