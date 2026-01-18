<?php
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];

// delete payments first (important)
mysqli_query($conn,"DELETE FROM payments WHERE member_id =
(SELECT member_id FROM members WHERE id=$id)");

mysqli_query($conn,"DELETE FROM members WHERE id=$id");

header("Location: view_members.php");
?>