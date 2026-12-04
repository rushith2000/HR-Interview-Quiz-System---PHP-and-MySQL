<?php
include('db.php');
session_start();

$id = $_POST['id'];
$name = $_POST['name'];
$nic = $_POST['nic'];

$stmt = $conn->prepare("UPDATE employees SET name = ?, nic = ? WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("ssi", $name, $nic, $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: dashboard.php");
?>
