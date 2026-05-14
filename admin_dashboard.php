<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// ✅ Real-time count of hospital requests
$hospital_requests_count = $conn->query("SELECT COUNT(*) AS count FROM blood_requests")->fetch_assoc()['count'];

// ✅ Real-time count of registered users
$registered_users_count = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];

// ✅ Real-time count of total blood donations
$donation_count_result = $conn->query("SELECT COUNT(*) AS count FROM donations");
$blood_donations_count = $donation_count_result->fetch_assoc()['count'];

// ✅ Fetch latest donation (for optional use/display)
$latest_donation = $conn->query("SELECT * FROM donations ORDER BY donation_date DESC LIMIT 1");
$donation_record = $latest_donation->fetch_assoc();

// ✅ Blood quantities per group
$blood_groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$blood_quantities = [];

foreach ($blood_groups as $group) {
    $result = $conn->query("SELECT SUM(quantity) AS total FROM donations WHERE blood_group = '$group'");
    $quantity = $result->fetch_assoc()['total'] ?? 0;
    $blood_quantities[$group] = $quantity;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ff6b6b, #f06595, #845ef7);
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: #343a40;
            height: 100vh;
            padding-top: 20px;
            color: white;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: bold;
            color: #f0f0f0;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            margin: 5px 0;
            font-size: 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a:hover {
            background-color: #495057;
            transform: scale(1.05);
        }

        .sidebar a.active {
            background-color: #f06595;
            font-weight: bold;
            color: white;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
            width: 100%;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        h2 {
            text-align: center;
            font-size: 30px;
            color: #333;
        }

        .count-box {
            display: flex;
            justify-content: space-around;
            margin: 50px;
        }

        .count-box div {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            width: 25%;
            text-align: center;
            font-size: 18px;
            color: #333;
        }

        .count-box div strong {
            display: block;
            font-size: 20px;
            color: #f06595;
        }

        .count-box .hospital-requests i {
            font-size: 40px;
            color: #f06595;
        }

        .count-box .users i {
            font-size: 40px;
            color: #17a2b8;
        }

        .count-box .blood-donations i {
            font-size: 40px;
            color: #28a745;
        }

        .blood-quantities {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 50px;
        }

        .blood-quantities div {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 10px;
            width: 23%;
            text-align: center;
            font-size: 18px;
            color: #333;
            border: 2px solid #f06595;
            margin-bottom: 20px;
        }

        .blood-quantities div span {
            font-size: 40px;
            color: #28a745;
        }

        a.logout-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }

        a.logout-button:hover {
            background-color: #ff6b6b;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="hospital_requests.php">
        <i class="fas fa-hospital"></i> Hospital Requests
    </a>
    <a href="registered_users.php">
        <i class="fas fa-users"></i> Registered Users
    </a>
    <a href="blood_donations.php">
        <i class="fas fa-tint"></i> Blood Donations
    </a>
    <a href="admin_logout.php" class="logout-button">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</div>

<div class="main-content">
    <h2>Welcome to Admin Dashboard</h2>

    <div class="count-box">
        <div class="hospital-requests">
            <i class="fas fa-hospital"></i>
            <strong>Hospital Requests</strong>
            <?php echo $hospital_requests_count; ?>
        </div>
        <div class="users">
            <i class="fas fa-users"></i>
            <strong>Registered Users</strong>
            <?php echo $registered_users_count; ?>
        </div>
        <div class="blood-donations">
            <i class="fas fa-tint"></i>
            <strong>Blood Donations</strong>
            <?php echo $blood_donations_count; ?>
        </div>
    </div>

    <div class="blood-quantities">
        <?php foreach ($blood_quantities as $group => $quantity) { ?>
            <div>
                <span>🩸</span>
                <strong><?php echo $group; ?></strong>
                <br>
                <?php echo $quantity ?: "0"; ?> mL
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>
