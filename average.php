<html>
<body>
<form method="post">
enter first number:
<input type="number" name="a"><br>
enter second number:
<input type="number" name="b"><br>
enter third number:
<input type="number" name="c"><br>
<input type="submit" name="submit" value="calculate">
</form>
<?php
if(isset($_POST['submit'])){
$a=$_POST['a'];
$b=$_POST['b'];
$c=$_POST['c'];
$average=($a+$b+$c)/3;
echo "average is: ".$average;
}
?>
</body>
</html>