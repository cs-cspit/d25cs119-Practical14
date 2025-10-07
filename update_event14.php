<?php
session_start();
include "db14.php";
if(!isset($_SESSION['username'])) header("Location: login14.php");

if(!isset($_GET['id'])) die("ID not specified!");
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM events14 WHERE id=$id");
if($result->num_rows!==1) die("Event not found!");
$event = $result->fetch_assoc();

$message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date = $_POST['event_date'];

    if(empty($title) || empty($event_date)){
        $message = " Title and Date are required!";
    } else {
        $stmt = $conn->prepare("UPDATE events14 SET title=?, description=?, event_date=? WHERE id=?");
        $stmt->bind_param("sssi",$title,$description,$event_date,$id);
        if($stmt->execute()){
            $message = " Event updated successfully!";
            $event['title']=$title;
            $event['description']=$description;
            $event['event_date']=$event_date;
        } else {
            $message = " Failed to update event!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Update Event 14</title>
<style>
body{background:#f5f0ff;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:#ca79e0;padding:30px;border-radius:12px;width:400px;color:white;text-align:center;box-shadow:0 0 10px #888;}
input, textarea{width:95%;padding:8px;margin:8px 0;border-radius:5px;border:none;}
button{width:100%;padding:10px;background:#8e2f9e;border:none;color:white;border-radius:6px;cursor:pointer;font-weight:bold;}
.msg{margin-top:10px;background:white;color:#8e2f9e;padding:6px;border-radius:6px;font-weight:bold;}
a{display:block;margin-top:12px;color:yellow;text-decoration:none;}
</style>
</head>
<body>
<div class="box">
<h2> Update Event 14</h2>
<form method="post">
<input type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required><br>
<textarea name="description"><?php echo htmlspecialchars($event['description']); ?></textarea><br>
<input type="date" name="event_date" value="<?php echo $event['event_date']; ?>" required><br>
<button type="submit">Update Event</button>
</form>
<?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
<a href="read_events14.php"> Back to Events</a>
</div>
</body>
</html>
