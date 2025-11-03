<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<div class="scontainer">

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Failed to connect with database: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $fName = $_POST['fName'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $enrollmentDate = $_POST['enrollmentDate'];

    $sql = "INSERT INTO managestudent (name, fName, dob, email, phone, address, gender, class, section, enrollmentDate)
            VALUES ('$name', '$fName', '$dob', '$email', '$phone', '$address', '$gender', '$class', '$section', '$enrollmentDate')";

    echo '<h2>STUDENT REGISTRATION</h2>';

    if ($conn->query($sql) === TRUE) {
        echo '<div class="success-msg">Record Successfully Added</div>';

    } else {
        echo '<div class="error-msg">Error: ' . $conn->error . '</div>';
    }
    
    echo '<div class="btn-container">';
    echo '<a href="addstudent.php" class="back-link">Go Back to Form</a> ';
    echo '<a href="listing.php" class="view-btn">View All Students</a>';
    echo '</div>';
}

$conn->close();
?>
</div>

