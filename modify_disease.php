<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$id = $_POST['id'];
$name = $_POST['name'];
$description = $_POST['description'];
$symptoms = $_POST['symptoms'];
$medicine =$_POST['medicine'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// $sql = "UPDATE diseases SET name='$name', description='$description' WHERE id=$id";
$sql ="UPDATE `disease_table` SET `disease_name`='$name',`symptoms`='$symptoms',`description`='$description',`medicine`='$medicine' WHERE `id` = '$id' ";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
