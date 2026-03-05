<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "event_db");
$sql = "SELECT * FROM students ORDER BY college_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="form.css">
    <style>
        .table-container { max-width: 1200px; margin: 20px auto; background: rgba(255,255,255,0.95); padding: 30px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f5f5f5; }
        .college-id { font-weight: bold; color: #2196F3; background: #e3f2fd; padding: 6px 12px; border-radius: 6px; }
        .action-links { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn-link { text-decoration: none; padding: 8px 15px; border-radius: 6px; font-weight: bold; color: white; transition: 0.3s; }
        .btn-dashboard { background: linear-gradient(135deg, #1e3c72, #2a5298); }
        .btn-dashboard:hover { box-shadow: 0 4px 10px rgba(30, 60, 114, 0.4); transform: translateY(-2px); }
        .btn-logout { background: linear-gradient(135deg, #d9534f, #c9302c); }
        .btn-logout:hover { box-shadow: 0 4px 10px rgba(217, 83, 79, 0.4); transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="table-container">
        <h1>📋 All Students (<?php echo mysqli_num_rows($result); ?>)</h1>
        <div class="action-links">
            <a href="dashboard.php" class="btn-link btn-dashboard">📊 Back to Dashboard</a>
            <a href="logout.php" class="btn-link btn-logout">Logout 🚪</a>
        </div>
        <table>
            <tr><th>College ID</th><th>Name</th><th>Email</th><th>DOB</th><th>Department</th><th>Event</th><th>Phone</th><th>Registered</th></tr>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><span class="college-id"><?php echo htmlspecialchars($row['college_id']); ?></span></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo $row['dob']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td><span style="background: rgba(255,140,0,0.1); padding: 4px 8px; border-radius: 5px;"><?php echo htmlspecialchars($row['event']); ?></span></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['reg_date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>
