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
  die("Connection failed: " . $conn->connect_error);
}

echo '<div class="container">';
echo "<h2>STUDENTS LIST</h2>";

  $sql = "Select * from managestudent";
  $result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<table>
          <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Action</th>
          </tr>";
  
  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["name"] . "</td>";
    echo "<td class='action-links'>

            <a href='detail.php?id=" . $row["name"] . "' 
            class='detail-btn'>Detail</a> 

            <a href='update.php?id=" . $row["id"] . "' 
            class='update-btn'>Update</a> 

           <a href='delete.php?id=" . $row["id"] . "' 
    class='delete-btn' 
    onclick=\"return confirm('Are you sure you want to delete this student?');\">
    Delete
            </a>
          </td>";
    echo "</tr>";
  }
  echo "</table>";

} else {
  echo " <br> No students found.";
}

echo '</div>';
$conn->close();
?>
