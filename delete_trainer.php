<?php
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM trainers WHERE id=$id");

header("Location: view_trainers.php");
?>