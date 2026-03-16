<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'frontline_support') {
    echo "Unauthorized";
    exit();
}

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;
$assigned_role = $_POST['assigned_role'] ?? null;

if ($id && $status) {
    // Update status and assigned role
    $stmt = $conn->prepare("UPDATE disputes SET status=?, assigned_role=? WHERE id=?");
    $stmt->bind_param("ssi", $status, $assigned_role, $id);

    if ($stmt->execute()) {
        $msg = "Status updated";
        if ($assigned_role) {
            $msg .= " and escalated to ".ucwords(str_replace("_"," ",$assigned_role));
        }
        echo $msg;
    } else {
        echo "Failed to update";
    }
} else {
    echo "Invalid request";
}