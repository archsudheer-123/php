<html>
<head>
<title>student details</title>
</head>
<body>
<h2>list of cricketer</h2>
<?php
$cricketer = array("Sachin Tendulkar", "Virat Kohli", "Kapil Dev", "MS Dhoni", "Sunil Gavaskar");
echo"<table border='1'>";

echo"<tr>";
echo"<th>sl.no</th>";

echo"<th>cricketer name</th>";
echo"</tr>";

for($i=0;$i<count($cricketer);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$cricketer[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>

