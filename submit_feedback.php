<?php
include_once("databased.php");
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$comments = $_POST['comments'];

$sql = "INSERT INTO feedback (name, email, comments) VALUES ('$name', '$email', '$comments')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
