<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monthly Productivity</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        th, td {
            vertical-align: middle;
        }

        .table th, .table td {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Monthly Productivity Report</h2>

        <!-- Form Pilih Bulan dan Tahun -->
        <form method="get" action="<?= site_url('monthly1') ?>" class="row g-3">
            <div class="col-md-6 col-lg-4">
                <label for="bulan" class="form-label fw-bold">Pilih Bulan:</label>
                <select name="bulan" id="bulan" class="form-select">
                    <?php for ($i = 1; $i <= 12; $i++) : ?>
                        <option value="<?= $i ?>" <?= $bulan == $i ? 'selected' : '' ?>>
                            <?= date("F", mktime(0, 0, 0, $i, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-6 col-lg-4">
                <label for="tahun" class="form-label fw-bold">Pilih Tahun:</label>
                <select name="tahun" id="tahun" class="form-select">
                    <?php for ($i = 2023; $i <= date('Y'); $i++) : ?>
                        <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-12 col-lg-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>

        <?php
        // Hitung jumlah hari dalam bulan yang dipilih
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        ?>

        <!-- Tabel Data -->
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th class="text-nowrap">Sektor</th>
                        <?php for ($i = 1; $i <= $jumlah_hari; $i++) : ?>
                            <th class="text-nowrap"><?= $i ?>-<?= $bulan ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Inisialisasi array untuk menyimpan data berdasarkan sektor
                    $data_per_sektor = [];

                    foreach ($monthly_productivity as $row) {
                        $tanggal = date('Y-m-d', strtotime($row['tanggal'])); // Pastikan format tanggal benar
                        $data_per_sektor[$row['nama_sektor']][$tanggal] = $row['total_prod'];
                    }

                    // Loop berdasarkan nama sektor yang tersedia di data
                    foreach ($data_per_sektor as $nama_sektor => $tanggal_data) :
                    ?>
                        <tr>
                            <td class="fw-bold"><?= $nama_sektor ?></td>
                            <?php for ($i = 1; $i <= $jumlah_hari; $i++) :
                                $date_key = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
                            ?>
                                <td>
                                    <?= isset($tanggal_data[$date_key]) ? number_format($tanggal_data[$date_key], 2) : '<span class="text-muted">0.00</span>' ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Baris Rata-rata Harian -->
                    <tr class="table-primary fw-bold">
                        <td>Rata-rata</td>
                        <?php
                        for ($i = 1; $i <= $jumlah_hari; $i++) {
                            $date_key = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
                            $total_prod = 0;
                            $jumlah_teknisi_masuk = 0;

                            foreach ($data_per_sektor as $nama_sektor => $tanggal_data) {
                                if (isset($tanggal_data[$date_key]) && is_numeric($tanggal_data[$date_key]) && $tanggal_data[$date_key] > 0) {
                                    $total_prod += $tanggal_data[$date_key];
                                    $jumlah_teknisi_masuk++;
                                }
                            }

                            $rata_rata = ($jumlah_teknisi_masuk > 0) ? ($total_prod / $jumlah_teknisi_masuk) : 0;
                            echo "<td>" . number_format($rata_rata, 2) . "</td>";
                        }
                        ?>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
