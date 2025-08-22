<div class="main-content col ps-0">
	<div class="p-3">
		<h1>Daftar Sektor</h1>
		<p>
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">Dashboard</li>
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
						<th>Nama Sektor</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($sektor)) : ?>
						<?php foreach ($sektor as $index => $row) : ?>
							<tr class="border-bottom">
								<td><?= $index + 1; ?></td>
								<td><?= $row['sektor']; ?></td>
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
							<td colspan="3" class="text-center">Data tidak ditemukan.</td>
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
				<h5 class="modal-title" id="modalTambahSektorLabel">Tambah Sektor</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form action="<?= site_url('sector/insert') ?>" method="POST">
					<div class="mb-3">
						<label for="sektor" class="form-label">Nama Sektor<span class="text-danger">*</span></label>
						<input type="text" class="form-control" id="sektor" name="sektor" required>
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
				<p>Apakah Anda yakin ingin menghapus sektor ini?</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger" id="btnHapusSektor">Hapus</button>
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalEditSektor" tabindex="-1" aria-labelledby="modalEditSektorLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modalEditSektorLabel">Edit Sektor</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="formEditSektor">
					<input type="hidden" id="edit_id" name="id">
					<div class="mb-3">
						<label for="edit_sektor" class="form-label">Nama Sektor<span class="text-danger">*</span></label>
						<input type="text"
							class="form-control"
							id="edit_sektor"
							name="sektor"
							required>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-primary" onclick="submitEditSektor()">Simpan</button>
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

	// Fungsi untuk membuka modal edit dan mengambil data sektor berdasarkan ID
	function editSektor(id) {
		fetch("<?= site_url('sector/get_sector_by_id/'); ?>" + id)
			.then(response => response.json())
			.then(data => {
				console.log("Data sektor yang diterima:", data); // Debugging

				// Pastikan data ada, jika tidak, isi string kosong
				document.getElementById("edit_id").value = data.id || "";
				document.getElementById("edit_sektor").value = data.sektor || "";

				// Tampilkan modal setelah data dimuat
				var modal = new bootstrap.Modal(document.getElementById("modalEditSektor"));
				modal.show();
			})
			.catch(error => {
				console.error("Error fetching sektor:", error);
				alert("Gagal memuat data sektor.");
			});
	}

	// Fungsi untuk mengirim update sektor ke server
	function submitEditSektor() {
		let formData = new FormData(document.getElementById("formEditSektor"));

		fetch("<?= site_url('sector/update_sector'); ?>", {
				method: "POST",
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.status === "success") {
					alert("Sektor berhasil diperbarui!");
					location.reload();
				} else {
					console.error("Error updating sector:", data.message);
					alert("Gagal memperbarui sektor: " + data.message);
				}
			})
			.catch(error => {
				console.error("Request error:", error);
				alert("Terjadi kesalahan dalam permintaan.");
			});
	}


	$(document).ready(function() {
		let sektorIdToDelete = null;

		$('#modalKonfirmasiHapus').on('show.bs.modal', function(event) {
			var button = $(event.relatedTarget);
			sektorIdToDelete = button.data('id');
		});

		$('#btnHapusSektor').click(function() {
			if (sektorIdToDelete !== null) {
				$.ajax({
					url: '<?= site_url('sector/delete'); ?>',
					type: 'POST',
					data: {
						id: sektorIdToDelete
					},
					success: function(response) {
						const result = JSON.parse(response);
						if (result.success) {
							alert(result.message);
							location.reload();
						} else {
							alert(result.message);
						}
						$('#modalKonfirmasiHapus').modal('hide');
					},
					error: function() {
						alert('Terjadi kesalahan saat menghapus data.');
						$('#modalKonfirmasiHapus').modal('hide');
					}
				});
			}
		});
	});

	function showEditModal(id, sektor) {
		document.getElementById('edit_id').value = id;
		document.getElementById('edit_sektor').value = sektor;

		new bootstrap.Modal(document.getElementById('modalEditSektor')).show();
	}

	function submitEditSektor() {
    let formData = new FormData(document.getElementById("formEditSektor"));

    fetch("<?= site_url('sector/update_sector'); ?>", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())  // Pastikan response dalam format JSON
    .then(data => {
        if (data.status === "success") {
            alert("Sektor berhasil diperbarui!");
            location.reload(); // Reload setelah sukses
        } else {
            alert("Gagal memperbarui sektor: " + data.message);
        }
    })
    .catch(error => {
        console.error("Error submitting sector:", error);
        alert("Terjadi kesalahan saat mengupdate sektor.");
    });
}

</script>