<style>
    .main-content {

        overflow-x: auto;
    }

    .thead-green th {
        background-color: #28a745 !important;
        color: white !important;
        font-weight: bold;
    }

    .thead-green {
        font-weight: bold;
    }

    .main-content table {
        font-size: 12px;
        width: 100%;
        border-collapse: collapse;
    }

    .main-content th,
    .main-content td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ddd;
        white-space: nowrap;
    }

    .main-content thead {
        font-weight: bold;
    }

    .main-content tbody tr:last-child,
    .main-content tbody tr td:last-child,
    .avg-column {
        background-color: #6c757d !important;
        color: white !important;
        text-align: center !important;
    }

    .thead-green th.avg-column {
        background-color: #6c757d !important;
    }

    .wilsus-row {
        background-color: white !important;
        font-weight: bold;
        color: black !important;
        text-align: right;
    }

    .witel-row {
        background-color: black !important;
        font-weight: bold;
        color: white !important;
        text-align: right;
    }

    .witel-row td {
        color: white !important;
    }
</style>

<div class="main-content col ps-0">
    <div class="p-3">
        <h1 class="text-left">Monthly</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Dashboard</li>
                <li class="breadcrumb-item">Provisioning</li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $judul ?></li>
            </ol>
        </nav>

        <div class="mb-4">
    <form class="d-flex align-items-center gap-3" onsubmit="event.preventDefault(); tampilkanData();">
        <label for="bulan" class="mb-0">Pilih Periode: </label>
        <input type="month" id="bulan" class="form-control w-auto" style="width: 150px;">
        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    </form>
</div>

<table class="table table-bordered">
    <thead>
        <tr id="tableHeader"></tr>
    </thead>
    <tbody id="tableBody"></tbody>
</table>

        
<script>
    function getDaysInMonth(year, month) {
    return new Date(year, month, 0).getDate();
}

function generateTableHeader(daysInMonth) {
    const thead = document.getElementById('tableHeader');
    thead.classList.add('thead-green'); // Tambahkan kelas thead-green

    let thContent = '<tr><th rowspan="2">SERVICE AREA</th><th rowspan="2">SEKTOR</th>';

    for (let i = 1; i <= daysInMonth; i++) {
        thContent += `<th>${String(i).padStart(2, '0')}</th>`;
    }

    thContent += '<th rowspan="2" class="avg-column">AVG</th></tr>';
    thead.innerHTML = thContent;
}

function tampilkanData() {
    const bulanInput = document.getElementById('bulan').value;
    console.log("Bulan yang dipilih:", bulanInput); // Debugging
    
    if (!bulanInput) return; // Cegah eksekusi jika input kosong

    const [year, month] = bulanInput.split('-').map(Number);
    const daysInMonth = getDaysInMonth(year, month);
    const tbody = document.getElementById('tableBody');
    tbody.innerHTML = '';

    generateTableHeader(daysInMonth);

    fetch(`<?php echo base_url('provmonthly/get_productivity_data'); ?>?bulan=${bulanInput}&t=${new Date().getTime()}`)
        .then(response => response.json())
        .then(data => {
            console.log("Data yang diterima:", data); // Debugging
            
            let totalPerHari = Array(daysInMonth).fill(0);
            let sektorCount = data.length;
            let firstRow = true;
            let totalAvg = 0;

            data.forEach((item) => {
                let row = '<tr>';

                if (firstRow) {
                    row += `<td rowspan="${sektorCount}">Tegal</td>`;
                    firstRow = false;
                }

                row += `<td>${item.sektor}</td>`;
                let totalSektor = 0;
                let hariCount = 0;

                for (let i = 1; i <= daysInMonth; i++) {
                    const nilai = item[i] !== '-' && item[i] !== undefined ? parseFloat(item[i]) : 0;
                    row += `<td>${item[i] !== undefined ? item[i] : '-'}</td>`;
                    totalSektor += nilai;
                    totalPerHari[i - 1] += nilai;
                    if (item[i] !== '-' && item[i] !== undefined) hariCount++;
                }

                const avg = hariCount > 0 ? (totalSektor / hariCount).toFixed(2) : '-';
                row += `<td class="avg-column">${avg}</td></tr>`;
                tbody.innerHTML += row;
                totalAvg += avg !== '-' ? parseFloat(avg) : 0;
            });

            let totalRow = '<tr class="witel-row"><td colspan="2">TOTAL</td>';
            let grandTotal = 0;
            totalPerHari.forEach((sum) => {
                totalRow += `<td>${sum.toFixed(2)}</td>`;
                grandTotal += sum;
            });

            const finalAvg = sektorCount > 0 ? (totalAvg).toFixed(2) : '-';
            totalRow += `<td class="avg-column">${finalAvg}</td></tr>`;
            tbody.innerHTML += totalRow;
        })
        .catch(error => console.error('Error:', error));
}

// **Fungsi untuk menetapkan bulan default ke bulan saat ini**
function setDefaultMonth() {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0'); // Tambah 1 karena bulan dimulai dari 0
    document.getElementById('bulan').value = `${year}-${month}`;
    tampilkanData(); // Panggil fungsi untuk menampilkan data langsung
}

// **Jalankan saat halaman dimuat**
window.onload = setDefaultMonth;


    document.addEventListener('DOMContentLoaded', tampilkanData);
</script>