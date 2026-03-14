<?php
   include "../conn.php";
   session_start();

   $email = $_SESSION['email'];

   $getadminname = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");

   while($row=mysqli_fetch_object($getadminname)){
    $admin_name = $row -> admin_name;
   }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/user_post.css.css">
    <title><?php echo $admin_name; ?></title>
</head>
<body>
   <h1>Welcome Admin <?php echo $admin_name; ?> </h1>

   <hr> </hr>

   <div class="nav">
        <a href="adminhome.php">🏠 HOME</a>
        <a href="users_post.php">📝 USER'S POST</a>
        <a href="index.php">🚪 LOGOUT</a>
    </div>

    <div class="container">
        <h1> ALL Post by the Users</h1>
        <hr> </hr>

        <?php
        $getuserspost= mysqli_query($conn, "SELECT * FROM post");
        while($row1=mysqli_fetch_array($getuserspost)){
            ?>

            <h2>Title: <?php echo $row1['title']?> </h2>
            <h2>Date: <?php echo $row1['mydate']?> </h2>
            <h2>Description: <?php echo $row1['description']?> </h2>
            <h2>Possted By: <?php echo $row1['possted_by']?> </h2>
            <hr> </hr>

        <?php
        }

?>

    </div>
    
</body>
</html>