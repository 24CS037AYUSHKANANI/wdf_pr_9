
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Form - Save to File</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      margin: 0;
      padding: 0;
    }
    .form-container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.25);
      animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2d54b9;
    }
    label {
      font-weight: bold;
      margin-top: 12px;
      display: block;
    }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin: 6px 0 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
      transition: 0.3s;
    }
    input:focus, textarea:focus, select:focus {
      border-color: #2d54b9;
      outline: none;
      box-shadow: 0 0 5px rgba(45,84,185,0.4);
    }
    button {
      width: 100%;
      padding: 12px;
      background: #2d54b9;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #1a3a80;
    }
    .success {
      color: green;
      font-weight: bold;
      text-align: center;
      margin-bottom: 15px;
    }
    .error {
      color: red;
      font-size: 14px;
      margin-bottom: 10px;
      display: block;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Student Registration</h2>

  <?php
  $successMsg = "";
  $errorMsg = "";

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Collect form data
      $name = htmlspecialchars($_POST["name"]);
      $enrollment = htmlspecialchars($_POST["enrollment_no"]);
      $email = htmlspecialchars($_POST["email"]);
      $dob = htmlspecialchars($_POST["dob"]);
      $course = htmlspecialchars($_POST["course"]);
      $hobbies = htmlspecialchars($_POST["hobbies"]);

      if ($name && $enrollment && $email && $dob && $course && $hobbies) {
          // Format data
          $data = "Name: $name | Enrollment: $enrollment | Email: $email | DOB: $dob | Course: $course | Hobbies: $hobbies" . PHP_EOL;

          // Save into text file
          file_put_contents("students.txt", $data, FILE_APPEND);

          $successMsg = "🎉 Form submitted successfully! Data saved in students.txt";
      } else {
          $errorMsg = "⚠ Please fill all fields!";
      }
  }
  ?>

  <?php if ($successMsg) echo "<p class='success'>$successMsg</p>"; ?>
  <?php if ($errorMsg) echo "<p class='error'>$errorMsg</p>"; ?>

  <form method="POST" action="">
    <label for="name">Full Name</label>
    <input type="text" name="name" placeholder="Enter your full name" required>

    <label for="enrollment_no">Enrollment No</label>
    <input type="text" name="enrollment_no" placeholder="e.g., 24CS001" required>

    <label for="email">Email</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <label for="dob">Date of Birth</label>
    <input type="date" name="dob" required>

    <label for="course">Course</label>
    <select name="course" required>
      <option name="course" value="">-- Select Course --</option>
      <option name="course" value="CSE">CSE</option>
      <option name="course" value="IT">IT</option>
      <option name="course" value="ECE">ECE</option>
      <option name="course" value="EEE">EEE</option>
      <option name="course" value="ME">ME</option>
    </select>

    <label for="hobbies">Hobbies</label>
    <textarea name="hobbies" rows="2" placeholder="E.g., Reading, Coding, Sports" required></textarea>

    <button type="submit">Submit</button>
  </form>
</div>

</body>
</html>
