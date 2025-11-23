<?php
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

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO appointments (sender_id, owner_name, contact_number, email_address, pet_name, species, breed, age, gender, health_concerns, preferred_date, preferred_time, additional_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssssisssss", $sender_id, $owner_name, $contact_number, $email_address, $pet_name, $species, $breed, $age, $gender, $health_concerns, $preferred_date, $preferred_time, $additional_notes);


// Set parameters and execute
$owner_name = $_POST['owner-name'];
$sender_id = $_POST['sender_id'];
$contact_number = $_POST['contact-number'];
$email_address = $_POST['email-address'];
$pet_name = $_POST['pet-name'];
$species = $_POST['species'];
$breed = $_POST['breed'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$health_concerns = $_POST['health-concerns'];
$preferred_date = $_POST['preferred-date'];
$preferred_time = $_POST['preferred-time'];
$additional_notes = $_POST['additional-notes'];

if ($stmt->execute()) {
    echo "Submitted successfully";
    $sql2 = "UPDATE `appointments` SET `approve_status`='not approved' WHERE `approve_status`IS NULL";
    $rusult2 = $conn->query($sql2);
} else {
    echo "Failed to submit: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
