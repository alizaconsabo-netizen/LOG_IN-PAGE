<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>New Registration Page</title>
</head>
<body>
    
    <h1>New Registration Form</h1>

    <form class="new-form" action="process.php" method="POST">
        <label>Name:</label> <br>
        <input type="text" name="nm" required>

        <label>Email:</label> <br>
        <input type="email" name="email" required>

        <label>Password:</label> <br>
        <input type="password" name="pass" required>

        <label>Phone Number:</label> <br>
        <input type="text" name="pn" required>

        <input type="submit" name="reg_button" value="REGISTER">
    </form>

    <p><a href="index.php">Click Here To Login!</a></p>

</body>
</html>
