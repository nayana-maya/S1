<html>
<head>
    <title>Student Registration</title>
</head>

<body>

<h2>Student Registration Form</h2>

<form method="POST">

Name: <input type="text" name="name"><br><br>

Email: <input type="text" name="email"><br><br>

Phone: <input type="text" name="phone"><br><br>

Password: <input type="password" name="password"><br><br>

Age: <input type="number" name="age"><br><br>

Course: <input type="text" name="course"><br><br>

<input type="submit" name="submit" value="Register">

</form>

<?php

if (isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    if (empty($name) || empty($email) ||
        empty($phone) || empty($password) ||
        empty($age) || empty($course))
    {
        echo "Please fill all fields";
    }

    else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Enter a valid email address";
    }

    else if (strlen($phone) != 10 || !ctype_digit($phone))
    {
        echo "Enter valid 10 digit phone number";
    }

    else if (strlen($password) < 8)
    {
        echo "Password must contain at least 8 characters";
    }

    else if ($age < 1 || $age > 100)
    {
        echo "Enter a valid age";
    }

    else
    {
        echo "<h3>Registration Successfully</h3>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Age: " . htmlspecialchars($age) . "<br>";
        echo "Course: " . htmlspecialchars($course);
    }
}

?>

</body>
</html>
