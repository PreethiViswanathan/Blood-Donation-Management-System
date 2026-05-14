<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// Fetch all donation history
$donations = $conn->query("
    SELECT d.donor_id, d.donation_date, u.email, d.blood_group, d.quantity
    FROM donations d
    JOIN users u ON d.donor_id = u.id
    ORDER BY d.donation_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donation History</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            color: #fff;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            text-align: center;
            width: 90%;
            max-width: 1100px;
        }

        h2 {
            margin-bottom: 30px;
            font-size: 26px;
            letter-spacing: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        th {
            background-color: rgba(0, 0, 0, 0.3);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .back-button {
            margin-top: 30px;
        }

        .back-button a {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            background-color: rgb(78, 68, 206);
            color: white;
            border-radius: 25px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .back-button a:hover {
            background-color: rgb(237, 53, 167);
        }

        @media (max-width: 600px) {
            th, td {
                font-size: 12px;
                padding: 8px;
            }

            h2 {
                font-size: 20px;
            }

            .container {
                padding: 20px;
            }

            .back-button a {
                font-size: 14px;
                padding: 8px 16px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Complete Blood Donation History</h2>

    <table>
        <tr>
            <th>Donor ID</th>
            <th>Date</th>
            <th>Donor Email</th>
            <th>Blood Group</th>
            <th>Quantity</th>
            <th>Expiry Date</th>
        </tr>
        <?php while ($row = $donations->fetch_assoc()) {
            $donation_date = new DateTime($row["donation_date"]);
            $expiry_date = clone $donation_date;
            $expiry_date->modify('+42 days');
        ?>
            <tr>
                <td><?php echo $row["donor_id"]; ?></td>
                <td><?php echo $donation_date->format('d-m-Y'); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td><?php echo $row["blood_group"]; ?></td>
                <td><?php echo $row["quantity"]; ?> mL</td>
                <td><?php echo $expiry_date->format('d-m-Y'); ?></td>
            </tr>
        <?php } ?>
    </table>

    <div class="back-button">
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
