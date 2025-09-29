<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Bot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  
    <div class="modal fade" id="balaschatModal" tabindex="-1" aria-labelledby="balaschatModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="balaschatModalLabel">Chat Bot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="chatBox" style="height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                        <!-- Chat messages will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="text" id="chatMessage" class="form-control" placeholder="Ketik pesan...">
                    <button class="btn btn-primary" id="sendMessage">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            function loadChat() {
                $.get("module/Keamanan/server.php", function(data) {
                    $("#chatBox").html(data);
                    $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);
                });
            }
            
            loadChat(); // Load chat saat halaman dimuat
            
            $("#sendMessage").click(function(){
                var message = $("#chatMessage").val().trim();
                if (message !== "") {
                    $("#chatBox").append('<div class="text-end"><span class="badge bg-primary p-2">Anda: ' + message + '</span></div>');
                    $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);
                    
                    $.post("module/Keamanan/server.php", { chatMessage: message }, function(response) {
                        console.log("Pesan terkirim ke server: " + response);
                    }).fail(function() {
                        console.log("Gagal mengirim pesan.");
                    });
                    
                    $("#chatMessage").val(""); // Kosongkan input setelah dikirim
                }
            });
            
            $("#chatMessage").keypress(function(event) {
                if (event.which === 13) { // Enter key
                    $("#sendMessage").click();
                }
            });
            
            setInterval(loadChat, 3000); // Refresh chat tiap 3 detik untuk mendapatkan balasan
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
