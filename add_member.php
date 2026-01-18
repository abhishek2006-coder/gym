<?php include "db.php";

if(isset($_POST['add'])){
    $name=$_POST['name'];
    $phone=$_POST['phone'];
    $mid="GYM".rand(1000,9999);

    mysqli_query($conn,"INSERT INTO members VALUES(null,'$mid','$name','$phone',CURDATE())");
    echo "Member Added. ID: $mid";
}
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>Add Member</h2>
<form method="post">
<input name="name" placeholder="Member Name" required>
<input name="phone" placeholder="Phone" required>
<button name="add">Add Member</button>
</form>
</div>