
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="container">
<h2>Student Registration Form</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $course = htmlspecialchars($_POST['course']);

    // Create folder if it does not exist
    $folder = "registered_students";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Create separate file for each student
    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $_POST['name']);

    $filename = $folder . "/" . $safeName . "_" . time() . ".txt";

    // Store student details
    $data = "Student Name: " . $name . "\n";
    $data .= "Email: " . $email . "\n";
    $data .= "Phone: " . $phone . "\n";
    $data .= "Gender: " . $gender . "\n";
    $data .= "Course: " . $course . "\n";

    if (file_put_contents($filename, $data) !== false) {

        echo "<div class='result'>";
        echo "<h2>Registration Successful!</h2>";
        echo "<p><b>Name:</b> $name</p>";
        echo "<p><b>Email:</b> $email</p>";
        echo "<p><b>Phone:</b> $phone</p>";
        echo "<p><b>Gender:</b> $gender</p>";
        echo "<p><b>Course:</b> $course</p>";
        echo "<p>Student details saved successfully!</p>";
        echo "</div>";

    } else {
        echo "Unable to save student details.";
    }

} else {
?>

<form method="POST" id="regForm">

<label>Full Name:</label>
<input type="text" name="name" required>

<label>Email:</label>
<input type="email" name="email" required>

<label>Phone Number:</label>
<input type="tel" name="phone" required>

<label>Gender:</label>
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<label>Course:</label>
<select name="course" required>
<option value="">Select Course</option>
<option>Computer Science</option>
<option>Information Science</option>
<option>Electronics</option>
<option>Mechanical</option>
</select>

<button type="submit">Register</button>

</form>

<?php } ?>
</div>

<script>
$(document).ready(function() {
    $("#regForm").submit(function() {
        alert("Registration submitted!");
    });
});
</script>

</body>
</html>
