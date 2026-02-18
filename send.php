<?php
session_start();
if(isset($_POST['message'])){
    $user = $_SESSION['user'];
    $message = strip_tags($_POST['message']);
    $data = $user . ": " . $message . "\n";
    file_put_contents("messages.txt", $data, FILE_APPEND);
}
?>
