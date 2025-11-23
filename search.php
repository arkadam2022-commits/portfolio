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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query = $_POST['query'];
    
    // $sql1 = "SELECT * FROM products WHERE product_name LIKE '%$query%'";
    // $result1 = $conn->query($sql1);
    
    // echo"<h2> products <br> </h2>";
    // if ($result1->num_rows > 0) {

    //     while($row = $result1->fetch_assoc()) { 
    //         echo "<div class='product-card'>"; 
    //         echo "<img src='" . "animal2.jpg". "' alt='" . $row["product_name"] . "'>";
    //         echo "<div class='product-name'>" . $row["product_name"] . "</div>"; 
    //         echo "<div class='product-price'>₹" . $row["price"] . "</div>";
    //         echo "</div>";
    //     }

    // } 

    // for disease information

    $sql2 = "SELECT * FROM disease_table WHERE disease_name LIKE '%$query%'";
    $result2 = $conn->query($sql2);
    echo"<style>
        body {
            background-image: url('animal3.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
        }
         
        #block {
            background-color: rgba(255, 255, 255, 0.5); /* Add transparency to the block's background */
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: auto;
            margin: auto;
            margin-top: 50px;
            min-height:400px;
        }
        </style> 
        <div id='block'>
        ";
    
    echo"<h1>DISEASES : <br> </h1>";
    if ($result2->num_rows > 0) {
        echo"<div class='disease_card-container'>";
        while($row = $result2->fetch_assoc()) { 
            echo "<div class='disease_card'>"; 
            echo "<h3>".$row["disease_name"]."</h3>";
            
            echo "<strong>Symptoms:</strong>";
            echo "<p>" .$row["symptoms"]."</p>";

            echo "<strong>". "Description" ."</strong>";
            echo "<p>" .$row["description"]."</p>";

            echo "<strong>". "Medicines" ."</strong>";
            echo "<p>" .$row["description"]."</p>";
            echo "</div>";
        }
        echo "</div>
        </div>";

    } else {
        echo "No results found.";
    }
    
}

$conn->close();
?>
