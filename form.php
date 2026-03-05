<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $conn = mysqli_connect("localhost", "root", "", "event_db");

    if (!$conn) {
        $_SESSION['error'] = "Database connection failed!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    $college_id = mysqli_real_escape_string($conn, $_POST['college_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $event = mysqli_real_escape_string($conn, $_POST['event']);

    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "❌ Invalid Email Format!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // Check duplicate College ID or Email
    $check = mysqli_query($conn, 
        "SELECT college_id, email FROM students 
         WHERE college_id='$college_id' OR email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {

        $row = mysqli_fetch_assoc($check);

        if ($row['college_id'] == $college_id) {
            $_SESSION['error'] = "❌ College ID '$college_id' already exists!";
        } elseif ($row['email'] == $email) {
            $_SESSION['error'] = "❌ Email '$email' is already registered!";
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // Insert student
$sql = "INSERT INTO `students` (`college_id`, `name`, `email`, `dob`, `department`, `event`, `phone`) VALUES ('$college_id', '$name', '$email', '$dob', '$department', '$event', '$phone')";


    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "✅ Student Registered Successfully!";
    } else {
        $_SESSION['error'] = "Insert failed: " . mysqli_error($conn);
    }

    mysqli_close($conn);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration - Veltech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <header>
<nav class="navbar navbar-expand-lg custom-navbar fixed-top">
                <div class="container">

      <a class="navbar-brand fw-bold" href="index.html">HOME</a>

      <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

          <li class="nav-item">
            <a class="nav-link active" href="events.html">Events</a>
          </li>

          <li class="nav-item">
            <a class="nav-link register-btn" href="form.php">Register</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              About
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Academics</a></li>
              <li><a class="dropdown-item" href="#">Admissions</a></li>
              <li><a class="dropdown-item" href="#">Contact Us</a></li>
            </ul>
          </li>

        </ul>

      </div>
    </div>
  </nav>
</header>

<div class="form-container" style="max-width: 600px; padding: 40px; border-radius: 30px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 40px 100px rgba(0,0,0,0.4);">

    <h1 style="color: white; font-size: 2.5rem; text-shadow: 2px 2px 10px rgba(0,0,0,0.3); margin-bottom: 30px;">🎓 Student Registration</h1>

    <!-- Success Message -->
    <?php if(isset($_SESSION['success'])): ?>
        <div style="background: rgba(46, 204, 113, 0.2); color: #2ecc71; padding: 15px; border-radius: 12px; border: 1px solid rgba(46, 204, 113, 0.3); margin-bottom: 25px; text-align: center; font-weight: bold; animation: slideDown 0.5s ease;">
            <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
            ?>
        </div>
    <?php endif; ?>

    <!-- Error Message -->
    <?php if(isset($_SESSION['error'])): ?>
        <div style="background: rgba(231, 76, 60, 0.2); color: #e74c3c; padding: 15px; border-radius: 12px; border: 1px solid rgba(231, 76, 60, 0.3); margin-bottom: 25px; text-align: center; font-weight: bold; animation: slideDown 0.5s ease;">
            <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">College ID <span class="required" style="color: #ff8c00;">*</span></label>
                    <input type="text" name="college_id" placeholder="VTU2025001" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">Full Name <span class="required" style="color: #ff8c00;">*</span></label>
                    <input type="text" name="name" placeholder="John Doe" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label style="color: white;">Email <span class="required" style="color: #ff8c00;">*</span></label>
            <input type="email" name="email" placeholder="john@example.com" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">Date of Birth <span class="required" style="color: #ff8c00;">*</span></label>
                    <input type="date" name="dob" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">Phone <span class="required" style="color: #ff8c00;">*</span></label>
                    <input type="tel" name="phone" pattern="[0-9]{10}" placeholder="10 Digit Number" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">Department <span class="required" style="color: #ff8c00;">*</span></label>
                    <select name="department" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                        <option value="">Select Dept</option>
                        <option value="CSE">CSE</option>
                        <option value="ECE">ECE</option>
                        <option value="MECH">MECH</option>
                        <option value="CIVIL">CIVIL</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label style="color: white;">Event <span class="required" style="color: #ff8c00;">*</span></label>
                    <select name="event" required style="background: rgba(255,255,255,0.9); border: none; padding: 12px 20px;">
                        <option value="">Select Event</option>
                        <option value="hackathon">Hackathon 2026</option>
                        <option value="ai_workshop">AI Workshop</option>
                        <option value="seminar">Tech Seminar</option>
                        <option value="tech_fest">Technical Fest</option>
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" style="background: linear-gradient(135deg, #ff8c00, #ff5e00); border: none; padding: 18px; font-size: 1.2rem; font-weight: bold; margin-top: 20px; transition: 0.3s; box-shadow: 0 10px 20px rgba(255, 94, 0, 0.3);">Register Now 🚀</button>

    </form>

</div>

<style>
@keyframes slideDown {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
input, select {
    transition: all 0.3s;
}
input:focus, select:focus {
    transform: scale(1.02);
    box-shadow: 0 5px 15px rgba(255,255,255,0.2) !important;
}
button:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 30px rgba(255, 94, 0, 0.5) !important;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>