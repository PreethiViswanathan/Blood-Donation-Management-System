<?php
session_start();
include 'db_connect.php';

// Ensure admin is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if request_id is provided
if (isset($_POST["request_id"])) {
    $request_id = $_POST["request_id"];

    // Delete request from database
    $sql = "DELETE FROM blood_requests WHERE id='$request_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php"); // Redirect back to admin dashboard
        exit();
    } else {
        echo "Error deleting request: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
