<?php
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");

$message = "";

if(isset($_POST['pay'])){
    $mid = $_POST['member_id'];

    // CHECK IF MEMBER EXISTS
    $check = mysqli_query($conn,"SELECT * FROM members WHERE member_id='$mid'");

    if(mysqli_num_rows($check) == 0){
        $message = "<p style='color:red; text-align:center;'>
        ❌ Invalid Member ID / No Member Found
        </p>";
    } else {

        list($months,$amount) = explode("-", $_POST['plan']);

        $pay_date = date("Y-m-d");
        $expiry_date = date("Y-m-d", strtotime("+$months months"));

        mysqli_query($conn,"INSERT INTO payments 
        VALUES (null,'$mid','$months','$amount','$pay_date','$expiry_date')");

        $message = "
        <div class='card'>
            <h3>Payment Receipt</h3>
            <p><b>Member ID:</b> $mid</p>
            <p><b>Membership:</b> $months Month(s)</p>
            <p><b>Amount Paid:</b> ₹$amount</p>
            <p><b>Payment Date:</b> $pay_date</p>
            <p><b>Expiry Date:</b> $expiry_date</p>
        </div>
        ";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2 style="text-align:center;">Pay Membership Fees</h2>

<?= $message ?>

<div class="card">
<form method="post">

<input type="text" name="member_id" placeholder="Enter Member ID" required>

<select name="plan" required>
    <option value="">-- Select Membership Plan --</option>
    <option value="1-600">1 Month - ₹600</option>
    <option value="2-1000">2 Months - ₹1000</option>
    <option value="3-1400">3 Months - ₹1400</option>
    <option value="6-2900">6 Months - ₹2900</option>
    <option value="12-5550">1 Year - ₹5550</option>
</select>

<button type="submit" name="pay">Pay Fees</button>

</form>
</div>

</div>