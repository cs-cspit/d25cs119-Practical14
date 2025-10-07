<?php
session_start();
include "db14.php";

if(!isset($_SESSION['username'])){
    header("Location: login14.php");
    exit;
}

// Fetch all events
$result = $conn->query("SELECT * FROM events14 ORDER BY event_date ASC");
if(!$result){
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Events 14</title>
    <style>
        body {
            background: #f3f2f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #4a148c;
            margin-bottom: 30px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 15px;
            background: #7b1fa2;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover { background: #4a148c; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #7b1fa2;
            color: #fff;
        }
        a.action-btn {
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            margin-right: 5px;
        }
        a.edit { background: #ff7043; }
        a.delete { background: #d32f2f; }
        a.back { background: #4a148c; margin-top: 15px; display: inline-block; }
    </style>
</head>
<body>

<h2>All Events 14</h2>

<a href="create_event14.php" class="btn">Add New Event</a>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Event Date</th>
    <th>Actions</th>
</tr>

<?php if($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo $row['event_date']; ?></td>
            <td>
                <a href="update_event14.php?id=<?php echo $row['id']; ?>" class="action-btn edit">Edit</a>
                <a href="delete_event14.php?id=<?php echo $row['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" style="text-align:center;">No events found.</td>
    </tr>
<?php endif; ?>
</table>

<a href="dashboard14.php" class="back">Back to Dashboard</a>

</body>
</html>
