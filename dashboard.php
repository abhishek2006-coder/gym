<?php 
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="style1.css">

<div class="container">
<h1 style="text-align:center;">Gym Management Dashboard</h1>

<div class="square-grid">

    <a href="add_member.php" class="square-box">Add Member</a>
    <a href="view_members.php" class="square-box">View Members</a>
    <a href="add_trainer.php" class="square-box">Add Trainer</a>
    <a href="view_trainers.php" class="square-box">View Trainers</a>
    <a href="pay_fees.php" class="square-box">Pay Fees</a>
    <a href="logout.php" class="square-box logout-box">Logout</a>

</div>
</div>