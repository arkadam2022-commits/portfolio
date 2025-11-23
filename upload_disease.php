<?php
include_once("databased.php");

$servername = "localhost"; // server name
$username = "root"; // database username
$password = ""; // database password
$dbname = "project_data"; //database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);



// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if($_SERVER ["REQUEST_METHOD"] == "POST"){

    $disease_name = $_POST ["disease"];
    $symptoms = $_POST ["symptoms"];
    $description = $_POST ["description"];
    $medicine = $_POST ["medicine"];
    $added_by = $_POST ["added_by"];
    // $added_by ="shubham";
    

    
    $query = "INSERT INTO `disease_table` (`disease_name`, `symptoms`, `description`,`medicine`, `added_by`) 
              VALUES ('$disease_name', '$symptoms', '$description','$medicine', '$added_by')";
    $result = $conn->query($query); 
    if($result){
        setcookie("uploade", "1", time() + (86400));        

        echo "uploaded successfully";
    }
    else{
        setcookie("uploade", "0", time() + (86400));        

        echo"faild to upload";
    }
    
    
}

?>
