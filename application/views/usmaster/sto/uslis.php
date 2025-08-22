<div class="main-content col ps-0">
    <div class="p-3">
        <h1>Daftar STO</h1>
        <p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Master UNSPEC</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>
        </p>
        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahSektor">
                <i class="bi bi-plus-circle"></i> Tambah
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-borderless m-0 border">
                <thead class="bg-secondary text-white rounded-top">
                    <tr>
                        <th>No</th>
                        <th>Nama STO</th>
                        <th>Non Warranty</th>
                        <th>Warranty</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sto)) : ?>
                        <?php foreach ($sto as $index => $row) : ?>
                            <tr class="border-bottom">
                                <td><?= $index + 1; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td><?= $row['nonwarranty']; ?></td>
                                <td><?= $row['warranty']; ?></td>
                                <td>
                                    <button class="btn btn-warning text-white btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditSektor"
                                        onclick="editSektor('<?= $row['id']; ?>')">
                                        Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiHapus" data-id="<?= $row['id']; ?>">
                                        Delete
                                    </button>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahSektor" tabindex="-1" aria-labelledby="modalTambahSektorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahSektorLabel">Tambah STO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?= site_url('uslis/insert') ?>" method="POST">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama STO<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="point" class="form-label">Jumlah<span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="point" name="point" required>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori<span class="text-danger">*</span></label>
                        <select class="form-select" id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="nonw">Non Warranty</option>
                            <option value="w">Warranty</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Tambah</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </form>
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
                <p>Apakah Anda yakin ingin menghapus STO ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnHapusSektor">Hapus</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Sektor -->
<div class="modal fade" id="modalEditSektor" tabindex="-1" aria-labelledby="modalEditSektorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditSektorLabel">Edit Sektor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditSektor" action="<?= site_url('uslis/update_sto') ?>" method="POST">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama STO<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_point" class="form-label">Jumlah<span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_point" name="point" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label">Kategori<span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="nonw">Non Warranty</option>
                            <option value="w">Warranty</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="submitEditSto()">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Clean up modal on hide
        $('.modal').on('hidden.bs.modal', function() {
            $(this).removeData('bs.modal');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            document.body.style.overflow = 'auto';
        });

        // Reset form on modal close
        $('#modalEditSektor, #modalTambahSektor, #modalKonfirmasiHapus').on('hidden.bs.modal', function() {
            $(this).find('form').trigger('reset');
        });
    });

    function editSektor(id) {
        fetch("<?= site_url('uslis/get_sto_by_id/'); ?>" + id)
            .then(response => response.json())
            .then(data => {
                console.log("Data STO yang diterima:", data);
                if (data) {
                    document.getElementById("edit_id").value = data.id || "";
                    document.getElementById("edit_nama").value = data.nama || "";
                    document.getElementById("edit_point").value = data.point || "";
                    document.getElementById("edit_kategori").value = data.kategori || "";
                }
                var modal = new bootstrap.Modal(document.getElementById("modalEditSektor"));
                modal.show();
            })
            .catch(error => {
                console.error("Error fetching STO:", error);
                alert("Gagal memuat data STO.");
            });
    }

    // Fungsi untuk mengirim update STO ke server
    // JavaScript function to submit the form via Fetch API
    function submitEditSto() {
        // Get the form data
        let formData = new FormData(document.getElementById("formEditSektor"));

        // Send the data using fetch
        fetch("<?= site_url('uslis/update_sto'); ?>", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    alert("STO berhasil diperbarui!");
                    location.reload(); // Reload the page to show the updated data
                } else {
                    console.error("Error updating STO:", data.message);
                    alert("Gagal memperbarui STO: " + data.message);
                }
            })
            .catch(error => {
                console.error("Request error:", error);
                alert("Terjadi kesalahan dalam permintaan.");
            });
    }

    $(document).ready(function() {
        let stoIdToDelete = null;

        // Menangani saat modal konfirmasi hapus ditampilkan
        $('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            stoIdToDelete = button.data('id'); // Menyimpan ID STO yang akan dihapus
        });

        // Ketika tombol hapus diklik
        $('#btnHapusSektor').click(function() {
            if (stoIdToDelete !== null) {
                $.ajax({
                    url: '<?= site_url('uslis/delete'); ?>',
                    type: 'POST',
                    data: {
                        id: stoIdToDelete
                    },
                    success: function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            alert(result.message);
                            location.reload(); // Memuat ulang halaman setelah berhasil
                        } else {
                            alert(result.message); // Menampilkan pesan error
                        }
                        $('#modalKonfirmasiHapus').modal('hide'); // Menutup modal
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat menghapus data.');
                        $('#modalKonfirmasiHapus').modal('hide');
                    }
                });
            }
        });
    });
</script>