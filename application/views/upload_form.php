<div class="container">
    <h2>Upload CSV</h2>
    <form method="post" action="<?= base_url('teknisi/upload_csv'); ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label for="csv_file">Pilih File CSV</label>
            <input type="file" name="csv_file" id="csv_file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
