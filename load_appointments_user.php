<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$senderid = isset($_POST['senderid']) ? $_POST['senderid'] : '';

$sql = "SELECT * FROM appointments WHERE sender_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $senderid);
$stmt->execute();
$result = $stmt->get_result();

$appointments = array();
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

$stmt->close();
$conn->close();

echo json_encode($appointments);
?>
