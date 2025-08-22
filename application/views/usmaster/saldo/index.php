<style>
    .upload-card {
        display: none;
        position: absolute;
        top: 20%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 50%;
        z-index: 1050;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .drag-area {
        border: 2px dashed #0d6efd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
    }

    .drag-area:hover {
        background: #f8f9fa;
        cursor: pointer;
    }
</style>
<div class="main-content col ps-0">
    <div class="p-3">
        <h1>Saldo Harian UNSPEC</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Master UNSPEC</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="col d-flex justify-content-end align-items-center gap-2 mb-3">
            <form method="GET" action="<?= site_url('saldo') ?>" class="d-flex">
                <div class="input-group" style="max-width: 250px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" placeholder="Search" name="search"
                        value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahSeqClose">
                <i class="bi bi-plus-circle"></i> Tambah
            </button>
            <button class="btn btn-success" onclick="toggleUploadCard()">
                <i class="bi bi-file-earmark-arrow-up"></i> Upload CSV
            </button>
        </div>
        <?php
        $perPage = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $perPage;
        $totalData = count($us_saldo_harian);
        $totalPages = ceil($totalData / $perPage);
        $paginatedUsSemesta = array_slice($us_saldo_harian, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>ND INET</th>
                        <th>Jenis Saldo</th>
                        <th>Tipe Pelanggan</th>
                        <th>Tanggal Input</th>
                        <th>Keterangan Close</th>
                        <th>Segmen Close</th>
                        <th>Subsegmen Close</th>
                        <th>Status</th>
                        <th>Nama Teknisi</th>
                        <th>Jenis Teknisi</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedUsSemesta)) : ?>
                        <?php foreach ($paginatedUsSemesta as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= htmlspecialchars($row['nd_inet']); ?></td>
                                <td><?= htmlspecialchars($row['jenis_saldo']); ?></td>
                                <td><?= htmlspecialchars($row['type_pelanggan']); ?></td>
                                <td><?= htmlspecialchars($row['tgl_input']); ?></td>
                                <td><?= htmlspecialchars($row['ket_close']); ?></td>
                                <td><?= isset($row['nama_seg_close']) ? htmlspecialchars($row['nama_seg_close']) : ''; ?></td>
                                <td><?= isset($row['nama_subseg_close']) ? htmlspecialchars($row['nama_subseg_close']) : ''; ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                                <td><?= htmlspecialchars($row['nama_teknisi']); ?></td>
                                <td><?= htmlspecialchars($row['jenis']); ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-warning text-white btn-sm"
                                            onclick="editData(
                                            '<?= addslashes($row['nd_inet']); ?>',
                                            '<?= addslashes($row['jenis_saldo']); ?>',
                                            '<?= addslashes($row['type_pelanggan']); ?>',
                                            '<?= addslashes($row['tgl_input']); ?>',
                                            '<?= addslashes($row['ket_close']); ?>',
                                           '<?= addslashes($row['nama_seg_close'] ?? ''); ?>',
                                           '<?= addslashes($row['nama_subseg_close'] ?? ''); ?>',
                                            '<?= addslashes($row['status']); ?>',
                                            '<?= addslashes($row['nama_teknisi']); ?>',
                                            '<?= addslashes($row['jenis']); ?>')"
                                            data-bs-toggle="modal" data-bs-target="#editModal">Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalKonfirmasiHapus"
                                            data-nd-inet="<?= htmlspecialchars($row['nd_inet']); ?>">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="12" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-3">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php
                $maxVisiblePages = 5;
                $startPage = max(1, min($page - floor($maxVisiblePages / 2), $totalPages - $maxVisiblePages + 1));
                $endPage = min($startPage + $maxVisiblePages - 1, $totalPages);
                if ($startPage > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                    if ($startPage > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo sprintf(
                        '<li class="page-item %s"><a class="page-link" href="?page=%d">%d</a></li>',
                        ($page == $i ? 'active' : ''),
                        $i,
                        $i
                    );
                }
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo sprintf(
                        '<li class="page-item"><a class="page-link" href="?page=%d">%d</a></li>',
                        $totalPages,
                        $totalPages
                    );
                }
                ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalTambahSeqClose" tabindex="-1" aria-labelledby="modalTambahSeqCloseLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahSeqCloseLabel">Tambah Data Saldo Harian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahSeqClose" method="POST" action="<?= site_url('saldo/tambah') ?>">
                    <div class="mb-3">
                        <label for="nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nd_inet" name="nd_inet" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_saldo" class="form-label">Jenis Saldo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="jenis_saldo" name="jenis_saldo" required>
                    </div>

                    <div class="mb-3">
                        <label for="type_pelanggan" class="form-label">Tipe Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="type_pelanggan" name="type_pelanggan" required>
                    </div>

                    <div class="mb-3">
                        <label for="tgl_input" class="form-label">Tanggal Input <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tgl_input" name="tgl_input" required>
                    </div>

                    <div class="mb-3">
                        <label for="ket_close" class="form-label">Keterangan Close</label>
                        <input type="text" class="form-control" id="ket_close" name="ket_close">
                    </div>

                    <div class="mb-3">
                        <label for="seg_close" class="form-label">Seg Close <span class="text-danger">*</span></label>
                        <select class="form-select" id="seg_close" name="seg_close" required>
                            <option value="1">Pilih Seg Close</option>
                            <?php foreach ($seg_close_options as $option) : ?>
                                <option value="<?= $option['id']; ?>"><?= $option['seg_close_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="subseg_close" class="form-label">Subseg Close <span class="text-danger">*</span></label>
                        <select class="form-select" id="subseg_close" name="subseg_close" required>
                            <option value="1">Pilih Subseg Close</option>
                            <?php foreach ($subseg_close_options as $option) : ?>
                                <option value="<?= $option['id']; ?>"><?= $option['nama_subseg_close']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <input type="text" class="form-control" id="status" name="status">
                    </div>

                    <div class="mb-3">
                        <label for="nik_teknisi" class="form-label">Nama Teknisi <span class="text-danger">*</span></label>
                        <select class="form-select" id="nik_teknisi" name="nik_teknisi" required>
                            <option value="15884715">Pilih Teknisi</option>
                            <?php foreach ($teknisi_options as $option) : ?>
                                <option value="<?= $option['nik_teknisi']; ?>"><?= $option['nama_teknisi']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_teknisi" class="form-label">Jenis Teknisi <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_teknisi" name="jenis_teknisi" required>
                            <option value="15884715">Pilih Jenis Teknisi</option>
                            <?php foreach ($teknisi_options as $option) : ?>
                                <option value="<?= $option['nik_teknisi']; ?>"><?= $option['jenis_teknisi']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data CP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditCP" method="POST" action="<?= site_url('saldo/update') ?>">
                    <input type="hidden" id="old_nd_inet" name="old_nd_inet">
                    <div class="mb-3">
                        <label for="edit_nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nd_inet" name="nd_inet" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_jenis_saldo" class="form-label">Jenis Saldo</label>
                        <input type="text" class="form-control" id="edit_jenis_saldo" name="jenis_saldo">
                    </div>
                    <div class="mb-3">
                        <label for="edit_type_pelanggan" class="form-label">Type Pelanggan</label>
                        <input type="text" class="form-control" id="edit_type_pelanggan" name="type_pelanggan">
                    </div>
                    <div class="mb-3">
                        <label for="edit_tgl_input" class="form-label">Tanggal Input</label>
                        <input type="date" class="form-control" id="edit_tgl_input" name="tgl_input">
                    </div>
                    <div class="mb-3">
                        <label for="edit_ket_close" class="form-label">Keterangan Close</label>
                        <input type="text" class="form-control" id="edit_ket_close" name="ket_close">
                    </div>
                    <div class="mb-3">
                        <label for="edit_seg_close" class="form-label">Nama Seg Close</label>
                        <select class="form-control" id="edit_seg_close" name="seg_close" required>
                            <option value="">Pilih Segmen Close</option>
                            <?php foreach ($segmentasi as $seg): ?>
                                <option value="<?= $seg->id; ?>"><?= $seg->segmentasi; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_subseg_close" class="form-label">Nama Subseg Close</label>
                        <select class="form-control" id="edit_subseg_close" name="subseg_close" required>
                            <option value="">Pilih Subsegmen Close</option>
                            <?php foreach ($sub_segmentasi as $subseg): ?>
                                <option value="<?= $subseg->id; ?>"><?= $subseg->sub_segment; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-control" id="edit_status" name="status">
                            <option value="">Pilih Status</option>
                            <option value="ORDER">ORDER</option>
                            <option value="CLOSE">CLOSE</option>
                            <option value="REOPEN">REOPEN</option>
                            <option value="KENDALA PELANGGAN (RUKOS / MENOLAK)">KENDALA PELANGGAN (RUKOS / MENOLAK)</option>
                            <option value="KENDALA TEKNIS (DIST UNS / LOS | FE UNS / LOS)">KENDALA TEKNIS (DIST UNS / LOS | FE UNS / LOS)</option>
                            <option value="CABUT LAYANAN">CABUT LAYANAN</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_nama_teknisi" class="form-label">Nama Teknisi</label>
                        <select class="form-control" id="edit_nama_teknisi" name="nik_teknisi" required>
                            <option value="">Pilih Teknisi</option>
                            <?php foreach ($teknisiList as $teknisi) : ?>
                                <option value="<?= htmlspecialchars($teknisi->nik_teknisi, ENT_QUOTES, 'UTF-8'); ?>"
                                    <?= isset($editData) && $editData['nik_teknisi'] == $teknisi->nik_teknisi ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($teknisi->nama_teknisi, ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_jenis_teknisi" class="form-label">Jenis Teknisi</label>
                        <input type="text" class="form-control" id="edit_jenis_teknisi" name="jenis_teknisi">
                    </div>
                    <div id="message"></div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" form="formEditCP" class="btn btn-success">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" aria-labelledby="modalKonfirmasiHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKonfirmasiHapusLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus segmen ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnHapusSeq">Hapus</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<div class="upload-card" id="uploadCard">
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0">Upload CSV</h5>
            <button class="btn-close" onclick="toggleUploadCard()"></button>
        </div>
        <div class="drag-area" id="dragArea">
            <i class="bi bi-cloud-upload display-4 text-primary"></i>
            <p class="mt-3" id="fileText">Drag & Drop your CSV file here or click to browse</p>
            <input type="file" class="form-control d-none" id="fileInput" accept=".csv" onchange="handleFileChange(event)">
        </div>
        <div class="mt-3" id="fileInfo" style="display: none;">
            <div class="d-flex align-items-center border p-2 rounded">
                <i class="bi bi-file-earmark-text text-primary fs-4 me-2"></i>
                <div>
                    <p class="m-0" id="fileName"></p>
                    <small id="fileSize"></small>
                </div>
                <button class="btn btn-sm btn-danger ms-auto" onclick="removeFile()">X</button>
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary" onclick="uploadCSV()">Upload</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let selectedFile = null;

    function toggleUploadCard() {
        const card = document.getElementById('uploadCard');
        card.style.display = card.style.display === 'none' || card.style.display === '' ? 'block' : 'none';
    }

    document.querySelector('.drag-area').addEventListener('click', () => {
        document.getElementById('fileInput').click();
    });

    function handleFileChange(event) {
        const file = event.target.files[0];
        if (file) {
            selectedFile = file;

            document.getElementById('fileInfo').style.display = 'block';
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(2) + ' KB';

            document.getElementById('fileText').style.display = 'none';
        }
    }

    function removeFile() {
        selectedFile = null;
        document.getElementById('fileInput').value = "";
        document.getElementById('fileInfo').style.display = 'none';
        document.getElementById('fileText').style.display = 'block';
    }

    function uploadCSV() {
        if (!selectedFile) {
            alert("Please select a CSV file first.");
            return;
        }

        const formData = new FormData();
        formData.append('file', selectedFile);

        fetch('<?= site_url('saldo/upload_csv') ?>', {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('File successfully uploaded.');
                    window.location.reload();
                } else {
                    alert('Error uploading file.');
                }
            })
            .catch(error => {
                alert('An error occurred during the upload.');
            });
    }

    function editData(nd_inet, jenis_saldo, type_pelanggan, tgl_input, ket_close, seg_close, subseg_close, status, nama_teknisi, jenis_teknisi) {
        // Debugging: Cek apakah data dikirim dengan benar
        console.log("Data yang diterima di editData():", {
            nd_inet,
            jenis_saldo,
            type_pelanggan,
            tgl_input,
            ket_close,
            seg_close,
            subseg_close,
            status,
            nama_teknisi,
            jenis_teknisi
        });

        // Set nilai di input form
        document.getElementById('edit_nd_inet').value = nd_inet;
        document.getElementById('edit_jenis_saldo').value = jenis_saldo;
        document.getElementById('edit_type_pelanggan').value = type_pelanggan;
        document.getElementById('edit_tgl_input').value = tgl_input;
        document.getElementById('edit_ket_close').value = ket_close;
        document.getElementById('edit_seg_close').value = seg_close; // Perbaikan nama variabel
        document.getElementById('edit_subseg_close').value = subseg_close; // Perbaikan nama variabel
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_nama_teknisi').value = nama_teknisi;
        document.getElementById('edit_jenis_teknisi').value = jenis_teknisi; // Perbaikan nama variabel
    }

    $(document).on('submit', '#form-update', function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    location.reload(); // Reload halaman setelah update berhasil
                } else {
                    alert('Gagal: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan sistem. Coba lagi nanti.');
                console.error(xhr.responseText); // Log error di console
            }
        });
    });

    // If you prefer to use XMLHttpRequest instead of jQuery
    function submitEditForm() {
    var nd_inet = document.getElementById('edit_nd_inet').value;
    var jenis_saldo = document.getElementById('edit_jenis_saldo').value;
    var type_pelanggan = document.getElementById('edit_type_pelanggan').value;
    var tgl_input = document.getElementById('edit_tgl_input').value;
    var ket_close = document.getElementById('edit_ket_close').value;
    var seg_close = document.getElementById('edit_seg_close').value; // Disamakan dengan editData()
    var subseg_close = document.getElementById('edit_subseg_close').value; // Disamakan dengan editData()
    var status = document.getElementById('edit_status').value;
    var nama_teknisi = document.getElementById('edit_nama_teknisi').value;
    var jenis = document.getElementById('edit_jenis').value;

    console.log({
        nd_inet,
        jenis_saldo,
        type_pelanggan,
        tgl_input,
        ket_close,
        seg_close,
        subseg_close,
        status,
        nama_teknisi,
        jenis
    });

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "<?= site_url('saldo/update'); ?>", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            console.log(xhr.status);
            console.log(xhr.responseText);

            if (xhr.status === 200) {
                document.getElementById('message').innerHTML = '<div class="alert alert-success">Data berhasil diperbarui!</div>';
                setTimeout(() => location.reload(), 1500);
            } else {
                document.getElementById('message').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Data gagal diperbarui.</div>';
            }
        }
    };

    xhr.send(
        "nd_inet=" + encodeURIComponent(nd_inet) +
        "&jenis_saldo=" + encodeURIComponent(jenis_saldo) +
        "&type_pelanggan=" + encodeURIComponent(type_pelanggan) +
        "&tgl_input=" + encodeURIComponent(tgl_input) +
        "&ket_close=" + encodeURIComponent(ket_close) +
        "&seg_close=" + encodeURIComponent(seg_close) + // Sesuaikan dengan field editData()
        "&subseg_close=" + encodeURIComponent(subseg_close) + // Sesuaikan dengan field editData()
        "&status=" + encodeURIComponent(status) +
        "&nama_teknisi=" + encodeURIComponent(nama_teknisi) +
        "&jenis=" + encodeURIComponent(jenis)
    );
}


    $(document).ready(function() {
        let semestaIdToDelete = null;

        // Tangkap nd_inet dari tombol hapus
        $('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
            let button = $(event.relatedTarget); // Ambil tombol yang diklik
            semestaIdToDelete = button.data('nd-inet'); // Harus sesuai dengan data-nd-inet
            console.log('ND_INET yang akan dihapus:', semestaIdToDelete);
        });

        // Hapus data dengan AJAX
        $('#btnHapusSeq').click(function() {
            if (semestaIdToDelete) {
                $.ajax({
                    url: '<?= site_url('saldo/delete'); ?>',
                    type: 'POST',
                    data: {
                        nd_inet: semestaIdToDelete
                    },
                    dataType: 'json',
                    success: function(response) {
                        alert(response.message);
                        location.reload();
                    },
                    error: function() {
                        alert('Data berhasil dihapus!.');
                        location.reload();
                    }
                });
            } else {
                alert('ND_INET tidak ditemukan.');
            }
        });
    });
</script>