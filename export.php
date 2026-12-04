<?php
include('db.php');

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=employee_report.csv');

$output = fopen('php://output', 'w');

fputcsv($output, ['ID','Score','Category']);

$result = $conn->query("SELECT id, score, category FROM employees");

while($row = $result->fetch_assoc()){
    fputcsv($output, $row);
}

fclose($output);
?>