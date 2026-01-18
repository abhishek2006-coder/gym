<?php
include "db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)==1){
        $_SESSION['admin']=$u;
        header("Location: dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>Admin Login</h2>
<form method="post">
<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
<br><br> <a href="pay_fees.php">Pay Fees</a>
</div>