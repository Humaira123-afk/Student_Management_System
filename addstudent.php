<!DOCTYPE html>
<head>
  <title>Add Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-section">
  <div class="card">
    <h1 class="title"> STUDENT MANAGEMENT SYSTEM</h1>

    <form action="db.php" method="post" class="student-form">
      <label for="name">Full Name</label>
      <input type="text" name="name" id="name" required>

      <label for="fName">Father Name</label>
      <input type="text" name="fName" id="fName" required>

      <label for="dob">Date of Birth</label>
      <input type="date" name="dob" id="dob" required>

      <label for="email">Email</label>
      <input type="email" name="email" id="email" required>

      <label for="phone">Phone Number</label>
      <input type="number" name="phone" id="phone" required>

      <label for="address">Address</label>
      <input type="text" name="address" id="address" required>

      <label for="class">Class</label>
      <input type="text" name="class" id="class">

      <div class="gender-group">
        <label>Gender</label>
        <div class="gender-options">
          <label><input type="radio" name="gender" value="Male" required> Male</label>
          <label><input type="radio" name="gender" value="Female" required> Female</label>
        </div>
      </div>

      <label for="section">Section</label>
      <select name="section" id="section" required>
        <option value="">Select Section</option>
        <option>G</option>
        <option>B</option>
      </select>

      <label for="enrollment_date">Enrollment Date</label>
      <input type="date" name="enrollmentDate" id="enrollment_date" required>

      <button type="submit" class="button">Submit</button>
    </form>

    <a href="listing.php" class="view-btn">View Students</a>
  </div>
</div>
