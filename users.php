<?php 

include_once("databased.php");

$servername = "localhost"; // server name
$username = "root"; // database username
$password = ""; // database password
$dbname = "project_data"; //database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
function check_for_valid($conn){
    
    $query = "SELECT * FROM `user_data`";
    $result = mysqli_query($conn, $query);
    if($result->num_rows > 0){
        while($row =$result->fetch_assoc()){
            echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['name']."</td>
            <td>".$row['mobile_number']."</td>
            <td>".$row['username']."</td>
            <td>".$row['email']."</td>
            <td>".$row['address']."</td>

            
        </tr>";
        }
    }
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>

<?php 
    if($_SERVER["REQUEST_METHOD"]=="GET"){
        echo "
        <tr>
            <th>U-id</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>Username</th>
            <th>Email</th>
            <th>Address</th>
            
        </tr>";
        check_for_valid($conn);
    }
?>
