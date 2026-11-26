<html>
    <body>
        <form method="post" action="ele.php">
            Consumer Name: 
            <input type="text" name="cname" required>
            <br><br>
            Enter Units:
            <input type="num" name="units" required>
            <br><br>
            <input type="submit" name="sub" value="Calculate">
        </form>
        </body>
        </html>

        <?php
        if(isset($_POST["sub"]))
        {
            $name=$_POST["cname"];
            $units=$_POST["units"];

            if($units<=50)
                {
                    $rate=1.5;
                }
            if($units<=100)
                {
                    $rate=2.5;
                }
            if($units<=150)
                {
                    $rate=3.5;
                }
            else
                {
                    $rate=5;
                }

                $bill=$units*$rate;

                echo "<h3>Electricity Bill</h3>";
                echo "Consumer Name: ".$name."<br>";
                echo "Total Units: ".$units."<br>";
                echo "Rate Per Unit: ".$rate."<br>";
                echo "Total Bill: Rs.".$bill;
        }
        ?>