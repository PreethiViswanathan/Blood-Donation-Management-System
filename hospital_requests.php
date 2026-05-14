<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// Handle approve/reject action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['status'], $_POST['request_id'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    // Get the request details
    $request = $conn->query("SELECT blood_group, quantity FROM blood_requests WHERE id = $request_id")->fetch_assoc();
    $blood_group = $conn->real_escape_string($request['blood_group']);
    $requested_qty = (int)$request['quantity'];

    if ($status === 'Approved') {
        $total_available = $conn->query("SELECT SUM(quantity) AS total FROM donations WHERE blood_group = '$blood_group'")->fetch_assoc()['total'];

        if ($total_available >= $requested_qty) {
            $remaining = $requested_qty;

            $donations = $conn->query("SELECT id, quantity FROM donations WHERE blood_group = '$blood_group' AND quantity > 0 ORDER BY donation_date");

            while ($donation = $donations->fetch_assoc() and $remaining > 0) {
                $donation_id = $donation['id'];
                $donation_qty = $donation['quantity'];

                if ($donation_qty <= $remaining) {
                    $conn->query("UPDATE donations SET quantity = 0 WHERE id = $donation_id");
                    $remaining -= $donation_qty;
                } else {
                    $new_qty = $donation_qty - $remaining;
                    $conn->query("UPDATE donations SET quantity = $new_qty WHERE id = $donation_id");
                    $remaining = 0;
                }
            }

            $conn->query("UPDATE blood_requests SET status = 'Approved' WHERE id = $request_id");

            echo "<script>
                    alert('Blood request approved successfully!');
                    window.location.href = 'hospital_requests.php';
                  </script>";

        } else {
            echo "<script>alert('Not enough blood available to approve this request.');</script>";
        }

    } elseif ($status === 'Rejected') {
        $conn->query("UPDATE blood_requests SET status = 'Rejected' WHERE id = $request_id");

        echo "<script>
                alert('Blood request rejected successfully!');
                window.location.href = 'hospital_requests.php';
              </script>";
    }
}

// Get all requests
$requests = $conn->query("SELECT blood_requests.*, users.name AS user_name FROM blood_requests JOIN users ON blood_requests.user_id = users.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Blood Requests</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #ff6b6b, #f06595, #845ef7);
            min-height: 100vh;
            padding: 40px 20px;
            color: #fff;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
        }

        table {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        th {
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .approve-btn, .reject-btn {
            padding: 6px 12px;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
            border-radius: 20px;
            font-weight: bold;
        }

        .approve-btn {
            background-color: #28a745;
            margin-top: 6px;
        }

        .reject-btn {
            background-color: #dc3545;
        }

        select {
            padding: 6px 10px;
            border-radius: 10px;
            border: none;
        }

        form {
            display: inline-block;
        }

        @media (max-width: 768px) {
            table {
                font-size: 13px;
            }

            .approve-btn, .reject-btn {
                font-size: 12px;
                padding: 5px 10px;
            }
        }

        .back-button-container {
            text-align: center;
            margin-top: 40px;
        }

        .back-button {
            padding: 12px 24px;
            background-color:rgb(78, 68, 206);
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .back-button:hover {
            background-color:rgb(237, 53, 167);
    </style>
</head>
<body>

<h2>Hospital Blood Requests</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Requested By</th>
        <th>Blood Group</th>
        <th>Quantity</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $requests->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo $row["request_date"]; ?></td>
            <td><?php echo $row["user_name"]; ?></td>
            <td><?php echo $row["blood_group"]; ?></td>
            <td><?php echo $row["quantity"]; ?> mL</td>
            <td><?php echo $row["status"]; ?></td>
            <td>
                <form method="POST" action="">
                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                    <select name="status">
                        <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Approved" <?php if ($row['status'] == 'Approved') echo 'selected'; ?>>Approved</option>
                        <option value="Rejected" <?php if ($row['status'] == 'Rejected') echo 'selected'; ?>>Rejected</option>
                    </select>
                    <button type="submit" class="approve-btn">Update</button>
                </form>
                <form method="POST" action="delete_request.php">
                    <input type="hidden" name="request_id" value="<?php echo $row["id"]; ?>">
                    <button type="submit" class="reject-btn">Remove</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<div class="back-button-container">
    <a href="admin_dashboard.php" class="back-button">← Back to Dashboard</a>
</div>

</body>
</html>
