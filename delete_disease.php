<?php
$servername = "localhost"; // server name
$username = "root"; // database username
$password = ""; // database password
$dbname = "project_data"; //database name

$id = $_POST['id'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql2 = "SELECT * FROM `disease_table` WHERE `id` = $id";
$result2 = $conn->query($sql2);
if ($result2->num_rows > 0) {
    $sql = "DELETE FROM `disease_table` WHERE `id`=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
else {
    echo "invalid disease id ";
}


$conn->close();
?>
