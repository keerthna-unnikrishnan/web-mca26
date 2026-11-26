
<!DOCTYPE html>
<html>
<head>
    <title>Student Name Sorting</title>
</head>
<body>

<center>

    <h2>Student Name Sorting</h2>

    <form method="post" action="">

        Enter Student Names:
        <br><br>

        <textarea name="students" rows="5" cols="35"
        placeholder="Enter names separated by spaces" required></textarea>

        <br><br>

        <input type="submit" name="submit" value="Sort Names">

    </form>

    <?php

    if(isset($_POST['submit']))
    {
        $input = $_POST['students'];

        $students = str_word_count($input, 1);

        echo "<h3>Original Student Names</h3>";
        echo "<pre>";
        print_r($students);
        echo "</pre>";

        asort($students);

        echo "<h3>Ascending Order</h3>";
        echo "<pre>";
        print_r($students);
        echo "</pre>";

        arsort($students);

        echo "<h3>Descending Order</h3>";
        echo "<pre>";
        print_r($students);
        echo "</pre>";
    }

    ?>

</center>

</body>
</html>
