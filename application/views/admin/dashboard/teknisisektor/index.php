<style>
    table {
        font-size: 12px;
    }
    th, td {
        padding: 0px;
        text-align: center;
    }
    .table-container {
        max-width: 100%;
    }
    .badge {
        display: inline-block;
        padding: 2px 4px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        color: white;
    }
    .badge-grey { background-color: grey; }
    .badge-red { background-color: red; }
    .badge-yellow { background-color: yellow; color: black; }
    .badge-blue { background-color: blue; }
</style>

<div class="main-content ps-0">
  <div class="p-3">
    <div class="container mt-5">
      <h2 class="mb-4 text-center">Daily Productivity</h2>
      <form method="get" action="<?= site_url('daily') ?>" class="row g-3">
        <div class="col-md-4">
          <label for="sektor" class="form-label">Pilih Sektor:</label>
          <select name="sektor" id="sektor" class="form-select">
          <option value="all" <?= $sektor == 'all' ? 'selected' : '' ?>>-- Semua Sektor --</option>
            <option value="1" <?= $sektor == 1 ? 'selected' : '' ?>>BATANG</option>
            <option value="2" <?= $sektor == 2 ? 'selected' : '' ?>>BREBES</option>
            <option value="3" <?= $sektor == 3 ? 'selected' : '' ?>>PEKALONGAN 1</option>
            <option value="4" <?= $sektor == 4 ? 'selected' : '' ?>>PEKALONGAN 2</option>
            <option value="5" <?= $sektor == 5 ? 'selected' : '' ?>>PEMALANG</option>
            <option value="6" <?= $sektor == 6 ? 'selected' : '' ?>>SLAWI</option>
            <option value="7" <?= $sektor == 7 ? 'selected' : '' ?>>TEGAL</option>
            <option value="8" <?= $sektor == 8 ? 'selected' : '' ?>>WILSUS</option>
          </select>
        </div>
        <div class="col-md-4">
          <label for="tanggal" class="form-label">Tanggal:</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $tanggal ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
        </div>
      </form>

      <h3 class="mt-5">Tabel Teknisi</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>NIK</th>
              <th>Nama Teknisi</th>
              <th>Status</th>
              <th>REG</th>
              <th>SQM</th>
              <th>US</th>
              <th>INFRA</th>
              <th>PRED</th>
              <th>BENJAR</th>
              <th>PROD</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($productivity)) : ?>
              <tr>
                <td colspan="10" class="text-danger">Tidak ada data untuk sektor dan tanggal tersebut.</td>
              </tr>
            <?php else : ?>
              <?php foreach ($productivity as $p) : ?>
                <tr>
                  <td><?= $p['nik_teknisi'] ?></td>
                  <td><?= $p['nama_teknisi'] ?></td>
                  <td>
                    <span class="badge <?= $p['status'] === 'ACTIVE' ? 'bg-success' : 'bg-danger' ?>">
                      <?= $p['status'] ?>
                    </span>
                  </td>
                  <td><?= $p['REG'] ?></td>
                  <td><?= $p['SQM'] ?></td>
                  <td><?= $p['US'] ?></td>
                  <td><?= $p['INFRA'] ?></td>
                  <td><?= $p['PRED'] ?></td>
                  <td><?= $p['BENJAR'] ?></td>
                  <td><strong><?= $p['PROD'] ?></strong></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <p class="mt-3"><strong>Total Teknisi:</strong> <?= is_array($productivity) ? count($productivity) : 0; ?></p>

    </div>
  </div>
</div>
