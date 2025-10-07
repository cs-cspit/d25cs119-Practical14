<?php
session_start();
include "db14.php";
if(!isset($_SESSION['username'])) header("Location: login14.php");

$message = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date = $_POST['event_date'];

    if(empty($title) || empty($event_date)){
        $message = "Title and Date are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO events14 (title, description, event_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $event_date);
        if($stmt->execute()){
            $message = "Event added successfully!";
        } else {
            $message = "Failed to add event!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Event 14</title>
<style>
body {
    background:#f3f2f7;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.box {
    background:#7b1fa2;
    padding:30px 25px;
    border-radius:15px;
    width:400px;
    color:#fff;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
h2 { margin-bottom:20px; font-size:24px; }
input, textarea { width:95%; padding:10px; margin:10px 0; border-radius:8px; border:none; font-size:14px; }
button { width:100%; padding:12px; background:#4a148c; border:none; color:#fff; border-radius:8px; cursor:pointer; font-weight:bold; transition:0.3s; }
button:hover { background:#6a1b9a; }
.msg { margin-top:15px; background:#fff; color:#7b1fa2; padding:8px; border-radius:6px; font-weight:bold; }
a { color:#ffeb3b; text-decoration:none; display:block; margin-top:12px; }
</style>
</head>
<body>

<div class="box">
<h2>Add Event 14</h2>
<form method="post">
<input type="text" name="title" placeholder="Event Title" required><br>
<textarea name="description" placeholder="Event Description"></textarea><br>
<input type="date" name="event_date" required><br>
<button type="submit">Add Event</button>
</form>
<?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
<a href="read_events14.php">View All Events</a>
</div>

</body>
</html>
