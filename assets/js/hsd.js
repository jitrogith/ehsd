// public/assets/js/hsd.js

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
        // const isTextCol = ['item', 'subkat1', 'subkat2'].includes(lower);
        const isTextCol = ['item', 'kode', 'satuan', 'subkat1', 'subkat2'].includes(lower);
        const isReadOnly = ['item', 'kode', 'satuan', 'subkat1', 'subkat2'].includes(lower);

    
        return {
          data: col,
          readOnly: isTextCol,
          type: isTextCol ? 'text' : 'numeric',
          className: isTextCol ? 'htLeft' : 'htRight',
          ...(isTextCol ? {} : { numericFormat: { pattern: '0,0.00', culture: 'id-ID' } })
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
    
      // Render Handsontable
      hot = new Handsontable(container, {
          data: data,
          colHeaders: columns.map(col => mapHeaderName(col, currentKategori)),
          columns: columnsDef,
          stretchH: 'all',
          height: 'auto',
          licenseKey: 'non-commercial-and-evaluation',
          rowHeaders: true,
          manualColumnResize: true,
          contextMenu: true,
          columnSorting: true,
          hiddenColumns: {
            columns: hiddenIndexes,
            indicators: false
          },
          pagination: true, // ✅ aktifkan pagination
          paginationPageSize: 20, // ✅ default 20 baris
          plugins: ['hiddenColumns', 'pagination'] // ✅ pastikan 'pagination' ditambahkan
        });

    }


    function loadData(kategori) {
      const provinsi = $('#provinsiSelect').val();
      const url = "<?= site_url('hsd/get_by_kategori/') ?>" + kategori + (provinsi ? '/' + encodeURIComponent(provinsi) : '');
    
      $.getJSON(url, function(res) {
        currentData = res;
    
        // ✅ Reset dropdown subkat1 dan subkat2
        $('#subkat1Select').val('');
        $('#subkat2Select').val('');
    
        const formattedData = res.data.map(row => {
          let obj = {};
          res.columns.forEach(col => {
            obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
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
      $.getJSON("<?= site_url('hsd/get_provinsi_dropdown/') ?>" + encodeURIComponent(balai), function(data) {
        $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
        data.forEach(function(p) {
          $('#provinsiSelect').append('<option value="' + p.provinsi + '">' + p.provinsi + '</option>');
        });
    
        const allProv = data.map(d => d.provinsi);
        const url = "<?= site_url('hsd/get_by_kategori/') ?>" + kategori + '/' + encodeURIComponent(allProv.join(','));
    
        $.getJSON(url, function(res) {
          currentData = res;
    
          // ✅ Reset filter subkategori
          $('#subkat1Select').val('');
          $('#subkat2Select').val('');
    
          const formattedData = res.data.map(row => {
            let obj = {};
            res.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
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
      loadData(currentKategori);

      $('.filter-btn').click(function() {
        $('.filter-btn').removeClass("btn-primary active").addClass("btn-secondary");
        $(this).removeClass("btn-secondary").addClass("btn-primary active");
        currentKategori = $(this).data('kategori');
        
        toggleFilterVisibility(currentKategori);
        
        $('#provinsiSelect').val('');
        const balai = $('#balaiSelect').val();
        if (balai) {
          renderByBalai(balai, currentKategori);
        } else {
          loadData(currentKategori);
        }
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
        const url = "<?= site_url('hsd/get_by_kategori/') ?>" + currentKategori;
        $.getJSON(url + (provinsi ? '/' + encodeURIComponent(provinsi) : ''), function(res) {
          currentData = res;
          renderHandsontable(res.columns, res.data.map(row => {
            let obj = {};
            res.columns.forEach(col => {
              obj[col] = row[col] ?? row[col.toLowerCase()] ?? null;
            });
            return obj;
          }));
        });
      });

      $('#balaiSelect').change(function() {
        const balai = $(this).val();
        if (balai) {
          renderByBalai(balai, currentKategori);
        } else {
          $('#provinsiSelect').html('<option value="">Semua Provinsi</option>');
          loadData(currentKategori);
        }
      });

      $('#saveBtn').click(function() {
          const payload = hot.getSourceData();
        
          $.ajax({
            url: "<?= site_url('hsd/save_data') ?>",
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
    
      $('#pageInfo').text(`Halaman ${currentPage} dari ${totalPages}`);
    
      renderHandsontable(columns, paginated);
    }
    
    // Update pemanggilan render
    function renderAndPaginate(columns, fullData) {
      currentData.columns = columns;
      currentData.data = fullData;
      currentPage = 1;
      renderPaginatedData(fullData, columns);
    }
