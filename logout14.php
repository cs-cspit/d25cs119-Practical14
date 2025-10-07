<?php
session_start();
session_unset();
session_destroy();
header("Location: login14.php?msg=You have logged out successfully.");
exit;
?>