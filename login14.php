<?php
session_start();
include "db14.php";
$message = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $message = "All fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users14 WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $row = $result->fetch_assoc();
            if(password_verify($password, $row['password'])){
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $row['role'];
                header("Location: dashboard14.php"); // redirect after login
                exit; // very important
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Username not found!";
        }
        $stmt->close();
    }
}
?>
