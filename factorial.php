<html>
<body>
<form method="post">
enter number:
<input type="text" name="n"><br>
<input type="submit" name="submit" value="find factorial">
</form>
<?php
if(isset($_POST['submit'])){
$n=$_POST['n'];
$fact=1;
for($i=1;$i<=$n;$i++){
$fact=$fact * $i;
}
echo "factorial is: ".$fact;
}
?>
</body>
</html>