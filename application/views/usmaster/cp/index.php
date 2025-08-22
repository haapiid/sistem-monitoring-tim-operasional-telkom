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
        <h1>Contact Person</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Master UNSPEC</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="col d-flex justify-content-end align-items-center gap-2 mb-3">
        <form action="<?= site_url('cp') ?>" method="get" class="d-flex">
    <div class="input-group" style="max-width: 250px;">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" class="form-control" name="keyword" placeholder="Cari ND Internet / CP Dossier" value="<?= isset($keyword) ? $keyword : '' ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>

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
        $totalData = count($db_cp);
        $totalPages = ceil($totalData / $perPage);
        $paginatedDbCp = array_slice($db_cp, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>ND INET</th>
                        <th>Cp Dossier</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedDbCp)) : ?>
                        <?php foreach ($paginatedDbCp as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= $row->nd_inet; ?></td>
                                <td><?= $row->cp_dossier; ?></td>
                                <td class="text-center align-middle">
    <div class="d-inline-flex gap-2">
        <button class="btn btn-warning text-white btn-sm"
            onclick="editData(
                '<?= isset($row->nd_inet) ? addslashes($row->nd_inet) : '' ?>', 
                '<?= isset($row->cp_dossier) ? addslashes($row->cp_dossier) : '' ?>'
            )"
            data-bs-toggle="modal"
            data-bs-target="#editModal">
            Edit
        </button>
        <button class="btn btn-danger btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalKonfirmasiHapus"
            data-nd-inet="<?= isset($row->nd_inet) ? htmlspecialchars($row->nd_inet) : ''; ?>">
            Delete
        </button>
    </div>
</td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center">Data tidak ditemukan.</td>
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
                <h5 class="modal-title" id="modalTambahSeqCloseLabel">Tambah Data CP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahSeqClose" method="POST" action="<?= site_url('cp/tambah') ?>">
                    <div class="mb-3">
                        <label for="s_nd_inet" class="form-label">ND INET <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="s_nd_inet" name="s_nd_inet" required>
                        <div class="invalid-feedback">ND INET harus diisi.</div>
                    </div>
                    <div class="mb-3">
                        <label for="cp_dossier" class="form-label">CP Dossier <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="cp_dossier" name="cp_dossier" required>
                        <div class="invalid-feedback">CP Dossier harus diisi.</div>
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
                <form id="formEditCP" method="POST" action="<?= site_url('cp/update') ?>">
                    <!-- Hidden input untuk menyimpan nd_inet lama -->
                    <input type="hidden" id="old_nd_inet" name="old_nd_inet">

                    <!-- Input ND INET -->
                    <div class="mb-3">
                        <label for="edit_nd_inet" class="form-label">ND INET<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nd_inet" name="nd_inet" required>
                    </div>

                    <!-- Input CP Dossier -->
                    <div class="mb-3">
                        <label for="edit_cp_dossier" class="form-label">CP Dossier<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_cp_dossier" name="cp_dossier" required>
                    </div>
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

        fetch('<?= site_url('cp/upload_csv') ?>', {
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

    // Function to set values to the edit form fields
    function editData(nd_inet, cp_dossier) {
        // Set values to form fields
        document.getElementById('edit_nd_inet').value = nd_inet;
        document.getElementById('edit_cp_dossier').value = cp_dossier;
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
        var cp_dossier = document.getElementById('edit_cp_dossier').value;

        console.log({
            nd_inet,
            cp_dossier
        });

        var xhr = new XMLHttpRequest();
        xhr.open("POST", "<?= site_url('cp/update'); ?>", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                console.log(xhr.status);
                console.log(xhr.responseText);

                if (xhr.status === 200) {
                    // On success, show success message
                    document.getElementById('message').innerHTML = '<div class="alert alert-success">Data berhasil diperbarui!</div>';
                } else {
                    // On error, show error message
                    document.getElementById('message').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan. Data gagal diperbarui.</div>';
                }
            }
        };

        xhr.send(
            "&nd_inet=" + nd_inet +
            "&cp_dossier=" + cp_dossier);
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
                    url: '<?= site_url('cp/delete'); ?>',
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