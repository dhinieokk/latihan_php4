<?php
//query untuk mengambil data article
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$hasil1 = $conn->query($sql1);

//menghitung jumlah baris data article
$jumlah_article = $hasil1->num_rows;
?>
<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-2">
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 card-hover overflow-hidden" style="border-top: 5px solid var(--udinus-gold) !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title fw-bold text-udinus mb-1"><i class="bi bi-newspaper text-gold me-2"></i>Article</h5> 
                        <span class="text-muted small">Total Artikel</span>
                    </div>
                    <div>
                        <span class="badge rounded-pill fs-3 px-3 py-2" style="background-color: var(--udinus-blue); color: var(--udinus-gold); border: 2px solid var(--udinus-gold);"><?php echo $jumlah_article; ?></span>
                    </div> 
                </div>
            </div>
        </div>
    </div> 
    <div class="col">
        <div class="card border-0 shadow-sm rounded-4 card-hover overflow-hidden" style="border-top: 5px solid var(--udinus-blue) !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title fw-bold text-udinus mb-1"><i class="bi bi-camera text-gold me-2"></i>Gallery</h5> 
                        <span class="text-muted small">Total Galeri</span>
                    </div>
                    <div>
                        <span class="badge rounded-pill fs-3 px-3 py-2 bg-light text-secondary border">0</span>
                    </div> 
                </div>
            </div>
        </div>
    </div> 
</div>
