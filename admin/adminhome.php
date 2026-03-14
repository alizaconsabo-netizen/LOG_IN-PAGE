<?php
   include "../conn.php";
   session_start();

   
   if (!isset($_SESSION['email'])) {
       header("Location: index.php"); 
       exit();
   }

   $email = $_SESSION['email'];

   $getadminname = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");

   if ($row = mysqli_fetch_object($getadminname)) {
       $admin_name = $row->admin_name;
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo $admin_name; ?></title>
    <link rel="stylesheet" href="css/adminhome.css">
</head>
<body>

    <div class="dashboard-container">
        <h1>Welcome, Admin <?php echo $admin_name; ?> 🎉</h1>

        <div class="nav">
            <a href="adminhome.php">🏠 HOME</a>
            <a href="user_post.php">📝 USER'S POST</a>
            <a href="index.php">🚪 LOGOUT</a>
        </div>
    </div>

</body>
</html>
