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
        <h1>Daftar Tsel</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Master UNSPEC</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="col d-flex justify-content-end align-items-center gap-2 mb-3">
            <form method="GET" action="<?= site_url('tsel') ?>" class="d-flex">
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
        $totalData = count($us_semesta);
        $totalPages = ceil($totalData / $perPage);
        $paginatedUsSemesta = array_slice($us_semesta, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>ND INET</th>
                        <th>NCLI INET</th>
                        <th>Flag HVC</th>
                        <th>Regional</th>
                        <th>Witel</th>
                        <th>Datel NCX</th>
                        <th>STO</th>
                        <th>CDATEL</th>
                        <th>ND POTS</th>
                        <th>CWITEL</th>
                        <th>ODC</th>
                        <th>ODP</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedUsSemesta)) : ?>
                        <?php foreach ($paginatedUsSemesta as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= htmlspecialchars($row['nd_inet']); ?></td>
                                <td><?= htmlspecialchars($row['ncli_inet']); ?></td>
                                <td><?= htmlspecialchars($row['flag_hvc']); ?></td>
                                <td><?= htmlspecialchars($row['reg']); ?></td>
                                <td><?= htmlspecialchars($row['witel']); ?></td>
                                <td><?= htmlspecialchars($row['datel_ncx']); ?></td>
                                <td><?= htmlspecialchars($row['sto']); ?></td>
                                <td><?= htmlspecialchars($row['cdatel']); ?></td>
                                <td><?= htmlspecialchars($row['nd_pots']); ?></td>
                                <td><?= htmlspecialchars($row['cwitel']); ?></td>
                                <td><?= htmlspecialchars($row['odc']); ?></td>
                                <td><?= htmlspecialchars($row['odp']); ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-warning text-white btn-sm"
                                            onclick="editData(
                                            '<?= addslashes($row['nd_inet']); ?>',
                                            '<?= addslashes($row['ncli_inet']); ?>',
                                            '<?= addslashes($row['flag_hvc']); ?>',
                                            '<?= addslashes($row['reg']); ?>',
                                            '<?= addslashes($row['witel']); ?>',
                                            '<?= addslashes($row['datel_ncx']); ?>',
                                            '<?= addslashes($row['sto']); ?>',
                                            '<?= addslashes($row['cdatel']); ?>',
                                            '<?= addslashes($row['nd_pots']); ?>',
                                            '<?= addslashes($row['cwitel']); ?>',
                                            '<?= addslashes($row['odc']); ?>',
                                            '<?= addslashes($row['odp']); ?>'
                                            )"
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
                <form id="formTambahSeqClose" method="POST" action="<?= site_url('tsel/tambah') ?>">
                    <div class="mb-3">
                        <label for="nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nd_inet" name="nd_inet" required>
                    </div>

                    <div class="mb-3">
                        <label for="ncli_inet" class="form-label">NCLI INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ncli_inet" name="ncli_inet" required>
                    </div>

                    <div class="mb-3">
                        <label for="flag_hvc" class="form-label">Flag HVC <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="flag_hvc" name="flag_hvc" required>
                    </div>

                    <div class="mb-3">
                        <label for="reg" class="form-label">Reg <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg" name="reg" required>
                    </div>

                    <div class="mb-3">
                        <label for="witel" class="form-label">Witel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="witel" name="witel" required>
                    </div>

                    <div class="mb-3">
                        <label for="datel_ncx" class="form-label">Datel NCX <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="datel_ncx" name="datel_ncx" required>
                    </div>

                    <div class="mb-3">
                        <label for="sto" class="form-label">STO <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="sto" name="sto" required>
                    </div>

                    <div class="mb-3">
                        <label for="cdatel" class="form-label">Cdatel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cdatel" name="cdatel" required>
                    </div>

                    <div class="mb-3">
                        <label for="nd_pots" class="form-label">ND POTS <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nd_pots" name="nd_pots" required>
                    </div>

                    <div class="mb-3">
                        <label for="cwitel" class="form-label">Cwitel <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cwitel" name="cwitel" required>
                    </div>

                    <div class="mb-3">
                        <label for="odc" class="form-label">ODC <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="odc" name="odc" required>
                    </div>

                    <div class="mb-3">
                        <label for="odp" class="form-label">ODP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="odp" name="odp" required>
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
                <form id="formEditCP" method="POST" action="<?= site_url('tsel/update') ?>">
                    <!-- Hidden field to store the old nd_inet value -->
                    <input type="hidden" id="old_nd_inet" name="old_nd_inet">

                    <div class="mb-3">
                        <label for="edit_nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nd_inet" name="nd_inet" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_ncli_inet" class="form-label">NCLI INET</label>
                        <input type="text" class="form-control" id="edit_ncli_inet" name="ncli_inet">
                    </div>
                    <div class="mb-3">
                        <label for="edit_flag_hvc" class="form-label">Flag HVC</label>
                        <input type="text" class="form-control" id="edit_flag_hvc" name="flag_hvc">
                    </div>
                    <div class="mb-3">
                        <label for="edit_reg" class="form-label">Reg</label>
                        <input type="text" class="form-control" id="edit_reg" name="reg">
                    </div>
                    <div class="mb-3">
                        <label for="edit_witel" class="form-label">Witel</label>
                        <input type="text" class="form-control" id="edit_witel" name="witel">
                    </div>
                    <div class="mb-3">
                        <label for="edit_datel_ncx" class="form-label">Datel NCX</label>
                        <input type="text" class="form-control" id="edit_datel_ncx" name="datel_ncx">
                    </div>
                    <div class="mb-3">
                        <label for="edit_sto" class="form-label">STO</label>
                        <input type="text" class="form-control" id="edit_sto" name="sto">
                    </div>
                    <div class="mb-3">
                        <label for="edit_cdatel" class="form-label">CDATEL</label>
                        <input type="text" class="form-control" id="edit_cdatel" name="cdatel">
                    </div>
                    <div class="mb-3">
                        <label for="edit_nd_pots" class="form-label">ND POTS</label>
                        <input type="text" class="form-control" id="edit_nd_pots" name="nd_pots">
                    </div>
                    <div class="mb-3">
                        <label for="edit_cwitel" class="form-label">CWitel</label>
                        <input type="text" class="form-control" id="edit_cwitel" name="cwitel">
                    </div>
                    <div class="mb-3">
                        <label for="edit_odc" class="form-label">ODC</label>
                        <input type="text" class="form-control" id="edit_odc" name="odc">
                    </div>
                    <div class="mb-3">
                        <label for="edit_odp" class="form-label">ODP</label>
                        <input type="text" class="form-control" id="edit_odp" name="odp">
                    </div>

                    <!-- Message area for feedback -->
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

        fetch('<?= site_url('tsel/upload_csv') ?>', {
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

    function editData(nd_inet, ncli_inet, flag_hvc, reg, witel, datel_ncx, sto, cdatel, nd_pots, cwitel, odc, odp) {
        // Cek apakah data dikirim dengan benar
        console.log("Data yang diterima di editData():", {
            nd_inet,
            ncli_inet,
            flag_hvc,
            reg,
            witel,
            datel_ncx,
            sto,
            cdatel,
            nd_pots,
            cwitel,
            odc,
            odp
        });

        // Set nilai di input form
        document.getElementById('edit_nd_inet').value = nd_inet;
        document.getElementById('edit_ncli_inet').value = ncli_inet;
        document.getElementById('edit_flag_hvc').value = flag_hvc;
        document.getElementById('edit_reg').value = reg;
        document.getElementById('edit_witel').value = witel;
        document.getElementById('edit_datel_ncx').value = datel_ncx;
        document.getElementById('edit_sto').value = sto;
        document.getElementById('edit_cdatel').value = cdatel;
        document.getElementById('edit_nd_pots').value = nd_pots;
        document.getElementById('edit_cwitel').value = cwitel;
        document.getElementById('edit_odc').value = odc;
        document.getElementById('edit_odp').value = odp;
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
        var ncli_inet = document.getElementById('edit_ncli_inet').value;
        var flag_hvc = document.getElementById('edit_flag_hvc').value;
        var reg = document.getElementById('edit_reg').value;
        var witel = document.getElementById('edit_witel').value;
        var datel_ncx = document.getElementById('edit_datel_ncx').value;
        var sto = document.getElementById('edit_sto').value;
        var cdatel = document.getElementById('edit_cdatel').value;
        var nd_pots = document.getElementById('edit_nd_pots').value;
        var cwitel = document.getElementById('edit_cwitel').value;
        var odc = document.getElementById('edit_odc').value;
        var odp = document.getElementById('edit_odp').value;

        console.log({
            nd_inet,
            ncli_inet,
            flag_hvc,
            reg,
            witel,
            datel_ncx,
            sto,
            cdatel,
            nd_pots,
            cwitel,
            odc,
            odp
        });

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "<?= site_url('tsel/update'); ?>", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                console.log(xhr.status);
                console.log(xhr.responseText);

                if (xhr.status === 200) {
                    // Tampilkan pesan sukses
                    document.getElementById('message').innerHTML = '<div class="alert alert-success">Data berhasil diperbarui!</div>';
                    setTimeout(() => location.reload(), 1500); // Reload halaman setelah 1,5 detik
                } else {
                    // Tampilkan pesan error
                    document.getElementById('message').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Data gagal diperbarui.</div>';
                }
            }
        };

        // Kirim data
        xhr.send(
            "nd_inet=" + encodeURIComponent(nd_inet) +
            "&ncli_inet=" + encodeURIComponent(ncli_inet) +
            "&flag_hvc=" + encodeURIComponent(flag_hvc) +
            "&reg=" + encodeURIComponent(reg) +
            "&witel=" + encodeURIComponent(witel) +
            "&datel_ncx=" + encodeURIComponent(datel_ncx) +
            "&sto=" + encodeURIComponent(sto) +
            "&cdatel=" + encodeURIComponent(cdatel) +
            "&nd_pots=" + encodeURIComponent(nd_pots) +
            "&cwitel=" + encodeURIComponent(cwitel) +
            "&odc=" + encodeURIComponent(odc) +
            "&odp=" + encodeURIComponent(odp)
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
                    url: '<?= site_url('tsel/delete'); ?>',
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