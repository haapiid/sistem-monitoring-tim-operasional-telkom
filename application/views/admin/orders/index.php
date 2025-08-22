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
        <h1>Daftar Orders</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item active" aria-current="page"><?= $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="row mb-3">
            <div class="col d-flex justify-content-end align-items-center flex-wrap gap-2">
                <form method="GET" action="<?= site_url('order') ?>" class="d-flex">
                    <div class="input-group" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search" name="search"
                            value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                    </div>
                </form>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahOrder">
                    <i class="bi bi-plus-circle"></i> Tambah
                </button>
                <button class="btn btn-success" onclick="toggleUploadCard()">
                    <i class="bi bi-file-earmark-arrow-up"></i> Upload CSV
                </button>
            </div>
        </div>
        <?php
        $perPage = 25;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $perPage;
        $totalData = count($order);
        $totalPages = ceil($totalData / $perPage);
        $paginatedOrder = array_slice($order, $offset, $perPage);
        ?>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border fs-6">
                <thead class="bg-secondary text-white">
                    <tr>
                        <th>No</th>
                        <th>No Ticket</th>
                        <th>No Service</th>
                        <th>Reported Date</th>
                        <th>Closed Date</th>
                        <th>NIK Teknisi</th>
                        <th>Nama Teknisi</th>
                        <th>Jenis Order</th>
                        <th>Sub Segmentasi</th>
                        <th>Sektor</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginatedOrder)) : ?>
                        <?php foreach ($paginatedOrder as $index => $row) : ?>
                            <tr>
                                <td><?= $offset + $index + 1; ?></td>
                                <td><?= $row->no_ticket; ?></td>
                                <td><?= $row->service_no; ?></td>
                                <td><?= date('d-m-Y', strtotime($row->reported_date)); ?></td>
                                <td><?= !empty($row->closed_date) ? date('d-m-Y', strtotime($row->closed_date)) : '-'; ?></td>
                                <td><?= $row->nik_teknisi; ?></td>
                                <td><?= $row->nama_teknisi; ?></td>
                                <td><?= $row->jenis_order; ?></td>
                                <td><?= $row->sub_segment; ?></td>
                                <td><?= $row->sektor; ?></td>
                                <td class="d-flex gap-2">
                                    <button class="btn btn-warning text-white btn-sm btn-edit-order" onclick="loadEditOrder('<?= htmlspecialchars($row->no_ticket, ENT_QUOTES) ?>')">Edit</button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapusOrder" data-no_ticket="<?= $row->no_ticket; ?>">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="11" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mt-3">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page - 1; ?>&search=<?= urlencode($_GET['search'] ?? '') ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <?php
                $maxVisiblePages = 5;
                $startPage = max(1, min($page - floor($maxVisiblePages / 2), $totalPages - $maxVisiblePages + 1));
                $endPage = min($startPage + $maxVisiblePages - 1, $totalPages);
                if ($startPage > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1&search=' . urlencode($_GET['search'] ?? '') . '">1</a></li>';
                    if ($startPage > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo sprintf(
                        '<li class="page-item %s"><a class="page-link" href="?page=%d&search=%s">%d</a></li>',
                        ($page == $i ? 'active' : ''),
                        $i,
                        urlencode($_GET['search'] ?? ''),
                        $i
                    );
                }
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo sprintf(
                        '<li class="page-item"><a class="page-link" href="?page=%d&search=%s">%d</a></li>',
                        $totalPages,
                        urlencode($_GET['search'] ?? ''),
                        $totalPages
                    );
                }
                ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?= $page + 1; ?>&search=<?= urlencode($_GET['search'] ?? '') ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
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

<!-- Modal Tambah Order -->
<div class="modal fade" id="modalTambahOrder" tabindex="-1" aria-labelledby="modalTambahOrderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahOrderLabel">Tambah Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahOrder" method="post" action="<?= base_url('order/tambah_order') ?>">
                    <div class="mb-3">
                        <label for="no_ticket" class="form-label">No Ticket<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_ticket" name="no_ticket" placeholder="Masukkan No Ticket" required>
                    </div>
                    <div class="mb-3">
                        <label for="service_no" class="form-label">No Service<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="service_no" name="service_no" placeholder="Masukkan No Service" required>
                    </div>
                    <div class="mb-3">
                        <label for="reported_date" class="form-label">Reported Date<span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="reported_date" name="reported_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="closed_date" class="form-label">Closed Date<span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="closed_date" name="closed_date">
                    </div>
                    <div class="mb-3">
                        <label for="tambah_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_sektor" name="sektor" required onchange="loadTeknisi(this.value, 'tambah_nik_teknisi')">
                            <option value="" disabled selected>-- Pilih Sektor --</option>
                            <?php foreach ($sektor as $s) : ?>
                                <option value="<?= $s['id']; ?>"><?= $s['sektor']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tambah_nik_teknisi" class="form-label">Teknisi<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_nik_teknisi" name="nik_teknisi" required>
                            <option value="" disabled selected>-- Pilih Teknisi --</option>
                            <!-- Opsi teknisi akan dimuat secara dinamis -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tambah_segmentasi" class="form-label">Segmentasi<span class="text-danger">*</span></label>
                        <select class="form-select" id="tambah_segmentasi" name="segmentasi" required>
                            <option value="" disabled selected>-- Pilih Segmentasi --</option>
                            <?php if (!empty($segmentasi)) : ?>
                                <?php foreach ($segmentasi as $s) : ?>
                                    <option value="<?= $s['id']; ?>"><?= $s['segmentasi']; ?> | <?= $s['sub_segment']; ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tambah_status" class="form-label">Pilih jenis Order<span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_order" name="jenis_order" required>
                            <option value="" disabled selected>-- Pilih Jenis Order --</option>
                            <?php if (!empty($jenis)) : ?>
                                <?php foreach ($jenis as $j) : ?>
                                    <option value="<?= $j['id']; ?>"><?= $j['jenis']; ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Order -->
<div class="modal fade" id="modalEditOrder" tabindex="-1" aria-labelledby="modalEditOrderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditOrderLabel">Edit Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditOrder" method="POST" action="<?= base_url('order/update_order') ?>">
                    <div class="mb-3">
                        <label for="edit_no_ticket" class="form-label">No Ticket<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_no_ticket" name="no_ticket" required readonly>
                    </div>
                    <div class="mb-3">
                        <label for="edit_service_no" class="form-label">No Service<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_service_no" name="service_no" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reported_date" class="form-label">Reported Date<span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="edit_reported_date" name="reported_date" required readonly>
                    </div>
                    <div class="mb-3">
                        <label for="edit_closed_date" class="form-label">Closed Date<span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="edit_closed_date" name="closed_date">
                    </div>
                    <div class="mb-3">
                        <label for="edit_sektor" class="form-label">Sektor<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_sektor" name="sektor" required onchange="loadTeknisiEdit(this.value)">
                            <option value="" disabled selected>-- Pilih Sektor --</option>
                            <?php foreach ($sektor as $s) : ?>
                                <option value="<?= $s['id']; ?>"><?= $s['sektor']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nik_teknisi" class="form-label">Teknisi<span class="text-danger">*</span></label>
                        <select id="edit_nik_teknisi" name="nik_teknisi" class="form-control">
                            <option value="" disabled selected>-- Pilih Teknisi --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_jenis_order" class="form-label">Pilih Jenis Order<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_jenis_order" name="jenis_order" required>
                            <option value="" disabled <?= empty($row->jenis_order) ? 'selected' : ''; ?>>Pilih Jenis Order</option>
                            <?php foreach ($jenis as $j) : ?>
                                <option value="<?= $j['id']; ?>" <?= ($row->jenis_order == $j['id']) ? 'selected' : ''; ?>>
                                    <?= $j['jenis']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_segmentasi" class="form-label">Segmentasi<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_segmentasi" name="segmentasi" required>
                            <option value="" disabled>Pilih segmentasi</option>
                            <?php foreach ($segmentasi as $seg) : ?>
                                <option value="<?= $seg['id']; ?>" <?= ($row->segmentasi == $seg['id']) ? 'selected' : ''; ?>>
                                    <?= $seg['segmentasi']; ?> | <?= $seg['sub_segment']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-success" onclick="submitEditOrder()">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapusOrder" tabindex="-1" aria-labelledby="modalHapusOrderLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalHapusOrderLabel">Konfirmasi Hapus Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus order ini?</p>
                <strong>No Ticket: <span id="hapus_no_ticket"><?= $row->no_ticket; ?></span></strong>
            </div>
            <div class="modal-footer">
                <form action="<?= base_url('order/hapus_order'); ?>" method="POST">
                    <input type="hidden" name="no_ticket" value="<?= $row->no_ticket; ?>">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Global variable untuk menyimpan file yang dipilih
    let selectedFile = null;

    // Toggle tampilan upload card
    function toggleUploadCard() {
        const card = document.getElementById('uploadCard');
        card.style.display = (card.style.display === 'none' || card.style.display === '') ? 'block' : 'none';
    }

    // Ketika area drag diklik, trigger file input
    document.querySelector('.drag-area').addEventListener('click', () => {
        document.getElementById('fileInput').click();
    });

    // Fungsi untuk menangani pemilihan file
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

    // Menghapus file yang dipilih
    function removeFile() {
        selectedFile = null;
        document.getElementById('fileInput').value = "";
        document.getElementById('fileInfo').style.display = 'none';
        document.getElementById('fileText').style.display = 'block';
    }

    // Fungsi untuk mengupload CSV
    function uploadCSV() {
        if (!selectedFile) {
            alert("Please select a CSV file first.");
            return;
        }

        console.log("Selected File:", selectedFile.name);
        console.log("File Type:", selectedFile.type);
        console.log("File Size:", selectedFile.size);

        const formData = new FormData();
        formData.append('file', selectedFile);

        fetch('<?= site_url('order/upload_csv') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log("Server Response:", data);
                if (data.success) {
                    alert('File successfully uploaded.');
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error("Upload Error:", error);
                alert('An error occurred during the upload. Check the console for details.');
            });
    }

    // Inisialisasi event listener setelah DOM siap
    document.addEventListener("DOMContentLoaded", function() {
        // Untuk form tambah order
        document.getElementById("tambah_sektor").addEventListener("change", function() {
            let sektorId = this.value;
            loadTeknisi(sektorId, "tambah_nik_teknisi");
        });

        // Untuk form edit order
        document.getElementById("edit_sektor").addEventListener("change", function() {
            let sektorId = this.value;
            loadTeknisi(sektorId, "edit_nik_teknisi");
        });
    });

    // Fungsi loadTeknisi menampilkan dropdown teknisi beserta status (misal "M", "L", dll)
    function loadTeknisi(sektorId, elementId, selectedTeknisi = null) {
        fetch(`<?= site_url('order/get_teknisi_by_sektor/') ?>${sektorId}`)
            .then(response => response.json())
            .then(data => {
                let teknisiDropdown = document.getElementById(elementId);
                teknisiDropdown.innerHTML = '<option value="" disabled selected>-- Pilih Teknisi --</option>';

                if (data.success) {
                    data.data.forEach(teknisi => {
                        let isSelected = teknisi.nik_teknisi === selectedTeknisi ? 'selected' : '';
                        // value tetap nik_teknisi, tampilan menggunakan teknisi_info
                        teknisiDropdown.innerHTML += `<option value="${teknisi.nik_teknisi}" ${isSelected}>${teknisi.teknisi_info}</option>`;
                    });
                } else {
                    teknisiDropdown.innerHTML = '<option value="" disabled>Tidak ada teknisi</option>';
                }
            })
            .catch(error => {
                console.error("Error loading teknisi:", error);
                alert("Gagal memuat teknisi.");
            });
    }

    // Jika diperlukan, buat fungsi loadTeknisiEdit yang memanggil loadTeknisi untuk modal edit
    function loadTeknisiEdit(sektorId) {
        loadTeknisi(sektorId, "edit_nik_teknisi");
    }

    // Fungsi submitTambahOrder (jika digunakan dengan AJAX)
    function submitTambahOrder() {
        const formData = new FormData();
        formData.append('no_ticket', document.getElementById('tambah_no_ticket').value);
        formData.append('service_no', document.getElementById('tambah_service_no').value);
        formData.append('reported_date', document.getElementById('tambah_reported_date').value);
        formData.append('closed_date', document.getElementById('tambah_closed_date').value);
        formData.append('nik_teknisi', document.getElementById('tambah_nik_teknisi').value);
        formData.append('jenis_order', document.getElementById('tambah_jenis_order').value);
        formData.append('segmentasi', document.getElementById('tambah_segmentasi').value);
        formData.append('sektor', document.getElementById('tambah_sektor').value);

        fetch("<?= site_url('order/tambah_order'); ?>", {
                method: "POST",
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Order berhasil ditambahkan!");
                    location.reload();
                } else {
                    alert("Gagal menambahkan order: " + data.message);
                }
            })
            .catch(error => {
                console.error("Error submitting order:", error);
                alert("Terjadi kesalahan saat menambahkan order.");
            });
    }

    // Fungsi untuk load data order ke modal edit
    function loadEditOrder(no_ticket) {
        $.ajax({
            url: '<?= base_url("order/get_order_by_no_ticket") ?>',
            type: 'GET',
            data: {
                no_ticket: no_ticket
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const order = response.data;
                    $('#edit_no_ticket').val(order.no_ticket);
                    $('#edit_service_no').val(order.service_no);
                    $('#edit_reported_date').val(order.reported_date);
                    $('#edit_closed_date').val(order.closed_date);
                    $('#edit_sektor').val(order.sektor);
                    loadTeknisi(order.sektor, "edit_nik_teknisi", order.nik_teknisi);
                    $('#edit_jenis_order').val(order.jenis_order);
                    $('#edit_segmentasi').val(order.segmentasi);
                    $('#modalEditOrder').modal('show');
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat mengambil data order');
            }
        });
    }

    // Fungsi untuk submit data edit order via AJAX
    function submitEditOrder() {
        $.ajax({
            url: '<?= base_url("order/update_order") ?>',
            type: 'POST',
            data: $('#formEditOrder').serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        $('#modalEditOrder').modal('hide');
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Terjadi kesalahan saat mengupdate order. Silakan coba lagi.'
                });
            }
        });
    }
</script>