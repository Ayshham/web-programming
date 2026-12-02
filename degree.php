<html>
<body>
<form method="post">
enter celsius:
<input type="number" name="c"><br>
<input type="submit" name="submit" value="convert">
</form>
<?php
if(isset($_POST['submit'])){
$c=$_POST['c'];
$f=($c*9/5)+32;
echo "fahrenheit: ".$f;
}
?>
</body>
</html>