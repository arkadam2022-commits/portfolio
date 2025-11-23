<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$appointmentId = $_GET['appointmentId'];

$query = "SELECT * FROM `appointments` WHERE `id`= $appointmentId";
$result = $conn->query($query);
if ($result->num_rows > 0) {

    $sql = "UPDATE appointments SET approve_status = 'Approved' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointmentId);

    if ($stmt->execute()) {
        echo "Appointment approved successfully!";
    } else {
        echo "Error approving appointment: " . $stmt->error;
    }

    $stmt->close();
}
else {
    echo "invalid uppointment id";
}
$conn->close();
?>
