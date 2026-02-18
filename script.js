// Kamera + Mikrofon Açma
navigator.mediaDevices.getUserMedia({ video: true, audio: true })
.then(stream => {
    document.getElementById("localVideo").srcObject = stream;
})
.catch(error => {
    console.log("Kamera açılamadı:", error);
});

// Mesaj Gönderme
function sendMessage() {
    let message = document.getElementById("messageInput").value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "send.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("message=" + message);

    document.getElementById("messageInput").value = "";
}

// Mesajları Otomatik Çekme
setInterval(() => {
    fetch("fetch.php")
    .then(response => response.text())
    .then(data => {
        document.getElementById("messages").innerHTML = data;
    });
}, 1000);
