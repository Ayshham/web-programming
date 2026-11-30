<html>
<head>
 <title>cricket players</title>
</head>
<body>
<h2>List of cricket players</h2>
<?php
$players = array("DHONI", "KOHLI", "JADEJA", "BUMRA", "HARDHIK");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Player Name</th>";
echo "</tr>";
for ($i = 0; $i < count($players); $i++)
{
 echo "<tr>";
 echo "<td>" . ($i + 1) . "</td>";
 echo "<td>" . $players[$i] . "</td>";
 echo "</tr>";
}
echo "</table>";
?>
</body>
</html>
