<html>
<head>
<title>Registration Form</title>
<head>
<body>
<center>
<h1>Registration Form</h1>
<form method="post" action="">
<label>Full Name</label>
<input type="text" name="name">
<br><br>
<label>Email</label>
<input type="email" name="Email">
<br><br>
<label>Password</label>
<input type="password" name="Password">
<br><br>
<label>Phone Number</label>
<input type="tel" name="phone">
<br><br>
<label>Gender</label>
<input type="radio" name="gender">
male
<input type="radio" name="gender">
Female
<br><br>
<label>Course:</label>
<select name="course">
<option>BCA</option>
<option>Bsc computer science</option>
<option>MCA</option>
<option>Msc computer science</option>
</select>
<br><br>
<label>Address</label>
<br>
<textarea name="address" row="4" cols="30"></textarea>
<br><br>
<input type="checkbox" name="terms">
i agree to the term and conditions
<br><br>
<input type="submit" value="Register">
<input type="reset" value="clear">
</form>
<?php
if(isset($_POST['submit'])){
$_name=$_POST['name'];
$_email=$_POST['email'];
$_password=$_POST['password'];
$_phonenumber=$_POST['phoneno'];
if (!preg_match("/^[a-zA-Z ]+$/", $name))
{
    echo "Enter a valid name";
}
elseif (filter_var($email, FILTER_VALIDATE_EMAIL))
       {
        $error = "Invalid Email Address";
       }
elseif (!preg_match("/^[0-9]{10}$/", $phoneno))
  {
    echo "Enter a valid number";
  }
}
?>
</body>
</html>




















