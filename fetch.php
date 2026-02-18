<?php
if(file_exists("messages.txt")){
    echo nl2br(file_get_contents("messages.txt"));
}
?>
