<html>
<head>
    <title>Cricketers</title>
</head>
<body>

<form method="post" action="pg15.php">
    <label>Enter Names of Cricketers</label>
    <textarea name="cri" rows="10" cols="40"></textarea>
    <input type="submit" name="sub" value="Display">
</form>

<?php
if(isset($_POST["sub"]))
{
    $students = explode("\n", $_POST["cri"]);

    echo "<table border='1'>";
    echo "<tr><th>Sl No</th><th>Cricketer Name</th></tr>";

    $i = 1;

    foreach($students as $name)
    {
        $name = trim($name);

        if($name != "")
        {
            echo "<tr>";
            echo "<td>$i</td>";
            echo "<td>" . htmlspecialchars($name) . "</td>";
            echo "</tr>";

            $i++;
        }
    }

    echo "</table>";
}
?>

</body>
</html>