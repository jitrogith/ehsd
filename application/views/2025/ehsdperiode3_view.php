<?php include 'admin_header_view.php';?>
<!--<!DOCTYPE html>-->
<!--<html lang="id">-->
<!--<head>-->
<!--  <meta charset="UTF-8">-->
<!--  <title>eHSD Nasional - Binamarga</title>-->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/handsontable@14.0.0/dist/handsontable.full.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

  <style>
    .filter-btn { margin: 5px; }
    #hsdTable { 
        overflow-x: auto; 
        width: 100%;
        z-index: 1;
        border: 1px solid #5c636a;
    }
    .wtHider {
        /*color: red;*/
    }
    
    .container-fluid {
    padding-left: 50px;
    padding-right: 50px;
    padding-bottom: 100px;
    }
    
    .ht_master .htCore {
      border: 1px solid #5c636a !important;
    }
    .ht_master .htCore td, {
    /*.ht_master .htCore th {*/
      border: 1px solid #5c636a !important;
    }
    
  </style>
</head>
<body>
  <div class="container-fluid mt-4">
    <!--<h4 class="mb-3 text-center">eHSD Nasional - Binamarga</h4>-->
    <div class="text-center mb-3">
      <button class="btn btn-primary filter-btn active" data-kategori="Tenaga">Tenaga</button>
      <button class="btn btn-secondary filter-btn" data-kategori="Material">Material</button>
      <button class="btn btn-secondary filter-btn" data-kategori="Alat">Alat</button>
      <button class="btn btn-secondary filter-btn" data-kategori="Itempekerjaan">Item Pekerjaan</button>
      <button class="btn btn-secondary filter-btn" data-kategori="SMKK">SMKK</button>
      <button class="btn btn-secondary filter-btn" data-kategori="PengujianTeknis">Pengujian Teknis</button>
    </div>
    <div class="row">
      <div class="col-md-4">
        <!--<span><b style="color:#5C636A;">Pilih Balai</b></span>-->
        <select id="balaiSelect" class="form-select" style="font-size:12px">
          <option value="">Pilih Balai</option>
          <?php foreach ($balai as $b): ?>
            <option value="<?= $b->balai ?>"><?= $b->balai ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <!--<span><b style="color:#5C636A;">Pilih Provinsi</b></span>-->
        <select id="provinsiSelect" class="form-select" style="font-size:12px">
          <option value="">Semua Provinsi</option>
          <?php foreach ($provinsi as $p): ?>
            <option value="<?= $p->provinsi ?>"><?= $p->provinsi ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    
    <div class="row mb-3">
      <div class="col-md-4 pt-2" id="filterSubkat1" style="display: none;">
        <select id="subkat1Select" class="form-select" style="font-size:12px">
          <option value="">Semua Subkat1</option>
        </select>
      </div>
      <div class="col-md-4 pt-2" id="filterSubkat2" style="display: none;">
        <select id="subkat2Select" class="form-select" style="font-size:12px">
          <option value="">Semua Subkat2</option>
        </select>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-md-6">
        <button id="exportBtn" style="font-size:12px" class="btn btn-outline-primary">Export ke Excel</button>
      </div>
      <div class="col-md-6">
      </div>
    </div>
    <div class="row mb-1">
      <div class="col-md-4 col-sm-6">
        <input type="text" style="font-size:12px" id="searchInput" class="form-control" placeholder="🔍 Cari...">
      </div>
      <div class="col-md-4">
      </div>
      <div class="col-md-4 col-sm-6 text-center p-1" style="font-size:12px">
        <button id="prevPageBtn" class="btn btn-sm btn-outline-secondary" style="font-size:12px">← Sebelumnya</button>
        <span id="pageInfo" class="mx-2"></span>
        <button id="nextPageBtn" class="btn btn-sm btn-outline-secondary" style="font-size:12px">Berikutnya →</button>
      </div>
    </div>
    <div id="hsdTable" class="handsontable"></div>
   
    <div class="row mb-3 mt-3">
      <div class="col-md-6">
      </div>
      <div class="col-md-6 text-end">
        <!--<button id="saveBtn" class="btn btn-success">Simpan</button>-->
      </div>
    </div>
   
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/handsontable@14.0.0/dist/handsontable.full.min.js"></script>

  <script>
    let hot;
    let currentKategori = "Tenaga";
    let columnsDef = [];
    let currentData = [];
    
    function renderHandsontable(columns, data) {
      const container = document.getElementById('hsdTable');
      if (hot) hot.destroy();
    
      // --- Ubah urutan kolom ---
      const fixedCols = ['subkat1', 'subkat2', 'item', 'kode', 'satuan'];
        const finalColumns = [];
        
        // Tambahkan kolom info utama jika ada
        ['Subkat1', 'Subkat2', 'Item', 'Kode', 'Satuan'].forEach(col => {
          if (columns.includes(col)) finalColumns.push(col);
        });
        
        // Sisanya (asumsinya kota-kota)
        const kotaCols = columns.filter(col => !fixedCols.includes(col.toLowerCase()));
        finalColumns.push(...kotaCols);

    
      // --- Definisikan struktur kolom ---
      columnsDef = finalColumns.map(col => {
          const lower = col.toLowerCase();
          const isTextCol = ['item', 'kode', 'satuan', 'subkat1', 'subkat2', 'no'].includes(lower);
        //   const isReadOnly = ['no'].includes(lower);
          const isReadOnly = true;
        
          // Set lebar kolom khusus
          let customWidth = undefined;
          if (lower === 'subkat1') customWidth = 220;
          if (lower === 'subkat2') customWidth = 220;
          if (lower === 'item') customWidth = 300;
          // Jika nama kolom bukan kolom tetap dan bukan 'kode'/'satuan', anggap itu kolom kota
            if (!fixedCols.includes(lower) && lower !== 'kode' && lower !== 'satuan') {
              customWidth = 120;
            }

          return {
            data: col,
            readOnly: isReadOnly, // kolom yg tidak bisa diedit
            type: isTextCol ? 'text' : 'numeric',
            className: lower === 'no' ? 'htCenter' : (isTextCol ? 'htLeft' : 'htRight'),
            ...(isTextCol ? {} : {
              numericFormat: { pattern: '0,0.00', culture: 'id-ID' },
              validator: function (value, callback) {
                // Valid hanya jika null/kosong atau angka >= 0
                const isValid = value === null || value === '' || (!isNaN(value) && Number(value) >= 0);
                callback(isValid);
              },
              allowInvalid: false
            }),
            ...(customWidth ? { width: customWidth } : {})
          };
        });

    
      // Hitung index kolom yang disembunyikan
      const hiddenIndexes = [];
      finalColumns.forEach((col, index) => {
        const lowerCol = col.toLowerCase();
        const lowerKategori = currentKategori.toLowerCase();
    
        if (lowerCol === 'subkat2' && ['tenaga', 'material', 'alat', 'itempekerjaan', 'smkk'].includes(lowerKategori)) {
          hiddenIndexes.push(index);
        }
        if (lowerCol === 'subkat1' && ['tenaga', 'material', 'alat', 'itempekerjaan'].includes(lowerKategori)) {
          hiddenIndexes.push(index);
        }
      });
      
      let sortColumn = null;
        if (currentKategori.toLowerCase() === 'smkk') {
          sortColumn = finalColumns.findIndex(c => c.toLowerCase() === 'subkat1');
        } else if (currentKategori.toLowerCase() === 'pengujianteknis') {
          sortColumn = finalColumns.findIndex(c => c.toLowerCase() === 'subkat1');
        }
    
      // Render Handsontable
      hot = new Handsontable(container, {
          data: data,
          colHeaders: columns.map(col => mapHeaderName(col, currentKategori)),
          columns: columnsDef,
          stretchH: 'all',
          height: 'auto',
          licenseKey: 'non-commercial-and-evaluation',
          rowHeaders: function(index) {
              return index + 1;
            },
            afterGetRowHeader: function(row, TH) {
              if (row === -1) {
                TH.innerHTML = 'No';
              }
            },
          manualColumnResize: true,
          contextMenu: true,
          afterGetColHeader: function(col, TH) {
              if (col === -1) {
                TH.innerHTML = 'No';
                TH.style.backgroundColor = '#0A58CA';
                TH.style.color = 'white';
                TH.style.fontWeight = 'bold';
                TH.style.textAlign = 'center';
                TH.style.verticalAlign = 'middle';
              } else {
                // header lainnya (misal kolom kota)
                TH.style.whiteSpace = 'normal';
                TH.style.backgroundColor = '#0A58CA';
                TH.style.color = 'white';
                TH.style.fontWeight = 'bold';
                TH.style.textAlign = 'center';
                TH.style.verticalAlign = 'middle';
              }
            },

          columnSorting: {
            initialConfig: sortColumn !== -1 && sortColumn !== null ? {
              column: sortColumn,
              sortOrder: 'asc'
            } : undefined
          },
          hiddenColumns: {
            columns: hiddenIndexes,
            indicators: false
          },
        //   pagination: true, // ✅ aktifkan pagination
        //   paginationPageSize: 20, // ✅ default 20 baris
        //   plugins: ['hiddenColumns', 'pagination'], // ✅ pastikan 'pagination' ditambahkan
          plugins: ['hiddenColumns'],

          
        });

    }


    function loadData(kategori) {
      const provinsi = $('#provinsiSelect').val();
      const url = "<?= base_url('2025/ehsdperiode3/get_by_kategori/') ?>" + kategori + (provinsi ? '/' + encodeURIComponent(provinsi) : '');
    
      $.getJSON(url, function(res) {
        currentData = res;
    
        // ✅ Reset dropdown subkat1 dan subkat2
        $('#subkat1Select').val('');
        $('#subkat2Select').val('');
    
        const formattedData = res.data.map(row => {
          let obj = {};
          res.columns.forEach(col => {
            obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            if (!res || !res.columns || !res.data) {
              alert('❌ Gagal memuat data!');
              return;
            }
          });
          return obj;
        });
        
        // renderHandsontable(res.columns, formattedData);
        renderAndPaginate(res.columns, formattedData);

        updateSubkat1Dropdown(res.data);   // ✅ isi ulang
        updateSubkat2Dropdown(res.data);   // ✅ isi ulang (kosong dulu)
      });
    }


    function renderByBalai(balai, kategori) {
      $.getJSON("<?= base_url('2025/ehsdperiode3/get_provinsi_dropdown/') ?>" + encodeURIComponent(balai), function(data) {
        $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
        data.forEach(function(p) {
          $('#provinsiSelect').append('<option value="' + p.provinsi + '">' + p.provinsi + '</option>');
        });
    
        const allProv = data.map(d => d.provinsi);
        const url = "<?= base_url('2025/ehsdperiode3/get_by_kategori/') ?>" + kategori + '/' + encodeURIComponent(allProv.join(','));
    
        $.getJSON(url, function(res) {
          currentData = res;
    
          // ✅ Reset filter subkategori
          $('#subkat1Select').val('');
          $('#subkat2Select').val('');
    
          const formattedData = res.data.map(row => {
            let obj = {};
            res.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
              if (!res || !res.columns || !res.data) {
                  alert('❌ Gagal memuat data!');
                  return;
                }
            });
            return obj;
          });
    
        //   renderHandsontable(res.columns, formattedData);
          renderAndPaginate(res.columns, formattedData);

          updateSubkat1Dropdown(res.data);
          updateSubkat2Dropdown(res.data);
        });
      });
    }


    $(document).ready(function() {
      const defaultBalai = "BBPJN DKI Jakarta dan Jawa Barat";
      currentKategori = "Tenaga";
    
      // Set default tampilan tombol kategori
      $('.filter-btn').removeClass("btn-primary active").addClass("btn-secondary");
      $(`.filter-btn[data-kategori="${currentKategori}"]`).removeClass("btn-secondary").addClass("btn-primary active");
    
      // Set nilai balai dan panggil render
      $('#balaiSelect').val(defaultBalai);
      renderByBalai(defaultBalai, currentKategori);
    
      toggleFilterVisibility(currentKategori);


      $('.filter-btn').click(function() {
          $('.filter-btn').removeClass("btn-primary active").addClass("btn-secondary");
          $(this).removeClass("btn-secondary").addClass("btn-primary active");
          currentKategori = $(this).data('kategori');
          
          toggleFilterVisibility(currentKategori);
        
          const defaultBalai = "BBPJN DKI Jakarta dan Jawa Barat";
          $('#balaiSelect').val(defaultBalai);
          renderByBalai(defaultBalai, currentKategori);
    });

      
        $('#subkat1Select').change(function () {
          const selected1 = $(this).val();
          updateSubkat2Dropdown(currentData.data, selected1); // update isi subkat2
        
          const filtered = selected1
            ? currentData.data.filter(row => (row.Subkat1 ?? row.subkat1) === selected1)
            : currentData.data;
        
          const formatted = filtered.map(row => {
            let obj = {};
            currentData.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            });
            return obj;
          });
        
          renderHandsontable(currentData.columns, formatted);
          $('#subkat2Select').val('');
        });
        
        $('#subkat2Select').change(function () {
          const selected1 = $('#subkat1Select').val();
          const selected2 = $(this).val();
        
          let filtered = currentData.data;
        
          if (selected1) {
            filtered = filtered.filter(row => (row.Subkat1 ?? row.subkat1) === selected1);
          }
          if (selected2) {
            filtered = filtered.filter(row => (row.Subkat2 ?? row.subkat2) === selected2);
          }
        
          const formatted = filtered.map(row => {
            let obj = {};
            currentData.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            });
            return obj;
          });
        
          renderHandsontable(currentData.columns, formatted);
        });



      $('#provinsiSelect').change(function() {
          const provinsi = $(this).val();
          const url = "<?= base_url('2025/ehsdperiode3/get_by_kategori/') ?>" + currentKategori;
          $.getJSON(url + (provinsi ? '/' + encodeURIComponent(provinsi) : ''), function(res) {
            currentData = res;
        
            const formatted = res.data.map(row => {
              let obj = {};
              res.columns.forEach(col => {
                obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
              });
              return obj;
            });
        
            renderAndPaginate(res.columns, formatted);
          });
        });


      $('#balaiSelect').change(function() {
        const balai = $(this).val();
        if (balai) {
          renderByBalai(balai, currentKategori);
        } else {
          $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
        //   loadData(currentKategori);
          const defaultBalai = "BBPJN DKI Jakarta dan Jawa Barat";
            $('#balaiSelect').val(defaultBalai);
            renderByBalai(defaultBalai, currentKategori);

        }
      });

      $('#saveBtn').click(function() {
          const payload = hot.getSourceData();
        
          $.ajax({
            url: "<?= base_url('2025/ehsdperiode3/save_data') ?>",
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
              kategori: currentKategori,
              data: payload
            }),
            success: function(response) {
              alert('✅ Data berhasil disimpan!');
            },
            error: function() {
              alert('❌ Gagal menyimpan data.');
            }
          });
        });
        
        $('#prevPageBtn').click(function () {
          if (currentPage > 1) {
            currentPage--;
            renderPaginatedData(currentData.data, currentData.columns);
          }
        });
        
        $('#nextPageBtn').click(function () {
          const totalPages = Math.ceil(currentData.data.length / pageSize);
          if (currentPage < totalPages) {
            currentPage++;
            renderPaginatedData(currentData.data, currentData.columns);
          }
        });

        
    });
    
    function mapHeaderName(kolom, kategori) {
      const key = kolom.toLowerCase();
      const map = {
          tenaga: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Tenaga',
            subkat2: 'Tenaga',
            item: 'Tenaga'
          },
          material: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Material',
            subkat2: 'Material',
            item: 'Material'
          },
          alat: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Alat',
            subkat2: 'Alat',
            item: 'Alat'
          },
          itempekerjaan: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Item Pekerjaan',
            subkat2: 'Item Pekerjaan',
            item: 'Item Pekerjaan'
          },
          smkk: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Komponen SMKK',
            subkat2: 'SubKomponenSMKK',
            item: 'Sub Komponen SMKK'
          },
          pengujianteknis: {
            no: 'No',
            kode: 'Kode',
            satuan: 'Satuan',
            subkat1: 'Bidang Pengujian',
            subkat2: 'Jenis Pengujian',
            item: 'Parameter Pengujian'
          }
        };

      const mapping = map[kategori.toLowerCase()] || {};
      return mapping[key] || kolom;
    }

    function updateSubkat1Dropdown(data) {
        const subkat1Set = new Set();
        data.forEach(row => {
          const val = row['Subkat1'] ?? row['subkat1'];
          if (val) subkat1Set.add(val);
        });
    
        const $dropdown = $('#subkat1Select');
        let label = "Semua Subkategori";
        const kat = currentKategori.toLowerCase();
    
        if (kat === 'pengujianteknis') {
          label = "Semua Bidang Pengujian";
        } else if (kat === 'smkk') {
          label = "Semua Komponen SMKK";
        }
    
        $dropdown.empty().append(`<option value="">${label}</option>`);
        Array.from(subkat1Set).sort().forEach(item => {
          $dropdown.append(`<option value="${item}">${item}</option>`);
        });
      }
    
      function updateSubkat2Dropdown(data, selectedSubkat1 = null) {
        const subkat2Set = new Set();
    
        data.forEach(row => {
          const s1 = row['Subkat1'] ?? row['subkat1'];
          const s2 = row['Subkat2'] ?? row['subkat2'];
    
          if (!selectedSubkat1 || s1 === selectedSubkat1) {
            if (s2) subkat2Set.add(s2);
          }
        });
    
        const $dropdown = $('#subkat2Select');
        let label = "Semua Subkategori 2";
        const kat = currentKategori.toLowerCase();
    
        if (kat === 'pengujianteknis') {
          label = "Semua Jenis Pengujian";
        }
    
        $dropdown.empty().append(`<option value="">${label}</option>`);
        Array.from(subkat2Set).sort().forEach(item => {
          $dropdown.append(`<option value="${item}">${item}</option>`);
        });
      }

    function toggleFilterVisibility(kategori) {
      const kat = kategori.toLowerCase();
    
      // Sembunyikan semua dulu
      $('#filterSubkat1').hide();
      $('#filterSubkat2').hide();
    
      if (kat === 'smkk') {
        $('#filterSubkat1').show();   // Tampilkan hanya subkat1
      } else if (kat === 'pengujianteknis') {
        $('#filterSubkat1').show();
        $('#filterSubkat2').show();
      }
    }

    document.getElementById('exportBtn').addEventListener('click', exportToExcel);
    
    function exportToExcel() {
      const kategori = currentKategori.toLowerCase();
      const allData = hot.getData();                         // Nilai cell
      const colDefs = hot.getSettings().columns;             // Definisi kolom (dengan .data)
      const headerLabels = hot.getColHeader();               // Label header (tampilan di tabel)
    
      // Buat daftar indeks kolom yang akan disertakan (default: semua)
      let includedIndexes = colDefs.map((_, i) => i);
    
      // Tentukan kolom yang akan dihapus berdasarkan kategori
      if (kategori === 'smkk') {
        const subkat2Index = colDefs.findIndex(col => col.data.toLowerCase() === 'subkat2');
        if (subkat2Index !== -1) {
          includedIndexes = includedIndexes.filter(i => i !== subkat2Index);
        }
      } else if (kategori === 'tenaga' || kategori === 'material' || kategori === 'alat' || kategori === 'itempekerjaan') {
        // Hapus subkat1 dan subkat2
        const dropFields = ['subkat1', 'subkat2'];
        includedIndexes = includedIndexes.filter(i => !dropFields.includes(colDefs[i].data.toLowerCase()));
      }
    
      // Ambil header dan data yang hanya di indeks yang dipilih
      const filteredHeaders = includedIndexes.map(i => headerLabels[i]);
      const filteredData = allData.map(row => includedIndexes.map(i => row[i]));
    
      const dataWithHeaders = [filteredHeaders, ...filteredData];
    
      const ws = XLSX.utils.aoa_to_sheet(dataWithHeaders);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "HSD");
    
      const filename = "hsd_export_" + new Date().toISOString().split('T')[0] + ".xlsx";
      XLSX.writeFile(wb, filename);
    }

    $('#searchInput').on('input', function () {
      const keyword = $(this).val().toLowerCase();
      const filtered = currentData.data.filter(row => {
        return Object.values(row).some(val =>
          String(val).toLowerCase().includes(keyword)
        );
      });
    
      const formatted = filtered.map(row => {
        let obj = {};
        currentData.columns.forEach(col => {
          obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
        });
        return obj;
      });
    
      renderHandsontable(currentData.columns, formatted);
    });

    let currentPage = 1;
    const pageSize = 20;
    
    function renderPaginatedData(fullData, columns) {
      const totalRows = fullData.length;
      const totalPages = Math.ceil(totalRows / pageSize);
    
      if (currentPage > totalPages) currentPage = totalPages;
      if (currentPage < 1) currentPage = 1;
    
      const start = (currentPage - 1) * pageSize;
      const paginated = fullData.slice(start, start + pageSize);
    
      $('#pageInfo').text(`Halaman ${currentPage} | ${totalPages}`);
    
      renderHandsontable(columns, paginated);
    }
    
    // Update pemanggilan render
    function renderAndPaginate(columns, fullData) {
      currentData.columns = columns;
      // 🔽 Tambahkan sorting manual sebelum pagination berdasarkan kategori
      if (currentKategori.toLowerCase() === 'smkk') {
        fullData.sort((a, b) => {
          const valA = (a.Subkat1 ?? a.subkat1 ?? '').toString();
          const valB = (b.Subkat1 ?? b.subkat1 ?? '').toString();
          return valA.localeCompare(valB, 'id', { numeric: true });
        });
      } else if (currentKategori.toLowerCase() === 'pengujianteknis') {
        fullData.sort((a, b) => {
          const valA = (a.Subkat2 ?? a.subkat1 ?? '').toString();
          const valB = (b.Subkat2 ?? b.subkat1 ?? '').toString();
          return valA.localeCompare(valB, 'id', { numeric: true });
        });
      }
      currentData.data = fullData;
      currentPage = 1;
      renderPaginatedData(fullData, columns);
    }

  </script>
<!--</body>-->
<!--</html>-->
<?php include 'admin_footerchart_view.php';?>
