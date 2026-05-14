<?php
session_start();
include 'db_connect.php';

$user_id = isset($_SESSION["user_id"]) ? $_SESSION["user_id"] : null;

// Handle blood request submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["blood_request"]) && $user_id !== null) {
    $blood_group = $_POST["blood_group"];
    $quantity = $_POST["quantity"];

    $sql = "INSERT INTO blood_requests (user_id, blood_group, quantity, status) VALUES ('$user_id', '$blood_group', '$quantity', 'Pending')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Blood request submitted successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch blood request status
$status = "No Request";
if ($user_id !== null) {
    $result = $conn->query("SELECT status FROM blood_requests WHERE user_id = '$user_id' ORDER BY request_date DESC LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $status = $row["status"];
    }
}

// Fetch all hospital blood requests
$requests = $conn->query("SELECT br.id, br.request_date, u.name AS user_name, br.blood_group, br.quantity, br.status 
                          FROM blood_requests br 
                          JOIN users u ON br.user_id = u.id 
                          ORDER BY br.request_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Blood</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-image: url('background.jpg'); /* <<< YOUR BACKGROUND IMAGE HERE */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-color: rgba(237, 24, 109, 0.77);
            background-blend-mode: overlay; /* Blends gradient over the image */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 800px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: white;
            text-align: center;
        }

        h2, h3 {
            margin-bottom: 20px;
        }

        form, select, input, button {
            margin: 10px 0;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
        }

        button {
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.03);
        }

        .status-btn {
            background-color: #28a745;
            margin-bottom: 20px;
        }

        .hidden {
            display: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            color: white;
        }

        th, td {
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px;
        }

        th {
            background-color: rgba(0,0,0,0.2);
        }

        .approve-btn {
            background-color: red;
            color: white;
            padding: 8px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .back-btn {
            background-color: #343a40;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 15px;
            }

            table, th, td {
                font-size: 14px;
            }

            button {
                font-size: 14px;
            }
        }
    </style>
    <script>
        function toggleRequests() {
            var table = document.getElementById("requestsTable");
            table.classList.toggle("hidden");
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Request Blood</h2>

    <form method="POST">
        <input type="hidden" name="blood_request" value="1">

        <label>Select Blood Group:</label>
        <select name="blood_group" required>
            <option value="">Select</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select>

        <label>Enter Quantity (mL):</label>
        <input type="number" name="quantity" min="1" max="500" required>

        <button type="submit">Request Blood</button>
    </form>

    <h3>Your Request Status:</h3>
    <p><?php echo htmlspecialchars($status); ?></p>

    <button class="status-btn" onclick="toggleRequests()">Show/Hide Requests</button>

    <div id="requestsTable" class="hidden">
        <h3>Hospital Blood Requests</h3>
        <table>
            <tr>
                <th>Date</th>
                <th>User</th>
                <th>Blood Group</th>
                <th>Quantity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $requests->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["request_date"]; ?></td>
                    <td><?php echo $row["user_name"]; ?></td>
                    <td><?php echo $row["blood_group"]; ?></td>
                    <td><?php echo $row["quantity"]; ?> mL</td>
                    <td><?php echo $row["status"]; ?></td>
                    <td>
                        <form method="POST" action="delete_request.php" style="display: inline;">
                            <input type="hidden" name="request_id" value="<?php echo $row["id"]; ?>">
                            <button type="submit" class="approve-btn">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <a href="dashboard.php">
        <button class="back-btn">Back</button>
    </a>
</div>

</body>
</html>
