
<?php
include("database.php");
?>

<html>
<head></head>
<body>

<?php
try
{
    $sql = "select * FROM employee";
    $result = mysqli_query($conn, $sql);

    echo "<table border='1'>";

    echo "<tr>";
    echo "<th>Emp_id</th>";
    echo "<th>name</th>";
    echo "</tr>";

    while($row = mysqli_fetch_assoc($result))
    {
        echo "<tr>";
        echo "<td>".$row['Emp-id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "</tr>";
    }

    echo "</table>";

    mysqli_close($conn);
}
catch(mysqli_sql_exception $e)
{
    echo "Error....";
}
?>

</body>
</html>
