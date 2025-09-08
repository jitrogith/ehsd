<?php include 'admin_tablestyle_view.php'; ?>
<?php include 'admin_header_view.php'; ?>

<style>
    @media (min-width: 992px) {
        .w-lg-50 {
            width: 50% !important;
        }

        .w-lg-70 {
            width: 70% !important;
        }
    }
</style>

<div class="card shadow p-1 pb-5 m-4">
    <h5 class="cat-title text-primary mt-3"><?= $title ?></h5>
    <div class="container-fluid mt-2 mb-3">
        <?php if ($this->session->userdata('status') == 'admin') : ?>
            <div class="row">
                <!-- Kiri: Upload PDF (label di samping button, vertikal) -->
                <div class="col-md-6 d-flex flex-column" style="font-size:12px; color:#000">
                    <div class="mb-1">
                        <div>BA Penetapan HSP Balai</div>
                        <input type="file" id="uploadDokumen1" accept="application/pdf" class="bg-secondary w-100 w-lg-70 text-light" style="font-size:12px" />
                        <?php if (!empty($dokumen->itempekerjaan41)): ?>
                            <a href="<?= site_url('uploads/2030/itempekerjaan/' . $dokumen->itempekerjaan41) ?>" target="_blank" style="font-size:10px;" class="btn btn-primary btn-sm mb-lg-1 mt-1">Lihat Dokumen</a>
                        <?php endif; ?>
                    </div>
                    <div class="">
                        <div>Kuesioner/Bukti Dukung Lainnya</div>
                        <input type="file" id="uploadDokumen2" accept="application/pdf" class="bg-secondary w-100 w-lg-70 text-light" style="font-size:12px" />
                        <?php if (!empty($dokumen->itempekerjaan42)): ?>
                            <a href="<?= site_url('uploads/2030/itempekerjaan/' . $dokumen->itempekerjaan42) ?>" target="_blank" style="font-size:10px;" class="btn btn-primary btn-sm mb-lg-1 mt-1">Lihat Dokumen</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kanan: Download Excel & Search (vertikal) -->
                <div class="col-md-6 col-sm-12 d-flex flex-column align-items-end mt-4">
                    <div class="mb-1 w-100 w-lg-50">
                        <button id="btnExportExcel" class="btn btn-success btn-sm w-100" style="font-size:12px;">
                            Download Excel
                        </button>
                    </div>
                    <input type="text" id="searchInput" placeholder="Cari items, kode, atau satuan..." style="padding:4px; font-size:12px;" class="w-100 w-lg-70 mt-lg-3">
                </div>
            </div>
        <?php endif ?>

        <!-- Handsontable container -->
        <div id="hot"></div>

        <?php if ($this->session->userdata('status') == 'admin') : ?>
            <div class="row mb-3 mt-3">
                <div class="col-md-6"></div>
                <div class="col-md-6 d-md-flex justify-content-md-end">
                    <button id="btnEdit" class="btn btn-warning" <?= $kontrol->tenaga30_4 != '0' ? '' : 'disabled'; ?>>Edit</button>
                    <button id="btnSimpan" class="btn btn-primary mx-2" disabled>Simpan</button>
                    <a href="javascript: location.reload();"><button id="btnCancel" class="btn btn-danger" disabled>Cancel</button></a>
                </div>
            </div>
        <?php endif ?>
    </div>
</div>

<script>
    const container = document.getElementById('hot');
    const btnEdit = document.getElementById('btnEdit');
    const btnSimpan = document.getElementById('btnSimpan');
    let hotInstance;
    let kotaList = <?= json_encode(array_map(fn($k) => $k->kota, $kota_list)) ?>;
    let originalData = [];
    let allRows = [];

    // Inisialisasi kolom (dipakai di luar fetch)
    const columnDefs = ['No', 'Item Pekerjaan', 'Kode', 'Satuan', ...kotaList].map((h, i) => {
        const col = {
            type: i >= 4 ? 'numeric' : 'text',
            readOnly: true,
            width: (() => {
                if (i === 0) return 50;
                if (i === 1) return 250;
                if (i === 2 || i === 3) return 90;
                return 130;
            })(),
            className: ''
        };

        if (i >= 4) {
            col.className += ' wrap-text';
            col.readOnly = true;
            col.validator = function(value, callback) {
                const valid = value !== null && value !== '' && !isNaN(value) && parseFloat(value) >= 0;
                callback(valid);
            };
            col.allowInvalid = true;
        }

        if (i === 0 || i === 2 || i === 3) {
            col.className = 'htCenter';
        }

        return col;
    });

    // Fungsi untuk memuat data (AJAX)
    function loadData(keyword = '') {
        fetch('<?= site_url('2030/adminitempekerjaan4/get_data') ?>?keyword=' + encodeURIComponent(keyword))
            .then(response => response.json())
            .then(data => {
                originalData = JSON.parse(JSON.stringify(data));
                allRows = data.map((row, index) => {
                    const rowData = [index + 1, row.items, row.kode, row.satuan];
                    kotaList.forEach(kota => {
                        rowData.push(row.harga_kota[kota] || 0);
                    });
                    return rowData;
                });

                const header = ['No', 'Item Pekerjaan', 'Kode', 'Satuan', ...kotaList];

                if (hotInstance) {
                    hotInstance.loadData(allRows);
                } else {
                    hotInstance = new Handsontable(container, {
                        data: allRows,
                        colHeaders: header,
                        rowHeaders: false,
                        licenseKey: 'non-commercial-and-evaluation',
                        stretchH: 'all',
                        height: 650,
                        width: '100%',
                        autoColumnSize: true,
                        autoRowSize: false, // <- wajib matikan agar sinkron
                        wordWrap: true,
                        rowHeights: 40, // <- opsional
                        fixedColumnsLeft: 0,
                        columns: columnDefs,
                        manualColumnResize: true,
                        manualRowResize: true,
                        scrollOverflow: true,
                        renderAllRows: false,
                        viewportRowRenderingOffset: 25,
                        persistentState: false,
                        numericFormat: {
                            pattern: '0,0.00',
                            culture: 'en-US'
                        }
                    });
                }
            });
    }

    // Load data pertama kali
    loadData();

    // Realtime pencarian AJAX
    document.getElementById('searchInput').addEventListener('input', function() {
        const keyword = this.value.trim();
        loadData(keyword);
    });

    document.getElementById('btnExportExcel').addEventListener('click', () => {
        if (!hotInstance) return;

        const exportData = [hotInstance.getColHeader()];
        const tableData = hotInstance.getData();

        tableData.forEach(row => {
            exportData.push(row);
        });

        const worksheet = XLSX.utils.aoa_to_sheet(exportData);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, 'DataitempekerjaanP4');

        XLSX.writeFile(workbook, 'Data_itempekerjaan_P4_<?= $balai->balai ?>.xlsx');
    });

    // Aktifkan mode edit
    btnEdit.addEventListener('click', () => {
        if (!hotInstance) return;
        const columns = hotInstance.getSettings().columns;
        for (let i = 4; i < columns.length; i++) {
            columns[i].readOnly = false;
            columns[i].className += ' editable-cell';
        }
        hotInstance.updateSettings({
            columns
        });
        btnSimpan.disabled = false;
        btnCancel.disabled = false;
        btnEdit.disabled = true;
    });

    btnSimpan.addEventListener('click', () => {
        if (!hotInstance) return;

        const updatedData = hotInstance.getData();
        const changedRows = [];
        const errors = [];

        updatedData.forEach((row, index) => {
            const originalRow = originalData[index];
            if (!originalRow) return;

            let isChanged = false;
            const harga_kota = {};
            const id_kota = {};

            kotaList.forEach((kota, i) => {
                const colIndex = i + 4;
                const val = row[colIndex];

                if (val === null || val === '') {
                    errors.push(`Baris ${index + 1} kolom ${kota}: tidak boleh kosong`);
                    return;
                }

                const newVal = parseFloat(val);
                const oldVal = parseFloat(originalRow.harga_kota[kota]);

                if (isNaN(newVal)) {
                    errors.push(`Baris ${index + 1} kolom ${kota}: harus berupa angka`);
                    return;
                }

                if (newVal < 0) {
                    errors.push(`Baris ${index + 1} kolom ${kota}: harus ≥ 0`);
                    return;
                }

                if (newVal !== oldVal) {
                    harga_kota[kota] = newVal;
                    id_kota[kota] = originalRow.id_kota[kota];
                    isChanged = true;
                }
            });

            if (isChanged) {
                changedRows.push({
                    harga_kota,
                    id_kota
                });
            }
        });

        if (errors.length > 0) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: 'Periksa nilai berikut:<br><br>' + errors.join('<br>')
            });
            return;
        }

        if (changedRows.length === 0) {
            Swal.fire('Tidak ada perubahan', 'Semua data sama.', 'info');
            return;
        }

        Swal.fire({
            title: 'Simpan perubahan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('<?= site_url('2030/adminitempekerjaan4/save') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            data: changedRows
                        })
                    })
                    .then(res => res.json())
                    .then(resp => {
                        if (resp.status === 'ok') {
                            Swal.fire('Berhasil', 'Perubahan berhasil disimpan.', 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', 'Gagal menyimpan perubahan.', 'error');
                        }
                    });
            }
        });
    });
</script>

<script>
    // Validasi File size 20MB

    document.getElementById('uploadDokumen1').addEventListener('change', function() {
        if (this.files[0]?.size > 20 * 1024 * 1024) {
            alert("Ukuran maksimal file adalah 20MB");
            this.value = "";
        }
    });
    document.getElementById('uploadDokumen2').addEventListener('change', function() {
        if (this.files[0]?.size > 20 * 1024 * 1024) {
            alert("Ukuran maksimal file adalah 20MB");
            this.value = "";
        }
    });
</script>

<script>
    // Upload File
    function uploadDokumen(formData, dokumenKe, filenameLama) {
        if (filenameLama) {
            const yakin = confirm("File sebelumnya akan dihapus. Lanjutkan upload?");
            if (!yakin) return;
        }

        fetch("<?= site_url('2030/Adminitempekerjaan4/upload_dokumen') ?>", {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.status) {
                    alert("Upload berhasil!");
                    location.reload(); // reload untuk menampilkan link file baru
                } else {
                    alert("Upload gagal: " + (res.message || res.error));
                }
            })
            .catch(err => alert("Terjadi kesalahan: " + err));
    }

    document.getElementById('uploadDokumen1').addEventListener('change', function() {
        if (this.files[0]?.size > 20 * 1024 * 1024) {
            alert("Ukuran maksimal 20MB");
            this.value = "";
            return;
        }
        const formData = new FormData();
        formData.append('dokumen1', this.files[0]);
        const filenameLama = "<?= !empty($dokumen->itempekerjaan41) ? $dokumen->itempekerjaan41 : '' ?>";
        uploadDokumen(formData, 'dokumen1', filenameLama);
    });

    document.getElementById('uploadDokumen2').addEventListener('change', function() {
        if (this.files[0]?.size > 20 * 1024 * 1024) {
            alert("Ukuran maksimal 20MB");
            this.value = "";
            return;
        }
        const formData = new FormData();
        formData.append('dokumen2', this.files[0]);
        const filenameLama = "<?= !empty($dokumen->itempekerjaan42) ? $dokumen->itempekerjaan42 : '' ?>";
        uploadDokumen(formData, 'dokumen2', filenameLama);
    });
</script>

<!--</body>-->
<!--</html>-->
<?php include 'admin_footer_view.php'; ?>