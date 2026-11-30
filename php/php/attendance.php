
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Marks</title>
</head>
<body>

<form method="post" action="">
    Name: <input type="text" name="name"><br><br>
    Percentage: <input type="number" name="percentage"><br><br>
    <button type="submit">Send</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $attper = (int)($_POST['percentage'] ?? 0);

    echo "Name: " . htmlspecialchars($name);

    if ($attper >= 91) {
        echo "<br>" . $attper . " = Attendance mark 8 marks";
    }
    elseif ($attper >= 86 && $attper < 91) {
        echo "<br>" . $attper . " = Attendance mark 7 marks";
    }
    else {
        echo "<br>" . $attper . " = Attendance mark";
    }
}
?>

</body>
</html>
