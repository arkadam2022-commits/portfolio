<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

$q = $_GET['q'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM `disease_table` WHERE disease_name LIKE '%$q%'"; 
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<tr><th>ID</th><th>Name</th><th>Symtomps</th><th>Description</th><th>Medicines</th><th>Added by</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["disease_name"] . "</td>";
        echo "<td>" . $row["symptoms"] . "</td>";
        // echo "<td><button onclick='loadForm(" . $row["id"] . ")'>Edit</button></td>";
        echo "<td>" . $row["description"] . "</td>";
        echo "<td>" . $row["medicine"] . "</td>";
        echo "<td>" . $row["added_by"] . "</td>";      

        echo "</tr>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
