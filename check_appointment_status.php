<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$appointmentId = $_POST['appointmentId'];

$sql = "SELECT * FROM appointments WHERE sender_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $appointmentId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "true";
} else {
    echo "false";
}

$stmt->close();
$conn->close();
?>
