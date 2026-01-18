<?php include "db.php";

if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO trainers VALUES(null,'$_POST[name]','$_POST[phone]')");
}
?>

<link rel="stylesheet" href="style.css">
<div class="card">
<h2>Add Trainer</h2>
<form method="post">
<input name="name" placeholder="Trainer Name" required>
<input name="phone" placeholder="Phone" required>
<button name="add">Add Trainer</button>
</form>
</div>