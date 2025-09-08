// public/js/hsd_lazy.js
let hot;
let currentKategori = "Tenaga";
let startRow = 0;
const pageSize = 100;
let isLoading = false;
let finished = false;
let provinsiSelected = "";

function initTable(columns, data) {
  const container = document.getElementById("hsdTable");
  if (hot) hot.destroy();
  hot = new Handsontable(container, {
    data: data,
    colHeaders: columns,
    columns: columns.map(col => ({
      data: col,
      readOnly: ['item', 'kode', 'satuan', 'subkat1', 'subkat2'].includes(col.toLowerCase()),
      type: ['item', 'kode', 'satuan', 'subkat1', 'subkat2'].includes(col.toLowerCase()) ? 'text' : 'numeric'
    })),
    stretchH: 'all',
    height: 650,
    licenseKey: 'non-commercial-and-evaluation',
    rowHeaders: true,
  });
}

function loadLazyData(reset = false) {
  if (isLoading || finished) return;
  isLoading = true;
  if (reset) {
    startRow = 0;
    finished = false;
    if (hot) hot.loadData([]);
  }
  
  const url = `${BASE_URL}/hsd/get_lazy_data/${currentKategori}?start=${startRow}&length=${pageSize}&provinsi=${encodeURIComponent(provinsiSelected)}`;
  fetch(url)
    .then(res => res.json())
    .then(res => {
      if (reset) {
        initTable(res.columns, res.data);
      } else {
        const existing = hot.getSourceData();
        hot.loadData(existing.concat(res.data));
      }
      if (res.data.length < pageSize) finished = true;
      startRow += pageSize;
      isLoading = false;
    });
}

document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("kategoriTabs").addEventListener("click", e => {
    if (e.target.dataset.kategori) {
      currentKategori = e.target.dataset.kategori;
      startRow = 0;
      provinsiSelected = "";
      document.getElementById("provinsiSelect").value = "";
      loadLazyData(true);
    }
  });

  document.getElementById("provinsiSelect").addEventListener("change", function () {
    provinsiSelected = this.value;
    loadLazyData(true);
  });

  document.getElementById("hsdTable").addEventListener("scroll", function () {
    if (this.scrollTop + this.clientHeight >= this.scrollHeight - 100) {
      loadLazyData();
    }
  });

  loadLazyData(true);
});
