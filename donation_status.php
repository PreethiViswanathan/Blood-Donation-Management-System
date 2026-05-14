<?php
session_start();
include 'db_connect.php';

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"]; // Get logged-in user ID

// Fetch donation history for the logged-in donor
$sql = "SELECT * FROM donations WHERE donor_id = '$user_id' ORDER BY donation_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Status</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid black; }
        th { background-color: #007BFF; color: white; }
        button { padding: 10px; background-color: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2>My Donation Status</h2>

<table>
    <tr>
        <th>Date</th>
        <th>Blood Group</th>
        <th>Quantity</th>
        <th>Status</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["donation_date"]; ?></td>
            <td><?php echo $row["blood_group"]; ?></td>
            <td><?php echo $row["quantity"]; ?> mL</td>
            <td><?php echo $row["status"]; ?></td>
        </tr>
    <?php } ?>

</table>

<a href="request_blood.php">
    <button>Back to Request Blood</button>
</a>

</body>
</html>
