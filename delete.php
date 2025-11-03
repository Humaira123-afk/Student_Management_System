<!DOCTYPE html>
<head>
  <link rel="stylesheet" href="style.css">
</head>


<?php
$servername ="localhost";
$username = "root";
$password ="";
$dbname = "management";

$conn = new mysqli($servername , $username, $password, $dbname );

if($conn->connect_error){
    die ("Failed to connect to database") .$conn->connect_error;
}

echo '<div class="container">';
echo '<h2>DELETE STUDENT</h2>';

echo '<a href="listing.php" class="back-link"> Click Here To Go Back To List</a><br>';

$sql = "DELETE FROM managestudent WHERE id = " .$_GET['id'];

if($conn->query($sql)===TRUE){
    echo '<div class="success-msg">Record deleted successfully</div>';
} else
{
    echo '<div class="error-msg">Error: ' .$sql."<br>" .$conn->error . '</div>';
}

echo '</div>';

$conn->close();
?>