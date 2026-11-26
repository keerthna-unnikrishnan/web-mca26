
<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
</head>
<body>

    <center>
        <h2>Registration Form</h2>

        <form method="post" action="">

            Username:
            <input type="text" name="uname" id="username">
            <br><br>

            Email:
            <input type="text" name="email" id="email">
            <br><br>

            Password:
            <input type="password" name="password" id="password">
            <br><br>

            Confirm Password:
            <input type="password" name="confirm" id="confirm">
            <br><br>

            Phone:
            <input type="text" name="mob" id="phone">
            <br><br>

            <button type="submit" name="sub">Submit</button>

        </form>
    </center>

    <?php

    if(isset($_POST["sub"]))
    {
        $uname = trim($_POST["uname"]);
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);
        $confirm = trim($_POST["confirm"]);
        $mob = trim($_POST["mob"]);

        $errors = array();

        // Regular Expressions
        $unameexp = "/^[a-zA-Z0-9.]+$/";
        $emailexp = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        $mobexp = "/^[0-9]{10}$/";

        // Check empty fields
        if($uname == "" || $email == "" || $password == "" || $confirm == "" || $mob == "")
        {
            $errors[] = "All fields are mandatory";
        }

        // Username validation
        if($uname != "" && !preg_match($unameexp, $uname))
        {
            $errors[] = "Username is incorrect";
        }

        // Email validation
        if($email != "" && !preg_match($emailexp, $email))
        {
            $errors[] = "Email is incorrect";
        }

        // Password validation
        if($password != "" && strlen($password) < 8)
        {
            $errors[] = "Password must contain at least 8 characters";
        }

        // Confirm password validation
        if($password != $confirm)
        {
            $errors[] = "Password and Confirm Password do not match";
        }

        // Phone validation
        if($mob != "" && !preg_match($mobexp, $mob))
        {
            $errors[] = "Phone number must contain 10 digits";
        }

        // Display result
        if(!empty($errors))
        {
            foreach($errors as $e)
            {
                echo "<p style='color:red;'>$e</p>";
            }
        }
        else
        {
            echo "<h3 style='color:green;'>Registered Successfully!</h3>";
        }
    }

    ?>

</body>
</html>
