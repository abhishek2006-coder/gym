<?php
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>

<link rel="stylesheet" href="style.css">

<table class="card">
<tr>
<th>Name</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM trainers");
while($r = mysqli_fetch_assoc($q)){
    echo "<tr>
    <td>{$r['name']}</td>
    <td>{$r['phone']}</td>
    <td>
        <a href='delete_trainer.php?id={$r['id']}'
        onclick=\"return confirm('Delete this trainer?')\">
        <button>Delete</button>
        </a>
    </td>
    </tr>";
}
?>
</table>