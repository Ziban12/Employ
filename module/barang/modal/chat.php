<!-- Modal Chat -->
<div class="modal fade" id="chatModal1" tabindex="-1" aria-labelledby="chatModal1Label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chat</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="chatBox" class="border p-2 mb-2" style="height: 300px; overflow-y: auto;">
                    <!-- Pesan akan muncul di sini -->
                </div>
                <div class="d-flex">
                    <input type="text" class="form-control" id="chatInput" placeholder="Ketik pesan...">
                    <button class="btn btn-primary ms-2" id="sendChat">Kirim</button>
                </div>
                
            </div>
        </div>
        
    </div>
</div>

<!-- Bootstrap & jQuery -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        $("#sendChat").click(function() {
            let message = $("#chatInput").val().trim();

            if (message !== "") {
                // Tampilkan pesan Anda di sebelah kanan (warna biru)
                $("#chatBox").append('<div class="text-end"><span class="badge bg-primary p-2">Anda: ' + message + '</span></div>');
                $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);

                // Kirim ke server menggunakan AJAX
                $.ajax({
                    url: "module/Keamanan/server.php",
                    type: "POST",
                    data: { chatMessage: message },
                    success: function(response) {
                        console.log("Pesan terkirim ke server: " + response);
                    },
                    error: function() {
                        console.log("Gagal mengirim pesan.");
                    }
                });

                $("#chatInput").val(""); // Kosongkan input setelah dikirim
            }
        });

        // Fungsi untuk mengambil pesan terbaru dari server
        function getMessages() {
            $.ajax({
                url: "module/Keamanan/server.php",
                type: "GET",
                success: function(data) {
                    $("#chatBox").html(data);
                    $("#chatBox").scrollTop($("#chatBox")[0].scrollHeight);
                }
            });
        }

        // Refresh chat setiap 3 detik untuk mendapatkan balasan
        setInterval(getMessages, 3000);
    });
</script>
