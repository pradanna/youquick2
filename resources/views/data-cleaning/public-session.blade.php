<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
  <title>Detail Sesi Ekstraksi (Public Link)</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    try {
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: { sans: ["Inter", "ui-sans-serif", "system-ui"] },
            colors: {
              brand: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' }
            },
            boxShadow: { soft: '0 10px 25px rgba(2,6,23,0.08)' }
          }
        }
      };
    } catch (e) {}
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <!-- Excel export (Opsional, jika ingin aktifkan di public view) -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.min.js"></script>

  <style>
    .glass { backdrop-filter: blur(8px); background: linear-gradient(180deg, rgba(255,255,255,.8), rgba(255,255,255,.75)); }
    .glass-dark { backdrop-filter: blur(8px); background: linear-gradient(180deg, rgba(30,41,59,.65), rgba(15,23,42,.65)); }
    
    table { table-layout: fixed; width: 100%; border-collapse: collapse; }

    #sessionTable td:nth-child(4),
    thead tr th:nth-child(4) {
      width: 460px !important;
      min-width: 460px !important;
      max-width: 460px !important;
      white-space: normal !important;
      word-wrap: break-word !important;
      padding-left: 16px; padding-right: 16px;
    }
    #sessionTable td { padding-left: 14px; padding-right: 14px; }

    .table-clean thead th{ font-weight: 600; letter-spacing: .02em; white-space: nowrap; }
    .table-clean td{ vertical-align: top; }
    .table-clean tr:nth-child(even) td{ background: rgba(148,163,184,.06); }
    .dark .table-clean tr:nth-child(even) td{ background: rgba(30,41,59,.28); }
    .td-center{ text-align:center; }
    .td-money { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .td-muted{ color:#64748b; }
    .dark .td-muted{ color:#94a3b8; }

    .scroll-x-shadow{
      overflow: auto; -webkit-overflow-scrolling: touch;
      mask-image: linear-gradient(to right, transparent 0, black 24px, black calc(100% - 24px), transparent 100%);
    }
  </style>
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100">

  <div class="max-w-[1600px] mx-auto p-6 space-y-6">
    <!-- Header Simple -->
    <!-- Header Simple -->
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 md:mb-8">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 grid place-items-center rounded-2xl bg-brand-600 text-white shadow-soft shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </div>
        <div>
          <h1 class="text-lg md:text-xl font-bold leading-tight text-slate-800 dark:text-slate-100">Detail Sesi Ekstraksi</h1>
          <div class="text-xs md:text-sm text-slate-500 dark:text-slate-400">Public Shared View</div>
        </div>
      </div>
      <!-- Jika ingin tombol export untuk umum -->
      <button id="btnExportClientSession" type="button" class="w-full md:w-auto flex justify-center items-center gap-2 px-6 py-3 md:py-2.5 rounded-xl bg-brand-600 text-white hover:bg-brand-700 shadow-soft font-medium text-sm transition-transform active:scale-95">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Download Excel
      </button>
    </header>

    <!-- Detail Sesi -->
    <section class="space-y-6">
      <div class="rounded-2xl border border-slate-200/80 dark:border-slate-800/70 bg-white dark:bg-slate-900 shadow-soft">
        <div class="p-6 border-b border-slate-200/80 dark:border-slate-800/70 flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 id="sessionTitle" class="text-lg font-semibold">Memuat Data...</h3>
            <div id="sessionMeta" class="text-sm text-slate-500 mt-1"></div>
          </div>
        </div>
        <div class="p-6 scroll-x-shadow">
          <table class="min-w-[1200px] text-sm table-clean">
            <colgroup id="sessionColgroup"></colgroup>
            <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200/60 dark:border-slate-800/60">
              <tr id="sessionHeadRow"></tr>
            </thead>
            <tbody id="sessionTable"></tbody>
          </table>
        </div>
      </div>
    </section>

    <footer class="text-center text-sm text-slate-400 py-6">
      © 2025 Yousee Indonesia
    </footer>
  </div>

  <script>
    // DATA DARI CONTROLLER VIA BLADE
    const SESSION_DATA = @json($sessionData ?? null);

    // --- HELPER FORMAT ---
    const fmtIDR = new Intl.NumberFormat('id-ID', { style:'currency', currency:'IDR', minimumFractionDigits:0, maximumFractionDigits:0 });
    function formatRupiah(n){ if (n == null || isNaN(n)) return ''; return fmtIDR.format(Number(n)); }
    function highlightAddress(addr){
      if (!addr) return '';
      return addr.replace(/\b(RT\s*\d{1,3}|RW\s*\d{1,3}|No\.?\s*\d+)\b/gi,
        '<span class="px-1 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">$1</span>');
    }

    // --- LOGIC UTAMA ---
    const sessionTitle = document.getElementById('sessionTitle');
    const sessionMeta = document.getElementById('sessionMeta');
    const sessionTable = document.getElementById('sessionTable');
    const cg = document.getElementById('sessionColgroup');
    const headRow = document.getElementById('sessionHeadRow');

    function buildSessionColgroup(headers){
      const preset = {
        'No': 50, 'Kota/Kab': 180, 'Media Type': 120, 'Alamat Lokasi': 560,
        'P': 72, 'L': 72, 'V/H': 72, 'Vendor': 150, 'PIC': 120,
        'Cost 1 Bulan': 140, 'Jenis': 160,
        'Harga 2 Minggu': 150, 'Harga 1 Minggu': 150,
        'Harga 1 Bulan': 160, 'Harga 3 Bulan': 160, 'Harga 6 Bulan': 160, 'Harga 1 Tahun': 170,
        'Margin 1 Bulan': 160, 'Margin 3 Bulan': 160, 'Margin 6 Bulan': 160, 'Margin 1 Tahun': 170
      };
      if (!cg) return;
      cg.innerHTML = headers.map(h => `<col style="width:${(preset[h] ?? 140)}px">`).join('');
    }

    // --- RE-IMPLEMENTASI PRICING CALCULATOR (CLIENT SIDE) ---
    // Karena logic hitung harga ada di frontend "auto-harga", kita harus duplikasi
    // atau kita asumsikan data harga SUDAH DI HITUNG? 
    // TAPI: auto-harga menghitung LIVE dari master harga.
    // Jika public user buka, mereka tidak punya akses ke master harga DB private.
    // SOLUSI: Kita asumsikan data yang disimpan di session.rows mungkin belum punya harga final?
    // Oh wait, session controller toFrontendPayload hanya me-dump rows.
    // DI auto-harga, saat loadSession, dia melakukan `calcHargaUntukRow` LAGI.
    // Tapi `calcHargaUntukRow` butuh `dbListPrices` (API private).
    // MASALAH: Public user tidak bisa akses API prices.
    // SOLUSI ALTERNATIF: Apakah kita perlu embed master prices juga di payload?
    // ATAU: Kita hanya tampilkan apa adanya (raw cost) dan MENYEMBUNYIKAN kolom harga jual/margin?
    // User request: "Generate link jd nanti file nya bisa diakses online gk usah di export lg".
    // Biasanya file export berisi HARGA JUAL.
    // Jadi public link HARUS menampilkan harga jual.
    // SAYA AKAN MENYEMATKAN STATIC PRICES KE VIEW (DARI CONTROLLER?)
    // ATAU: Biarkan saja, tp sadari kita tidak bisa hitung ulang.
    // 
    // WAIT: `ExtractionSession` menyimpan `rows`. Apakah `rows` itu menyimpan hasil hitungan?
    // Cek `auto-harga.blade.php`:
    // `extractedRows[idx][field] = val;` -> update raw data.
    // `row.harga1b`, `row.harga1y` disimpan di objek row JS memori.
    // Saat save: `rows: extractedRows`.
    // JADI: Hasil hitungan (harga1b, harga1y, dll) IKUT tersimpan di JSON rows di DB.
    // MAKA: Kita TIDAK PERLU hitung ulang. Kita cukup baca properti `harga1b` dkk dari row.
    // AMAN.

    function renderSession(){
      if (!SESSION_DATA) {
        sessionTitle.textContent = 'Data tidak ditemukan';
        return;
      }
      const s = SESSION_DATA;
      sessionTitle.textContent = `Detail Sesi — ${s.file_name || s.fileName}`;
      sessionMeta.textContent  = `${new Date(s.created_at || s.createdAt).toLocaleString('id-ID')} • ${s.rows.length} baris • ${s.page_range || s.pageRange} Halaman`;

      const lc = Number(s.layout?.leftCount ?? s.left_count ?? 0) || 0;
      const rc = Number(s.layout?.rightCount ?? s.right_count ?? 0) || 0;

      // Header dinamis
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
      headRow.innerHTML = headers.map(h => {
        const align = (h === 'Alamat Lokasi') ? 'text-left' : 'text-center';
        return `<th class="${align} px-3 py-2">${h}</th>`;
      }).join('');

      const cellMoney = v => v!=null ? formatRupiah(v) : '<span class="td-muted">—</span>';

      sessionTable.innerHTML = (s.rows||[]).map((row, idx) => {
        // AMBIL NILAI YANG SUDAH TERHITUNG DARI SAVED JSON
        // (Asumsi saat save, property harga1b dkk sudah attach di row object)
        
        const harga1  = row.harga1b ?? null;
        // Jika tidak ada di row, kita coba hitung fallback sederhana jika cost ada?
        // Tidak, kalau master berubah, harga masa lalu harusnya tetap.
        // Jadi pakai data statis yg tersimpan adalah best practice untuk history.
        
        const harga3  = (harga1!=null) ? (harga1 * 3) : null;
        const harga6  = (harga1!=null) ? (harga1 * 6) : null;
        const harga1y = (row.harga1y != null) ? Number(row.harga1y)
                      : (rc >= 3 && harga1 != null ? (harga1 * 12) : null);

        const cost   = row.cost ?? null;
        
        // Margin hitung on-the-fly gpp, atau dari saved juga boleh.
        // row.margin1b biasanya ada.
        const margin1 = row.margin1b ?? ((harga1!=null && cost!=null) ? (harga1 - cost) : null);
        const m3      = (rc>=1 && cost!=null && harga3!=null)  ? (harga3  - (cost*3))  : null;
        const m6      = (rc>=2 && cost!=null && harga6!=null)  ? (harga6  - (cost*6))  : null;
        const m1y     = (rc>=3 && cost!=null && harga1y!=null) ? (harga1y - (cost*12)) : null;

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

        return `<tr class="border-b border-gray-100 dark:border-slate-800/60 hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">${cells.join('')}</tr>`;
      }).join('');
    }

    renderSession();

    // === EXPORT EXCEL (OPSIONAL, COPY PASTE DARI AUTO-HARGA TAPI SIMPLIFIED) ===
    document.getElementById('btnExportClientSession')?.addEventListener('click', async () => {
      if (!SESSION_DATA || !(SESSION_DATA.rows||[]).length) return;
      
      const s = SESSION_DATA;
      const lc = Number(s.layout?.leftCount ?? s.left_count ?? 0) || 0;
      const rc = Number(s.layout?.rightCount ?? s.right_count ?? 0) || 0;
      const rows = s.rows || [];

      // Header tanpa COST/MARGIN
      const header = ['No','Kota/Kab','Media Type','Alamat Lokasi','P','L','V/H','Vendor','PIC','Jenis'];
      if (lc >= 1) header.push('Harga 2 Minggu');
      if (lc >= 2) header.push('Harga 1 Minggu');
      header.push('Harga 1 Bulan');
      if (rc >= 1) header.push('Harga 3 Bulan');
      if (rc >= 2) header.push('Harga 6 Bulan');
      if (rc >= 3) header.push('Harga 1 Tahun');
      header.push('Keterangan');

      const body = rows.map((r, i) => {
        const harga1  = r.harga1b ?? null; // Pakai yang tersimpan
        const harga3  = (harga1 != null) ? (harga1 * 3) : null;
        const harga6  = (harga1 != null) ? (harga1 * 6) : null;
        const harga1y = (r.harga1y != null) ? Number(r.harga1y) : (rc >= 3 && harga1 != null ? (harga1 * 12) : null);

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
        base.push('Available');
        return base;
      });

      const ws = XLSX.utils.aoa_to_sheet([header, ...body]);
      
      // Auto width simple
      const wscols = header.map(h => ({wch: h.length + 5}));
      wscols[3] = {wch: 50}; // Alamat
      ws['!cols'] = wscols;

      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Data Public");
      XLSX.writeFile(wb, `DataKlien_${s.file_name || 'export'}.xlsx`);
    });

  </script>
</body>
</html>
