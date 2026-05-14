<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $donor_id = $_SESSION["user_id"];
    $blood_group = $_POST["blood_group"];
    $quantity = $_POST["quantity"];

    $sql = "INSERT INTO donations (donor_id, blood_group, quantity, status) VALUES ('$donor_id', '$blood_group', '$quantity', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        // Send a notification after successful donation
        echo "<script>
                alert('Donation recorded successfully!');
                window.location.href = 'dashboard.php';
              </script>";
    } else {
        echo "<p style='color: red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Blood</title>
    <style>
        body {
            background: linear-gradient(to right, #ff6b6b, #f06595, #845ef7);
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        label, select, input, button {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            font-size: 14px;
        }

        button {
            background-color: #f06595;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #ff6b6b;
        }

        a button {
            background-color: #845ef7;
            color: white;
        }

        a button:hover {
            background-color: #ff6b6b;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="POST">
            <label for="blood_group">Select Blood Group:</label>
            <select name="blood_group" id="blood_group" required>
                <option value="" disabled selected>Select</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <br><br>

            <label for="quantity">Enter Quantity (mL):</label>
            <input type="number" name="quantity" id="quantity" min="1" max="500" step="1" required>

            <br><br>

            <button type="submit">Donate</button>
            <a href="dashboard.php"><button type="button">Back</button></a>
        </form>
    </div>
</body>
</html>
