<!DOCTYPE html>
<head>
  <link rel="stylesheet" href="style.css">
</head>


<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "management";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Failed to connect with database: " . $conn->connect_error);
}

echo '<div class="card">';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $class = $_POST['class'];

    $updateSql = "UPDATE managestudent SET name='$name', dob='$dob', email='$email', phone='$phone', address='$address', class='$class' WHERE id =$id";

    if ($conn->query($updateSql) === TRUE) {

        echo '<h1 class="title">UPDATE STUDENT DATA</h1>';
        echo '<div class="success-msg">Record updated successfully</div>';
        echo '<a href="listing.php" class="view-btn">Click Here To Go Back To List</a>';

    } else {
        echo '<h1 class="title">UPDATE STUDENT DATA</h1>';
        echo '<div class="error-msg">Error: ' . $conn->error . '</div>';
        echo '<a href="listing.php" class="view-btn">Click Here To Go Back To List</a>';
    }
    
} else {
   if (isset($_GET['id'])) {
    $id = $_GET['id'];
   } else {
    $id = 0;
   }

    if ($id == 0) {
        echo '<h1 class="title">UPDATE STUDENT DATA</h1>';
        echo '<div class="error-msg">No student ID provided</div>';
        echo '<a href="listing.php" class="view-btn">Click Here To Go Back To List</a>';
    } else {
        $sql = "SELECT * FROM managestudent WHERE id = $id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            
            echo '<h1 class="title">UPDATE STUDENT DATA</h1>';
            echo '<form method="POST" action="update.php" class="student-form">';
            echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
            
            echo '<label for="name">Full Name</label>';
            echo '<input type="text" name="name" id="name" value="' . $row['name'] . '" required>';


            echo '<label for="dob">Date of Birth</label>';
            echo '<input type="date" name="dob" id="dob" value="' . $row['dob'] . '" required>';

            echo '<label for="email">Email</label>';
            echo '<input type="email" name="email" id="email" value="' . $row['email'] . '" required>';
            
            echo '<label for="phone">Phone Number</label>';
            echo '<input type="number" name="phone" id="phone" value="' . $row['phone'] . '" required>';
            
            echo '<label for="address">Address</label>';
            echo '<input type="text" name="address" id="address" value="' . $row['address'] . '" required>';
            
            echo '<label for="class">Class</label>';
            echo '<input type="text" name="class" id="class" value="' . $row['class'] . '" required>';
    
            echo '<button type="submit" class="button">Update Student</button>';
            echo '</form>';
            
            echo '<a href="listing.php" class="view-btn">Go Back To List</a>';
            
        } else {
            echo '<h1 class="title">UPDATE STUDENT DATA</h1>';
            echo '<div class="error-msg">Student not found</div>';
            echo '<a href="listing.php" class="view-btn">Go Back To List</a>';
        }
    }
}

echo '</div>';

$conn->close();
?>