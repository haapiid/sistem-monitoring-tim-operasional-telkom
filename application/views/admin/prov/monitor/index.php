<div class="main-content col ps-0">
    <div class="p-3">
        <h1 class="text-left">Monitor</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item">Provisioning</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>

        <style>
            .table-container {
                width: 100%;
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 4px;
                text-align: center;
                white-space: nowrap;
            }

            thead {
                background-color: #007bff;
                color: white;
            }

            .table-warning {
                background-color: #d3d3d3;
                font-weight: bold;
            }

            .prod-column {
                background-color: var(--bs-secondary);
                color: white;
            }

            .header-section {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 10px;
            }

            .header-section input {
                font-size: 12px;
                padding: 5px;
                border: 1px solid #ccc;
                border-radius: 5px;
            }

            .cream-bg {
                background-color: #FFFDD0;
            }

            .purple-bg {
                background-color: #DDA0DD;
            }
        </style>

        <div class="header-section">
            <label for="tanggal"><strong>TANGGAL:</strong></label>
            <input type="date" id="tanggal" value="<?php echo date('Y-m-d'); ?>">
            <button onclick="tampilkanData()" class="btn btn-primary btn-sm">Tampilkan</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th rowspan="2">SERVICE AREA</th>
                        <th rowspan="2">SEKTOR</th>
                        <th colspan="2" class="bg-warning">TEKNISI SEKTOR</th>
                        <th colspan="2" class="bg-success">JUMLAH TEKNISI</th>
                        <th colspan="4">INDIHOME</th>
                        <th colspan="4">INDIBIZ</th>
                        <th colspan="3">DATIN</th>
                        <th>ORBIT</th>
                        <th rowspan="2" class="bg-secondary">PROD</th>
                    </tr>
                    <tr>
                        <th class="bg-warning">PROVISIONING</th>
                        <th class="bg-warning">TOTAL</th>
                        <th class="bg-success">TEK HI</th>
                        <th class="bg-success">TGT 80%</th>
                        <th>AO</th>
                        <th>MO</th>
                        <th>PDA</th>
                        <th>UNSC</th>
                        <th>AO</th>
                        <th>MO</th>
                        <th>PDA</th>
                        <th>UNSC</th>
                        <th>AO</th>
                        <th>MO</th>
                        <th>UNSC</th>
                        <th>AO</th>
                    </tr>
                </thead>
                <tbody id="table-body"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function tampilkanData() {
        const selectedDate = document.getElementById("tanggal").value;
        console.log("Mengambil data untuk tanggal:", selectedDate);

        fetch(`<?php echo base_url('provmonitor/get_monitoring_data_prov'); ?>?tanggal=${selectedDate}`)
            .then(response => response.json())
            .then(result => {
                console.log(result); // Log struktur data yang diterima

                const tableBody = document.getElementById("table-body");
                tableBody.innerHTML = "";

                if (result.status === 'success') {
                    const dataTeknisi = result.data;
                    let totalProvisioning = 0,
                        totalTeknisi = 0,
                        totalTekH = 0,
                        totalProd = 0,
                        totalTeknisiSektor = 0,
                        totalRows = dataTeknisi.length;

                    // Total produk per kategori
                    let totalProdINDIHOME_AO = 0,
                        totalProdINDIHOME_MO = 0,
                        totalProdINDIHOME_PDA = 0,
                        totalProdINDIHOME_UNSC = 0;

                    let totalProdINDIBIZ_AO = 0,
                        totalProdINDIBIZ_MO = 0,
                        totalProdINDIBIZ_PDA = 0,
                        totalProdINDIBIZ_UNSC = 0;

                    let totalProdDATIN_AO = 0,
                        totalProdDATIN_MO = 0,
                        totalProdDATIN_UNSC = 0;

                    let totalProdORBIT_AO = 0;

                    dataTeknisi.forEach((item, index) => {
                        console.log(item); // Cek data per item

                        const provisioning = parseFloat(item.provisioning) || 0;
                        const total = parseFloat(item.total) || 0;
                        const tekHi = parseFloat(item.tek_hi) || 0;
                        const tekTeknisi = parseFloat(item.total_teknisi) || 0;

                        totalProvisioning += provisioning;
                        totalTeknisi += total;
                        totalTekH += tekHi;
                        totalTeknisiSektor += tekTeknisi;

                        // Hitung total produk per kategori dan tipe
                        const INDIHOME_AO = parseFloat(item.INDIHOME_AO) || 0;
                        const INDIHOME_MO = parseFloat(item.INDIHOME_MO) || 0;
                        const INDIHOME_PDA = parseFloat(item.INDIHOME_PDA) || 0;
                        const INDIHOME_UNSC = parseFloat(item.INDIHOME_UNSC) || 0;

                        const INDIBIZ_AO = parseFloat(item.INDIBIZ_AO) || 0;
                        const INDIBIZ_MO = parseFloat(item.INDIBIZ_MO) || 0;
                        const INDIBIZ_PDA = parseFloat(item.INDIBIZ_PDA) || 0;
                        const INDIBIZ_UNSC = parseFloat(item.INDIBIZ_UNSC) || 0;

                        const DATIN_AO = parseFloat(item.DATIN_AO) || 0;
                        const DATIN_MO = parseFloat(item.DATIN_MO) || 0;
                        const DATIN_UNSC = parseFloat(item.DATIN_UNSC) || 0;

                        const ORBIT_AO = parseFloat(item.ORBIT_AO) || 0;

                        // Add to total by category and type
                        totalProdINDIHOME_AO += INDIHOME_AO;
                        totalProdINDIHOME_MO += INDIHOME_MO;
                        totalProdINDIHOME_PDA += INDIHOME_PDA;
                        totalProdINDIHOME_UNSC += INDIHOME_UNSC;

                        totalProdINDIBIZ_AO += INDIBIZ_AO;
                        totalProdINDIBIZ_MO += INDIBIZ_MO;
                        totalProdINDIBIZ_PDA += INDIBIZ_PDA;
                        totalProdINDIBIZ_UNSC += INDIBIZ_UNSC;

                        totalProdDATIN_AO += DATIN_AO;
                        totalProdDATIN_MO += DATIN_MO;
                        totalProdDATIN_UNSC += DATIN_UNSC;

                        totalProdORBIT_AO += ORBIT_AO;

                        // Hitung total prod per row
                        const totalJenisOrder = INDIHOME_AO + INDIHOME_MO + INDIHOME_PDA + INDIHOME_UNSC +
                            INDIBIZ_AO + INDIBIZ_MO + INDIBIZ_PDA + INDIBIZ_UNSC +
                            DATIN_AO + DATIN_MO + DATIN_UNSC +
                            ORBIT_AO;
                        const prod = totalJenisOrder / (total || 1); // Hindari pembagian dengan 0
                        totalProd += prod;

                        // Generate row HTML
                        const row = `
                    <tr>
                        ${index === 0 ? `<td rowspan="${totalRows}">${item.service_area}</td>` : ""}
                        <td>${item.nama_sektor || "N/A"}</td>
                        <td>${provisioning}</td>
                        <td>${total}</td>
                        <td>${tekHi}</td>
                        <td>${((tekHi || 0) / (tekTeknisi || 1) * 100).toFixed(2)}%</td>
                        <td>${INDIHOME_AO}</td>
                        <td>${INDIHOME_MO}</td>
                        <td>${INDIHOME_PDA}</td>
                        <td>${INDIHOME_UNSC}</td>
                        <td>${INDIBIZ_AO}</td>
                        <td>${INDIBIZ_MO}</td>
                        <td>${INDIBIZ_PDA}</td>
                        <td>${INDIBIZ_UNSC}</td>
                        <td>${DATIN_AO}</td>
                        <td>${DATIN_MO}</td>
                        <td>${DATIN_UNSC}</td>
                        <td>${ORBIT_AO}</td>
                        <td class="prod-column">${prod.toFixed(2)}</td>
                    </tr>
                `;
                        tableBody.innerHTML += row;
                    });

                    // Total row (sum only, no division or averaging)
                    const totalRow = `
                <tr class="table-warning">
                    <td colspan="2" class="bg-secondary text-white"><strong>TOTAL</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProvisioning}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalTeknisi}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalTekH}</strong></td>
                    <td class="bg-secondary text-white"><strong>-</strong></td> <!-- No percentage for total -->
                    <td class="bg-secondary text-white"><strong>${totalProdINDIHOME_AO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIHOME_MO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIHOME_PDA}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIHOME_UNSC}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIBIZ_AO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIBIZ_MO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIBIZ_PDA}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdINDIBIZ_UNSC}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdDATIN_AO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdDATIN_MO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdDATIN_UNSC}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProdORBIT_AO}</strong></td>
                    <td class="bg-secondary text-white"><strong>${totalProd.toFixed(2)}</strong></td>
                </tr>
            `;
                    tableBody.innerHTML += totalRow;
                } else {
                    tableBody.innerHTML = `<tr><td colspan="17">${result.message}</td></tr>`;
                }
            })
            .catch(error => {
                console.error("Gagal mengambil data:", error);
            });
    }

    document.addEventListener("DOMContentLoaded", tampilkanData);
</script>