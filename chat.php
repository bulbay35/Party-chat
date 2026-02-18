<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Party Chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="chat-container">
    <div class="top-bar">
        <h3>Hoşgeldin <?php echo $_SESSION['user']; ?></h3>
        <a href="logout.php">Çıkış</a>
    </div>

    <div class="video-area">
        <video id="localVideo" autoplay muted></video>
    </div>

    <div class="messages" id="messages"></div>

    <div class="input-area">
        <input type="text" id="messageInput" placeholder="Mesaj yaz...">
        <button onclick="sendMessage()">Gönder</button>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
