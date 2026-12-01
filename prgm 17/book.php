<?php
include("database.php");
?>

<html>
<head>
    <title>Book Details</title>
</head>
<body>

<h2>Details of Book</h2>

<form method="post" action="book.php">
    Book ID:
    <input type="text" name="bookid"><br><br>

    Title:
    <input type="text" name="title"><br><br>

    Author:
    <input type="text" name="author"><br><br>

    Edition:
    <input type="text" name="edition"><br><br>

    Publisher:
    <input type="text" name="publisher"><br><br>

    <input type="submit" name="insert" value="Insert Book">
</form>

<hr>

<?php
if(isset($_POST['insert']))
{

    if(isset($_POST["bookid"]) && $_POST["title"] && $_POST["author"] && $_POST["edition"] && $_POST["publisher"])
    {
        $bookid=$_POST["bookid"];
        $title=$_POST["title"];
        $author=$_POST["author"];
        $edition=$_POST["edition"];
        $publisher=$_POST["publisher"];

        $sql="INSERT INTO `book`(`bookid`, `title`, `author`, `edition`, `publisher`) 
        VALUES ('$bookid','$title','$author','$edition','$publisher')";

        $result=mysqli_query($conn,$sql);

        if($result)
        {
            echo "<h1>Inserted successfully...</h1>";
        }
        else
        {
            echo "<h1>Something went wrong</h1>";
        }
    }

}
?>

<h2>Search Book by Name</h2>

<form method="post" action="book.php">
    Enter the Book Name to be searched:
    <input type="text" name="searchtitle"><br><br>

    <input type="submit" name="search" value="Search">
</form>

<hr>

<?php

if(isset($_POST['search']))
{
    $searchtitle=$_POST["searchtitle"];

    $sql="SELECT * FROM `book` WHERE title='$searchtitle'";

    $result=mysqli_query($conn,$sql);

    if($result)
    {
        $row=mysqli_fetch_assoc($result);

        if($row)
        {
            echo "Book ID: ".$row["BookID"]."<br>";
            echo "Title: ".$row["title"]."<br>";
            echo "Author: ".$row["author"]."<br>";
            echo "Edition: ".$row["edition"]."<br>";
            echo "Publisher: ".$row["publisher"]."<br>";
        }
        else
        {
            echo "Book not found";
        }
    }
    else
    {
        echo "Something went wrong";
    }
}

mysqli_close($conn);

?>


</body>
</html>