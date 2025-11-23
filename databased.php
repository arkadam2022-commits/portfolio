<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_data";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if database exists
$db_check = $conn->query("SHOW DATABASES LIKE '$dbname'");

if($db_check->num_rows == 0) {
    // If database does not exist, create it
    $sql = "CREATE DATABASE $dbname";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully";
    } else {
        echo "Error creating database: " . $conn->error;
    }
} else {
    // echo "Database already exists";
}

// now create tables 
$tablename ="products";
$tablename2="user_data";
$tablename3= "disease_table";
$tablename4= "feedback";
$tablename5= "appointments";

$conn->select_db($dbname);

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE '$tablename'");

if($table_check->num_rows == 0) {
    // If table does not exist, create it
    $sql = "CREATE TABLE $tablename (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        product_name VARCHAR(30) NOT NULL UNIQUE,
        price INT(6)
    )";
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
} else {
    //echo "Table already exists";
}

//now cretate second table

$table_check = $conn->query("SHOW TABLES LIKE '$tablename2'");


if($table_check->num_rows == 0) {
    // If table does not exist, create it
    $sql = "CREATE TABLE $tablename2 (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(30) NOT NULL ,
        mobile_number INT(10),
        email VARCHAR(30),
        address VARCHAR(50),
        username VARCHAR(50) UNIQUE,
        password VARCHAR(20)
        
    )";
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}


//create table for management of disease 
$table_check = $conn->query("SHOW TABLES LIKE '$tablename3'");


if($table_check->num_rows == 0) {
    // If table does not exist, create it
    $sql = "CREATE TABLE $tablename3 (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        disease_name VARCHAR(50) NOT NULL ,
        symptoms VARCHAR(200) NOT NULL ,
        description VARCHAR(500) NOT NULL,
        medicine VARCHAR(500) ,
        added_by VARCHAR(30)      
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}

// create table for feedback
$table_check = $conn->query("SHOW TABLES LIKE '$tablename4'");

if($table_check->num_rows == 0) {
    // If table does not exist, create it
    $sql = "CREATE TABLE $tablename4 (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL ,
        email VARCHAR(200) NOT NULL ,
        comments VARCHAR(500) NOT NULL
            
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}

// create table for appointments
$table_check = $conn->query("SHOW TABLES LIKE '$tablename5'");

if($table_check->num_rows == 0) {
    // If table does not exist, create it
    $sql = "CREATE TABLE $tablename5 (        
                id INT AUTO_INCREMENT PRIMARY KEY,
                sender_id INT,
                owner_name VARCHAR(100) NOT NULL,
                contact_number VARCHAR(15) NOT NULL,
                email_address VARCHAR(100) NOT NULL,
                pet_name VARCHAR(50) NOT NULL,
                species VARCHAR(50) NOT NULL,
                breed VARCHAR(50) NOT NULL,
                age INT NOT NULL,
                gender VARCHAR(10) NOT NULL,
                health_concerns TEXT NOT NULL,
                preferred_date DATE NOT NULL,
                preferred_time TEXT NOT NULL,
                additional_notes TEXT,
                approve_status TEXT
            )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}
$conn->close();

?>
