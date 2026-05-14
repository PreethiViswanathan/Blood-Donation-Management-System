<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg,rgba(228, 17, 77, 0.71),rgba(228, 24, 129, 0.67));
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
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            color: white;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        h3 {
            font-size: 22px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.03);
        }

        a {
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }

            h2, h3 {
                font-size: 20px;
            }

            button {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome to the Dashboard</h2>

    <?php if ($role == "admin") { ?>
        <h3>Admin Dashboard</h3>
        <a href="admin_approve_requests.php"><button>Approve Blood Requests</button></a>
    <?php } elseif ($role == "donor") { ?>
        <h3>Donor Dashboard</h3>
        <a href="donate_blood.php"><button>Donate Blood</button></a>
    <?php } elseif ($role == "hospital") { ?>
        <h3>Hospital Dashboard</h3>
        <a href="request_blood.php"><button>Request Blood</button></a>
    <?php } ?>

    <a href="logout.php"><button style="background-color: #dc3545;">Logout</button></a>
</div>

</body>
</html>
