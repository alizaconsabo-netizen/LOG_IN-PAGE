<?php
    include "conn.php";
    session_start();
    
    $e = $_SESSION['email'];
    $getname = mysqli_query($conn, "SELECT * FROM users WHERE email='$e' ");
    $name = '';

    while ($row = mysqli_fetch_object($getname)) {
        $name = $row->name;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/userhome.css">
    <title><?php echo $name; ?></title>
</head>
<body>

    <div class="nav">
        <a href="userhome.php">HOME</a>
        <a href="#">GALLERY</a>
        <a href="#">GROUP PROJECT</a>
        <a href="createpost.php">CREATE POST</a>
        <a href="update_profile.php">UPDATE PROFILE</a>
        <a href="index.php">LOGOUT</a>
    </div>

    <hr>

    <h1>Welcome, <?php echo htmlspecialchars($name); ?>! Here are your posts:</h1>

    <div class="posts-container">
        <?php 
            $getpost = mysqli_query($conn, "SELECT * FROM post WHERE possted_by='$name' ");
            
            while ($row1 = mysqli_fetch_array($getpost)) { 
        ?>
            <div class="post">
                <h2 class="post-title"><?php echo htmlspecialchars($row1['title']); ?></h2>
                <p class="post-date">Date: <?php echo htmlspecialchars($row1['mydate']); ?></p>
                <p class="post-description"><?php echo nl2br(htmlspecialchars($row1['description'])); ?></p>
            </div>
            <hr>
        <?php 
            }
        ?>
    </div>

</body>
</html>
