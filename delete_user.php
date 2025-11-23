<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

function check_for_valid($uid,$conn){
    $sql2 = "SELECT * FROM `user_data` WHERE `id` = $uid";
    $result = mysqli_query($conn,$sql2);
    if(mysqli_num_rows($result)> 0){
        return true;
    }else{
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user ID from the POST request
    $user_id = $_POST['id'];

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if(check_for_valid($user_id,$conn)){
        // SQL query to delete the user with the specified ID
        $sql = "DELETE FROM `user_data` WHERE `id` = $user_id";

        if ($conn->query($sql) === TRUE) {
            echo "User deleted successfully";
        } else {
            echo "Error deleting user: " . $conn->error;
        }
    }
    else{
        echo "invalid uid";
    }
    

    // Close connection
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
