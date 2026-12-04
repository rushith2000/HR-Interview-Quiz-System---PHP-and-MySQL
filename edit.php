<?php
include('db.php');
session_start();

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    Name: <input name="name" value="<?= htmlspecialchars($row['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><br>
    NIC No: <input name="nic" value="<?= htmlspecialchars($row['nic'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><br>

    <button type="submit">Update</button>
</form>
