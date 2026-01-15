<!DOCTYPE HTML>  
<html>
<head>
<style>
.error {color: #FF0000;}
</style>
</head>
<body>  




<h2>Add new customer</h2>
<p><span class="error">* required field</span></p>
<form method="post" action="<?php echo htmlspecialchars("register_proc.php");?>">  
  Last Name: <input type="text" name="lname" >
  <br><br>
  First Name: <input type="text" name="fname">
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



</body>
</html>