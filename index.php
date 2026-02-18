<?php
session_start();
if(isset($_SESSION['user'])){
    header("Location: chat.php");
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $_SESSION['user'] = $_POST['username'];
    header("Location: chat.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Party Chat - Giriş</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>🎉 Party Chat</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <button type="submit">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
