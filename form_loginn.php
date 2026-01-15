<!DOCTYPE HTML>  
<html>
<head>
<style>
.error {color: #FF0000;}
</style>
</head>
<body>  



<h2>Είσοδος χρήστη</h2>
<p><span class="error">* required field</span></p>
<form method="post" action="<?php echo htmlspecialchars("process.php");?>">  
  User Name: <input type="text" name="name" >
  
  <br><br>
  Password: <input type="password" name="password">
  
  <br><br>
  
  <br><br>
  <input type="submit" name="submit" value="Είσοδος">
<br>  
</form>

<?php
//echo "<h2>Your Input:</h2>";
//echo $name;
//echo "<br>";
//$row = $result->fetch_assoc();
//echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
//echo $sentence;
?>

</body>
</html>