<?php
session_start();
include "db14.php";
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin') die("Access Denied!");

$result = $conn->query("SELECT id,username,role,created_at FROM users14 ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard 14</title>
<style>
body {
    background: #f5f5f7;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
    color: #333;
}
h2 {
    color: #4b2c91;
    margin-bottom: 20px;
}
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
th, td {
    padding: 12px 15px;
    text-align: left;
}
th {
    background: #6c3ab0;
    color: #fff;
    font-weight: 600;
}
tr:nth-child(even) {
    background: #f8f6fb;
}
tr:hover {
    background: #e9e0f7;
}
a {
    text-decoration: none;
    border-radius: 4px;
    padding: 6px 10px;
    font-size: 14px;
    transition: 0.3s;
}
a.delete {
    background: #e53935;
    color: #fff;
}
a.delete:hover {
    background: #b71c1c;
}
a.back {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 16px;
    background: #7b1fa2;
    color: #fff;
    border-radius: 6px;
    transition: 0.3s;
}
a.back:hover {
    background: #4a148c;
}
</style>
</head>
<body>
<h2>Admin Dashboard 14 - Users</h2>
<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Role</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id'];?></td>
    <td><?php echo htmlspecialchars($row['username']);?></td>
    <td><?php echo $row['role'];?></td>
    <td><?php echo $row['created_at'];?></td>
    <td>
        <?php if($row['username']!=='admin'): ?>
        <a href="delete_user14.php?id=<?php echo $row['id'];?>" class="delete" onclick="return confirm('Delete this user?')">Delete</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard14.php" class="back"> Back to Dashboard</a>
</body>
</html>
