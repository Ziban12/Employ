<div class="modal fade" id="otomotifModal" tabindex="-1" aria-labelledby="otomotifModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" style="max-width: 90vw;"> 
        <form method="POST" enctype="multipart/form-data" action="module/barang/action/md_create.php">
            <div class="modal-content">
                <div class="modal-header">
                    <h6>otomotif</h6>
                <img src="module/barang/uploads/baju.jfif" alt="Elektronik">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <!-- Banner Image -->
                    <img class="img-fluid mb-3" src="https://cf.shopee.co.id/file/id-11134258-7rasd-m5dylagdnigwd0" alt="Banner" style="width: 100%; height: auto;">
                    
                    <!-- Gambar Tambahan -->
                    <img class="img-fluid mb-3" src="https://down-bs-id.img.susercontent.com/id-11134210-7rash-m4r7ml4eunpy91.webp" alt="Preview">
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const previewContainer = document.getElementById('preview');
        previewContainer.innerHTML = ''; // Bersihkan preview sebelumnya
        const files = event.target.files;

        Array.from(files).forEach(file => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Preview';
                img.classList.add('img-thumbnail'); // Gunakan Bootstrap class
                img.style.maxWidth = '150px';
                previewContainer.appendChild(img);
            };

            reader.readAsDataURL(file);
        });
    });
</script>
