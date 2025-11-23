<!-- register.php -->

<?php
include_once("databased.php");

$servername = "localhost"; // server name
$username = "root"; // database username
$password = ""; // database password
$dbname = "project_data"; //database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

function check_for_unique($username , $conn ): bool{
    $sql = "SELECT * FROM `user_data` WHERE username ='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo"username exist";
        return false;
    }
    else{
        echo "usename not exist";
        return true;
    }

}

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if($_SERVER ["REQUEST_METHOD"] == "POST"){

    $name = $_POST ["name"];
    $mobile = intval($_POST ["mobile_num"]);
    $email = $_POST ["email"];
    $address = $_POST ["address"];
    $username = $_POST["username"];
    $password = $_POST ["password"];

    $check = check_for_unique($username, $conn );
    if($check){
        $query = "INSERT INTO `user_data` ( `name`, `mobile_number`, `email`, `address`, `username`, `password`) VALUES ('$name', '$mobile', '$email', '$address', '$username', '$password')";
        $result = $conn->query($query); 
        if($result){
            setcookie("is_register", "1", time() + (86400));        

        }
        
    }
}


?>
