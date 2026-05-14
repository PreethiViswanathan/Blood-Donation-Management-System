<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

if (isset($_POST["approve"])) {
    $request_id = $_POST["request_id"];
    $update_sql = "UPDATE blood_requests SET status = 'approved' WHERE id = $request_id";
    $conn->query($update_sql);
} elseif (isset($_POST["reject"])) {
    $request_id = $_POST["request_id"];
    $update_sql = "UPDATE blood_requests SET status = 'rejected' WHERE id = $request_id";
    $conn->query($update_sql);
}

$requests_sql = "SELECT blood_requests.id, users.name AS hospital_name, blood_requests.blood_type, blood_requests.quantity, blood_requests.status 
                 FROM blood_requests 
                 JOIN users ON blood_requests.hospital_id = users.id 
                 WHERE blood_requests.status = 'pending'";
$requests_result = $conn->query($requests_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Blood Requests</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; }
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        button { padding: 10px; margin: 5px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button.reject { background-color: #dc3545; }
    </style>
</head>
<body>

<h2>Pending Blood Requests</h2>
<table>
    <tr>
        <th>Hospital Name</th>
        <th>Blood Type</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>
    <?php
    if ($requests_result->num_rows > 0) {
        while ($row = $requests_result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['hospital_name']}</td>
                <td>{$row['blood_type']}</td>
                <td>{$row['quantity']}</td>
                <td>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='request_id' value='{$row['id']}'>
                        <button type='submit' name='approve'>Approve</button>
                        <button type='submit' name='reject' class='reject'>Reject</button>
                    </form>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No pending requests</td></tr>";
    }
    ?>
</table>

<a href="dashboard.php"><button>Back to Home</button></a>

</body>
</html>
