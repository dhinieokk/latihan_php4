<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $judul = htmlspecialchars($row["judul"]);
    $tanggal = htmlspecialchars($row["tanggal"]);
    $username = htmlspecialchars($row["username"]);
    $isi = htmlspecialchars($row["isi"]);

    if ($keyword !== '') {
        $safeKeyword = htmlspecialchars($keyword);
        $highlight = '<span class="bg-danger-subtle">' . $safeKeyword . '</span>';
        $judul = str_ireplace($safeKeyword, $highlight, $judul);
        $tanggal = str_ireplace($safeKeyword, $highlight, $tanggal);
        $username = str_ireplace($safeKeyword, $highlight, $username);
        $isi = str_ireplace($safeKeyword, $highlight, $isi);
    }
?>
    <tr>
        <td class="fw-bold text-udinus"><?= $no++ ?></td>
        <td>
            <strong class="text-udinus fs-6"><?= $judul ?></strong>
            <br><small class="text-muted"><i class="bi bi-calendar-event me-1 text-gold"></i><?= $tanggal ?></small>
            <br><small class="text-muted"><i class="bi bi-person me-1 text-gold"></i><?= $username ?></small>
        </td>
        <td><span class="text-secondary small"><?= $isi ?></span></td>
        <td>
            <?php
            if ($row["gambar"] != '') {
                if (file_exists('img/' . $row["gambar"])) {
                    echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid rounded-3 shadow-sm" style="max-height: 100px; object-fit: cover;" alt="Gambar Artikel">';
                }
            }
            ?>
        </td>
        <td class="text-center">
            <a href="#" title="edit" class="btn btn-sm btn-outline-warning rounded-circle me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil-fill"></i></a>
            <a href="#" title="delete" class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-trash-fill"></i></a>

            <!-- Awal Modal Edit -->
            <div class="modal fade text-start" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelEdit<?= $row["id"] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <div class="modal-header bg-udinus text-white rounded-top-4" style="border-bottom: 3px solid var(--udinus-gold);">
                            <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabelEdit<?= $row["id"] ?>"><i class="bi bi-pencil-square text-gold me-2"></i>Edit Article</h1>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label for="judul" class="form-label fw-semibold text-udinus">Judul</label>
                                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                    <input type="text" class="form-control rounded-3" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="isi" class="form-label fw-semibold text-udinus">Isi</label>
                                    <textarea class="form-control rounded-3" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="gambar" class="form-label fw-semibold text-udinus">Ganti Gambar</label>
                                    <input type="file" class="form-control rounded-3" name="gambar">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-udinus d-block">Gambar Lama</label>
                                    <?php
                                    if ($row["gambar"] != '') {
                                        if (file_exists('img/' . $row["gambar"])) {
                                            echo '<img src="img/' . htmlspecialchars($row["gambar"]) . '" class="img-fluid rounded-3 shadow-sm border" style="max-height: 120px;" alt="Gambar Artikel">';
                                        }
                                    }
                                    ?>
                                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"]) ?>">
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 px-4 pb-4">
                                <button type="button" class="btn btn-light rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                                <input type="submit" value="Simpan Changes" name="simpan" class="btn btn-udinus rounded-3 fw-bold px-4">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal Edit -->

            <!-- Awal Modal Hapus -->
            <div class="modal fade text-start" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelHapus<?= $row["id"] ?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        <div class="modal-header bg-danger text-white rounded-top-4">
                            <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabelHapus<?= $row["id"] ?>"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Article</h1>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" action="" enctype="multipart/form-data">
                            <div class="modal-body p-4 text-center">
                                <i class="bi bi-trash text-danger display-3 mb-3 d-block"></i>
                                <p class="fs-6 text-dark mb-0">Yakin akan menghapus artikel<br><strong class="text-udinus">"<?= htmlspecialchars($row["judul"]) ?>"</strong>?</p>
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"]) ?>">
                            </div>
                            <div class="modal-footer border-top-0 justify-content-center pb-4">
                                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                <input type="submit" value="Hapus" name="hapus" class="btn btn-danger rounded-3 fw-bold px-4">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Akhir Modal Hapus -->
        </td>
    </tr>
<?php
}
$stmt->close();
?>
