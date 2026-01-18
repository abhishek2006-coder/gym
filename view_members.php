<?php
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>

<link rel="stylesheet" href="style.css">

<table class="card">
<tr>
<th>Member ID</th>
<th>Name</th>
<th>Phone</th>
<th>Expiry</th>
<th>Action</th>
</tr>

<?php
$q = mysqli_query($conn,"
SELECT 
    m.id,
    m.member_id,
    m.name,
    m.phone,
    MAX(p.expiry_date) AS expiry
FROM members m
LEFT JOIN payments p ON m.member_id = p.member_id
GROUP BY m.id, m.member_id, m.name, m.phone
");

$today = date("Y-m-d");

while($r = mysqli_fetch_assoc($q)){
    $status = ($r['expiry'] >= $today) ? 
    "<span style='color:lightgreen'>Active</span>" :
    "<span style='color:red'>Expired</span>";

    echo "<tr>
    <td>{$r['member_id']}</td>
    <td>{$r['name']}</td>
    <td>{$r['phone']}</td>
    <td>{$r['expiry']}<br>$status</td>
    <td>
        <a href='delete_member.php?id={$r['id']}'
        onclick=\"return confirm('Delete this member?')\">
        <button>Delete</button>
        </a>
    </td>
    </tr>";
}
?>
</table>