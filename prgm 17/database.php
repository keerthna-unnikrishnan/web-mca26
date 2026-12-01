<?php
$conn=mysqli_connect("localhost","root","","keerthna");
if($conn)
{
	echo "connected successfully...";
}
else
{
 	echo "something went wrong";
}
?>