<div class="modal fade" id="hobiModal" tabindex="-1" aria-labelledby="hobiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" style="max-width: 90vw;"> 
        <form method="POST" enctype="multipart/form-data" action="module/barang/action/md_create.php">
            <div class="modal-content">
                <div class="modal-header">
                   
               
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <!-- Banner Image -->
                    
                    <img class="banner-image mb-4"  src="https://cf.shopee.co.id/file/id-11134258-7rase-m5dyye1ljepsdf" alt="Banner"style="width: 100%; height: auto;">
                    <!-- Gambar Tambahan -->
                    <img width="invalid-value" height="invalid-value" class="ewoUBM NYfhVV" style="width: 100%; height: auto;" src="https://down-aka-id.img.susercontent.com/id-11134210-7rask-m50zr75qin0m3e.webp">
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
