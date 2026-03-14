<?php
    include "conn.php";
    session_start();
    $e=$_SESSION['email'];

    $getname=mysqli_query($conn, "SELECT * FROM users WHERE email='$e' ");
    while($row=mysqli_fetch_object($getname)){

        $name= $row -> name;

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/userhome.css">

    <title><?php echo $name;?></title>
</head>
<body>

    <div class="nav">
        <a href="userhome.php"> HOME </a>
        <a href=""> GALLERY </a>
        <a href=""> GROUP PROJECT </a>
        <a href="createpost.php"> CREATE POST </a>
        <a href="update_profile.php"> UPDATE PROFILE </a>
        <a href="index.php"> LOGOUT </a>
    </div>

    <section class="create-post">
        <h1>  Create Post </h1>
        <form action="process.php" method="POST">

            
            <label> Title of your Post</label> </br>
            <input type="text" name="title" required placeholder="Add Title here..."> </p>

            <label> Select Date</label> </br>
            <input type="date" name="mydate" required > </p>

            <label> Add description </label> </br>
            <textarea cols="50" rows="10" name="desc"></textarea> </p>

            <input type="hidden" name="possted_by" value="<?php echo $name;?>">

            <input type="submit" name="create_post" value="POST">
            
        </form>   
    </section>
</body>
</html>