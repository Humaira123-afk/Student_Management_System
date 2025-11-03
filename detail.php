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


echo '<div class="container">';

$sql = "SELECT * FROM managestudent WHERE name = " . $_GET["name"];
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo "<h2>STUDENT DETAIL</h2>";
    echo '<a href="listing.php" class="back-link"> Click Here To Go Back To List</a><br>';

    echo "<table>";

    echo "<tr>
    <td>ID</td>
    <td>" . $row['id'] ."</td>
    </tr>";

    echo "<tr>
    <td>Name</td>
    <td>" . $row['name'] . "</td>
    </tr>";

    echo "<tr>
    <td>Father Name</td>
    <td>" . $row['fName'] . "</td>
    </tr>";

    echo "<tr>
    <td>DOB</td>
    <td>" . $row['dob'] . "</td>
    </tr>";

    echo "<tr>
    <td>Email</td>
    <td>" . $row['email'] . "</td>
    </tr>";

    echo "<tr>
    <td>Phone</td>
    <td>" . $row['phone'] . "</td>
    </tr>";

    echo "<tr>
    <td>Address</td>
    <td>" . $row['address'] . "</td>
    </tr>";

    echo "<tr>
    <td>Gender</td>
    <td>" . $row['gender'] . "</td>
    </tr>";

    echo "<tr>
    <td>Class</td>
    <td>" . $row['class'] . "</td>
    </tr>";

    echo "<tr>
    <td>Section</td>
    <td>" . $row['section'] . "</td>
    </tr>";

    echo "<tr>
    <td>Enrollment Date</td>
    <td>" . $row['enrollmentDate'] . "</td>
    </tr>";

    echo "</table>";
    
} else {
   "No student found";
}

echo '</div>';

$conn->close();
?>