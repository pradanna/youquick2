<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Auto Harga</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Konfigurasi Tailwind (aman untuk CDN)
    try {
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: { sans: ["Inter", "ui-sans-serif", "system-ui"] },
            colors: {
              brand: { 50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',400:'#34d399',500:'#10b981',600:'#059669',700:'#047857',800:'#065f46',900:'#064e3b' }
            },
            boxShadow: { soft: '0 10px 25px rgba(2,6,23,0.08)' }
          }
        }
      };
    } catch (e) {
      console.warn('Tailwind config fallback:', e);
    }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <!-- PDF.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
  <script>pdfjsLib.GlobalWorkerOptions.workerSrc='https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js'</script>

  <!-- Tesseract.js v5 (OCR fallback) -->
  <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

  <!-- Excel export -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.min.js"></script>
  <!-- Phosphor Icons -->
  <script src="https://unpkg.com/@phosphor-icons/web"></script>

  <style>
    .glass { backdrop-filter: blur(8px); background: linear-gradient(180deg, rgba(255,255,255,.8), rgba(255,255,255,.75)); }
    .glass-dark { backdrop-filter: blur(8px); background: linear-gradient(180deg, rgba(30,41,59,.65), rgba(15,23,42,.65)); }
    .link { color: #4f46e5; }
    .link:hover { text-decoration: underline; }

    table { table-layout: fixed; width: 100%; border-collapse: collapse; }

    #resultTable td:nth-child(4),
    #sessionTable td:nth-child(4),
    thead tr th:nth-child(4) {
      width: 460px !important;
      min-width: 460px !important;
      max-width: 460px !important;
      white-space: normal !important;
      word-wrap: break-word !important;
      padding-left: 16px;
      padding-right: 16px;
    }
    
    /* Mobile Override: Reset fixed width to allow scrolling or auto-fit */
    @media (max-width: 768px) {
      #resultTable td:nth-child(4),
      #sessionTable td:nth-child(4),
      thead tr th:nth-child(4) {
        width: 300px !important;
        min-width: 300px !important;
        max-width: none !important;
      }
    }

    #resultTable td, #sessionTable td { padding-left: 14px; padding-right: 14px; }

    .harga-table td, .harga-table th { padding-left: 12px; padding-right: 12px; }
    .td-money { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .td-date { white-space: nowrap; }
    .harga-edit-input { height: 36px; }
    .harga-edit-num { text-align: right; }
    .harga-actions button { margin-right: 6px; }
    
    .table-clean thead th{ font-weight: 600; letter-spacing: .02em; white-space: nowrap; }
    .table-clean td{ vertical-align: top; }
    .table-clean tr:nth-child(even) td{ background: rgba(148,163,184,.06); }
    .dark .table-clean tr:nth-child(even) td{ background: rgba(30,41,59,.28); }
    .td-center{ text-align:center; }
    .td-muted{ color:#64748b; }
    .dark .td-muted{ color:#94a3b8; }

    .col-narrow { width: 64px; }
    .col-city   { width: 180px; }
    .col-type   { width: 120px; }
    .col-addr   { width: 560px; min-width: 520px; max-width: 720px; }
    .col-size   { width: 72px; }
    .col-orient { width: 72px; }
    .col-jenis  { width: 220px; }
    .col-price  { width: 160px; }
    .col-margin { width: 160px; }

    .scroll-x-shadow{
      overflow: auto;
      -webkit-overflow-scrolling: touch;
      mask-image: linear-gradient(to right, transparent 0, black 24px, black calc(100% - 24px), transparent 100%);
    }

    /* ---- toggle kolom ---- */
    .hidden-col{ display:none; }
    .mini-btn{
      border:1px solid rgb(226,232,240);
      width:28px;height:28px;border-radius:9999px;
      display:grid;place-items:center;font-weight:700;line-height:1;
      background:#fff;
    }
    .mini-btn:hover{ background:#f8fafc; }
    .mini-btn[disabled]{ opacity:.45; pointer-events:none; }
    .dark .mini-btn{ border-color: rgb(51,65,85); background:rgba(2,6,23,.35); }
    .th-wrap{ display:flex; align-items:center; gap:.75rem; justify-content:center; }
    .th-chip{ display:inline-flex; align-items:center; gap:.375rem; }

    /* ---- cegah overlay klik ---- */
    #ocrCanvas{
      position:absolute; left:-10000px; top:-10000px; width:1px; height:1px;
      pointer-events:none; z-index:-1;
    }
    #sbOverlay{ position:fixed; inset:0; background:rgba(2,6,23,.45); backdrop-filter:blur(4px); display:none; z-index:45; pointer-events:none; }
    #sbOverlay.show{ display:block; pointer-events:auto; }
  </style>

  <!-- Banner error supaya tidak terlihat blank -->
  <script>
    (function () {
      function showFatal(msg) {
        var bar = document.createElement('div');
        bar.style.position = 'fixed';
        bar.style.left = '0';
        bar.style.right = '0';
        bar.style.top = '0';
        bar.style.zIndex = '99999';
        bar.style.background = '#991B1B';
        bar.style.color = '#fff';
        bar.style.padding = '10px 14px';
        bar.style.fontFamily = 'ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Inter, Arial';
        bar.style.fontSize = '14px';
        bar.style.boxShadow = '0 4px 12px rgba(0,0,0,.2)';
        bar.textContent = 'Runtime Error: ' + msg;
        document.body ? document.body.appendChild(bar) : document.addEventListener('DOMContentLoaded', function(){ document.body.appendChild(bar) });
      }
      window.addEventListener('error', function (e) {
        try {
          var m = (e.message || (e.error && e.error.message) || 'Unknown error').toString();
          showFatal(m);
        } catch(_) {}
      });
      window.addEventListener('unhandledrejection', function (e) {
        try {
          var m = (e.reason && (e.reason.message || e.reason.toString())) || 'Unhandled promise rejection';
          showFatal(m);
        } catch(_) {}
      });
    })();
  </script>
</head>
<body class="h-full bg-gradient-to-br from-slate-50 via-slate-50 to-brand-50 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950 text-slate-800 dark:text-slate-100">
  <div id="sbOverlay"></div>
  <div class="h-full flex">
    <!-- SIDEBAR -->
    <aside id="sidebar" class="w-72 shrink-0 h-screen sticky top-0 hidden md:flex flex-col border-r border-slate-200/70 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 glass dark:glass-dark">
      <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-200/60 dark:border-slate-800/60">
        <div class="w-10 h-10 grid place-items-center rounded-2xl bg-emerald-50 text-emerald-600 shadow-soft">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 256 256" fill="currentColor"><path d="M216,136.8l-87.2-87.2A15.9,15.9,0,0,0,117.5,45h-72A16,16,0,0,0,29.5,61v72a15.9,15.9,0,0,0,4.7,11.3l87.2,87.2a16,16,0,0,0,22.6,0l72-72A16,16,0,0,0,216,136.8ZM73.5,93A11.5,11.5,0,1,1,85,81.5,11.5,11.5,0,0,1,73.5,93Z"></path></svg>
        </div>
        <div><div class="font-extrabold leading-tight">Auto Harga</div></div>
      </div>

      <nav class="flex-1 p-3">
        <ul class="space-y-1">
          <li>
            <a class="group flex items-center gap-3 px-3 py-2.5 rounded-xl bg-brand-50 text-brand-700 dark:bg-brand-900/30 dark:text-brand-200" href="#" data-nav="upload">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20"/><path d="M20 22V8a2 2 0 0 0-2-2h-7l-5 5v11"/></svg>
              <span>Upload & Ekstraksi</span>
            </a>
          </li>

          <li>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100/80 dark:hover:bg-slate-800/60" href="#riwayat" data-nav="riwayat">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 9-9"/><polyline points="12 7 12 12 15 14"/><path d="M3 3v5h5"/>
              </svg>
              <span>Riwayat Ekstraksi</span>
            </a>
          </li>

          <li>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100/80 dark:hover:bg-slate-800/60" href="#jenis" data-nav="jenis">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><line x1="7" y1="7" x2="7" y2="7"/><line x1="7" y1="17" x2="7" y2="17"/>
              </svg>
              <span>Jenis</span>
            </a>
          </li>

          <li>
            <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-100/80 dark:hover:bg-slate-800/60" href="#harga" data-nav="harga">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
              </svg>
              <span>Master Harga</span>
            </a>
          </li>
          
          <li class="md:hidden mt-6 pt-6 border-t border-slate-100 dark:border-slate-800">
            <button id="btnSidebarLogout" class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
               <span class="font-medium">Logout</span>
            </button>
          </li>
        </ul>
      </nav>

      <div class="mt-auto p-4 border-t border-slate-200/60 dark:border-slate-800/60">
        <div class="text-xs text-slate-500 dark:text-slate-400">© 2025 Yousee Indonesia</div>
      </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 min-w-0 flex flex-col">
      <!-- TOPBAR -->
      <header class="h-auto min-h-[64px] py-3 md:py-0 md:h-16 backdrop-blur bg-white/70 dark:bg-slate-900/50 border-b border-slate-200/70 dark:border-slate-800/70 px-4 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-2">
          <button id="btnOpen" type="button" class="md:hidden rounded-xl border px-3 py-2 text-slate-600 dark:text-slate-200 border-slate-200 dark:border-slate-700">☰</button>
          <h2 class="font-semibold" id="pageTitle">Auto Harga</h2>
        </div>
        <div class="hidden sm:flex items-center gap-4">
          <div id="userProfileContainer" class="h-11 flex items-center gap-3 rounded-xl pl-2 pr-4 border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-slate-900/40">
            <div id="userAvatar" class="w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-sm shrink-0">
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="text-xs flex flex-col justify-center">
              <div id="userName" class="font-bold leading-tight text-slate-700 dark:text-slate-200">Admin</div>
            </div>
          </div>
          <button id="btnHeaderLogout" class="h-11 px-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-medium text-slate-600 dark:text-slate-300 transition-colors flex items-center">
            Logout
          </button>
        </div>
      </header>

      <!-- CONTENT -->
      <main class="p-6 space-y-6">
        <!-- Upload & Ekstraksi -->
        <section id="view-upload" class="space-y-6">
          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft">
            <div class="p-6 border-b border-slate-200/70 dark:border-slate-800/70 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div>
                <h3 class="text-lg font-semibold">Upload File PDF Lokasi</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400">Pilih file di bawah, lalu klik <b>Proses PDF</b> untuk ekstraksi.</p>
              </div>
              <button id="btnProcess" type="button" class="w-full md:w-auto justify-center inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white hover:bg-brand-700 shadow-soft">Proses PDF</button>
            </div>
            <div class="p-6 space-y-4">
              <input id="pdfInput" type="file" accept="application/pdf" class="block w-full text-sm file:mr-4 file:px-4 file:py-2.5 file:rounded-xl file:border-0 file:bg-brand-600 file:text-white hover:file:bg-brand-700 file:cursor-pointer cursor-pointer" />
              <div id="progressWrap" class="hidden mt-1">
                <div class="flex justify-between text-sm mb-2">
                  <span class="text-brand-700 dark:text-brand-200 font-medium">Memproses…</span>
                  <span id="progressText">0%</span>
                </div>
                <div class="h-2.5 w-full bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                  <div id="progressBar" class="h-full w-0 bg-gradient-to-r from-brand-500 to-brand-700 transition-all duration-300"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft overflow-hidden">
            <div class="p-6 border-b border-slate-200/70 dark:border-slate-800/70 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <h3 class="text-lg font-semibold">Hasil Ekstraksi</h3>
              <div class="grid grid-cols-2 md:flex gap-3 w-full md:w-auto">
                <button id="btnExportClient" type="button" class="col-span-1 px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs md:text-sm font-medium text-center">Export Klien</button>
                <button id="btnSaveSession" type="button" class="hidden px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-center">Simpan</button>
                <a class="col-span-1 px-3 py-2 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 text-xs md:text-sm font-medium transition-colors flex items-center justify-center gap-1" href="#riwayat">
                  Riwayat
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </a>
              </div>
            </div>
            <div class="p-6 overflow-auto max-h-[520px]">
              <table class="min-w-[1500px] text-sm table-fixed">
                <colgroup>
                  <col style="width:50px"><col style="width:140px"><col style="width:120px"><col style="width:440px">
                  <col style="width:60px"><col style="width:60px"><col style="width:60px"><col style="width:150px">
                  <col style="width:120px"><col style="width:150px">
                  <col style="width:250px"><col style="width:140px"><col style="width:140px">
                  <col class="col-left hidden-col" style="width:140px">
                  <col class="col-left hidden-col" style="width:140px">
                  <col class="col-right hidden-col" style="width:150px">
                  <col class="col-right hidden-col" style="width:150px">
                  <col class="col-right hidden-col" style="width:160px">
                  <col class="col-mr hidden-col" style="width:150px">
                  <col class="col-mr hidden-col" style="width:150px">
                  <col class="col-mr hidden-col" style="width:160px">
                </colgroup>
                <thead class="sticky top-0 bg-white/90 dark:bg-slate-900/80 backdrop-blur border-b border-slate-200/60 dark:border-slate-800/60">
                  <tr>
                    <th class="text-left px-3 py-2">No</th>
                    <th class="text-left px-3 py-2">Kota/Kab</th>
                    <th class="text-left px-3 py-2">Media Type</th>
                    <th class="text-left px-3 py-2">Alamat Lokasi</th>
                    <th class="text-left px-3 py-2">P</th>
                    <th class="text-left px-3 py-2">L</th>
                    <th class="text-left px-3 py-2">V/H</th>
                    <th class="text-left px-3 py-2">Vendor</th>
                    <th class="text-left px-3 py-2">PIC</th>
                    <th class="text-left px-3 py-2">Cost 1 Bulan</th>
                    <th class="px-3 py-2 align-top">
                      <div class="flex flex-col gap-1.5">
                        <span class="font-semibold text-center text-slate-700 dark:text-slate-200">Jenis</span>
                        <select id="jenisGlobalSelect" class="w-full px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-slate-50 dark:bg-slate-800 text-sm text-center focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all shadow-sm cursor-pointer outline-none placeholder-slate-400">
                          <option value="">Set Semua...</option>
                        </select>
                      </div>
                    </th>

                    <!-- KIRI dinamis (muncul SEBELUM Harga 1 Bulan) -->
                    <th class="text-left px-3 py-2 th-left hidden" data-kind="2w">
                      <div class="flex items-center gap-2">
                        <button class="mini-btn add-left-child hidden" type="button">+</button>
                        <span>Harga 2 Minggu</span>
                      </div>
                    </th>
                    <th class="text-left px-3 py-2 th-left hidden" data-kind="1w">
                      <div class="flex items-center gap-2">
                        <button class="mini-btn add-left-child hidden" type="button">+</button>
                        <span>Harga 1 Minggu</span>
                      </div>
                    </th>

                    <!-- ANCHOR Harga 1 Bulan -->
                    <th class="text-left px-3 py-2">
                      <div class="th-wrap">
                        <button id="anchorLeftBtn" class="mini-btn" type="button">+</button>
                        <div class="text-center leading-tight">
                          <div class="font-semibold">Harga</div>
                          <div>1 Bulan</div>
                        </div>
                        <button id="anchorRightBtn" class="mini-btn" type="button">+</button>
                      </div>
                    </th>

                    <th class="text-left px-3 py-2">Margin 1 Bulan</th>

                    <!-- KANAN harga dinamis -->
                    <th class="text-left px-3 py-2 th-right hidden" data-kind="h3">
                      <div class="flex items-center gap-2">
                        <span>Harga 3 Bulan</span>
                        <button class="mini-btn add-right-child hidden" type="button">+</button>
                      </div>
                    </th>
                    <th class="text-left px-3 py-2 th-right hidden" data-kind="h6">
                      <div class="flex items-center gap-2">
                        <span>Harga 6 Bulan</span>
                        <button class="mini-btn add-right-child hidden" type="button">+</button>
                      </div>
                    </th>
                    <th class="text-left px-3 py-2 th-right hidden" data-kind="h12">
                      <div class="flex items-center gap-2">
                        <span>Harga 1 Tahun</span>
                        <button class="mini-btn add-right-child hidden" type="button">+</button>
                      </div>
                    </th>
                    <!-- KANAN margin dinamis -->
                    <th class="text-left px-3 py-2 th-mr hidden" data-kind="m3">Margin 3 Bulan</th>
                    <th class="text-left px-3 py-2 th-mr hidden" data-kind="m6">Margin 6 Bulan</th>
                    <th class="text-left px-3 py-2 th-mr hidden" data-kind="m12">Margin 1 Tahun</th>
                  </tr>
                </thead>
                <tbody id="resultTable"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Riwayat -->
        <section id="view-history" class="hidden space-y-6">
          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft">
            <div class="p-6 border-b border-slate-200/70 dark:border-slate-800/70 flex items-center justify-between">
              <h3 class="text-lg font-semibold">Riwayat Ekstraksi</h3>
            </div>
            <div class="p-6">
              <div class="flex gap-3 items-center mb-4">
                <input id="historySearch" type="text" placeholder="Cari disini..." class="w-full max-w-md px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50">
              </div>
              <!-- History List Container -->
              <div class="min-w-0">
                <!-- Desktop Header -->
                <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-y border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <div class="col-span-3">Tanggal</div>
                    <div class="col-span-4">Nama File</div>
                    <div class="col-span-2">Baris</div>
                    <div class="col-span-1">Hal</div>
                    <div class="col-span-2 text-right">Aksi</div>
                </div>
                
                <!-- Content -->
                <div id="historyList" class="space-y-3 md:space-y-0 text-sm"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Detail Sesi -->
        <section id="view-session" class="hidden space-y-6">
          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft">
            <div class="p-6 border-b border-slate-200/80 dark:border-slate-800/70 flex flex-wrap items-center justify-between gap-3">
              <div>
                <h3 id="sessionTitle" class="text-lg font-semibold">Detail Sesi</h3>
                <div id="sessionMeta" class="text-sm text-slate-500 mt-1"></div>
              </div>
              <div class="grid grid-cols-2 md:flex gap-3 w-full md:w-auto mt-2 md:mt-0">
                <button id="btnExportClientSession" type="button"
                  class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs md:text-sm text-center">
                  Export Client
                </button>
                <button id="btnShareSession" type="button" class="px-3 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 shadow-sm flex items-center justify-center gap-2 text-xs md:text-sm">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                  <span>Share</span>
                </button>
                
                <button id="btnShowProfit" type="button" class="px-3 py-2 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 border border-amber-200 text-xs md:text-sm font-bold flex items-center justify-center gap-1">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    Cek Profit
                </button>
                <button id="btnExportExcel2" type="button" class="px-3 py-2 rounded-lg border border-indigo-200 text-indigo-600 hover:bg-indigo-50 text-xs md:text-sm">Export Profit</button>

                <a class="col-span-2 md:col-span-1 px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs md:text-sm font-medium flex items-center justify-center gap-1" href="#riwayat">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                  Kembali
                </a>
              </div>
            </div>
            <div class="p-6 scroll-x-shadow max-h-[520px]">
              <table class="min-w-[1200px] text-sm table-clean">
                <colgroup id="sessionColgroup"></colgroup>
                <thead class="sticky top-0 bg-white/90 dark:bg-slate-900/80 backdrop-blur border-b border-slate-200/60 dark:border-slate-800/60">
                  <tr id="sessionHeadRow"></tr>
                </thead>
                <tbody id="sessionTable"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Profit Modal -->
        <dialog id="modalProfit" class="fixed inset-0 z-50 flex items-center justify-center w-full h-full bg-slate-900/50 backdrop-blur-sm p-4 hidden">
             <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden border border-slate-200 dark:border-slate-800">
                <div class="bg-amber-50 dark:bg-amber-900/20 px-6 py-4 border-b border-amber-100 dark:border-amber-800/30 flex justify-between items-center">
                    <h3 class="font-bold text-amber-900 dark:text-amber-100">Profit Assessment</h3>
                    <button type="button" onclick="document.getElementById('modalProfit').classList.add('hidden')" class="text-amber-700 hover:bg-amber-100 rounded-full p-1">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-slate-500" id="profitTitle">Total Budget</span>
                            <span class="font-bold font-mono text-slate-700 dark:text-slate-200" id="valBudget">Rp 0</span>
                        </div>
                         <div class="flex justify-between items-center text-rose-500">
                            <span>Cost</span>
                            <span class="font-mono" id="valCost">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-rose-500">
                            <span>Fee 10%</span>
                            <span class="font-mono" id="valFeeFerdi">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-rose-500">
                            <span>Fee Klien</span>
                            <span class="font-mono" id="valFeeKlien">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-rose-500">
                            <span>PPH Yousee (2%)</span>
                            <span class="font-mono" id="valPphYousee">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-rose-500 pb-2 border-b border-slate-100 dark:border-slate-800">
                            <span>PPH Vendor (2%)</span>
                            <span class="font-mono" id="valPphVendor">Rp 0</span>
                        </div>

                         <div class="flex justify-between items-center pt-2">
                             <span class="font-bold text-lg text-emerald-600">MARGIN</span>
                             <span class="font-bold text-xl text-emerald-600 font-mono" id="valMargin">Rp 0</span>
                         </div>
                         
                         <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs text-slate-400 text-center">
                            *PPN 11% (<span id="valPpn">Rp 0</span>) tidak mengurangi margin.
                         </div>
                    </div>
                </div>
             </div>
        </dialog>

        <!-- Jenis -->
        <section id="view-jenis" class="hidden space-y-6">
          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft">
            <div class="p-6 border-b border-slate-200/70 dark:border-slate-800/70 flex items-center justify-between">
              <h3 class="text-lg font-semibold">Manajemen Jenis</h3>
            </div>
            <div class="p-6 space-y-4">
              <form id="formAddJenis" class="flex flex-col md:flex-row gap-3">
                <input id="inputJenis" type="text" placeholder="Nama jenis baru..." class="flex-1 w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all outline-none" required />
                <button type="submit" class="w-full md:w-auto px-6 py-2.5 rounded-xl bg-brand-600 text-white hover:bg-brand-700 shadow-soft font-medium transition-transform active:scale-95">Tambah</button>
              </form>
              
              <div class="md:border md:border-slate-200 md:dark:border-slate-800 md:rounded-xl md:overflow-hidden">
                  <!-- Header Desktop -->
                  <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-3 bg-slate-50 dark:bg-slate-800/50 font-semibold text-sm border-b border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                    <div class="col-span-5 pl-2">Nama Jenis</div>
                    <div class="col-span-4">Dibuat</div>
                    <div class="col-span-3 text-right pr-2">Aksi</div>
                  </div>
                  
                  <!-- Content Container -->
                  <div id="jenisTable" class="md:bg-white md:dark:bg-slate-900 md:divide-y md:divide-slate-100 md:dark:divide-slate-800 space-y-3 md:space-y-0"></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Master Harga -->
        <section id="view-harga" class="hidden space-y-6">
          <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white/80 dark:bg-slate-900/60 shadow-soft">
            <div class="p-6 border-b border-slate-200/70 dark:border-slate-800/70 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <h3 class="text-lg font-semibold">Master Harga</h3>
              <div class="w-full md:w-auto grid grid-cols-2 md:flex gap-3 items-center">
                  <input type="file" id="fileExcel" accept=".xlsx,.xls" class="hidden" />
                  <button type="button" id="btnImportExcel" class="col-span-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs md:text-sm font-medium text-center">Import Excel</button>
                  <button type="button" id="btnDeleteAllHarga" class="col-span-1 px-4 py-2.5 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs md:text-sm font-medium text-center">Hapus Semua</button>
              </div>
            </div>

            <div class="p-6 space-y-4">
              <form id="formAddHarga" class="grid grid-cols-2 md:grid-cols-7 gap-3">
                <select id="selKategori" class="col-span-2 md:col-span-1 harga-edit-input px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors" required>
                  <option value="">— Pilih Kategori —</option>
                </select>
                <input id="inpHargaBrand" type="text" inputmode="numeric" placeholder="Harga Brand" class="col-span-2 md:col-span-1 harga-edit-input harga-edit-num px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors">
                <div class="col-span-2 md:col-span-3 grid grid-cols-3 gap-2">
                    <input id="inpDurasi" type="text" placeholder="Durasi" class="harga-edit-input px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors">
                    <input id="inpP" type="text" placeholder="P" class="harga-edit-input px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors">
                    <input id="inpL" type="text" placeholder="L" class="harga-edit-input px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors">
                </div>
                <input id="inpHargaYousee" type="text" inputmode="numeric" placeholder="Harga Yousee" class="col-span-2 md:col-span-1 harga-edit-input harga-edit-num px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-900/50 outline-none focus:border-brand-500 transition-colors">
                <button type="submit" class="col-span-2 md:col-span-1 px-4 py-2 rounded-lg bg-brand-600 text-white hover:bg-brand-700 shadow-soft font-medium transition-transform active:scale-95 text-sm">+ Harga</button>
              </form>

              <div class="md:border md:border-slate-200 md:dark:border-slate-800 md:rounded-xl md:overflow-hidden">
                <!-- Desktop Header -->
                <div class="hidden md:grid grid-cols-12 gap-2 px-4 py-3 bg-slate-50 dark:bg-slate-800/50 font-semibold text-sm border-b border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                    <div class="col-span-3 pl-2">Kategori</div>
                    <div class="col-span-2 text-right">Harga Brand</div>
                    <div class="col-span-1">Durasi</div>
                    <div class="col-span-1">P</div>
                    <div class="col-span-1">L</div>
                    <div class="col-span-2 text-right">Harga Yousee</div>
                    <div class="col-span-1 text-right">Dibuat</div>
                    <div class="col-span-1 text-right pr-2">Aksi</div>
                </div>

                <div id="hargaTable" class="md:bg-white md:dark:bg-slate-900 md:divide-y md:divide-slate-100 md:dark:divide-slate-800 space-y-3 md:space-y-0"></div>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <canvas id="ocrCanvas"></canvas>

  <script>
    // =========================
    // KONFIG ENDPOINT BACKEND
    // =========================
    const API = {
      types: '/types',
      prices: '/prices',
      sessions: '/sessions',
    };

    // =========================
    // API Helper
    // =========================
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    async function apiFetch(url, { method='GET', json=null } = {}) {
      const headers = { 'X-Requested-With':'XMLHttpRequest' };
      if (CSRF) headers['X-CSRF-TOKEN'] = CSRF;
      if (json !== null) headers['Content-Type'] = 'application/json';

      const res = await fetch(url, { method, headers, body: json!==null ? JSON.stringify(json) : undefined, credentials: 'same-origin' });
      if (!res.ok) {
        let msg = `HTTP ${res.status}`;
        try { const j = await res.json(); if (j?.message) msg += ` — ${j.message}`; } catch {}
        throw new Error(msg);
      }
      const ct = res.headers.get('content-type') || '';
      if (ct.includes('application/json')) return await res.json();
      return null;
    }

    // =========================
    // Mobile sidebar + overlay
    // =========================
    const btnOpen = document.getElementById('btnOpen');
    const sb = document.getElementById('sidebar');
    const sbOverlay = document.getElementById('sbOverlay');

    function openSB(){
      sb.classList.remove('hidden'); sb.classList.add('fixed','z-50','left-0','top-0','bg-white','dark:bg-slate-900');
      sbOverlay.classList.add('show');
      document.body.style.overflow='hidden';
    }
    function closeSB(){
      sb.classList.add('hidden'); sb.classList.remove('fixed','z-50','left-0','top-0');
      sbOverlay.classList.remove('show');
      document.body.style.overflow='';
    }
    // ensure overlay off on load (safeguard)
    closeSB();

    btnOpen?.addEventListener('click', openSB);
    sbOverlay?.addEventListener('click', closeSB);
    document.querySelectorAll('#sidebar nav a').forEach(a=>{
      a.addEventListener('click', (e)=>{
        const to = a.getAttribute('data-nav');
        if (to==='upload'){ e.preventDefault(); location.hash='#'; }
        closeSB();
      });
    });

    // =========================
    // Elements
    // =========================
    const input = document.getElementById('pdfInput');
    const progressWrap = document.getElementById('progressWrap');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText'); // <- perbaikan
    const resultTable = document.getElementById('resultTable');
    const btnProcess = document.getElementById('btnProcess');
    const btnSaveSession = document.getElementById('btnSaveSession');
    const btnExportClient = document.getElementById('btnExportClient');
    const ocrCanvas = document.getElementById('ocrCanvas');
    const pageTitle = document.getElementById('pageTitle');
    const jenisGlobalSelect = document.getElementById('jenisGlobalSelect');

    const historyTable = document.getElementById('historyTable');
    const historySearch = document.getElementById('historySearch');

    const sessionTitle = document.getElementById('sessionTitle');
    const sessionMeta = document.getElementById('sessionMeta');
    const sessionTable = document.getElementById('sessionTable');
    const btnExportClientSession = document.getElementById('btnExportClientSession');
    const btnDeleteSession = document.getElementById('btnDeleteSession');

    const viewJenis = document.getElementById('view-jenis');
    const formAddJenis = document.getElementById('formAddJenis');
    const inputJenis = document.getElementById('inputJenis');
    const jenisTable = document.getElementById('jenisTable');

    const viewHarga = document.getElementById('view-harga');
    const formAddHarga = document.getElementById('formAddHarga');
    const selKategori = document.getElementById('selKategori');
    const inpHargaBrand = document.getElementById('inpHargaBrand');
    const inpDurasi = document.getElementById('inpDurasi');
    const inpP = document.getElementById('inpP');
    const inpL = document.getElementById('inpL');
    const inpHargaYousee = document.getElementById('inpHargaYousee');
    const hargaTable = document.getElementById('hargaTable');
    const fileExcel = document.getElementById('fileExcel');
    const btnImportExcel = document.getElementById('btnImportExcel');

    const viewUpload = document.getElementById('view-upload');
    const viewHistory = document.getElementById('view-history');
    const viewSession = document.getElementById('view-session');

    /* anchor tombol baru */
    const anchorLeftBtn  = document.getElementById('anchorLeftBtn');
    const anchorRightBtn = document.getElementById('anchorRightBtn');

    // (legacy ids tetap aman kalau tidak ada di DOM)
    const btnAddLeftCols = document.getElementById('btnAddLeftCols');
    const btnSubLeftCols = document.getElementById('btnSubLeftCols');
    const btnAddRightCols = document.getElementById('btnAddRightCols');
    const btnSubRightCols = document.getElementById('btnSubRightCols');

    // =========================
    // State
    // =========================
    let currentPDF = null;
    let currentFileName = '';
    let extractedRows = [];
    let currentSectionCity = '';
    let lastDurationMs = 0;
    let currentSession = null;

    let leftCount = 0;   // 0..2
    let rightCount = 0;  // 0..3 (3b,6b,12b)
    let globalJenis = '';

    function refreshGlobalJenisLock(){
      if (!jenisGlobalSelect) return;
      if (!extractedRows.length){
        jenisGlobalSelect.disabled = true;
        jenisGlobalSelect.title = 'Belum ada data';
        jenisGlobalSelect.classList.add('opacity-60','cursor-not-allowed');
        return;
      }
      const anyCost = extractedRows.some(r => r.cost && r.cost > 0);
      jenisGlobalSelect.disabled = !anyCost;
      jenisGlobalSelect.title = anyCost ? '' : 'Isi "Cost 1 Bulan" dulu minimal 1 baris';
      jenisGlobalSelect.classList.toggle('opacity-60', !anyCost);
      jenisGlobalSelect.classList.toggle('cursor-not-allowed', !anyCost);
    }
    
    
    function resetUploadExtractUI(){
      // kosongkan file & progres
      if (input) input.value = '';
      progressWrap.classList.add('hidden');
      progressBar.style.width = '0%';
      if (progressText) progressText.textContent = '0%';

      // reset state
      currentPDF = null;
      currentFileName = '';
      extractedRows = [];
      currentSectionCity = '';
      lastDurationMs = 0;
      globalJenis = '';

      // kosongkan tabel & tombol
      resultTable.innerHTML = '';
      btnSaveSession.classList.add('hidden');

      // reset dropdown jenis global
      if (jenisGlobalSelect){
        jenisGlobalSelect.value = '';
        jenisGlobalSelect.disabled = true;
        jenisGlobalSelect.title = 'Belum ada data';
        jenisGlobalSelect.classList.add('opacity-60','cursor-not-allowed');
      }

      // reset layout kolom ke default
      leftCount = 0;
      rightCount = 0;
      applyColumnLayout();
    }


    // =========================
    // SERVER DATA ADAPTER (DB)
    // =========================
    function parseDeepJSON(val, fallback){
      let v = val;
      for (let i = 0; i < 3; i++) {
        if (v == null) return fallback;
        if (typeof v === 'string') {
          const s = v.trim();
          if ((s.startsWith('{') && s.endsWith('}')) || (s.startsWith('[') && s.endsWith(']'))) {
            try { v = JSON.parse(s); continue; } catch { return fallback ?? val; }
          }
          return fallback ?? val;
        }
        return v;
      }
      return v ?? fallback;
    }
    function pickSessionRows(obj){
      const cands = [obj?.rows_json, obj?.rows, obj?.data?.rows, obj?.payload?.rows, obj?.content?.rows, obj?.items, obj?.data];
      for (const c of cands){
        const r = parseDeepJSON(c, null);
        if (Array.isArray(r)) return r;
      }
      return [];
    }
    function pickSessionStats(obj){
      const sr = obj?.stats_rows ?? obj?.data?.stats_rows ?? obj?.content?.stats_rows;
      const sd = obj?.stats_duration_ms ?? obj?.data?.stats_duration_ms ?? obj?.content?.stats_duration_ms;
      if (sr != null || sd != null){
        const rows = Number(String(sr ?? 0).replace(/[^\d]/g,'')) || 0;
        const durationMs = Number(String(sd ?? 0).replace(/[^\d]/g,'')) || 0;
        return { rows, durationMs };
      }
      const cands = [obj?.stats, obj?.data?.stats, obj?.payload?.stats, obj?.content?.stats];
      for (const c of cands){
        const r = parseDeepJSON(c, null);
        if (r && typeof r === 'object') return r;
      }
      return null;
    }

    // TYPES
    async function dbAddType(name){ const data = await apiFetch(API.types, { method:'POST', json:{ name }}); return { id: data?.id, name: data?.name, createdAt: data?.created_at ?? new Date().toISOString() }; }
    async function dbListTypes(){ const list = await apiFetch(API.types, { method:'GET' }); return (list||[]).map(t => ({ id: t.id, name: t.name, createdAt: t.created_at ?? t.createdAt ?? new Date().toISOString() })).sort((a,b)=>a.name.localeCompare(b.name)); }
    async function dbUpdateType(id, name){ await apiFetch(`${API.types}/${encodeURIComponent(id)}`, { method:'PUT', json:{ name }}); }
    async function dbDeleteType(id){ await apiFetch(`${API.types}/${encodeURIComponent(id)}`, { method:'DELETE' }); }

    // PRICES
    function cleanMoney(v){ if (v == null || v === '') return null; const s = String(v).replace(/\u00A0/g,' ').replace(/[^\d]/g,''); return s ? Number(s) : null; }
    const mapPriceFromServer = p => ({ id: p.id ?? p.uuid ?? p._id ?? p.key ?? p.pk ?? null, kategori: p.kategori, hargaBrand: cleanMoney(p.harga_brand ?? p.hargaBrand), durasi: p.durasi ?? '', p: p.p ?? '', l: p.l ?? '', hargaYousee: cleanMoney(p.harga_yousee ?? p.hargaYousee), createdAt: p.created_at ?? p.createdAt ?? new Date().toISOString() });
    const mapPriceToServer = p => { const hb = cleanMoney(p.hargaBrand); const hy = cleanMoney(p.hargaYousee); return { kategori: p.kategori, hargaBrand: hb, durasi: p.durasi ?? '', p: p.p ?? '', l: p.l ?? '', hargaYousee: hy,  harga_yousee: hy }; };
    async function dbAddPrice(rec){ const data = await apiFetch(API.prices, { method:'POST', json: mapPriceToServer(rec) }); return mapPriceFromServer(data ?? rec); }
    async function dbListPrices(){ const list = await apiFetch(API.prices, { method:'GET' }); return (list||[]).map(mapPriceFromServer).sort((a,b)=>b.createdAt.localeCompare(a.createdAt)); }
    async function dbDeletePrice(id){ await apiFetch(`${API.prices}/${encodeURIComponent(id)}`, { method:'DELETE' }); }
    async function dbClearPrices(){ const items = await dbListPrices(); for (const it of items) { if (!it.id) continue; await dbDeletePrice(it.id); } }

    // SESSIONS
    function pickId(s){ return s?.id ?? s?.uuid ?? s?._id ?? s?.key ?? s?.pk ?? s?.session_id ?? null; }
    async function dbAddSession(session){
      const payload = {
        id: session.id,
        file_name: session.fileName,
        page_range: session.pageRange,
        stats: JSON.stringify(session.stats ?? {}),
        rows: JSON.stringify(session.rows ?? []),
        created_at: session.createdAt,
        version: session.version ?? 1,

        // existing helpers for flexible backends
        rows_json: Array.isArray(session.rows) ? session.rows : [],
        stats_rows: session?.stats?.rows ?? (Array.isArray(session.rows) ? session.rows.length : 0),
        stats_duration_ms: session?.stats?.durationMs ?? 0,

        // NEW: layout persist
        left_count: session?.layout?.leftCount ?? 0,
        right_count: session?.layout?.rightCount ?? 0,
        layout: session.layout ?? { leftCount: 0, rightCount: 0 } // kalau backend simpan JSON
      };
      const res = await apiFetch(API.sessions, { method:'POST', json: payload });
      const s = res?.data ?? res ?? {};

      const stats = pickSessionStats(s) ?? (session.stats ?? null);
      const rows  = pickSessionRows(s)  ?? (session.rows  ?? []);

      // NEW: baca balik layout dari server (apapun field-nya)
      const lc = Number(s.left_count ?? s.leftCount ?? s.layout?.leftCount ?? session?.layout?.leftCount ?? 0) || 0;
      const rc = Number(s.right_count ?? s.rightCount ?? s.layout?.rightCount ?? session?.layout?.rightCount ?? 0) || 0;

      return {
        id: pickId(s) ?? session.id,
        createdAt: s.created_at ?? s.createdAt ?? session.createdAt ?? new Date().toISOString(),
        fileName: s.file_name ?? s.fileName ?? session.fileName ?? 'unknown.pdf',
        pageRange: s.page_range ?? s.pageRange ?? '-',
        stats,
        rows,
        layout: { leftCount: lc, rightCount: rc }
      };
    }

    async function dbListSessions(){
      const list = await apiFetch(API.sessions, { method:'GET' });
      return (list||[]).map(s=>{
        const stats = pickSessionStats(s);
        const rows  = pickSessionRows(s);

        // AMBIL layout dari berbagai kemungkinan field di backend
        const lc = Number(s.left_count ?? s.leftCount ?? s.layout?.leftCount ?? 0) || 0;
        const rc = Number(s.right_count ?? s.rightCount ?? s.layout?.rightCount ?? 0) || 0;

        return {
          id: pickId(s),
          createdAt: s.created_at ?? s.createdAt ?? new Date().toISOString(),
          fileName: s.file_name ?? s.fileName ?? 'unknown.pdf',
          pageRange: s.page_range ?? s.pageRange ?? '-',
          stats: stats ?? { rows: Array.isArray(rows) ? rows.length : 0 },
          rows: Array.isArray(rows) ? rows : [],
          layout: { leftCount: lc, rightCount: rc } // <-- PENTING
        };
      }).sort((a,b)=>b.createdAt.localeCompare(a.createdAt));
    }

    async function dbGetSession(id){
      const s = await apiFetch(`${API.sessions}/${encodeURIComponent(id)}`, { method:'GET' });
      const stats = pickSessionStats(s);
      const rows  = pickSessionRows(s);
      const lc = Number(s.left_count ?? s.leftCount ?? s.layout?.leftCount ?? 0) || 0;
      const rc = Number(s.right_count ?? s.rightCount ?? s.layout?.rightCount ?? 0) || 0;
      return {
        id: pickId(s) ?? id,
        createdAt: s.created_at ?? s.createdAt ?? new Date().toISOString(),
        fileName: s.file_name ?? s.fileName ?? 'unknown.pdf',
        pageRange: s.page_range ?? s.pageRange ?? '-',
        stats: stats ?? { rows: Array.isArray(rows) ? rows.length : 0 },
        rows: Array.isArray(rows) ? rows : [],
        layout: { leftCount: lc, rightCount: rc }
      };
    }

    async function dbDeleteSession(id){ await apiFetch(`${API.sessions}/${encodeURIComponent(id)}`, { method:'DELETE' }); }

    // =========================
    // Utilities (OCR & parsing)
    // =========================
    const MEDIA_WORD = /\b(BILLBOARD|BILBOARD|BALIHO|VIDEOTRON|MEGATRON|LED\s*BANNER|JPO|MINIBALIHO|PAPAN\s*REKLAME|REKLAME|BB)\b/i;
    const DETAIL_SIGNAL = /(UKURAN|SIZE|Jl\.?|Jalan|View\s*:|VERTIKAL|VERTICAL|HORIZONTAL|\d+\s*[x×X*]\s*\d+)/i;

    const SIZE_FLEX = new RegExp(
      String.raw`(?:UKURAN|SIZE)?[^0-9]{0,12}`+
      String.raw`(\d{1,3}(?:[.,]\d{1,2})?)\s*(?:m|meter|M)?\s*`+
      String.raw`[x×X*:-]\s*`+
      String.raw`(\d{1,3}(?:[.,]\d{1,2})?)\s*(?:m|meter|M)?`,
      'i'
    );

    function capitalizeWords(s){ return s.replace(/\b([a-z])/g,(_,c)=>c.toUpperCase()); }
    function highlightAddress(addr){
      if (!addr) return '';
      return addr.replace(/\b(RT\s*\d{1,3}|RW\s*\d{1,3}|No\.?\s*\d+)\b/gi,
        '<span class="px-1 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">$1</span>');
    }
    function normalizeOCRAddr(raw){
      if (!raw) return '';
      let t = raw;
      t = t.replace(/\bJ\s*A\s*L\s*A\s*N\b/gi, 'Jalan');
      t = t.replace(/\bJ\s*(?:l|i|1)\s*\.?\b/gi, 'Jl.');
      t = t.replace(/\bJln\.?\b/gi, 'Jalan');
      t = t.replace(/\bJl\.\s*\.+/gi, 'Jl.');
      t = t.replace(/[ \t]+/g, ' ').replace(/\u00A0/g,' ');
      return t;
    }
    function cutBeforeView(t){ if (!t) return ''; const idx = t.search(/^\s*View\s*:/mi); return idx !== -1 ? t.slice(0, idx) : t; }
    function extractView(raw){
      if (!raw) return '';
      const m = raw.match(/^\s*View\s*:\s*(.+)$/mi);
      if (!m) return '';
      let v = (m[1] || '').toString().trim();
      v = v.replace(/\s+/g,' ').replace(/^[()]+|[()]+$/g,'').trim();
      return v;
    }

    function pickCityFromHeader(textRaw){
      const lines = (textRaw || '')
        .split(/\r?\n/).map(s=>s.replace(/\s+/g,' ').trim()).filter(Boolean);

      for (const ln of lines){
        const m1 = ln.match(/\b(?:BB|BILLBOARD)\s+([A-Z][A-Z .'\-]+)\b/);
        if (m1){
          const city = m1[1].replace(/\s{2,}/g,' ').trim();
          if (city && !/^\d+$/.test(city)) return capitalizeWords(city.toLowerCase());
        }
      }
      for (const ln of lines){
        const m2 = ln.match(/^(KOTA|KAB(?:\.|UPATEN)?)\s*[:.\-]?\s+([A-Z][A-Z .'\-]+)$/i);
        if (m2){
          const city = m2[2].replace(/\s{2,}/g,' ').trim();
          if (city && !/^\d+$/.test(city)) return capitalizeWords(city.toLowerCase());
        }
      }
      for (let i=0;i<lines.length-1;i++){
        if (/\b(BILLBOARD|BB)\b/i.test(lines[i])){
          const next = lines[i+1];
          if (/^[A-Z][A-Z .'\-]+$/.test(next) && next.length>=3 && !/^\d+$/.test(next)){
            return capitalizeWords(next.toLowerCase());
          }
        }
      }
      return null;
    }

    function isTitleOnlyPage(textRaw){
      if (!textRaw) return false;
      const headerCity = pickCityFromHeader(textRaw);
      if (headerCity && !DETAIL_SIGNAL.test(textRaw)) return true;

      const lines = textRaw.split(/\r?\n/).map(s=>s.trim()).filter(Boolean);
      const nonTrivial = lines.filter(s => s.length>=2 && !/^\d{1,3}$/.test(s));
      const avgLen = nonTrivial.length ? nonTrivial.reduce((a,b)=>a+b.length,0)/nonTrivial.length : 0;
      return (headerCity && nonTrivial.length <= 6 && avgLen <= 18);
    }

    function looksLikeJustCity(line){
      const s = (line||'').trim();
      if (/^(KOTA|KAB\.?|KABUPATEN)\s+[A-Z][A-Z .'\-]{2,}$/.test(s)) return true;
      if (/^[A-Z][A-Z .'\-]{2,}$/.test(s)) return true;
      return false;
    }
    function scoreAddressLine(s){
      let score = 0;
      if (/^(Jl\.|Jalan)\b/i.test(s)) score += 6;
      if (/(Kota|Kab\.?|Kabupaten|Kecamatan|Kec\.?|Kelurahan|Kel\.?|Provinsi|Prov\.?|DKI|DIY|Jawa|Banten)/i.test(s)) score += 4;
      if (/,/.test(s)) score += 2;
      if (/\d/.test(s)) score += 1;
      score += Math.min(5, Math.floor(s.length/20));
      return score;
    }
    function extractAddress(raw){
      if (!raw) return '';
      const fixed = normalizeOCRAddr(raw);
      const fixedNoView = fixed.replace(/(.*?)(?:\s*\bView\s*:.*)$/ims, '$1');

      const cleaned = fixedNoView
        .split(/\r?\n/).map(s => s.trim()).filter(Boolean)
        .filter(s => !/\b(BALIHO|BILLBOARD|VIDEOTRON|MEGATRON|LED\s*BANNER|UKURAN|SIZE|VERTIKAL|VERTICAL|HORIZONTAL|BB)\b/i.test(s))
        .filter(s => !/^\d{1,3}$/.test(s))
        .filter(s => !(looksLikeJustCity(s) && !/(Jl\.|Jalan|RT|RW|No\.?|,|\d)/i.test(s)))
        .join('\n');

      const tryRegexes = [
        /\b(Jl\.|Jalan)\s+[A-Za-z0-9 .,'\-\/()]+(?:,\s*[A-Za-z0-9 .,'\-\/()]+){0,6}/i,
        /\b(Jl\.|Jalan)\s+[^\n\r,]+(?:,\s*(Kel\.?|Kelurahan|Ds\.?|Desa|Kec\.?|Kecamatan|Kota|Kab\.?|Kabupaten|Prov\.?|Provinsi|DKI|DIY)[^,\n\r]*)+/i,
        /\b(Jl\.|Jalan)\s+[^\n\r]+(?:\n\s*(Kel\.?|Kelurahan|Ds\.?|Desa|Kec\.?|Kecamatan|Kota|Kab\.?|Kabupaten|Prov\.?|Provinsi|DKI|DIY)[^\n\r]*)?/i
      ];
      for (const re of tryRegexes){
        const m = cleaned.match(re);
        if (m) {
          const out = m[0].replace(/\s{2,}/g,' ').replace(/\n+/g, ', ').trim();
          if (!looksLikeJustCity(out)) return out;
        }
      }

      const lines = cleaned.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      if (lines.length){
        const scored = lines.map((s,i)=>({i,s,score:scoreAddressLine(s)})).sort((a,b)=>b.score-a.score);
        const best = scored[0];
        if (best && best.score >= 3){
          let out = best.s;
          const looksLikeAddr = t => /(Kota|Kab\.?|Kabupaten|Kec\.?|Kecamatan|Kel\.?|Kelurahan|Ds\.?|Desa|Prov\.?|Provinsi|DKI|DIY|RT|RW|No\.?)/i.test(t) || /,\s*[A-Za-z]/.test(t);
          const next = lines[best.i+1]; if (next && looksLikeAddr(next)) out += ', ' + next;
          const next2 = lines[best.i+2]; if (next2 && looksLikeAddr(next2)) out += ', ' + next2;
          out = out.replace(/\s{2,}/g,' ').trim();
          if (!looksLikeJustCity(out)) return out;
        }
      }
      return '';
    }

    function extractCityFromAddr(addr){
      if (!addr) return '';
      const m1 = addr.match(/\b(Kota|Kab\.?|Kabupaten)\s+([A-Z][A-Za-z .'\-]{2,})/i);
      if (m1){
        return normalizeCityName(`${m1[1]} ${m1[2]}`.replace(/\s{2,}/g,' ').trim());
      }
      const BAD = /\b(Jl\.|Jalan|RT|RW|No\.?|Kec\.?|Kecamatan|Kel\.?|Kelurahan|Ds\.?|Desa|Prov\.?|Provinsi|DKI|DIY|Jawa|Timur|Barat|Utara|Selatan)\b/i;
      const parts = addr.split(',').map(s=>s.trim()).filter(Boolean);
      const cands = parts.filter(p => !BAD.test(p) && !/\d/.test(p) && /^[A-Z][A-Za-z .'\-]+$/.test(p) && p.length>=3 && p.length<=32);
      let guess = '';
      for (let i=0;i<parts.length;i++){
        if (/\b(Jawa|Prov\.?|Provinsi|DKI|DIY)\b/i.test(parts[i]) && i>0){
          const prev = parts[i-1];
          if (cands.includes(prev)) { guess = prev; break; }
        }
      }
      if (!guess && cands.length) guess = cands[0];
      return normalizeCityName(guess || '');
    }

    function normalizeCityName(rawCity){
      if (!rawCity) return '';
      let s = rawCity.trim();
      s = s.replace(/^kab\.\s*/i,'Kabupaten ');
      s = s.replace(/^kota\s*/i,'Kota ');
      s = s.replace(/\s*,\s*/g,' ').replace(/\s{2,}/g,' ');
      const m = s.match(/^(Kabupaten|Kota)\s+(.+)$/i);
      if (m){
        const area = m[1][0].toUpperCase()+m[1].slice(1).toLowerCase();
        const name = capitalizeWords(m[2].toLowerCase());
        return `${area} ${name}`;
      }
      return capitalizeWords(s.toLowerCase());
    }
    function mergeCityFromSection(rowCity, sectionCity){
      const r = (rowCity||'').trim();
      const s = (sectionCity||'').trim();
      if (r) return normalizeCityName(r);
      if (s) return normalizeCityName(s);
      return '';
    }

    function parsePageText(textNormalized, textRaw){
      const mediaMatch = textNormalized.match(MEDIA_WORD);
      const mediaType = mediaMatch ? mediaMatch[1].toUpperCase().replace(/\s+/g,' ') : 'BALIHO';

      const size2 = textRaw.match(SIZE_FLEX) || textNormalized.match(SIZE_FLEX);
      let P = '', L = '';
      if (size2){ P = String(size2[1]).replace(',', '.'); L = String(size2[2]).replace(',', '.'); }

      const oMatch = textNormalized.match(/\b(VERTIKAL|VERTICAL|HORIZONTAL)\b/i) || textRaw.match(/\b(VERTIKAL|VERTICAL|HORIZONTAL)\b/i);
      let orient = oMatch ? (oMatch[1].toUpperCase().startsWith('VERT') ? 'V' : 'H') : '';
      if (!orient && P && L) orient = parseFloat(P) < parseFloat(L) ? 'V' : 'H';

      const regionBeforeView = cutBeforeView(textRaw);
      const addrCore = extractAddress(regionBeforeView);
      const viewNote = extractView(textRaw);
      const addr = viewNote ? (addrCore ? `${addrCore} (${viewNote})` : `(${viewNote})`) : addrCore;

      let city = '';
      const cityFromAddr1 = textNormalized.match(/\b(Kota|Kab\.?|Kabupaten)\s+[A-Za-z .'\-]+/i);
      if (cityFromAddr1) {
        city = cityFromAddr1[0].replace(/\s{2,}/g,' ').trim();
      } else if (addr) {
        city = extractCityFromAddr(addr);
      }

      if (!addr && !P && !L && !oMatch) return null;
      return { city, mediaType, addr, P, L, orient, jenis: '', vendor: '', pic: '', cost: null };
    }

    // =========================
    // Upload & Proses PDF
    // =========================
    const FIRST_PAGE_TO_EXTRACT = 2; // mulai dari halaman 2

    input.addEventListener('change', async (e) => {
      const file = e.target.files?.[0]; if (!file) return;
      if (file.type && file.type !== 'application/pdf') { alert('Silakan pilih file PDF yang valid.'); return; }
      await handleFile(file);
    });

    async function handleFile(file){
      try {
        progressBar.style.width = '0%'; progressText.textContent = '0%';
        resultTable.innerHTML = ''; extractedRows = []; currentSectionCity = '';
        currentFileName = file.name || '';
        const arrayBuffer = await file.arrayBuffer();
        currentPDF = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
      } catch (err) {
        console.error('Gagal memuat PDF:', err);
      }
    }

    async function processPdf(){
      if (!input.files[0]) {
          showAppModal('Silakan upload file PDF terlebih dahulu.', 'warning');
          return;
      }
      const file = input.files[0];
      currentFileName = file.name;
      
      // Reset State
      extractedRows = [];
      globalJenis = '';
      if (jenisGlobalSelect) jenisGlobalSelect.value = '';
      resultTable.innerHTML = ''; 
      btnSaveSession.classList.add('hidden');
      
      progressWrap.classList.remove('hidden');
      progressBar.style.width = '0%';
      progressText.textContent = '0%';
      const t0 = performance.now();

      try {
        const buf = await file.arrayBuffer();
        currentPDF = await pdfjsLib.getDocument({ data: buf }).promise;

        const end = currentPDF.numPages;
        const start = Math.min(FIRST_PAGE_TO_EXTRACT, end + 1);
        const total = Math.max(1, end - start + 1);
        let done = 0;

        for(let i=start; i<=end; i++){
          const page = await currentPDF.getPage(i);
          let raw = '', norm = '';

          try {
            const content = await page.getTextContent();
            const items = (content.items || []).map(it => it.str);
            raw  = items.join('\n');
            norm = items.join(' ').replace(/\s{2,}/g,' ').trim();
          } catch {}

          if (!norm || norm.length < 40){
            raw = await ocrPage(page, 2);
            norm = raw.replace(/\s+/g,' ').trim();
          }

          if (raw && isTitleOnlyPage(raw)) {
            const headerCity = pickCityFromHeader(raw);
            if (headerCity) currentSectionCity = headerCity;
            done++; updateProgress(done, total);
            continue;
          }

          const parsed = parsePageText(norm || '', raw || '');
          if (parsed) {
            const hasAddr = parsed.addr && /(Jl\.|Jalan|RT|RW|No\.|,|\d)/i.test(parsed.addr);
            const hasSize = parsed.P && parsed.L;
            if (hasAddr || hasSize) {
              parsed.city = mergeCityFromSection(parsed.city, currentSectionCity);
              extractedRows.push(parsed);
            }
          }

          done++; updateProgress(done, total);
          await new Promise(r => setTimeout(r, 12));
        }

        await renderResultRowsWithJenis();
        lastDurationMs = Math.round(performance.now() - t0);
        progressWrap.classList.add('hidden');
        btnSaveSession.classList.toggle('hidden', extractedRows.length === 0);

        if (extractedRows.length === 0) {
          alert('Tidak ada data terdeteksi. (Halaman 1 di-skip sesuai pengaturan)');
        }
      } catch (err) {
        console.error('Gagal memproses PDF:', err);
        progressWrap.classList.add('hidden');
        alert('Terjadi error saat memproses PDF.');
      }
    }
    btnProcess.addEventListener('click', processPdf);

    function updateProgress(done, total){
      const pct = Math.round((done / total) * 100);
      progressBar.style.width = pct + '%';
      if (progressText) progressText.textContent = pct + '%';
    }

    // =========================
    // Format angka
    // =========================
    function formatRupiah(n) {
      if (n == null || isNaN(n)) return '';
      return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(n);
    }
    
    // UI Helpers
    function showSkeleton(container, count = 3, type = 'card') {
      if(!container) return;
      let html = '';
      if(type === 'card'){
        // Card skeleton (for mobile lists)
        for(let i=0; i<count; i++){
          html += `
            <div class="animate-pulse bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800 shadow-sm mb-3">
              <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/3 mb-3"></div>
              <div class="space-y-2">
                <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded w-full"></div>
                <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded w-5/6"></div>
              </div>
            </div>`;
        }
      } else if (type === 'table') {
        // Table row skeleton
        for(let i=0; i<count; i++){
          html += `
            <tr class="animate-pulse border-b border-slate-100 dark:border-slate-800/50">
               <td colspan="100" class="p-4">
                 <div class="flex space-x-4">
                   <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/4"></div>
                   <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/2"></div>
                   <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-1/4"></div>
                 </div>
               </td>
            </tr>`;
        }
      }
      container.innerHTML = html;
    }
    function parseDigits(str){ const s=(str||'').toString().replace(/[^\d]/g,''); return s ? Number(s) : null; }

    // =========================
    // PERHITUNGAN HARGA & MARGIN
    // =========================
    const YEAR_MULTIPLIER = 12;

    function normNum(v){
      const n = parseFloat(String(v ?? '').toString().replace(',', '.'));
      if (!isFinite(n)) return null;
      return Math.round(n * 100) / 100;
    }
    function isSizeClose(p1, l1, p2, l2, eps = 0.1){
      const a1 = normNum(p1), b1 = normNum(l1);
      const a2 = normNum(p2), b2 = normNum(l2); // <- FIX di sini
      if ([a1,b1,a2,b2].some(v => v == null)) return false;
      const close = (x,y) => Math.abs(x - y) <= eps;
      return (close(a1,a2) && close(b1,b2)) || (close(a1,b2) && close(b1,a2));
    }
    function ukuranKey(p, l){
      const a = normNum(p), b = normNum(l);
      if (a == null || b == null) return '';
      return `${a}x${b}`.toLowerCase();
    }

    async function calcHargaUntukRow(row){
      if (!row || !row.jenis || row.cost == null || !row.P || !row.L) return { harga: null, margin: null };
      const prices = await dbListPrices();
      const kandidat = prices.filter(p => (p.kategori||'').toLowerCase() === row.jenis.toLowerCase());
      if (!kandidat.length) return { harga: null, margin: null };

      const eligible = kandidat.filter(p => (p.hargaBrand ?? -Infinity) >= row.cost);
      if (!eligible.length) return { harga: null, margin: null };
      const batas = Math.min(...eligible.map(p => p.hargaBrand));
      const level = kandidat.filter(p => p.hargaBrand === batas);

      const keyTarget = ukuranKey(row.P, row.L);
      let match = level.find(p => ukuranKey(p.p, p.l) === keyTarget);
      if (!match){
        match = level.find(p => isSizeClose(p.p, p.l, row.P, row.L, 0.1));
      }
      const hargaY = match?.hargaYousee ?? null;
      if (hargaY == null) return { harga: null, margin: null };

      const harga = row.cost + Number(hargaY);
      const margin = harga - row.cost;
      return { harga, margin };
    }

    async function updateRowComputed(i){
      const row = extractedRows[i];
      const hargaCell  = document.querySelector(`.harga-cell[data-i="${i}"]`);
      const marginCell = document.querySelector(`.margin-cell[data-i="${i}"]`);
      if (!hargaCell || !marginCell) return;

      const { harga, margin } = await calcHargaUntukRow(row);
      row.harga1b = (harga != null) ? Number(harga) : null;
      row.margin1b = (margin != null) ? Number(margin) : null;

      hargaCell.textContent  = (harga != null)  ? formatRupiah(harga)  : '';
      marginCell.textContent = (margin != null) ? formatRupiah(margin) : '';

      const harga3 = (row.harga1b != null) ? row.harga1b * 3 : null;
      const harga6 = (row.harga1b != null) ? row.harga1b * 6 : null;

      const harga3Cell = document.querySelector(`.harga3-cell[data-i="${i}"]`);
      const harga6Cell = document.querySelector(`.harga6-cell[data-i="${i}"]`);
      if (harga3Cell) harga3Cell.textContent = (harga3!=null) ? formatRupiah(harga3) : '';
      if (harga6Cell) harga6Cell.textContent = (harga6!=null) ? formatRupiah(harga6) : '';

      const harga1yInput = document.querySelector(`.harga1y-input[data-idx="${i}"]`);
      if (harga1yInput){
        if (!row.price1yManual){
          const auto = (row.harga1b != null) ? row.harga1b * YEAR_MULTIPLIER : null;
          harga1yInput.value = (auto != null) ? formatRupiah(auto) : '';
          row.harga1y = auto;
        } else {
          const v = parseDigits(harga1yInput.value);
          harga1yInput.value = (v!=null) ? formatRupiah(v) : '';
          row.harga1y = v;
        }
      }

      const cost = row.cost ?? null;
      const m3Cell = document.querySelector(`.m3-cell[data-i="${i}"]`);
      const m6Cell = document.querySelector(`.m6-cell[data-i="${i}"]`);
      const m1yCell = document.querySelector(`.m1y-cell[data-i="${i}"]`);

      const margin3 = (harga3!=null && cost!=null) ? (harga3 - (cost*3)) : null;
      const margin6 = (harga6!=null && cost!=null) ? (harga6 - (cost*6)) : null;
      const harga1y = row.harga1y ?? null;
      const margin1y = (harga1y!=null && cost!=null) ? (harga1y - (cost*YEAR_MULTIPLIER)) : null;

      if (m3Cell)  m3Cell.textContent  = (margin3!=null)  ? formatRupiah(margin3)  : '';
      if (m6Cell)  m6Cell.textContent  = (margin6!=null)  ? formatRupiah(margin6)  : '';
      if (m1yCell) m1yCell.textContent = (margin1y!=null) ? formatRupiah(margin1y) : '';
    }
    async function updateAllComputed(){ for (let i=0;i<extractedRows.length;i++) await updateRowComputed(i); }

    // =========================
    // Render Hasil
    // =========================
    function lockJenisSelect(sel, locked){
      // legacy (sudah tidak dipakai untuk row, tapi biarkan agar aman)
      if (!sel) return;
      sel.disabled = locked;
      sel.title = locked ? 'Isi "Cost 1 Bulan" dulu untuk memilih Jenis' : '';
      sel.classList.toggle('opacity-60', locked);
      sel.classList.toggle('cursor-not-allowed', locked);
    }

    async function renderResultRowsWithJenis(){
      showSkeleton(resultTable, 5, 'table');
      const types = await dbListTypes();

      // Siapkan dropdown global Jenis (satu untuk semua baris)
      if (jenisGlobalSelect){
        const optionsHTML = ['<option value="">— Pilih Jenis untuk semua baris —</option>']
          .concat(types.map(t => `<option value="${t.name}">${t.name}</option>`)).join('');
        jenisGlobalSelect.innerHTML = optionsHTML;
        jenisGlobalSelect.value = globalJenis || '';
        jenisGlobalSelect.onchange = async () => {
          globalJenis = jenisGlobalSelect.value || '';
          extractedRows.forEach(r => { r.jenis = globalJenis; });
          // update tampilan kolom Jenis di semua baris
          resultTable.querySelectorAll('td[data-col="jenis"]').forEach(td => {
            td.textContent = globalJenis;
          });
          await updateAllComputed();
        };
      }

      resultTable.innerHTML = extractedRows.map((row, idx) => `
        <tr class="border-b border-slate-200/60 dark:border-slate-800/60">
          <td class="px-3 py-2 text-slate-500">${idx + 1}</td>
          <td class="px-3 py-2">${row.city || ''}</td>
          <td class="px-3 py-2">${row.mediaType || ''}</td>
          <td class="px-3 py-2">${row.addr ? highlightAddress(row.addr) : ''}</td>
          <td class="px-3 py-2">${row.P || ''}</td>
          <td class="px-3 py-2">${row.L || ''}</td>
          <td class="px-3 py-2">${row.orient || ''}</td>

          <td class="px-3 py-2">
            <input type="text" data-field="vendor" data-idx="${idx}" value="${row.vendor || ''}"
              class="inline-edit w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60" style="width:120px">
          </td>
          <td class="px-3 py-2">
            <input type="text" data-field="pic" data-idx="${idx}" value="${row.pic || ''}"
              class="inline-edit w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60" style="width:80px">
          </td>
          <td class="px-3 py-2">
            <input type="text" data-field="cost" data-idx="${idx}" value="${row.cost ? formatRupiah(row.cost) : ''}"
              class="inline-edit number w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60 text-right" style="width:120px">
          </td>

          <td class="px-3 py-2" data-col="jenis">${row.jenis || globalJenis || ''}</td>

          <td class="px-3 py-2 harga-cell" data-i="${idx}"></td>
          <td class="px-3 py-2 margin-cell" data-i="${idx}"></td>

          <!-- KIRI: 2w lalu 1w -->
          <td class="px-3 py-2 td-money td-left hidden" data-kind="2w">
            <input type="text" placeholder="Rp —" data-idx="${idx}" class="harga2w-input w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60 text-right" value="${row.harga2w ? formatRupiah(row.harga2w) : ''}">
          </td>
          <td class="px-3 py-2 td-money td-left hidden" data-kind="1w">
            <input type="text" placeholder="Rp —" data-idx="${idx}" class="harga1w-input w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60 text-right" value="${row.harga1w ? formatRupiah(row.harga1w) : ''}">
          </td>

          <!-- KANAN: 3/6/12 bulan (12 editable) -->
          <td class="px-3 py-2 td-money harga3-cell td-right hidden" data-kind="h3" data-i="${idx}"></td>
          <td class="px-3 py-2 td-money harga6-cell td-right hidden" data-kind="h6" data-i="${idx}"></td>
          <td class="px-3 py-2 td-right hidden" data-kind="h12">
            <input type="text" placeholder="Rp —" data-idx="${idx}" class="harga1y-input w-full px-2 py-1 rounded border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60 text-right" value="${row.harga1y ? formatRupiah(row.harga1y) : ''}">
          </td>

          <!-- Margin multi-durasi -->
          <td class="px-3 py-2 td-money m3-cell td-mr hidden" data-kind="m3" data-i="${idx}"></td>
          <td class="px-3 py-2 td-money m6-cell td-mr hidden" data-kind="m6" data-i="${idx}"></td>
          <td class="px-3 py-2 td-money m1y-cell td-mr hidden" data-kind="m12" data-i="${idx}"></td>
        </tr>
      `).join('');

      // Inline edit (vendor, pic, cost)
      resultTable.querySelectorAll('input.inline-edit').forEach(inp => {
        const field = inp.getAttribute('data-field');
        const idx = Number(inp.getAttribute('data-idx'));
        const isNumber = inp.classList.contains('number');

        if (isNumber){
          let t;
          inp.addEventListener('input', () => {
            inp.value = inp.value.replace(/[^\d]/g, '');
            clearTimeout(t);
            t = setTimeout(async () => {
              const val = parseDigits(inp.value);
              extractedRows[idx][field] = val;
              refreshGlobalJenisLock();
              await updateRowComputed(idx);
            }, 250);
          });
          inp.addEventListener('blur', async () => {
            const val = parseDigits(inp.value);
            extractedRows[idx][field] = val;
            inp.value = formatRupiah(val);
            refreshGlobalJenisLock();
            await updateRowComputed(idx);
          });
        } else {
          inp.addEventListener('input', () => { extractedRows[idx][field] = inp.value.trim(); });
        }
      });

      // Input manual 1/2 minggu
      resultTable.querySelectorAll('.harga2w-input').forEach(inp=>{
        const i = Number(inp.dataset.idx);
        let t;
        inp.addEventListener('input', ()=>{
          inp.value = inp.value.replace(/[^\d]/g,'');
          clearTimeout(t);
          t = setTimeout(()=>{
            const v = parseDigits(inp.value);
            extractedRows[i].harga2w = v ?? null;
          },150);
        });
        inp.addEventListener('blur', ()=>{
          const v = parseDigits(inp.value);
          extractedRows[i].harga2w = v ?? null;
          inp.value = (v!=null)?formatRupiah(v):'';
        });
      });
      resultTable.querySelectorAll('.harga1w-input').forEach(inp=>{
        const i = Number(inp.dataset.idx);
        let t;
        inp.addEventListener('input', ()=>{
          inp.value = inp.value.replace(/[^\d]/g,'');
          clearTimeout(t);
          t = setTimeout(()=>{
            const v = parseDigits(inp.value);
            extractedRows[i].harga1w = v ?? null;
          },150);
        });
        inp.addEventListener('blur', ()=>{
          const v = parseDigits(inp.value);
          extractedRows[i].harga1w = v ?? null;
          inp.value = (v!=null)?formatRupiah(v):'';
        });
      });

      // Input harga 1 tahun (manual override)
      resultTable.querySelectorAll('.harga1y-input').forEach(inp=>{
        const i = Number(inp.dataset.idx);
        let t;
        inp.addEventListener('input', ()=>{
          inp.value = inp.value.replace(/[^\d]/g,'');
          clearTimeout(t);
          t = setTimeout(async ()=>{
            const v = parseDigits(inp.value);
            if (v != null){
              extractedRows[i].price1yManual = true;
              extractedRows[i].harga1y = v;
            }else{
              extractedRows[i].price1yManual = false;
              extractedRows[i].harga1y = null;
            }
            await updateRowComputed(i);
          }, 150);
        });
        inp.addEventListener('blur', async ()=>{
          const v = parseDigits(inp.value);
          if (v != null){
            extractedRows[i].price1yManual = true;
            extractedRows[i].harga1y = v;
            inp.value = formatRupiah(v);
          }else{
            extractedRows[i].price1yManual = false;
            extractedRows[i].harga1y = null;
          }
          await updateRowComputed(i);
        });
      });

      await updateAllComputed();
      applyColumnLayout();
      refreshGlobalJenisLock();
    }

    // =========================
    // Toggle kolom dinamis
    // =========================
    function qsHeadThHarga1B(){
      return document.querySelector('thead .th-wrap')?.parentElement || null;
    }
    function qsHeadThMargin1B(){
      const ths = [...document.querySelectorAll('thead th')];
      return ths.find(th => (th.textContent||'').trim().toLowerCase().includes('margin 1 bulan')) || null;
    }

    function setBtnDisabled(btn, disabled){ if (!btn) return; btn.disabled = !!disabled; }
    function setBtnStates(){
      setBtnDisabled(btnSubLeftCols, leftCount<=0);
      setBtnDisabled(btnAddLeftCols, leftCount>=2);
      setBtnDisabled(btnSubRightCols, rightCount<=0);
      setBtnDisabled(btnAddRightCols, rightCount>=3);
    }

    function moveAfter(parent, node, ref){
      if (!parent || !node) return;
      if (!ref) { parent.appendChild(node); return; }
      if (node === ref) return;
      if (ref.nextSibling) parent.insertBefore(node, ref.nextSibling);
      else parent.appendChild(node);
    }
    function moveBefore(parent, node, ref){
      if (!parent || !node || !ref) return;
      if (node === ref) return;
      parent.insertBefore(node, ref);
    }

    // HEADER layout
    function applyColumnLayoutHeader(){
      const tr = document.querySelector('thead tr'); if (!tr) return;

      const thHarga1B = qsHeadThHarga1B();
      const thMargin1B = qsHeadThMargin1B();

      const thL2w = document.querySelector('thead .th-left[data-kind="2w"]');
      const thL1w = document.querySelector('thead .th-left[data-kind="1w"]');

      const thH3  = document.querySelector('thead .th-right[data-kind="h3"]');
      const thH6  = document.querySelector('thead .th-right[data-kind="h6"]');
      const thH12 = document.querySelector('thead .th-right[data-kind="h12"]');

      const thM3  = document.querySelector('thead .th-mr[data-kind="m3"]');
      const thM6  = document.querySelector('thead .th-mr[data-kind="m6"]');
      const thM12 = document.querySelector('thead .th-mr[data-kind="m12"]');

      [thL1w, thL2w, thH3, thH6, thH12, thM3, thM6, thM12].forEach(el => el && el.classList.add('hidden'));

      if (leftCount >= 1 && thL2w) { thL2w.classList.remove('hidden'); moveBefore(tr, thL2w, thHarga1B); }
      if (leftCount >= 2 && thL1w) { thL1w.classList.remove('hidden'); moveBefore(tr, thL1w, thHarga1B); if (thL2w) moveBefore(tr, thL2w, thL1w); }

      const rights = [];
      if (rightCount >= 1 && thH3){ thH3.classList.remove('hidden'); rights.push(thH3); }
      if (rightCount >= 2 && thH6){ thH6.classList.remove('hidden'); rights.push(thH6); }
      if (rightCount >= 3 && thH12){ thH12.classList.remove('hidden'); rights.push(thH12); }

      let ref = thHarga1B;
      rights.forEach(th => { moveAfter(tr, th, ref); ref = th; });

      if (thMargin1B) moveAfter(tr, thMargin1B, ref || thHarga1B);
      ref = thMargin1B || ref;

      const mrs = [];
      if (rightCount >= 1 && thM3){ thM3.classList.remove('hidden'); mrs.push(thM3); }
      if (rightCount >= 2 && thM6){ thM6.classList.remove('hidden'); mrs.push(thM6); }
      if (rightCount >= 3 && thM12){ thM12.classList.remove('hidden'); mrs.push(thM12); }
      mrs.forEach(th => { moveAfter(tr, th, ref); ref = th; });

      document.querySelectorAll('.col-left').forEach((c,i)=>c.classList.toggle('hidden-col', !(leftCount >= (i+1))));
      document.querySelectorAll('.col-right').forEach((c,i)=>c.classList.toggle('hidden-col', !(rightCount >= (i+1))));
      document.querySelectorAll('.col-mr').forEach((c,i)=>c.classList.toggle('hidden-col', !(rightCount >= (i+1))));
    }

    // BODY layout
    function applyColumnLayoutBody(){
      const rows = [...document.querySelectorAll('#resultTable tr')];
      rows.forEach(tr => {
        const harga1b = tr.querySelector('.harga-cell');
        const margin1b = tr.querySelector('.margin-cell');

        const td2w = tr.querySelector('.td-left[data-kind="2w"]');
        const td1w = tr.querySelector('.td-left[data-kind="1w"]');

        const tdH3  = tr.querySelector('.td-right[data-kind="h3"]');
        const tdH6  = tr.querySelector('.td-right[data-kind="h6"]');
        const tdH12 = tr.querySelector('.td-right[data-kind="h12"]');

        const tdM3  = tr.querySelector('.td-mr[data-kind="m3"]');
        const tdM6  = tr.querySelector('.td-mr[data-kind="m6"]');
        const tdM12 = tr.querySelector('.td-mr[data-kind="m12"]');

        [td1w,td2w,tdH3,tdH6,tdH12,tdM3,tdM6,tdM12].forEach(td => td && td.classList.add('hidden'));

        if (leftCount >= 1 && td2w) { td2w.classList.remove('hidden'); moveBefore(tr, td2w, harga1b); }
        if (leftCount >= 2 && td1w) { td1w.classList.remove('hidden'); moveBefore(tr, td1w, harga1b); if (td2w) moveBefore(tr, td2w, td1w); }

        const rightPriceTds = [];
        if (rightCount >= 1 && tdH3){ tdH3.classList.remove('hidden'); rightPriceTds.push(tdH3); }
        if (rightCount >= 2 && tdH6){ tdH6.classList.remove('hidden'); rightPriceTds.push(tdH6); }
        if (rightCount >= 3 && tdH12){ tdH12.classList.remove('hidden'); rightPriceTds.push(tdH12); }
        rightPriceTds.forEach(td => { moveBefore(tr, td, margin1b); });

        if (margin1b) moveAfter(tr, margin1b, rightPriceTds[rightPriceTds.length-1] || harga1b);

        const rightMarginTds = [];
        if (rightCount >= 1 && tdM3){ tdM3.classList.remove('hidden'); rightMarginTds.push(tdM3); }
        if (rightCount >= 2 && tdM6){ tdM6.classList.remove('hidden'); rightMarginTds.push(tdM6); }
        if (rightCount >= 3 && tdM12){ tdM12.classList.remove('hidden'); rightMarginTds.push(tdM12); }
        let ref = margin1b;
        rightMarginTds.forEach(td => { moveAfter(tr, td, ref); ref = td; });
      });
    }

    function refreshLeftChildPlus(){
      document.querySelectorAll('.add-left-child').forEach(b=>b.classList.add('hidden'));
      if (leftCount === 0) return;

      const th2w = document.querySelector('thead .th-left[data-kind="2w"]');
      const th1w = document.querySelector('thead .th-left[data-kind="1w"]');

      let lastTh = null;
      if (leftCount === 1) lastTh = th2w;
      if (leftCount >= 2) lastTh = th1w;

      const btn = lastTh?.querySelector('.add-left-child');
      if (btn && leftCount < 2) btn.classList.remove('hidden');

      document.querySelectorAll('.add-left-child').forEach(b=>{
        b.onclick = () => setLeftCount(leftCount + 1);
      });
    }
    function refreshRightChildPlus(){
      document.querySelectorAll('.add-right-child').forEach(b=>b.classList.add('hidden'));
      if (rightCount === 0) return;

      const th3  = document.querySelector('thead .th-right[data-kind="h3"]');
      const th6  = document.querySelector('thead .th-right[data-kind="h6"]');
      const th12 = document.querySelector('thead .th-right[data-kind="h12"]');

      let lastTh = null;
      if (rightCount === 1) lastTh = th3;
      if (rightCount === 2) lastTh = th6;
      if (rightCount >= 3) lastTh = th12;

      const btn = lastTh?.querySelector('.add-right-child');
      if (btn && rightCount < 3) btn.classList.remove('hidden');

      document.querySelectorAll('.add-right-child').forEach(b=>{
        b.onclick = () => setRightCount(rightCount + 1);
      });
    }
    function refreshAnchorButtons(){
      if (anchorLeftBtn){
        anchorLeftBtn.textContent = leftCount === 0 ? '+' : '–';
        anchorLeftBtn.onclick = () => {
          if (leftCount === 0) setLeftCount(1);
          else setLeftCount(leftCount - 1);
        };
      }
      if (anchorRightBtn){
        anchorRightBtn.textContent = rightCount === 0 ? '+' : '–';
        anchorRightBtn.onclick = () => {
          if (rightCount === 0) setRightCount(1);
          else setRightCount(rightCount - 1);
        };
      }
    }

    function applyColumnLayout(){
      setBtnStates();
      applyColumnLayoutHeader();
      applyColumnLayoutBody();
      refreshAnchorButtons();
      refreshLeftChildPlus();
      refreshRightChildPlus();
    }

    function setLeftCount(n){
      leftCount = Math.max(0, Math.min(2, n));
      applyColumnLayout();
    }
    function setRightCount(n){
      rightCount = Math.max(0, Math.min(3, n));
      applyColumnLayout();
      updateAllComputed().then(()=>{
        document.querySelectorAll('.harga1y-input').forEach(inp=>{
          const i = Number(inp.dataset.idx);
          const row = extractedRows[i];
          if (!row || row.price1yManual) return;
          const auto = (row.harga1b!=null) ? row.harga1b * 12 : null;
          inp.value = (auto!=null) ? formatRupiah(auto) : '';
          row.harga1y = auto;
        });
      });
    }

    btnAddLeftCols?.addEventListener('click', ()=> setLeftCount(leftCount + 1));
    btnSubLeftCols?.addEventListener('click', ()=> setLeftCount(leftCount - 1));
    btnAddRightCols?.addEventListener('click', ()=> setRightCount(rightCount + 1));
    btnSubRightCols?.addEventListener('click', ()=> setRightCount(rightCount - 1));

    // =========================
    // Simpan Sesi
    // =========================
    function uid(){
      const r = Math.random().toString(36).slice(2,6);
      const t = new Date();
      return `hx_${t.getFullYear()}${String(t.getMonth()+1).padStart(2,'0')}${String(t.getDate()).padStart(2,'0')}_${String(t.getHours()).padStart(2,'0')}${String(t.getMinutes()).padStart(2,'0')}${String(t.getSeconds()).padStart(2,'0')}_${r}`;
    }
    document.getElementById('btnSaveSession').addEventListener('click', async () => {
      if (!extractedRows.length) return;

      // SIMPAN DULU NILAI LAYOUT SAAT INI (JANGAN HILANG)
      const lcSave = leftCount;
      const rcSave = rightCount;

      const id = uid();
      const session = {
        id,
        createdAt: new Date().toISOString(),
        fileName: currentFileName || 'unknown.pdf',
        pageRange: `${FIRST_PAGE_TO_EXTRACT}-${currentPDF?.numPages || '?'}`,
        stats: { rows: extractedRows.length, durationMs: lastDurationMs },
        rows: extractedRows,
        version: 1,
        layout: { leftCount: lcSave, rightCount: rcSave } // <- simpan layout aktif
      };

      try {
        const saved = await dbAddSession(session);
        const newId = saved?.id ?? id;
        alert('Data berhasil disimpan');

        // ARAHKAN KE DETAIL DENGAN LAYOUT YANG SAMA
        location.hash = `#riwayat:${newId}?lc=${lcSave}&rc=${rcSave}`;

        // baru reset UI upload (biar halaman detail tidak ikut ketarik layout 0)
        resetUploadExtractUI();
      } catch (e) {
        console.error(e);
        alert('Gagal menyimpan ke Riwayat (server).');
      }
    });

    // =========================
    // Helper: lebar kolom tetap (update: tanpa Cost/Margin, tambah Keterangan)
    // =========================
    function buildFixedCols(header) {
      const map = {
        'No': 6,
        'Kota/Kab': 26,
        'Media Type': 16,
        'Alamat Lokasi': 90,
        'P': 8,
        'L': 8,
        'V/H': 8,
        'Vendor': 22,
        'PIC': 14,
        'Jenis': 22,
        'Harga 2 Minggu': 22,
        'Harga 1 Minggu': 22,
        'Harga 1 Bulan': 22,
        'Harga 3 Bulan': 22,
        'Harga 6 Bulan': 22,
        'Harga 1 Tahun': 24,
        'Keterangan': 18,
      };
      const MIN_W = 10;
      return header.map(h => ({ wch: map[h] ?? MIN_W }));
    }

    // =========================
    // Export Excel (klien) — tanpa Cost & Margin, tambah "Keterangan: Available"
    // =========================
    async function buildAndDownloadClientExcel(rows, fileBaseName = 'export', opts = {}) {
      const lc = Math.max(0, Math.min(2, Number(opts.lc ?? 0)));
      const rc = Math.max(0, Math.min(3, Number(opts.rc ?? 0)));

      // 1) Header dinamis (REMOVED: Cost 1 Bulan & semua Margin)
      const header = ['No','Kota/Kab','Media Type','Alamat Lokasi','P','L','V/H','Vendor','PIC','Jenis'];
      if (lc >= 1) header.push('Harga 2 Minggu');
      if (lc >= 2) header.push('Harga 1 Minggu');
      header.push('Harga 1 Bulan');
      if (rc >= 1) header.push('Harga 3 Bulan');
      if (rc >= 2) header.push('Harga 6 Bulan');
      if (rc >= 3) header.push('Harga 1 Tahun');
      header.push('Keterangan'); // NEW last column

      // 2) Hitung harga/margin dari master (tetap, walau margin tidak diexport)
      const computed = await Promise.all(rows.map(r => calcHargaUntukRow(r)));

      // 3) Body data (REMOVED: cost & margin kolom)
      const body = rows.map((r, i) => {
        const harga1  = computed[i]?.harga ?? null;
        const harga3  = (rc >= 1 && harga1 != null) ? (harga1 * 3) : null;
        const harga6  = (rc >= 2 && harga1 != null) ? (harga1 * 6) : null;
        const harga1y = (rc >= 3)
          ? (r?.harga1y != null ? Number(r.harga1y) : (harga1 != null ? (harga1 * 12) : null))
          : null;

        const base = [
          i + 1, r.city || '', r.mediaType || '', r.addr || '',
          r.P ?? '', r.L ?? '', r.orient || '',
          r.vendor || '', r.pic || '',
          r.jenis || ''
        ];

        if (lc >= 1) base.push(r?.harga2w ?? null);
        if (lc >= 2) base.push(r?.harga1w ?? null);

        base.push(harga1);
        if (rc >= 1) base.push(harga3);
        if (rc >= 2) base.push(harga6);
        if (rc >= 3) base.push(harga1y);

        base.push('Available'); // NEW: keterangan tiap baris

        return base;
      });

      // 4) Sheet dari A1
      const ws = XLSX.utils.aoa_to_sheet([], { cellStyles: true });
      XLSX.utils.sheet_add_aoa(ws, [header, ...body], { origin: { r: 0, c: 0 } });

      // 5) Kolom & wrap alamat
      ws['!cols'] = buildFixedCols(header);

      // 6) Styling & tinggi baris
      const rHeader = 0, rFirst = 1, rLast = rHeader + body.length;
      ws['!rows'] = []; ws['!rows'][rHeader] = { hpt: 26 };
      const thin = { style: 'thin', color: { rgb: '000000' } };
      const borderAll = { top: thin, right: thin, bottom: thin, left: thin };
      const moneyNumFmt = '"Rp" * #,##0';

      for (let c = 0; c < header.length; c++) {
        const addr = XLSX.utils.encode_cell({ r: rHeader, c });
        if (!ws[addr]) continue;
        ws[addr].s = {
          fill: { patternType: 'solid', fgColor: { rgb: '1F4E78' } },
          font: { bold: true, color: { rgb: 'FFFFFF' } },
          alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
          border: borderAll
        };
      }

      // Uang = semua kolom yang mengandung "Harga"
      const moneyCols = header
        .map((h, idx) => ({ h, idx }))
        .filter(({ h }) => /Harga/i.test(h))
        .map(({ idx }) => idx);

      const colAlamatIdx = header.indexOf('Alamat Lokasi');
      const addrWch = (colAlamatIdx >= 0 && ws['!cols'][colAlamatIdx]) ? ws['!cols'][colAlamatIdx].wch : 90;
      const charsPerLine = Math.max(10, Math.floor(addrWch * 1.05));

      for (let r = rFirst; r <= rLast; r++) {
        for (let c = 0; c < header.length; c++) {
          const cellRef = XLSX.utils.encode_cell({ r, c });
          ws[cellRef] = ws[cellRef] || { t: 's', v: '' };

          // === NEW: semua cell center ===
          ws[cellRef].s = Object.assign({}, ws[cellRef].s || {}, {
            alignment: {
              horizontal: 'center',
              vertical: 'center',
              wrapText: c === colAlamatIdx
            },
            border: borderAll
          });

          // format angka Rp tetap, tapi TANPA ubah alignment (tetap center)
          if (moneyCols.includes(c)) {
            ws[cellRef].s.numFmt = moneyNumFmt;
          }
        }

        // tinggi baris dinamis untuk alamat
        if (colAlamatIdx >= 0) {
          const addrCellRef = XLSX.utils.encode_cell({ r, c: colAlamatIdx });
          const text = String(ws[addrCellRef]?.v ?? '');
          const lines = Math.max(1, Math.ceil(text.length / charsPerLine));
          const hpt = 17 + (lines - 1) * 14;
          ws['!rows'][r] = { hpt: Math.min(Math.max(20, hpt), 160) };
        }
      }

      // 7) Catatan spesifikasi
      (function addSpecRow() {
        const specText = 'Spesifikasi :\r\n* Harga sudah Termasuk Cetak & Pasang visual 1x\r\n* Garansi Selama Masa Tayang\r\n* Harga Belum Termasuk PPN 11%';
        const specRow = rLast + 2;
        const specCol = colAlamatIdx >= 0 ? colAlamatIdx : 3;
        const ref = XLSX.utils.encode_cell({ r: specRow, c: specCol });
        ws[ref] = { t: 's', v: specText, s: { alignment: { horizontal: 'left', vertical: 'top', wrapText: true }, font: { bold: true } } };
        ws['!rows'][specRow] = { hpt: 72 };
        const range = XLSX.utils.decode_range(ws['!ref'] || 'A1:A1');
        range.e.r = Math.max(range.e.r, specRow);
        range.e.c = Math.max(range.e.c, specCol);
        ws['!ref'] = XLSX.utils.encode_range(range);
      })();

      // 8) Freeze header & tulis file
      ws['!freeze'] = { xSplit: 0, ySplit: 1 };
      ws['!sheetViews'] = [{ workbookViewId: 0, zoomScale: 100, zoomScaleNormal: 100 }];

      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Data Klien');
      const base = (fileBaseName || 'export').replace(/\.[^.]+$/, '');
      XLSX.writeFile(wb, `DataKlien_${base}_${Date.now()}.xlsx`);
    }

    document.getElementById('btnExportClient').addEventListener('click', async () => {
      if (!extractedRows.length) { alert('Belum ada data hasil ekstraksi.'); return; }
      await buildAndDownloadClientExcel(
        extractedRows,
        currentFileName || 'export',
        { lc: leftCount, rc: rightCount }
      );
    });
    
    // ==========================================
    // Export Excel 2 (Profit Assessment / Internal)
    // ==========================================
    async function buildAndDownloadProfitExcel(rows, fileBaseName = 'profit_export', opts = {}) {
        /* 
           CALCULATION LOGIC (Reverse Engineered):
           Margin = Budget - Cost - FeeFerdi(10%) - FeeKlien(250k*Qty) - PPHYousee(2%) - PPHVendor(2%)
           PPN 11% is displayed but not subtracted.
        */

       const lc = Math.max(0, Math.min(2, Number(opts.lc ?? 0)));
       const rc = Math.max(0, Math.min(3, Number(opts.rc ?? 0)));

       // --- 1. Prepare Data & Totals ---
       let totalBudget = 0;
       let totalCost = 0;
       
       const computed = await Promise.all(rows.map(r => calcHargaUntukRow(r)));

       // Header Internal (Includes Cost & Margin)
       const header = ['No','Kota/Kab','Media Type','Alamat Lokasi','P','L','V/H','Vendor','PIC','Cost 1 Bulan','Harga 1 Bulan','Margin 1 Bulan','Keterangan'];
       
       // Body
       const body = rows.map((r, i) => {
         const harga1  = computed[i]?.harga ?? 0;
         const cost    = r.cost ?? 0; // Raw cost
         const margin1 = computed[i]?.margin ?? (harga1 - cost);
         
         // Accumulate Totals (Assuming Analysis based on 1 Month value for now, as typical)
         totalBudget += harga1;
         totalCost += cost;

         return [
           i + 1, r.city || '', r.mediaType || '', r.addr || '',
           r.P ?? '', r.L ?? '', r.orient || '',
           r.vendor || '', r.pic || '',
           cost,      // Cost 1 Bulan
           harga1,    // Harga 1 Bulan
           margin1,   // Margin 1 Bulan
           'Available'
         ];
       });

       // --- 2. Calculate Summary Variables ---
       const rowCount = rows.length;
       const feeFerdi = totalBudget * 0.10;
       const feeKlien = 250000 * rowCount;
       const pphYousee = totalBudget * 0.02;
       const pphVendor = totalCost * 0.02;
       const ppnKlien  = totalBudget * 0.11; // Display only
       
       const totalMargin = totalBudget - totalCost - feeFerdi - feeKlien - pphYousee - pphVendor;

       // --- 3. Build Sheet ---
       const ws = XLSX.utils.aoa_to_sheet([], { cellStyles: true });
       XLSX.utils.sheet_add_aoa(ws, [header, ...body], { origin: { r: 0, c: 0 } });
       
       // Styling Cols
       ws['!cols'] = buildFixedCols(header);
       
       // Styling Rows (Header & Body)
       const rHeader = 0, rLast = rHeader + body.length;
       const thin = { style: 'thin', color: { rgb: '000000' } };
       const borderAll = { top: thin, right: thin, bottom: thin, left: thin };
       const moneyNumFmt = '"Rp" * #,##0';

       // Style Header Blue
       for (let c = 0; c < header.length; c++) {
         const addr = XLSX.utils.encode_cell({ r: rHeader, c });
         ws[addr].s = {
            fill: { patternType: 'solid', fgColor: { rgb: '1F4E78' } },
            font: { bold: true, color: { rgb: 'FFFFFF' } },
            alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
            border: borderAll
         };
       }

       // Style Body
       const moneyCols = [9, 10, 11]; // Cost, Harga, Margin indices
       for (let r = 1; r <= rLast; r++) {
         for (let c = 0; c < header.length; c++) {
           const addr = XLSX.utils.encode_cell({ r, c });
           ws[addr] = ws[addr] || { t: 's', v: '' };
           ws[addr].s = { border: borderAll, alignment: { vertical: 'center', horizontal: 'center' } };
           if(moneyCols.includes(c)) ws[addr].s.numFmt = moneyNumFmt;
         }
       }

       // --- 4. PROFIT ASSESSMENT TABLE (Green Table) ---
       /*
          Structure:
          [ Title: "40 LOKASI" ] (Merged 2 cols)
          [ Label ] [ Value ]
       */
       const startR = rLast + 3;
       const startC = 8; // Offset to right (under Prices?) or center? SS1 is standalone. Let's put at col 8.

       const tableData = [
         [`${rowCount} LOKASI`, null], // Header
         [`Budget (${rowCount} titik)`, totalBudget],
         [`Fee 10%`,                    feeFerdi],
         [`Cost ${rowCount} titik`,     totalCost],
         [`PPN 11% (Klien)`,            ppnKlien],
         [`PPH 2% (Vendor)`,            pphVendor],
         [`PPH 2% (Yousee)`,            pphYousee],
         [`Fee Klien 250rb x ${rowCount}`, feeKlien],
         [`MARGIN`,                     totalMargin]
       ];
       
       // Write Table Data
       XLSX.utils.sheet_add_aoa(ws, tableData, { origin: { r: startR, c: startC } });
       
       // Merge Title
       if(!ws['!merges']) ws['!merges'] = [];
       ws['!merges'].push({ s: {r: startR, c: startC}, e: {r: startR, c: startC+1} });

       // Styling Green Table
       const greenFill = { patternType: 'solid', fgColor: { rgb: '00FF00' } }; // Bright Green as in SS
       const boldFont = { bold: true };
       
       tableData.forEach((row, i) => {
           const r = startR + i;
           // Col 1 (Label)
           const c1 = XLSX.utils.encode_cell({ r, c: startC });
           ws[c1].s = { 
               fill: greenFill, font: boldFont, border: borderAll, 
               alignment: { horizontal: 'center', vertical: 'center' } 
           };
           
           // Col 2 (Value) - Skip merge for header row if needed, but here merge covers it.
           if (i === 0) return; // Header row title merged

           const c2 = XLSX.utils.encode_cell({ r, c: startC + 1 });
           ws[c2].s = { 
               fill: greenFill, font: boldFont, border: borderAll, numFmt: moneyNumFmt,
               alignment: { horizontal: 'center', vertical: 'center' }
           };
       });

       // 5. Output
       const wb = XLSX.utils.book_new();
       XLSX.utils.book_append_sheet(wb, ws, 'Profit Analysis');
       XLSX.writeFile(wb, `ProfitAnalysis_${fileBaseName}_${Date.now()}.xlsx`);
    }

    btnExportClientSession.addEventListener('click', async () => {
      if (!currentSession || !(currentSession.rows||[]).length) { showAppModal('Peringatan', 'Tidak ada data pada sesi ini.', 'danger'); return; }
      const lc = Number(currentSession?.layout?.leftCount ?? 0) || 0;
      const rc = Number(currentSession?.layout?.rightCount ?? 0) || 0;
      await buildAndDownloadClientExcel(
        currentSession.rows,
        currentSession.fileName || 'export',
        { lc, rc }
      );
    });

    const btnShareSession = document.getElementById('btnShareSession');
    btnShareSession?.addEventListener('click', () => {
      if (!currentSession || !currentSession.id) return;
      // Gunakan named route jika ada, atau hardcode path
      // Route PHP: /share/session/{id}
      const url = `${window.location.origin}/share/session/${currentSession.id}`;
      
      navigator.clipboard.writeText(url).then(() => {
        showAppModal('Berhasil', 'Link berhasil disalin ke clipboard!', 'success');
      }).catch(err => {
        prompt('Copy link manually:', url);
      });
    });

    // =========================
    // History
    // =========================
    async function refreshHistoryList(){
      const container = document.getElementById('historyList');
      if(container) showSkeleton(container, 3, 'card');
      const sessions = await dbListSessions();
      const q = (historySearch.value || '').toLowerCase();
      const filtered = sessions.filter(s => {
        if (!q) return true;
        const inFile = (s.fileName||'').toLowerCase().includes(q);
        const anyRow = (s.rows||[]).some(r =>
          (r.city||'').toLowerCase().includes(q) ||
          (r.mediaType||'').toLowerCase().includes(q) ||
          (r.addr||'').toLowerCase().includes(q) ||
          (r.jenis||'').toLowerCase().includes(q)
        );
        return inFile || anyRow;
      });

      if(!container) return; // safety

      if(filtered.length === 0){
          container.innerHTML = '<div class="p-8 text-center text-slate-400 italic">Belum ada riwayat.</div>';
          return;
      }

      container.innerHTML = filtered.map(s => {
        const lc = Number(s?.layout?.leftCount ?? s?.left_count ?? 0) || 0;
        const rc = Number(s?.layout?.rightCount ?? s?.right_count ?? 0) || 0;
        const href = `#riwayat:${s.id}?lc=${lc}&rc=${rc}`;
        const dateStr = new Date(s.createdAt).toLocaleString('id-ID');
        const rowsCount = s.stats?.rows ?? s.rows?.length ?? 0;
        const pageRange = s.pageRange || '-';

        return `
          <div class="relative bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-4 md:px-4 md:py-2 md:rounded-none md:border-x-0 md:border-t-0 md:border-b md:bg-transparent md:hover:bg-slate-50 dark:md:hover:bg-slate-800/50 transition-colors group">
            <div class="md:grid md:grid-cols-12 md:gap-4 md:items-center">
                
                <!-- Mobile: Title First -->
                <div class="mb-2 md:mb-0 md:col-span-4 md:order-2">
                    <div class="font-bold text-slate-800 dark:text-slate-100 text-base md:text-sm break-all line-clamp-2 md:line-clamp-1" title="${s.fileName}">${s.fileName}</div>
                    <div class="md:hidden text-xs text-slate-500 mt-0.5">${dateStr}</div>
                </div>

                <!-- Desktop: Date First -->
                <div class="hidden md:block md:col-span-3 md:order-1 text-slate-500 text-xs">
                    ${dateStr}
                </div>

                <!-- Meta Info -->
                <div class="flex items-center gap-4 text-xs text-slate-500 md:col-span-3 md:order-3 mb-3 md:mb-0">
                    <div class="flex items-center gap-1">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        <span>${rowsCount} Baris</span>
                    </div>
                    <div class="flex items-center gap-1">
                         <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span>Hal ${pageRange}</span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-0 md:mt-0 md:col-span-2 md:order-4 text-right flex items-center justify-end gap-2 md:gap-3">
                     <a href="${href}" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-600 text-xs font-bold hover:bg-emerald-100 border border-emerald-100 transition-colors">Buka</a>
                     <button data-del="${s.id}" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 text-xs font-bold hover:bg-rose-100 border border-rose-100 transition-colors" type="button">Hapus</button>
                </div>
            </div>
          </div>
        `;
      }).join('');

      container.querySelectorAll('button[data-del]').forEach(btn=>{
        btn.addEventListener('click', async () => {
          const id = btn.getAttribute('data-del');
          showAppModal('Hapus Sesi', 'Hapus sesi ini?', 'danger', async () => {
              await dbDeleteSession(id);
              refreshHistoryList();
          });
        });
      });
    }

    function buildSessionColgroup(headers){
      const preset = {
        'No': 50, 'Kota/Kab': 180, 'Media Type': 120, 'Alamat Lokasi': 560,
        'P': 72, 'L': 72, 'V/H': 72, 'Vendor': 150, 'PIC': 120,
        'Cost 1 Bulan': 140, 'Jenis': 160,
        'Harga 2 Minggu': 150, 'Harga 1 Minggu': 150,
        'Harga 1 Bulan': 160, 'Harga 3 Bulan': 160, 'Harga 6 Bulan': 160, 'Harga 1 Tahun': 170,
        'Margin 1 Bulan': 160, 'Margin 3 Bulan': 160, 'Margin 6 Bulan': 160, 'Margin 1 Tahun': 170
      };
      const cg = document.getElementById('sessionColgroup');
      if (!cg) return;
      cg.innerHTML = headers.map(h => `<col style="width:${(preset[h] ?? 140)}px">`).join('');
    }

    async function loadSession(id, overrideLayout){
      showSkeleton(sessionTable, 5, 'table');
      const s = await dbGetSession(id);
      if (!s){ showAppModal('Error', 'Sesi tidak ditemukan.', 'danger'); location.hash = '#riwayat'; return; }

      currentSession = s;
      sessionTitle.textContent = `Detail Sesi — ${s.fileName}`;
      sessionMeta.textContent  = `${new Date(s.createdAt).toLocaleString('id-ID')} • ${s.rows.length} baris • Halaman ${s.pageRange} • Durasi ${s.stats?.durationMs ?? '-'} ms`;

      // --- AMBIL LAYOUT: prioritas override dari hash, lalu dari server, default 0
      let lc = Number(overrideLayout?.leftCount ?? overrideLayout?.lc ?? s.layout?.leftCount ?? s.left_count ?? 0) || 0;
      let rc = Number(overrideLayout?.rightCount ?? overrideLayout?.rc ?? s.layout?.rightCount ?? s.right_count ?? 0) || 0;
      lc = Math.max(0, Math.min(2, lc));
      rc = Math.max(0, Math.min(3, rc));

      // Susun header dinamis
      const headers = ['No','Kota/Kab','Media Type','Alamat Lokasi','P','L','V/H','Vendor','PIC','Cost 1 Bulan','Jenis'];
      if (lc >= 1) headers.push('Harga 2 Minggu');
      if (lc >= 2) headers.push('Harga 1 Minggu');
      headers.push('Harga 1 Bulan');
      if (rc >= 1) headers.push('Harga 3 Bulan');
      if (rc >= 2) headers.push('Harga 6 Bulan');
      if (rc >= 3) headers.push('Harga 1 Tahun');
      headers.push('Margin 1 Bulan');
      if (rc >= 1) headers.push('Margin 3 Bulan');
      if (rc >= 2) headers.push('Margin 6 Bulan');
      if (rc >= 3) headers.push('Margin 1 Tahun');

      buildSessionColgroup(headers);
      document.getElementById('sessionHeadRow').innerHTML =
        headers.map(h => {
          const align = (h === 'Alamat Lokasi') ? 'text-left' : 'text-center';
          return `<th class="${align} px-3 py-2">${h}</th>`;
        }).join('');

      // Hitung harga/margin 1 bulan dari master harga
      const computed = await Promise.all((s.rows||[]).map(r => calcHargaUntukRow(r)));
      const cellMoney = v => v!=null ? formatRupiah(v) : '<span class="td-muted">—</span>';

      sessionTable.innerHTML = (s.rows||[]).map((row, idx) => {
        const harga1  = computed[idx]?.harga  ?? null;
        const margin1 = computed[idx]?.margin ?? null;
        const harga3  = (harga1!=null) ? (harga1 * 3)  : null;
        const harga6  = (harga1!=null) ? (harga1 * 6)  : null;
        const harga1y = (row?.harga1y != null) ? Number(row.harga1y)
                      : (rc >= 3 && harga1 != null ? (harga1 * 12) : null);

        const cost   = row.cost ?? null;
        const m3     = (rc>=1 && cost!=null && harga3!=null)  ? (harga3  - (cost*3))  : null;
        const m6     = (rc>=2 && cost!=null && harga6!=null)  ? (harga6  - (cost*6))  : null;
        const m1y    = (rc>=3 && cost!=null && harga1y!=null) ? (harga1y - (cost*12)) : null;
        const costUI = cost!=null ? formatRupiah(cost) : '<span class="td-muted">—</span>';

        const cells = [
          `<td class="px-3 py-2 td-center td-muted">${idx + 1}</td>`,
          `<td class="px-3 py-2 td-center">${row.city || ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.mediaType || ''}</td>`,
          `<td class="px-3 py-2">${row.addr ? highlightAddress(row.addr) : ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.P || ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.L || ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.orient || ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.vendor || ''}</td>`,
          `<td class="px-3 py-2 td-center">${row.pic || ''}</td>`,
          `<td class="px-3 py-2 td-money td-center">${costUI}</td>`,
          `<td class="px-3 py-2 td-center">${row.jenis || ''}</td>`
        ];

        if (lc >= 1) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(row?.harga2w ?? null)}</td>`);
        if (lc >= 2) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(row?.harga1w ?? null)}</td>`);

        cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(harga1)}</td>`);
        if (rc >= 1) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(harga3)}</td>`);
        if (rc >= 2) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(harga6)}</td>`);
        if (rc >= 3) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(harga1y)}</td>`);

        cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(margin1)}</td>`);
        if (rc >= 1) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(m3)}</td>`);
        if (rc >= 2) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(m6)}</td>`);
        if (rc >= 3) cells.push(`<td class="px-3 py-2 td-money td-center">${cellMoney(m1y)}</td>`);

        return `<tr class="border-b border-slate-200/60 dark:border-slate-800/60">${cells.join('')}</tr>`;
      }).join('');
    }

    const btnExportExcel2 = document.getElementById('btnExportExcel2');
    btnExportExcel2?.addEventListener('click', async () => {
        if (!currentSession || !(currentSession.rows||[]).length) { showAppModal('Peringatan', 'Tidak ada data pada sesi ini.', 'danger'); return; }
        const lc = Number(currentSession?.layout?.leftCount ?? 0) || 0;
        const rc = Number(currentSession?.layout?.rightCount ?? 0) || 0;
        await buildAndDownloadProfitExcel(
            currentSession.rows,
            currentSession.fileName || 'profit',
            { lc, rc }
        );
    });

    const btnShowProfit = document.getElementById('btnShowProfit');
    const modalProfit = document.getElementById('modalProfit');
    
    function fmtMoney(n) {
        return 'Rp ' + (n || 0).toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    btnShowProfit?.addEventListener('click', async () => {
        if (!currentSession || !(currentSession.rows||[]).length) { showAppModal('Peringatan', 'Tidak ada data.', 'danger'); return; }
        
        let totalBudget = 0;
        let totalCost = 0;
        const rows = currentSession.rows;
        
        const computed = await Promise.all(rows.map(r => calcHargaUntukRow(r)));
        
        rows.forEach((r, i) => {
            totalBudget += computed[i]?.harga ?? 0;
            totalCost += (r.cost ?? 0);
        });

        const rowCount = rows.length;
        const feeFerdi = totalBudget * 0.10;
        const feeKlien = 250000 * rowCount;
        const pphYousee = totalBudget * 0.02;
        const pphVendor = totalCost * 0.02;
        const ppnKlien = totalBudget * 0.11;
        
        const margin = totalBudget - totalCost - feeFerdi - feeKlien - pphYousee - pphVendor;
        
        // Update DOM
        document.getElementById('profitTitle').textContent = `Total Budget (${rowCount} titik)`;
        document.getElementById('valBudget').textContent = fmtMoney(totalBudget);
        document.getElementById('valCost').textContent = '- ' + fmtMoney(totalCost);
        document.getElementById('valFeeFerdi').textContent = '- ' + fmtMoney(feeFerdi);
        document.getElementById('valFeeKlien').textContent = '- ' + fmtMoney(feeKlien);
        document.getElementById('valPphYousee').textContent = '- ' + fmtMoney(pphYousee);
        document.getElementById('valPphVendor').textContent = '- ' + fmtMoney(pphVendor);
        
        document.getElementById('valMargin').textContent = fmtMoney(margin);
        document.getElementById('valPpn').textContent = fmtMoney(ppnKlien);
        
        modalProfit.classList.remove('hidden');
    });

    // =========================
    // Jenis & Harga
    // =========================
    async function refreshJenisTable(){
      showSkeleton(jenisTable, 5, 'card');
      const types = await dbListTypes();
      jenisTable.innerHTML = types.map(t => `
        <div class="jenis-item group bg-white dark:bg-slate-900 rounded-xl p-4 md:px-4 md:py-3 border border-slate-200 dark:border-slate-700 md:border-0 md:border-transparent shadow-sm md:shadow-none md:grid md:grid-cols-12 md:gap-4 md:items-center transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50">
            <!-- Mobile Label -->
            <div class="md:hidden text-[10px] font-bold text-slate-400 mb-1 uppercase tracking-wider">Nama Jenis</div>
            
            <div class="col-span-12 md:col-span-5 mb-3 md:mb-0">
                <input class="inp-jenis-name w-full px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none" data-id="${t.id}" value="${t.name}">
            </div>
            
            <div class="col-span-6 md:col-span-4 mb-3 md:mb-0 text-sm text-slate-500 flex items-center">
                <span class="md:hidden mr-2 font-medium text-slate-700 dark:text-slate-300">Dibuat:</span>
                ${new Date(t.createdAt).toLocaleString('id-ID')}
            </div>
            
            <div class="col-span-6 md:col-span-3 flex md:justify-end gap-2">
                <button class="btn-save-jenis flex-1 md:flex-none justify-center px-4 py-2 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-100 text-xs md:text-sm font-medium transition-colors" type="button">Simpan</button>
                <button class="btn-del-jenis flex-1 md:flex-none justify-center px-4 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 border border-red-100 text-xs md:text-sm font-medium transition-colors" type="button">Hapus</button>
            </div>
        </div>
      `).join('');

      jenisTable.querySelectorAll('.btn-save-jenis').forEach(btn=>{
        btn.addEventListener('click', async () => {
          const item = btn.closest('.jenis-item');
          const inp = item?.querySelector('.inp-jenis-name');
          const id = inp?.getAttribute('data-id');
          const val = (inp?.value || '').trim();
          if (!val) { showAppModal('Nama jenis tidak boleh kosong', 'danger'); return; }
          try {
            await dbUpdateType(id, val);
            showAppModal('Jenis diperbarui.', 'success');
            if (!viewUpload.classList.contains('hidden')) await renderResultRowsWithJenis();
            if (!viewHarga.classList.contains('hidden')) await populateKategoriOptions();
          } catch (e) {
            showAppModal('Gagal menyimpan perubahan.', 'danger');
          }
        });
      });
      jenisTable.querySelectorAll('.btn-del-jenis').forEach(btn=>{
        btn.addEventListener('click', async () => {
          const item = btn.closest('.jenis-item');
          const id = item?.querySelector('.inp-jenis-name')?.getAttribute('data-id');
          showAppModal('Hapus jenis ini?', 'danger', async () => {
              await dbDeleteType(id);
              await refreshJenisTable();
              if (!viewUpload.classList.contains('hidden')) await renderResultRowsWithJenis();
              if (!viewHarga.classList.contains('hidden')) await populateKategoriOptions();
          });
        });
      });
    }
    document.getElementById('formAddJenis').addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = (inputJenis.value || '').trim();
      if (!name) return;
      try {
        await dbAddType(name);
        inputJenis.value = '';
        await refreshJenisTable();
        if (!viewUpload.classList.contains('hidden')) await renderResultRowsWithJenis();
        if (!viewHarga.classList.contains('hidden')) await populateKategoriOptions();
      } catch (e) {
        showAppModal('Gagal menambah jenis.', 'danger');
      }
    });

    function onlyDigits(el){ el.value = el.value.replace(/[^\d]/g,''); }
    function readNumber(el){ const n = el.value.replace(/[^\d]/g,''); return n ? Number(n) : null; }
    function fmtDateTime(iso){ const d = new Date(iso); return `${d.toLocaleDateString('id-ID')} ${d.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit', second:'2-digit'})}`; }

    async function populateKategoriOptions(){
      const types = await dbListTypes();
      const options = ['<option value="">— Pilih Kategori —</option>'].concat(types.map(t=>`<option value="${t.name}">${t.name}</option>`));
      selKategori.innerHTML = options.join('');
    }
    async function refreshHargaTable(){
      showSkeleton(hargaTable, 5, 'card');
      const rows = await dbListPrices();
      hargaTable.innerHTML = rows.map(r => `
        <div class="harga-item group bg-white dark:bg-slate-900 rounded-xl p-4 md:px-4 md:py-3 border border-slate-200 dark:border-slate-700 md:border-0 md:border-transparent shadow-sm md:shadow-none md:grid md:grid-cols-12 md:gap-2 md:items-center transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/50" data-id="${r.id}">
            
            <div class="col-span-12 md:col-span-3 mb-2 md:mb-0">
                <div class="md:hidden text-[10px] font-bold text-slate-400 mb-0.5 uppercase">Kategori</div>
                <div class="font-medium text-slate-800 dark:text-slate-100">${r.kategori}</div>
            </div>

            <div class="col-span-6 md:col-span-2 mb-2 md:mb-0 md:text-right">
                <div class="md:hidden text-[10px] font-bold text-slate-400 mb-0.5 uppercase">Brand</div>
                <div class="font-mono text-emerald-600 font-semibold">${r.hargaBrand!=null ? formatRupiah(r.hargaBrand) : '-'}</div>
            </div>

            <div class="col-span-6 md:col-span-1 mb-2 md:mb-0 text-slate-500 text-sm">
                <div class="md:hidden text-[10px] font-bold text-slate-400 mb-0.5 uppercase">Durasi</div>
                ${r.durasi || '-'}
            </div>

            <div class="col-span-3 md:col-span-1 mb-2 md:mb-0 text-slate-500 text-sm">
                ${r.p || '-'} <span class="text-xs text-slate-400">P</span>
            </div>
            <div class="col-span-3 md:col-span-1 mb-2 md:mb-0 text-slate-500 text-sm">
                ${r.l || '-'} <span class="text-xs text-slate-400">L</span>
            </div>

            <div class="col-span-6 md:col-span-2 mb-2 md:mb-0 md:text-right">
                <div class="md:hidden text-[10px] font-bold text-slate-400 mb-0.5 uppercase">Yousee</div>
                <div class="font-mono text-brand-600 font-semibold">${r.hargaYousee!=null ? formatRupiah(r.hargaYousee) : '-'}</div>
            </div>

            <div class="col-span-6 md:col-span-1 md:text-right mb-2 md:mb-0 text-xs text-slate-400">
                ${new Date(r.createdAt).toLocaleDateString('id-ID')}
            </div>

            <div class="col-span-12 md:col-span-1 flex md:justify-end mt-2 md:mt-0">
                <button class="btn-del-harga w-full md:w-auto flex justify-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-xs font-medium" type="button">Hapus</button>
            </div>
        </div>
      `).join('');

      hargaTable.querySelectorAll('.btn-del-harga').forEach(asyncBtn=>{
        asyncBtn.addEventListener('click', async ()=>{
          const item = asyncBtn.closest('.harga-item');
          const id = item?.dataset?.id;
          if (!id) return;
          showAppModal('Yakin ingin menghapus data harga ini?', 'danger', async () => {
              await dbDeletePrice(id);
              await refreshHargaTable();
          });
        });
      });
    }

    document.getElementById('formAddHarga').addEventListener('submit', async (e)=>{
      e.preventDefault();
      if (!selKategori.value){ showAppModal('Peringatan', 'Pilih kategori terlebih dahulu.', 'danger'); return; }
      try{
        const rec = {
          kategori: selKategori.value,
          hargaBrand: readNumber(inpHargaBrand),
          durasi: (inpDurasi.value||'').trim(),
          p: (inpP.value||'').trim(),
          l: (inpL.value||'').trim(),
          hargaYousee: readNumber(inpHargaYousee),
        };
        await dbAddPrice(rec);
        inpHargaBrand.value=''; inpDurasi.value=''; inpP.value=''; inpL.value=''; inpHargaYousee.value='';
        await refreshHargaTable();
        showAppModal('Berhasil', 'Data harga ditambahkan.', 'success');
      }catch(err){
        console.error(err);
        showAppModal('Gagal', 'Gagal menambahkan data harga.', 'danger');
      }
    });
    inpHargaBrand.addEventListener('input', ()=>onlyDigits(inpHargaBrand));
    inpHargaYousee.addEventListener('input', ()=>onlyDigits(inpHargaYousee));

    document.getElementById('btnImportExcel').addEventListener('click', () => fileExcel.click());
    fileExcel.addEventListener('change', async (e) => {
      const file = e.target.files?.[0];
      if (!file) return;
      try{
        const {added, skipped} = await (async function importPricesFromExcel(file){
          const buf = await file.arrayBuffer();
          const wb = XLSX.read(buf, { type:'array' });
          const ws = wb.Sheets[wb.SheetNames[0]];
          const rows = XLSX.utils.sheet_to_json(ws, { defval:'', raw: true });
          let added = 0, skipped = 0;

          function normKey(k){ return (k||'').toString().trim().toLowerCase().replace(/\s+|_/g,''); }
          async function ensureTypeExists(name){
            if (!name) return;
            const types = await dbListTypes();
            const exists = types.some(t => t.name.toLowerCase() === name.toLowerCase());
            if (!exists){ try{ await dbAddType(name); }catch(e){} }
          }

          for (const r of rows){
            const map = {}; for (const k of Object.keys(r)) map[normKey(k)] = r[k];
            const kategori    = map['kategori'] ?? '';
            const hargaBrand  = map['hargabrand'] ?? map['harga(brand)'] ?? '';
            const durasi      = map['durasi'] ?? '';
            const p           = map['p'] ?? '';
            const l           = map['l'] ?? '';
            const hargaYousee = map['hargayousee'] ?? map['harga(yousee)'] ?? '';

            if (!kategori){ skipped++; continue; }
            const cleanMoney = v => { if (v == null || v === '') return null; const s = String(v).replace(/\u00A0/g,' ').replace(/[^\d]/g,''); return s ? Number(s) : null; };

            const hBrand = typeof hargaBrand === 'number' ? Math.round(hargaBrand) : cleanMoney(hargaBrand);
            const hY     = typeof hargaYousee === 'number' ? Math.round(hargaYousee) : cleanMoney(hargaYousee);

            try{
              await ensureTypeExists(kategori);
              await dbAddPrice({ kategori: kategori.toString().trim(), hargaBrand: hBrand, durasi: durasi.toString().trim(), p: (p ?? '').toString().trim(), l: (l ?? '').toString().trim(), hargaYousee: hY });
              added++;
            }catch(e){
              console.error('Skip row:', e);
              skipped++;
            }
          }
          return {added, skipped};
        })(file);
        await populateKategoriOptions();
        await populateKategoriOptions();
        await refreshHargaTable();
        showAppModal('Import Selesai', `Berhasil: ${added} baris\nDilewati: ${skipped} baris`, 'success');
      }catch(err){
        console.error(err);
        showAppModal('Gagal Import', 'Gagal mengimpor file Excel. Pastikan format kolom sesuai.', 'danger');
      }finally{
        fileExcel.value = '';
      }
    });

    const btnDeleteAllHarga = document.getElementById('btnDeleteAllHarga');
    btnDeleteAllHarga.addEventListener('click', async () => {
      showAppModal('Hapus Semua Data?', 'Yakin ingin menghapus SEMUA data harga? Tindakan ini tidak bisa dibatalkan!', 'danger', async () => {
          try { 
              await dbClearPrices(); 
              await refreshHargaTable(); 
              showAppModal('Berhasil', 'Semua data harga berhasil dihapus.', 'success');
          }
          catch (err) { console.error(err); showAppModal('Gagal', 'Gagal menghapus semua data harga.', 'danger'); }
      });
    });

    // =========================
    // Router
    // =========================
    function showView(which){
      viewUpload.classList.add('hidden'); 
      viewHistory.classList.add('hidden'); 
      viewSession.classList.add('hidden');
      viewJenis.classList.add('hidden'); 
      viewHarga.classList.add('hidden');

      if (which === 'upload'){
        viewUpload.classList.remove('hidden');
        pageTitle.textContent = 'Auto Harga';

        // pastikan kosong saat kembali ke upload
        resetUploadExtractUI();
      }

      if (which === 'history'){ viewHistory.classList.remove('hidden'); pageTitle.textContent = 'Riwayat Ekstraksi'; }
      if (which === 'session'){ viewSession.classList.remove('hidden'); pageTitle.textContent = 'Riwayat Ekstraksi — Detail'; }
      if (which === 'jenis'){ viewJenis.classList.remove('hidden'); pageTitle.textContent = 'Manajemen Jenis'; }
      if (which === 'harga'){ viewHarga.classList.remove('hidden'); pageTitle.textContent = 'Master Harga'; }
    }
    async function _onRoute(){
      const hash = location.hash || '';
      if (hash.startsWith('#riwayat:')){
        const idPart = hash.split(':')[1] || '';
        const id = idPart.split('?')[0];
        const { lc, rc } = parseHashParams();
        showView('session');
        await loadSession(id, { leftCount: lc, rightCount: rc });
      } else if (hash === '#riwayat'){
        showView('history');
        await refreshHistoryList();
      } else if (hash === '#jenis'){
        showView('jenis');
        await refreshJenisTable();
      } else if (hash === '#harga'){
        showView('harga');
        await populateKategoriOptions();
        await refreshHargaTable();
      } else {
        showView('upload');
      }
      updateActiveMenu();
    }
    function parseHashParams(){
      const h = location.hash || '';
      const qPos = h.indexOf('?');
      if (qPos === -1) return {};
      const search = new URLSearchParams(h.slice(qPos+1));
      const lc = Number(search.get('lc') || '0') || 0;
      const rc = Number(search.get('rc') || '0') || 0;
      return { lc, rc };
    }

    function updateActiveMenu() {
      const links = document.querySelectorAll('#sidebar nav a');
      links.forEach(link => { link.classList.remove('bg-brand-50','text-brand-700','dark:bg-brand-900/30','dark:text-brand-200'); });
      const hash = location.hash || '#';
      let activeSelector = '#sidebar nav a[href="#"]';
      if (hash.startsWith('#riwayat:') || hash === '#riwayat') activeSelector = '#sidebar nav a[href="#riwayat"]';
      else if (hash === '#jenis') activeSelector = '#sidebar nav a[href="#jenis"]';
      else if (hash === '#harga') activeSelector = '#sidebar nav a[href="#harga"]';
      const activeLink = document.querySelector(activeSelector);
      if (activeLink) activeLink.classList.add('bg-brand-50','text-brand-700','dark:bg-brand-900/30','dark:text-brand-200');
    }
    window.addEventListener('hashchange', _onRoute);
    _onRoute();

    // User Profile Population
    (function(){
        try {
            const userStr = localStorage.getItem('currentUser');
            if(userStr) {
                const user = JSON.parse(userStr);
                const userNameEl = document.getElementById('userName');
                if(userNameEl) userNameEl.textContent = user.username || user.name || 'Admin';
            }
        } catch(e){ console.log('User profile population error', e); }
    })();

    // Logout Modal Logic
    function openLogoutModal() {
      const modalLogout = document.getElementById('modalLogout');
      const overlayLogout = document.getElementById('overlayLogout');
      const panelLogout = document.getElementById('panelLogout');
      if(!modalLogout || !overlayLogout || !panelLogout) return;

      modalLogout.classList.remove('hidden');
      requestAnimationFrame(() => {
        overlayLogout.classList.remove('opacity-0');
        panelLogout.classList.remove('scale-95', 'opacity-0');
        panelLogout.classList.add('scale-100', 'opacity-100');
      });
    }
    
    function closeLogoutModal() {
      const modalLogout = document.getElementById('modalLogout');
      const overlayLogout = document.getElementById('overlayLogout');
      const panelLogout = document.getElementById('panelLogout');
      if(!modalLogout || !overlayLogout || !panelLogout) return;

      overlayLogout.classList.add('opacity-0');
      panelLogout.classList.remove('scale-100', 'opacity-100');
      panelLogout.classList.add('scale-95', 'opacity-0');
      setTimeout(() => {
        modalLogout.classList.add('hidden');
      }, 300);
    }

    const performLogout = async () => {
      try {
        const btn = document.getElementById('btnConfirmLogoutAction');
        if(btn) btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        await apiFetch('/logout', { method: 'POST' });
      } catch (err) { console.error('Logout err:', err); }
      window.location.href = '/';
    };

    document.getElementById('btnHeaderLogout')?.addEventListener('click', (e) => { e.preventDefault(); openLogoutModal(); });
    document.getElementById('btnSidebarLogout')?.addEventListener('click', (e) => { e.preventDefault(); openLogoutModal(); });
    
    // Delegation for modal buttons since they render after script
    document.addEventListener('click', (e) => {
        if(e.target.closest('#btnCancelLogoutAction')) closeLogoutModal();
        if(e.target.closest('#btnConfirmLogoutAction')) performLogout();
        if(e.target.id === 'overlayLogout') closeLogoutModal();
    });

    // App Modal Logic
    let appModal, appModalTitle, appModalMessage, appModalIcon, appModalButtons;
    let appModalCallback = null;

    document.addEventListener('DOMContentLoaded', () => {
        appModal = document.getElementById('appModal');
        appModalTitle = document.getElementById('appModalTitle');
        appModalMessage = document.getElementById('appModalMessage');
        appModalIcon = document.getElementById('appModalIcon');
        appModalButtons = document.getElementById('appModalButtons');
    });

    function showAppModal(arg1, arg2 = 'info', arg3 = null, arg4 = null) {
        if(!appModal) return;
        
        // Detect calling pattern from argument types:
        // 2-arg: showAppModal('pesan', 'danger')
        // 3-arg A: showAppModal('Judul', 'pesan', 'danger')       → title, message, type
        // 3-arg B: showAppModal('pesan', 'danger', callback)      → message, type, callback
        // 4-arg:   showAppModal('Judul', 'pesan', 'danger', cb)   → title, message, type, callback
        const VALID_TYPES = ['info','success','danger','error','warning'];
        let message, type, callback, customTitle = null;
        
        if(arg4 !== null) {
            // 4-arg: (title, message, type, callback)
            customTitle = arg1;
            message = arg2;
            type = arg3 || 'danger';
            callback = typeof arg4 === 'function' ? arg4 : null;
        } else if(arg3 !== null && typeof arg3 === 'string' && VALID_TYPES.includes(arg3)) {
            // 3-arg legacy: showAppModal('Berhasil', 'Data disimpan.', 'success')
            customTitle = arg1;
            message = arg2;
            type = arg3;
            callback = null;
        } else if(arg3 !== null && typeof arg3 === 'function') {
            // 3-arg original: showAppModal('Hapus?', 'danger', callback)
            message = arg1;
            type = VALID_TYPES.includes(arg2) ? arg2 : 'info';
            callback = arg3;
        } else {
            // 2-arg: showAppModal('pesan', 'danger')
            message = arg1;
            type = VALID_TYPES.includes(arg2) ? arg2 : 'info';
            callback = null;
        }

        let title = 'Notification';
        let iconHtml = '';
        let iconClass = 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400';

        if(type === 'success') {
            title = 'Berhasil';
            iconClass = 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400';
            iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
        } else if(type === 'danger' || type === 'error') {
            title = 'Peringatan';
            iconClass = 'bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400';
            iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
        } else if(type === 'warning') {
            title = 'Perhatian';
            iconClass = 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400';
            iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
        } else {
            iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
        }

        // Override with custom title if provided via 4-arg pattern
        if(customTitle) title = customTitle;

        if(appModalTitle) appModalTitle.textContent = title;
        if(appModalMessage) appModalMessage.textContent = message;
        if(appModalIcon) {
            appModalIcon.className = `w-16 h-16 rounded-full flex items-center justify-center mb-4 ${iconClass}`;
            appModalIcon.innerHTML = iconHtml;
        }

        // Buttons
        if(appModalButtons) {
            if(callback) {
                appModalCallback = callback;
                appModalButtons.innerHTML = `
                    <button onclick="closeAppModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Batal</button>
                    <button onclick="confirmAppModal()" class="flex-1 px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700 shadow-soft transition-colors shadow-brand-500/20">Ya, Lanjutkan</button>
                `;
            } else {
                appModalCallback = null;
                appModalButtons.innerHTML = `
                    <button onclick="closeAppModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Tutup</button>
                `;
            }
        }

        appModal.classList.remove('hidden');
        // Animate in
        requestAnimationFrame(() => {
            appModal.classList.remove('opacity-0');
            // Assuming first child is the panel
            const panel = appModal.querySelector('div.transform');
            if(panel) {
                panel.classList.remove('scale-95'); 
                panel.classList.add('scale-100');
            }
        });
    }

    function closeAppModal() {
        if(!appModal) return;
        appModal.classList.add('opacity-0');
        const panel = appModal.querySelector('div.transform');
        if(panel){
            panel.classList.remove('scale-100');
            panel.classList.add('scale-95');
        }
        
        setTimeout(() => {
            appModal.classList.add('hidden');
            appModalCallback = null;
        }, 300);
    }

    function confirmAppModal() {
        if(appModalCallback) appModalCallback();
        closeAppModal();
    }

    // OCR helper
    async function ocrPage(pdfPage, scale = 2){
      const viewport = pdfPage.getViewport({ scale });
      const ctx = ocrCanvas.getContext('2d');
      ocrCanvas.width = viewport.width; ocrCanvas.height = viewport.height;
      ctx.clearRect(0, 0, ocrCanvas.width, ocrCanvas.height);
      await pdfPage.render({ canvasContext: ctx, viewport }).promise;
      const { data: { text } } = await Tesseract.recognize(ocrCanvas, 'eng');
      return text;
    }
  </script>
  <!-- App Modal (Card Style) -->
  <div id="appModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-300">
      <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-sm transform scale-95 transition-all duration-300 flex flex-col items-center p-6 text-center relative border border-slate-200 dark:border-slate-800">
          <div id="appModalIcon" class="w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400"></div>
          <h3 id="appModalTitle" class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-2">Notification</h3>
          <p id="appModalMessage" class="text-slate-600 dark:text-slate-400 text-sm mb-6 leading-relaxed">Message goes here...</p>
          <div id="appModalButtons" class="flex gap-3 w-full justify-center">
               <button onclick="closeAppModal()" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Tutup</button>
          </div>
      </div>
  </div>

  <!-- Logout Confirmation Modal -->
  <div id="modalLogout" class="fixed inset-0 z-[60] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background backdrop -->
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity opacity-0" id="overlayLogout"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <!-- Modal panel -->
        <div id="panelLogout" class="relative transform overflow-hidden rounded-lg bg-white dark:bg-slate-900 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-sm scale-95 opacity-0">
          <div class="bg-white dark:bg-slate-900 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30 sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
              </div>
              <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                <h3 class="text-base font-semibold leading-6 text-slate-900 dark:text-slate-100" id="modal-title">Konfirmasi Logout</h3>
                <div class="mt-2">
                  <p class="text-sm text-slate-500 dark:text-slate-400">Apakah Anda yakin ingin keluar dari aplikasi?</p>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-slate-50 dark:bg-slate-800/50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
            <button type="button" id="btnConfirmLogoutAction" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Keluar</button>
            <button type="button" id="btnCancelLogoutAction" class="mt-3 inline-flex w-full justify-center rounded-md bg-white dark:bg-slate-800 px-3 py-2 text-sm font-semibold text-slate-900 dark:text-slate-200 shadow-sm ring-1 ring-inset ring-slate-300 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 sm:mt-0 sm:w-auto">Batal</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- GRADIENT ACCENT -->
  <div class="pointer-events-none fixed bottom-0 left-0 w-full h-32 bg-gradient-to-t from-brand-100/40 via-brand-50/20 to-transparent z-[5]"></div>

</body>
</html>
