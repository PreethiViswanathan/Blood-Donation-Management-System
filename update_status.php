<?php
session_start();
include 'db_connect.php';

// Ensure admin is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if request_id and status are provided
if (isset($_POST["request_id"]) && isset($_POST["status"])) {
    $request_id = $_POST["request_id"];
    $status = $_POST["status"];

    // Update status in database
    $sql = "UPDATE blood_requests SET status='$status' WHERE id='$request_id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php"); // Refresh page to show updated status
        exit();
    } else {
        echo "Error updating status: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>

