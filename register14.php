<?php
include "db14.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $message = "All fields are required!";
    } elseif(strlen($username) < 3){
        $message = "Username must be at least 3 characters!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users14 (username,password) VALUES (?,?)");
        $stmt->bind_param("ss",$username,$hashed);

        if($stmt->execute()){
            $message = "Registration successful! <a href='login14.php'>Login here</a>";
        } else {
            $message = "Username already exists!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register 14</title>
<style>
body {
    background: #f3f2f7;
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
    width:350px;
    color:#fff;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}
.box:hover { transform: translateY(-5px); }
h2 { margin-bottom:20px; font-size:24px; }
input { width:90%; padding:10px; margin:10px 0; border-radius:8px; border:none; font-size:14px; }
button { width:95%; padding:12px; background:#4a148c; border:none; color:#fff; border-radius:8px; cursor:pointer; font-weight:bold; transition:0.3s; }
button:hover { background:#6a1b9a; }
.msg { margin-top:15px; background:#fff; color:#7b1fa2; padding:8px; border-radius:6px; font-weight:bold; }
a { color:#ffeb3b; text-decoration:none; }
</style>
</head>
<body>
<div class="box">
<h2>Register 14</h2>
<form method="post">
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit">Register</button>
</form>
<?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
<p>Already registered? <a href="login14.php">Login</a></p>
</div>
</body>
</html>
