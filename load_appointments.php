<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);

$appointments = array();
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

$conn->close();

echo json_encode($appointments);
?>
