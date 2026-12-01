<html>
<head>
<title>student details</title>
</head>
<body>
<h2>list of s3mca student</h2>
<?php
$students = array("abhinav","ajay","ananya","arun");
echo"<table border='1'>";

echo"<tr>";
echo"<th>sl.no</th>";

echo"<th>student Name</th>";
echo"</tr>";

for($i=0;$i<count($students);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$students[$i]."</td>";
echo"</tr>";
}
echo"</table>";
?>
</body>
</html>

