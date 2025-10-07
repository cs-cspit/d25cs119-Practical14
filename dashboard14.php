<?php
session_start(); // Must be first line
if(!isset($_SESSION['username'])){
    header("Location: login14.php?msg=Please login!");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard 14</title>
    <style>
        body {
            background: #f3f2f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-align: center;
            padding: 50px;
        }
        h2 {
            font-size: 28px;
            color: #4a148c;
            margin-bottom: 40px;
        }
        .btn {
            display: inline-block;
            margin: 12px;
            padding: 15px 25px;
            background: #7b1fa2;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #4a148c;
        }
    </style>
</head>
<body>

<h2>👤 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

<a href="create_event14.php" class="btn">Add Event</a>
<a href="read_events14.php" class="btn">View Events</a>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="admin_dashboard14.php" class="btn">Admin Dashboard</a>
<?php endif; ?>

<a href="logout14.php" class="btn">Logout</a>

</body>
</html>
