<style>
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
    }

    th {
        background-color: #336699;
        color: white;
    }

    .sub-header {
        background-color: #FF8C66;
        color: white;
    }

    .sub-total,
    .total {
        background-color: #336699;
        color: white;
        font-weight: bold;
    }

    .sub-total {
        background-color: #6699CC;
    }
</style>

<div class="main-content ps-0">
    <div class="p-3">
        <div class="container mt-5">

            <h1 id="title" class="mb-4 text-left">UNSPEC Daily</h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item">UNSPEC</li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?php echo isset($judul) ? $judul : 'Laporan Harian'; ?>
                    </li>
                </ol>
            </nav>

            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Tanggal:</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?php echo set_value('tanggal', date('Y-m-d')); ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>

            <div class="table-responsive mt-4">
                <table>
                    <thead>
                        <tr>
                            <th rowspan="2">SERVICE AREA</th>
                            <th rowspan="2">SEKTOR</th>
                            <th rowspan="2">STO</th>
                            <th colspan="4" class="sub-header">UNSPEC HARI INI</th>
                            <th colspan="2">TARGET HARI INI</th>
                            <th colspan="3">REALISASI</th>
                        </tr>
                        <tr>
                            <th>H-1</th>
                            <th>HI</th>
                            <th>&Delta;</th>
                            <th>%</th>
                            <th>TARGET CLOSE</th>
                            <th>EST SISA</th>
                            <th>CLOSE</th>
                            <th>SISA</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($unspecData)) : ?>
                            <?php foreach ($unspecData as $data) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($data['service_area']); ?></td>
                                    <td><?php echo htmlspecialchars($data['sektor']); ?></td>
                                    <td><?php echo htmlspecialchars($data['sto']); ?></td>
                                    <td><?php echo htmlspecialchars($data['h_1']); ?></td>
                                    <td><?php echo htmlspecialchars($data['hi']); ?></td>
                                    <td><?php echo htmlspecialchars($data['delta']); ?></td>
                                    <td><?php echo htmlspecialchars($data['persen']); ?></td>
                                    <td><?php echo htmlspecialchars($data['target_close']); ?></td>
                                    <td><?php echo htmlspecialchars($data['est_sisa']); ?></td>
                                    <td><?php echo htmlspecialchars($data['close']); ?></td>
                                    <td><?php echo htmlspecialchars($data['sisa']); ?></td>
                                    <td><?php echo htmlspecialchars($data['persen_kedua']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="12">Tidak ada data ditemukan untuk tanggal ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi untuk menggabungkan baris dengan rowspan
    function mergeCells(columnIndex) {
        const table = document.querySelector('table');
        const rows = table.querySelectorAll('tbody tr');

        let previousCell = null;
        let spanCount = 1;

        rows.forEach((row, index) => {
            const currentCell = row.cells[columnIndex];

            if (previousCell && currentCell.innerText === previousCell.innerText) {
                spanCount++;
                currentCell.style.display = 'none'; // Sembunyikan cell yang sama
                previousCell.rowSpan = spanCount; // Tambahkan rowspan
            } else {
                previousCell = currentCell;
                spanCount = 1;
            }
        });
    }

    // Jalankan fungsi setelah halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        mergeCells(0); // Gabungkan kolom SERVICE AREA
        mergeCells(1); // Gabungkan kolom SEKTOR
    });

    document.addEventListener('DOMContentLoaded', function() {
        function calculateTotals() {
            const table = document.querySelector('table tbody');
            if (!table) return;

            const rows = Array.from(table.querySelectorAll('tr'));
            let currentArea = '';
            let currentSector = '';

            let areaTotals = {};
            let sectorTotals = {};

            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length < 12) return;

                const area = cells[0].textContent.trim();
                const sector = cells[1].textContent.trim();

                // Handle area change
                if (area !== currentArea) {
                    if (currentArea) appendSectorAndAreaTotals();
                    currentArea = area;
                    currentSector = '';
                    areaTotals = initializeTotals();
                }

                // Handle sector change
                if (sector !== currentSector) {
                    if (currentSector) appendSectorTotal();
                    currentSector = sector;
                    sectorTotals = initializeTotals();
                }

                // Map values to variables
                const [h1, hi, delta, percent, targetClose, estSisa, close, sisa, persen] = [
                    3, 4, 5, 6, 7, 8, 9, 10, 11
                ].map(i => parseFloat(cells[i].textContent.trim()) || 0);

                // Update totals for the sector and area
                updateTotals(sectorTotals, {
                    h1,
                    hi,
                    delta,
                    percent,
                    targetClose,
                    estSisa,
                    close,
                    sisa,
                    persen
                });
                updateTotals(areaTotals, {
                    h1,
                    hi,
                    delta,
                    percent,
                    targetClose,
                    estSisa,
                    close,
                    sisa,
                    persen
                });

                // Handle the last row to append totals
                if (index === rows.length - 1) {
                    appendSectorTotal();
                    appendSectorAndAreaTotals();
                }
            });

            function initializeTotals() {
                return {
                    h1: 0,
                    hi: 0,
                    delta: 0,
                    percent: 0,
                    targetClose: 0,
                    estSisa: 0,
                    close: 0,
                    sisa: 0,
                    persen: 0
                };
            }

            function updateTotals(target, source) {
                for (let key in source) {
                    target[key] += source[key];
                }
            }

            function appendSectorTotal() {
                const row = createTotalRow(`TOTAL SEKTOR ${currentSector.toUpperCase()}`, sectorTotals);
                table.appendChild(row);
            }

            function appendSectorAndAreaTotals() {
                const row = createTotalRow(`SA ${currentArea.toUpperCase()}`, areaTotals, true);
                table.appendChild(row);
            }

            function createTotalRow(label, totals, isArea = false) {
                const row = document.createElement('tr');
                row.className = isArea ? 'total' : 'sub-total';

                // Format angka desimal untuk kolom percent dan persen (2 angka di belakang koma)
                row.innerHTML = `<td colspan="3">${label}</td>` +
                    Object.keys(totals).map(key => {
                        let value = totals[key];
                        if (key === 'percent' || key === 'persen') {
                            // Format angka persen menjadi 2 angka di belakang koma
                            value = value.toFixed(2);
                        }
                        return `<td>${value}</td>`;
                    }).join('');
                return row;
            }
        }

        // Run calculateTotals function to add the total rows when the page loads
        calculateTotals();
    });
</script>
