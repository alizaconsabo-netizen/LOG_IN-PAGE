<?php

    if(isset($_POST['login'])){
        $email=$_POST['email'];
        $pass=$_POST['pass'];

        $check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");

        $num=mysqli_num_rows($check);

        if($num >=1){

            $_SESSION['email']=$email;
            ?>
            <script>
                alert("Account Accepted! Welcome Users!");
                window.location.href="adminhome.php";


            </script>
            <?php
            echo "Account Accepted! Welcome User!";

        }else{
            ?>
            <script>
                alert("Email or Password is not Found!");
                window.location.href="index.php";

            </script>
            <?php

        }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/AdminStyle.css">
    <title>Admin login</title>
</head>
<body>

         <h1 class="h1"> Login Page for Admin</h1>

         <div class="login-container">
            <form action="adminprocess.php" method="POST">
                <lable>Email</lable> </br>
                <input type="email" name="email" required placeholder="Email here...."></p>

                <lable>Password</lable> </br>
                <input type="password" name="pass" required placeholder="Password here...."></p>

                <input type="submit" name="admin_login" value="LOGIN">


            </form>
         </div>
    
</body>
</html>