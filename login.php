<?php
session_start();
$_SESSION['user'] = $_POST['username'];
header("Location: chat.php");
?>
