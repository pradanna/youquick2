<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Data Cleaning</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        :root {
            --ring: #3b82f6
        }

        html,
        body {
            height: 100%
        }

        body {
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto;
            background: #f8fafc;
            color: #0f172a
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 1rem;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .05)
        }

        .chip {
            border: 1px solid #e5e7eb;
            border-radius: 9999px;
            padding: .45rem .9rem;
            font-size: .85rem
        }

        .log {
            border-radius: .8rem;
            padding: .6rem .8rem;
            font-size: .85rem;
            display: flex;
            align-items: flex-start;
            gap: .5rem
        }

        .log.loading {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe
        }

        .log.ok {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0
        }

        .log.warn {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a
        }

        .log.err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid #bfdbfe;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            flex: none;
            margin-top: 2px
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        th,
        td {
            border-bottom: 1px solid #eef2ff
        }

        select.statusSel {
            border: 1px solid #e5e7eb;
            border-radius: .5rem;
            padding: .25rem .5rem;
            min-width: 160px;
            background: #fff;
            color: #111
        }

        /* Biru : dapat nomor wa PIC */
        .status-wa-pic {
            background: #dbeafe !important;
            color: #1e40af !important
        }

        /* Merah :No tidak dpt dihubungi */
        .status-fail {
            background: #fee2e2 !important;
            color: #991b1b !important
        }

        /* Orange : Dapat Email */
        .status-email {
            background: #ffedd5 !important;
            color: #9a3412 !important
        }

        /* Ungu  Kirim Hard File */
        .status-hardfile {
            background: #f3e8ff !important;
            color: #6b21a8 !important
        }

        /* Hijau : Deal */
        .status-deal {
            background: #dcfce7 !important;
            color: #166534 !important
        }

        /* Kuning : dapat No wa admin */
        .status-wa-admin {
            background: #fef9c3 !important;
            color: #854d0e !important
        }

        td.editing {
            outline: 2px solid #60a5fa;
            background: #eff6ff
        }

        input.cell-editor,
        input.cell-date {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #94a3b8;
            border-radius: .5rem;
            padding: .25rem .5rem;
            font: inherit;
            background: #fff
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .75rem
        }

        .brand .box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #ecfeff;
            color: #06b6d4;
            display: grid;
            place-items: center;
            font-weight: 800
        }

        .toolbar {
            display: flex;
            gap: .5rem;
            flex-wrap: wrap;
            align-items: center
        }

        .toolbar-right {
            margin-left: auto
        }

        .badge {
            font-size: .72rem;
            border: 1px solid #e5e7eb;
            border-radius: 9999px;
            padding: .2rem .55rem;
            background: #fff;
            color: #334155
        }

        .err-text {
            color: #b91c1c;
            font-size: .85rem
        }

        /* Sticky Columns */
        .sticky-left {
            position: sticky;
            left: 0;
            z-index: 20;
            background: inherit;
        }

        .sticky-col-2 {
            position: sticky;
            left: 40px;
            z-index: 20;
            background: inherit;
        }

        .sticky-col-3 {
            position: sticky;
            left: 90px;
            z-index: 20;
            background: inherit;
            border-right: 2px solid #e2e8f0;
        }

        /* Ensure Header background is opaque */
        thead th.sticky-left,
        thead th.sticky-col-2,
        thead th.sticky-col-3 {
            z-index: 30;
            background-color: #f1f5f9;
        }

        /* Ensure Body background is opaque (white/slate-50) */
        tbody tr td.sticky-left,
        tbody tr td.sticky-col-2,
        tbody tr td.sticky-col-3 {
            background-color: #ffffff;
        }

        tbody tr:nth-child(even) td.sticky-left,
        tbody tr:nth-child(even) td.sticky-col-2,
        tbody tr:nth-child(even) td.sticky-col-3 {
            background-color: #f8fafc;
        }
    </style>
</head>

<body>

    <!-- ============ GLOBAL HEADER ============ -->
    <header class="sticky top-0 z-40 bg-white/75 backdrop-blur border-b">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="brand">
                <div class="box">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" width="24"
                        height="24">
                        <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" />
                        <path d="M19 2L20.2 5.8L24 7L20.2 8.2L19 12L17.8 8.2L14 7L17.8 5.8L19 2Z" />
                    </svg>
                </div>
                <div>
                    <div class="font-extrabold text-sm md:text-lg">Data Cleaning</div>
                </div>
            </div>

            <!-- NAV TABS (Admin Only) -->
            <div id="adminNav" class="hidden flex gap-4 ml-8">
                <button onclick="show('#pageAdmin')"
                    class="text-sm font-semibold text-slate-600 hover:text-blue-600">Data</button>
                <button onclick="show('#pageReport')"
                    class="text-sm font-semibold text-slate-600 hover:text-blue-600">Laporan</button>
            </div>

            <div id="userProfileContainer" class="hidden flex items-center gap-3 ml-auto">
                <button id="btnLogout"
                    class="h-11 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-600 transition-colors shadow-sm flex items-center">
                    <span class="hidden md:inline">Logout</span>
                    <svg class="md:hidden w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- ============ PAGES ============ -->
    <main class="max-w-7xl mx-auto p-3 md:p-6 relative z-10">

        <!-- ===== LOGIN PAGE ===== -->
        <!-- ===== LOGIN PAGE (REMOVED) ===== -->
        <!-- Redirect handled in JS -->

        <!-- ===== ADMIN PAGE ===== -->
        <section id="pageAdmin" class="hidden">
            <!-- Dashboard cards -->
            <div class="grid md:grid-cols-3 gap-4 mb-6">
                <div class="card p-5">
                    <div class="text-slate-500 text-sm">Total Data</div>
                    <div id="statTotal" class="text-3xl font-extrabold mt-1">0</div>
                </div>
                <div class="card p-5">
                    <div class="text-slate-500 text-sm">Total Deal</div>
                    <div id="statDeal" class="text-3xl font-extrabold mt-1 text-emerald-600">0</div>
                </div>
                <div class="card p-5">
                    <div class="text-slate-500 text-sm">Telemarketing Aktif</div>
                    <div id="statTele" class="text-3xl font-extrabold mt-1 text-blue-600">0</div>
                </div>
            </div>

            <!-- Top list per Tele -->
            <div class="card p-5 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xl font-bold">Deal per Telemarketing</div>
                        <div class="text-slate-500 text-sm">Diambil dari database</div>
                    </div>
                    <button id="btnRefreshStats" class="chip hover:bg-slate-100">Refresh</button>
                </div>
                <div id="teleList" class="mt-4 grid md:grid-cols-3 gap-3"></div>
            </div>

            <!-- Upload & Cleaning -->
            <section class="card p-5 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="text-xl font-bold">Upload Data Scraping</div>
                        <p class="text-slate-500 text-sm">Dukungan: .xlsx, .xls, .csv (Instant Data Scraper / GMaps)</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <input id="fileInput" type="file" accept=".xlsx,.xls,.csv"
                            class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0 file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                        <button id="btnProcess"
                            class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 flex items-center gap-2 whitespace-nowrap">
                            <span class="spinner" id="spinProcess" style="display:none"></span> Proses Data
                        </button>
                        <button id="btnImport"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 flex items-center gap-2 whitespace-nowrap"
                            title="Import Data Excel Matang">
                            <span class="spinner" id="spinImport" style="display:none"></span> Import
                        </button>
                    </div>
                </div>

                <!-- Progress + Log -->
                <div id="progressWrap" class="mt-4 hidden">
                    <div class="flex items-center justify-between mb-2">
                        <span id="statusText" class="text-sm font-semibold">Memproses...</span>
                        <span id="progressText" class="text-sm text-slate-500">0%</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div id="progressBar" class="h-2 bg-blue-600 rounded-full transition-all" style="width:0%">
                        </div>
                    </div>
                    <div class="mt-4 grid md:grid-cols-2 gap-3" id="logArea"></div>
                </div>
                <div id="progressBar" class="h-2 bg-indigo-600 rounded-full transition-all" style="width:0%"></div>
                </div>
                <div class="mt-4 grid md:grid-cols-2 gap-3" id="logArea"></div>
                </div>

            </section>

            <!-- Toolbar + Save-to-System -->
            <section class="mb-3 flex flex-col md:flex-row items-center gap-2 flex-wrap">
                <div class="toolbar grid grid-cols-2 md:flex gap-2 w-full md:w-auto">
                    <input id="searchInput" placeholder="Cari perusahaan / kota..."
                        class="col-span-2 md:col-span-1 px-3 py-2 border rounded-lg text-sm w-full md:w-64" />
                    <select id="ketFilter" class="px-3 py-2 border rounded-lg text-sm w-full">
                        <option value="">Semua Keterangan</option>
                        <option>Deal</option>
                        <option>Dapat Nomor WA PIC</option>
                        <option>Dapat Nomor WA Admin</option>
                        <option>Dapat Email</option>
                        <option>Kirim Berkas Hardfile</option>
                        <option>Tidak dapat dihubungi</option>
                    </select>
                    <select id="provFilter" class="px-3 py-2 border rounded-lg text-sm w-full">
                        <option value="">Semua Provinsi</option>
                    </select>
                    <select id="typeFilter" class="px-3 py-2 border rounded-lg text-sm w-full">
                        <option value="">Semua Produk Type</option>
                    </select>

                </div>
                <div class="toolbar-right flex flex-wrap gap-2 justify-end w-full md:w-auto">
                    <span id="countInfo" class="text-sm text-slate-500 self-center hidden md:inline"></span>
                    <button id="btnBulkDelete"
                        class="px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 hidden mr-2">
                        Hapus (0)
                    </button>
                    <button id="btnSaveToSystem"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 hidden">
                        Simpan Data
                    </button>
                    <button id="btnExportCSV" class="chip hover:bg-slate-100 bg-white shadow-sm">Export CSV</button>
                    <button id="btnExportXLSX" class="chip hover:bg-slate-100 bg-white shadow-sm">Export XLSX</button>
                </div>
            </section>

            <!-- Table -->
            <section class="card p-0 overflow-hidden">
                <div class="p-4 border-b bg-slate-50 flex items-center justify-between">
                    <div class="text-xs text-slate-400">Tabel kerja Admin (hasil cleaning)</div>
                    <span id="countInfoMobile" class="text-xs text-slate-500 md:hidden"></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[1500px] text-sm" id="dataTable">
                        <thead class="bg-slate-100 sticky top-0 z-30 shadow-sm">
                            <tr>
                                <th class="px-3 py-2 text-center w-[40px] sticky-left">
                                    <input type="checkbox" id="checkAll"
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                </th>
                                <th class="px-3 py-2 text-left w-[50px] sticky-col-2">AKSI</th>
                                <th class="px-3 py-2 text-left whitespace-nowrap sticky-col-3">NO</th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="KETERANGAN">
                                    <div class="flex items-center gap-1">KETERANGAN <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="KOTA">
                                    <div class="flex items-center gap-1">KOTA <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="COMPANY NAME">
                                    <div class="flex items-center gap-1">COMPANY NAME <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="PRODUK TYPE">
                                    <div class="flex items-center gap-1">PRODUK TYPE <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="ADRESS">
                                    <div class="flex items-center gap-1">ADRESS <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="PHONE NUMBER">
                                    <div class="flex items-center gap-1">PHONE NUMBER <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="EMAIL">
                                    <div class="flex items-center gap-1">EMAIL <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="WEBSITE">
                                    <div class="flex items-center gap-1">WEBSITE <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="SOCIAL MEDIA">
                                    <div class="flex items-center gap-1">SOCIAL MEDIA <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="PIC">
                                    <div class="flex items-center gap-1">PIC Tele. <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="KONTAK">
                                    <div class="flex items-center gap-1">KONTAK <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="TGL CALL">
                                    <div class="flex items-center gap-1">TGL CALL <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="STATUS/KETERANGAN">
                                    <div class="flex items-center gap-1">STATUS <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="PIC (Internal)">
                                    <div class="flex items-center gap-1">PIC Foll Up <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="FOLL UP">
                                    <div class="flex items-center gap-1">FOLL UP <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="VISIT">
                                    <div class="flex items-center gap-1">VISIT <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="PENAWARAN">
                                    <div class="flex items-center gap-1">PENAWARAN <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                                <th class="px-3 py-2 text-left cursor-pointer hover:bg-slate-200 select-none group whitespace-nowrap"
                                    data-sort="DEALING">
                                    <div class="flex items-center gap-1">DEALING <span
                                            class="text-[10px] text-slate-400 group-hover:text-slate-600">⇵</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="tbody"></tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- ===== TELE PAGE ===== -->
        <section id="pageTele" class="hidden">

            <div class="card p-5 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xl font-bold">Workspace Telemarketing</div>
                        <div class="text-slate-500 text-sm">Edit data dari sistem (hasil upload admin). Gunakan filter.
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <!-- AUTO SAVE ACTIVE (Button Hidden) -->
                    <div id="saveIndicator"
                        class="text-xs font-bold text-green-600 border border-green-200 bg-green-50 px-3 py-2 rounded-lg hidden">
                        ✓ Auto Save Active
                    </div>
                    <button id="btnTeleSave"
                        class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 hidden">Simpan
                        Data</button>
                </div>
            </div>
            </div>

            <!-- Toolbar -->
            <section class="mb-3 flex items-center gap-2 flex-wrap">
                <input id="teleSearch" placeholder="Cari perusahaan / kota..."
                    class="px-3 py-2 border rounded-lg text-sm w-64 max-w-full" />
                <select id="teleKetFilter" class="px-3 py-2 border rounded-lg text-sm">
                    <option value="">Semua Keterangan</option>
                    <option>Deal</option>
                    <option>Dapat Nomor WA PIC</option>
                    <option>Dapat Nomor WA Admin</option>
                    <option>Dapat Email</option>
                    <option>Kirim Berkas Hardfile</option>
                    <option>Tidak dapat dihubungi</option>
                </select>
                <select id="teleProvFilter" class="px-3 py-2 border rounded-lg text-sm">
                    <option value="">Semua Provinsi</option>
                </select>
                <select id="teleTypeFilter" class="px-3 py-2 border rounded-lg text-sm">
                    <option value="">Semua Produk Type</option>
                </select>
                <span id="teleCount" class="text-sm text-slate-500 self-center"></span>
                <span class="badge">Sumber: Database</span>
            </section>

            <!-- Table -->
            <section class="card p-0 overflow-hidden">
                <div class="p-4 border-b bg-slate-50 flex items-center justify-between">
                    <div class="text-xs text-slate-400">Tabel kerja Telemarketing</div>
                </div>
                <div class="overflow-auto">
                    <table class="min-w-full text-sm" id="teleTable">
                        <thead class="bg-slate-100 sticky top-0">
                            <tr>
                                <th class="px-3 py-2 text-left">NO</th>
                                <th class="px-3 py-2 text-left">KETERANGAN</th>
                                <th class="px-3 py-2 text-left">KOTA</th>
                                <th class="px-3 py-2 text-left">COMPANY NAME</th>
                                <th class="px-3 py-2 text-left">PRODUK TYPE</th>
                                <th class="px-3 py-2 text-left">ADRESS</th>
                                <th class="px-3 py-2 text-left">PHONE NUMBER</th>
                                <th class="px-3 py-2 text-left">EMAIL</th>
                                <th class="px-3 py-2 text-left">WEBSITE</th>
                                <th class="px-3 py-2 text-left">SOCIAL MEDIA</th>
                                <th class="px-3 py-2 text-left">PIC Tele.</th>
                                <th class="px-3 py-2 text-left">KONTAK</th>
                                <th class="px-3 py-2 text-left">TGL CALL</th>
                                <th class="px-3 py-2 text-left">STATUS/KETERANGAN</th>
                                <th class="px-3 py-2 text-left">PIC Foll Up</th>
                                <th class="px-3 py-2 text-left">FOLL UP</th>
                                <th class="px-3 py-2 text-left">VISIT</th>
                                <th class="px-3 py-2 text-left">PENAWARAN</th>
                                <th class="px-3 py-2 text-left">DEALING</th>
                            </tr>
                        </thead>
                        <tbody id="teleTbody"></tbody>
                    </table>
                </div>
            </section>
        </section>



        <!-- ===== REPORT PAGE (New) ===== -->
        <section id="pageReport" class="hidden">
            <div class="card p-5 mb-6">
                <h2 class="text-xl font-bold mb-2">Laporan Telemarketing</h2>
                <p class="text-slate-500 text-sm mb-4">Rekap hasil kerja harian berdasarkan Tgl Call dan PIC.</p>
                <div class="flex gap-4">
                    <button id="btnRefreshReport"
                        class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Refresh Laporan</button>
                    <button id="btnExportReport"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 hidden">Export
                        Excel</button>
                </div>
            </div>

            <!-- Report Content -->
            <div id="reportContent" class="space-y-6"></div>
        </section>

    </main>

    <!-- ============ SCRIPTS ============ -->
    <script>
        // ===== helpers =====
        const $ = s => document.querySelector(s);
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const api = (url, opts = {}) => fetch(url, {
            method: opts.method || 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                ...(opts.headers || {})
            },
            body: opts.body ? JSON.stringify(opts.body) : undefined,
            credentials: 'same-origin'
        }).then(async r => {
            if (!r.ok) {
                const t = await r.text();
                throw new Error(t || r.status);
            }
            return r.json();
        });

        const show = id => {
            ['#pageAdmin', '#pageTele', '#pageReport'].forEach(sel => {
                const el = $(sel);
                if (el) el.classList.add('hidden');
            });
            const target = $(id);
            if (target) target.classList.remove('hidden');
        };
        const whoami = $('#whoami'),
            btnLogout = $('#btnLogout'),
            loginErr = $('#loginErr');
        const userProfileContainer = $('#userProfileContainer');
        const userRole = $('#userRole');

        let currentUser = null;

        function setUser(user) {
            currentUser = user;
            if (user) {
                if (userProfileContainer) userProfileContainer.classList.remove('hidden');
            } else {
                if (userProfileContainer) userProfileContainer.classList.add('hidden');
            }
        }

        btnLogout.onclick = async () => {
            try {
                await api('/logout', {
                    method: 'POST'
                });
            } catch (e) {}
            window.location.href = '/';
        };

        // ===== LOGIN =====
        // ===== LOGIN (REMOVED) =====
        // if($('#btnLogin')) { ... } but usage is deprecated.

        // Fallback: If btnLogin exists (for legacy HTML), you can keep it?
        // No, I am removing it to prevent errors since I removed HTML.

        // (Handler has been removed)

        // ====== ADMIN: DASHBOARD STATS (DB) ======
        async function refreshAdminStats() {
            try {
                const s = await api('/leads/stats');
                $('#statTotal').textContent = s.total ?? 0;
                $('#statDeal').textContent = s.deal ?? 0;
                const wrap = $('#teleList');
                wrap.innerHTML = '';
                const byTele = s.by_tele || [];
                $('#statTele').textContent = byTele.filter(x => x.telemarketing_name && x.telemarketing_name !== '-')
                    .length;
                byTele.sort((a, b) => (b.c || 0) - (a.c || 0)).forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'border rounded-xl p-4';
                    div.innerHTML = `<div class="font-bold">${item.telemarketing_name || '—'}</div>
                           <div class="text-slate-500 text-sm">Deal: ${item.c}</div>`;
                    wrap.appendChild(div);
                });
            } catch (e) {
                /* silent */ }
        }
        $('#btnRefreshStats').onclick = refreshAdminStats;

        /* ===========================
           CLEANING ENGINE (Admin)
        ============================ */
        const MASTER_COLS = [
            "NO", "KOTA", "COMPANY NAME", "PRODUK TYPE", "ADRESS", "PHONE NUMBER", "EMAIL",
            "WEBSITE", "SOCIAL MEDIA", "PIC", "KONTAK", "TGL CALL", "STATUS/KETERANGAN",
            "PIC (Internal)", "FOLL UP", "VISIT", "PENAWARAN", "DEALING"
        ];
        let cleanRows = [];

        // UI helpers
        const logArea = $('#logArea'),
            progressBar = $('#progressBar'),
            progressText = $('#progressText'),
            fileInput = $('#fileInput');
        const statusEl = $('#statusText');
        let dotsTimer = null;
        const sleep = (ms) => new Promise(r => setTimeout(r, ms));
        const SLOW_MODE = true;
        const SLOW = {
            afterUpload: 700,
            parse: 900,
            pick: 700,
            extract: 900,
            detect: 800,
            mapBatch: 140,
            dedup: 800,
            final: 500
        };
        async function maybeWait(ms) {
            if (SLOW_MODE) await sleep(ms);
        }

        function setStatus(text, animate = true) {
            if (!statusEl) return;
            if (dotsTimer) {
                clearInterval(dotsTimer);
                dotsTimer = null;
            }
            statusEl.textContent = text || '';
            if (animate) {
                let dots = 0;
                dotsTimer = setInterval(() => {
                    dots = (dots + 1) % 4;
                    statusEl.textContent = text + '.'.repeat(dots);
                }, 450);
            }
        }

        function stopStatus() {
            if (dotsTimer) {
                clearInterval(dotsTimer);
                dotsTimer = null;
            }
        }

        function setProgress(p) {
            progressBar.style.width = p + '%';
            progressText.textContent = p + '%';
        }

        function startStep(msg) {
            const div = document.createElement('div');
            div.className = 'log loading';
            div.innerHTML = `<span class="spinner"></span><div>${msg}</div>`;
            logArea.appendChild(div);
            const finish = (type = 'ok', doneMsg = null) => {
                div.classList.remove('loading', 'ok', 'warn', 'err');
                div.classList.add(type);
                div.innerHTML = (type === 'ok' ? '✅ ' : '') + (type === 'warn' ? '⚠️ ' : '') + (type === 'err' ? '⛔ ' :
                    '') + (doneMsg || msg);
            };
            return finish;
        }

        function exportCSV(rows) {
            const header = MASTER_COLS.join(',');
            const lines = rows.map(r => MASTER_COLS.map(h => {
                const v = (r[h] ?? '').toString().replace(/"/g, '"');
                return /[",\n]/.test(v) ? `"${v}"` : v;
            }).join(','));
            const blob = new Blob([
                [header, ...lines].join('\n')
            ], {
                type: 'text/csv;charset=utf-8;'
            });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'data-cleaned.csv';
            a.click();
        }

        function exportXLSX(rows) {
            const ws = XLSX.utils.json_to_sheet(rows, {
                header: MASTER_COLS
            });
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Cleaned');
            XLSX.writeFile(wb, 'data-cleaned.xlsx');
        }
        $('#btnExportCSV').onclick = () => cleanRows.length ? exportCSV(cleanRows) : alert('Belum ada data.');
        $('#btnExportXLSX').onclick = () => cleanRows.length ? exportXLSX(cleanRows) : alert('Belum ada data.');

        function ucwords(str) {
            return (str || '').toLowerCase().split(' ').map(s => s ? s[0].toUpperCase() + s.slice(1) : '').join(' ');
        }
        const CITY_LIST = ['jakarta', 'surabaya', 'bandung', 'semarang', 'yogyakarta', 'jogja', 'solo', 'depok',
            'tangerang', 'bekasi', 'malang', 'denpasar', 'bogor', 'makassar', 'medan', 'palembang', 'sidoarjo', 'gresik'
        ];

        function guessCityFromText(...texts) {
            const t = texts.filter(Boolean).join(' ').toLowerCase();
            for (const c of CITY_LIST) {
                if (t.includes(c)) return ucwords(c === 'jogja' ? 'yogyakarta' : c);
            }
            return '';
        }

        function isTokenish(s) {
            return /^[A-Za-z0-9]{3,12}$/.test(String(s || '').trim());
        }

        function isWeirdHeaderRow(row) {
            if (!row || !row.length) return false;
            let score = 0,
                total = 0;
            for (const c of row) {
                const v = String(c || '').toLowerCase();
                if (!v) continue;
                total++;
                if (isTokenish(v) || v.includes('href') || v.includes('src') || v.includes('gps') || v.includes('ah5ghc'))
                    score++;
            }
            return total > 0 && (score / total) >= 0.5;
        }

        function looksLikeGMapsMatrix(matrix) {
            if (!matrix || !matrix.length) return false;
            const probe = matrix.slice(0, 4).flat();
            return probe.some(v => typeof v === 'string' && v.includes('https://www.google.com/maps/place'));
        }

        function sheetToMatrix(ws) {
            const ref = ws['!ref'];
            if (!ref) return [];
            const range = XLSX.utils.decode_range(ref);
            const rows = [];
            for (let R = range.s.r; R <= range.e.r; ++R) {
                const row = [];
                for (let C = range.s.c; C <= range.e.c; ++C) {
                    const addr = XLSX.utils.encode_cell({
                        r: R,
                        c: C
                    });
                    const cell = ws[addr];
                    row.push(cell ? (cell.w ?? cell.v ?? '') : '');
                }
                rows.push(row);
            }
            return rows;
        }

        // WEBSITE pick
        const SOCIAL_HOSTS = new Set(['facebook.com', 'm.facebook.com', 'fb.com', 'instagram.com', 'twitter.com', 'x.com',
            'tiktok.com', 'linkedin.com', 'wa.me', 'youtube.com', 'youtu.be', 'linktr.ee', 'shopee.co.id',
            'tokopedia.com'
        ]);
        const BAD_WEBSITE_HOSTS = new Set(['google.com', 'www.google.com', 'maps.google.com', 'g.page', 'goo.gl']);

        function ensureHttp(u) {
            if (!u) return '';
            return /^https?:\/\//i.test(u) ? u : 'http://' + u;
        }

        function rootify(u) {
            try {
                const url = new URL(ensureHttp(u));
                return url.protocol + '//' + url.hostname;
            } catch {
                return '';
            }
        }

        function isLikelyWebsite(u) {
            try {
                const url = new URL(ensureHttp(u)),
                    host = url.hostname.toLowerCase();
                if (BAD_WEBSITE_HOSTS.has(host)) return false;
                if ([...SOCIAL_HOSTS].some(h => host.endsWith(h))) return false;
                return /\.[a-z]{2,}$/i.test(host);
            } catch {
                return false;
            }
        }

        function extractUrls(text) {
            const s = String(text || '');
            const rx = /\b((?:https?:\/\/)?(?:[a-z0-9\-]+\.)+[a-z]{2,}(?:\/[^\s"']*)?)/ig;
            const out = [];
            let m;
            while ((m = rx.exec(s))) {
                out.push(m[1]);
            }
            return out;
        }

        function pickWebsiteFromRow(cells) {
            const candidates = [];
            for (const c of cells) {
                extractUrls(String(c || '')).forEach(u => candidates.push(u));
            }
            for (const u of candidates) {
                if (isLikelyWebsite(u)) return rootify(u);
            }
            return '';
        }
        // PHONE pick
        function normalizePhone(num) {
            let s = String(num || '').replace(/[^\d+]/g, '');
            if (s.startsWith('+62')) s = '0' + s.slice(3);
            else if (s.startsWith('62')) s = '0' + s.slice(2);
            else if (s.startsWith('8')) s = '0' + s;
            return s;
        }

        function looksLikePhone(num) {
            const s = normalizePhone(num);
            return /^0\d{8,14}$/.test(s);
        }

        function extractPhonesFromText(text) {
            const s = String(text || '');
            const out = new Set();
            const patterns = [/\btel:\s*([+\d][\d\s().\-]+)/ig, /\bwa\.me\/(\d{9,15})/ig, /(\+?\d[\d\s().\-]{7,}\d)/ig];
            for (const rx of patterns) {
                let m;
                while ((m = rx.exec(s))) {
                    const raw = m[1] || m[0];
                    const n = normalizePhone(raw);
                    if (looksLikePhone(n)) out.add(n);
                }
            }
            return Array.from(out);
        }

        function pickPhoneFromRow(cells) {
            const bag = new Set();
            for (const c of cells) {
                extractPhonesFromText(c).forEach(n => bag.add(n));
            }
            const fixed = Array.from(bag).find(n => /^0[2-5]\d{7,13}$/.test(n));
            if (fixed) return fixed;
            const mobile = Array.from(bag).find(n => /^08\d{7,13}$/.test(n));
            return mobile || (Array.from(bag)[0] || '');
        }

        // Mapper (Gmaps positional)
        function mapGMapsArrayToMaster(cells, idx) {
            const href = (cells[0] || '').toString().trim();
            const name = (cells[1] || '').toString().trim();
            const catRaw = (cells[4] || cells[5] || '').toString().trim();
            const addrCand = [cells[7], cells[8], cells[6], cells[9]].map(x => (x || '').toString());
            const address = addrCand.find(s =>
                /jl\.|jalan|no\.|rt|rw|ruko|residences|boulevard|mansion|blok|gwalk|mall|plaza|kav|lt\./i.test(s)) || '';
            const kota = guessCityFromText(address, name, href);
            const website = pickWebsiteFromRow(cells);
            const phone = pickPhoneFromRow(cells);
            return {
                "NO": idx + 1,
                "KOTA": kota,
                "COMPANY NAME": name,
                "PRODUK TYPE": (catRaw || '').toUpperCase(),
                "ADRESS": address,
                "PHONE NUMBER": phone,
                "EMAIL": "",
                "WEBSITE": website,
                "SOCIAL MEDIA": "",
                "PIC": "",
                "KONTAK": "",
                "TGL CALL": "",
                "STATUS/KETERANGAN": "",
                "PIC (Internal)": "",
                "FOLL UP": "",
                "VISIT": "",
                "PENAWARAN": "",
                "DEALING": ""
            };
        }

        function dedup(rows) {
            const seen = new Set();
            const out = [];
            for (const r of rows) {
                const key = [r["COMPANY NAME"] || '', r["ADRESS"] || '', r["KOTA"] || ''].join('|').toLowerCase();
                if (!seen.has(key)) {
                    seen.add(key);
                    out.push(r);
                }
            }
            out.forEach((r, i) => r["NO"] = i + 1);
            return out;
        }

        function fillEmptyCity(rows) {
            const freq = {};
            for (const r of rows) {
                const k = (r["KOTA"] || '').trim();
                if (k) freq[k] = (freq[k] || 0) + 1;
            }
            let domCity = '',
                domCount = 0;
            for (const [k, v] of Object.entries(freq)) {
                if (v > domCount) {
                    domCity = k;
                    domCount = v;
                }
            }
            rows.forEach(r => {
                if (!r["KOTA"]) r["KOTA"] = guessCityFromText(r["ADRESS"], r["COMPANY NAME"]) || domCity || '';
            });
            return rows;
        }

        // ====== Province Enrichment ======
        const CITY_TO_PROV = {
            "Jakarta": "DKI Jakarta",
            "Surabaya": "Jawa Timur",
            "Sidoarjo": "Jawa Timur",
            "Gresik": "Jawa Timur",
            "Malang": "Jawa Timur",
            "Bandung": "Jawa Barat",
            "Bekasi": "Jawa Barat",
            "Bogor": "Jawa Barat",
            "Depok": "Jawa Barat",
            "Tangerang": "Banten",
            "Semarang": "Jawa Tengah",
            "Solo": "Jawa Tengah",
            "Yogyakarta": "DI Yogyakarta",
            "Denpasar": "Bali",
            "Makassar": "Sulawesi Selatan",
            "Medan": "Sumatera Utara",
            "Palembang": "Sumatera Selatan"
        };
        const PROV_NAMES = ["DKI Jakarta", "Banten", "Jawa Barat", "Jawa Tengah", "DI Yogyakarta", "Jawa Timur", "Bali",
            "Sumatera Utara", "Sumatera Selatan", "Sulawesi Selatan"
        ];

        function guessProvinceFromAddress(addr) {
            const a = String(addr || '').toLowerCase();
            for (const p of PROV_NAMES) {
                if (a.includes(p.toLowerCase())) return p;
            }
            return "";
        }

        function enrichProvince(rows) {
            rows.forEach(r => {
                const k = r["KOTA"] || "";
                r.__PROVINSI = CITY_TO_PROV[k] || guessProvinceFromAddress(r["ADRESS"]) || "";
            });
            return rows;
        }

        const STATUS_OPTIONS = ["", "Deal", "Dapat Nomor WA PIC", "Dapat Email", "Kirim Berkas Hardfile",
            "Tidak dapat dihubungi", "Dapat Nomor WA Admin"
        ];

        // Inline edit helpers
        function toISODateStr(s) {
            const d = new Date(s);
            if (!isNaN(d)) return d.toISOString().slice(0, 10);
            return '';
        }

        function makeEditable(td, rowObj, key, type = 'text', onSave = null) {
            td.addEventListener('dblclick', () => {
                if (td.classList.contains('editing')) return;
                td.classList.add('editing');
                const oldVal = (rowObj[key] ?? '').toString();

                const finish = (newVal) => {
                    rowObj[key] = newVal;
                    td.textContent = newVal;
                    td.classList.remove('editing');
                    if (oldVal !== newVal && onSave) onSave(rowObj);
                };

                if (type === 'date') {
                    const input = document.createElement('input');
                    input.type = 'date';
                    input.className = 'cell-date';
                    input.value = oldVal ? toISODateStr(oldVal) : '';
                    td.innerHTML = '';
                    td.appendChild(input);
                    input.focus();

                    const commit = () => {
                        finish(input.value || '');
                    };
                    const cancel = () => {
                        td.textContent = oldVal;
                        td.classList.remove('editing');
                    };
                    input.addEventListener('keydown', e => {
                        if (e.key === 'Enter') commit();
                        else if (e.key === 'Escape') cancel();
                    });
                    input.addEventListener('blur', commit);
                    return;
                }

                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'cell-editor';
                input.value = oldVal;
                td.innerHTML = '';
                td.appendChild(input);
                input.focus();
                input.select();

                const commit = () => {
                    finish(input.value.trim());
                };
                const cancel = () => {
                    td.textContent = oldVal;
                    td.classList.remove('editing');
                };
                input.addEventListener('keydown', e => {
                    if (e.key === 'Enter') commit();
                    else if (e.key === 'Escape') cancel();
                });
                input.addEventListener('blur', commit);
            });
        }

        function applyStatusColor(el, val) {
            el.classList.remove('status-deal', 'status-wa-pic', 'status-wa-admin', 'status-email', 'status-hardfile',
                'status-fail');
            val = (val || '').trim();
            if (val === "Deal") el.classList.add('status-deal');
            else if (val === "Dapat Nomor WA PIC" || val === "Dapat Nomor WA") el.classList.add(
            'status-wa-pic'); // Handle legacy 'Dapat Nomor WA' as PIC
            else if (val === "Dapat Nomor WA Admin" || val === "Dapat No wa admin") el.classList.add('status-wa-admin');
            else if (val === "Dapat Email") el.classList.add('status-email');
            else if (val === "Kirim Berkas Hardfile") el.classList.add('status-hardfile');
            else if (val === "Tidak dapat dihubungi" || val === "No tidak dpt dihubungi") el.classList.add('status-fail');
        }

        // ===== RENDER ADMIN TABLE =====
        function populateDynamicFilters(rows, ctx = 'admin') {
            const provs = [...new Set(rows.map(r => r.__PROVINSI).filter(Boolean))].sort();
            const types = [...new Set(rows.map(r => (r["PRODUK TYPE"] || '').trim()).filter(Boolean))].sort();

            if (ctx === 'admin') {
                const provSel = $('#provFilter'),
                    typeSel = $('#typeFilter');
                const prevProv = provSel.value,
                    prevType = typeSel.value;
                provSel.innerHTML = '<option value="">Semua Provinsi</option>' + provs.map(p => `<option>${p}</option>`)
                    .join('');
                typeSel.innerHTML = '<option value="">Semua Produk Type</option>' + types.map(t => `<option>${t}</option>`)
                    .join('');
                if (provs.includes(prevProv)) provSel.value = prevProv;
                if (types.includes(prevType)) typeSel.value = prevType;
            } else {
                const provSel = $('#teleProvFilter'),
                    typeSel = $('#teleTypeFilter');
                const prevProv = provSel.value,
                    prevType = typeSel.value;
                provSel.innerHTML = '<option value="">Semua Provinsi</option>' + provs.map(p => `<option>${p}</option>`)
                    .join('');
                typeSel.innerHTML = '<option value="">Semua Produk Type</option>' + types.map(t => `<option>${t}</option>`)
                    .join('');
                if (provs.includes(prevProv)) provSel.value = prevProv;
                if (types.includes(prevType)) typeSel.value = prevType;
            }
        }

        function render(rows) { // ADMIN
            enrichProvince(rows);

            const q = $('#searchInput').value.trim().toLowerCase();
            const ketVal = $('#ketFilter').value;
            const provVal = $('#provFilter').value;
            const typeVal = $('#typeFilter').value;
            let data = rows.slice();

            if (q) {
                data = data.filter(r => ["COMPANY NAME", "KOTA", "ADRESS", "PRODUK TYPE"].some(k => (r[k] || '').toString()
                    .toLowerCase().includes(q)));
            }
            if (ketVal) {
                data = data.filter(r => (r.__KETERANGAN || '') === ketVal);
            }
            if (provVal) {
                data = data.filter(r => (r.__PROVINSI || '') === provVal);
            }
            if (typeVal) {
                data = data.filter(r => (r["PRODUK TYPE"] || '') === typeVal);
            }

            const tb = $('#tbody');
            tb.innerHTML = '';
            const frag = document.createDocumentFragment();

            data.forEach(r => {
                const tr = document.createElement('tr');
                tr.className = 'odd:bg-white even:bg-slate-50 hover:bg-blue-50/40';

                // CHECKBOX - Leftmost
                const tdCheck = document.createElement('td');
                tdCheck.className = 'px-3 py-2 whitespace-nowrap text-center sticky-left';
                const chk = document.createElement('input');
                chk.type = 'checkbox';
                chk.className =
                'row-check rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer';
                chk.checked = !!r.__SELECTED;
                chk.onchange = () => {
                    r.__SELECTED = chk.checked;
                    updateBulkDeleteUI();
                };
                tdCheck.appendChild(chk);
                tr.appendChild(tdCheck);

                // AKSI (DELETE)
                const tdAct = document.createElement('td');
                tdAct.className = 'px-3 py-2 whitespace-nowrap text-center sticky-col-2';
                const btnDel = document.createElement('button');
                btnDel.className = 'text-red-600 hover:bg-red-50 p-2 rounded-full transition-colors';
                btnDel.title = 'Hapus Permanen';
                btnDel.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>';
                btnDel.onclick = async () => {
                    // START MODAL
                    showAppModal('Yakin ingin menghapus data ini dari database?', 'danger', async (ok) => {
                        if (!ok) return;
                        try {
                            await api('/leads/destroy', {
                                method: 'DELETE',
                                body: {
                                    id: r.id,
                                    company_name: r['COMPANY NAME'],
                                    adress: r['ADRESS']
                                }
                            });
                            // Remove from UI immediately
                            const idx = cleanRows.indexOf(r);
                            if (idx > -1) cleanRows.splice(idx, 1);
                            showAppModal('Data berhasil dihapus.', 'success');
                            render(cleanRows);
                            refreshAdminStats();
                        } catch (e) {
                            showAppModal(
                                'Gagal menghapus data. Pastikan data sudah tersimpan di database.',
                                'danger');
                        }
                    });
                    // END MODAL
                };
                tdAct.appendChild(btnDel);
                tr.appendChild(tdAct);

                // NO
                const tdNo = document.createElement('td');
                tdNo.className = 'px-3 py-2 whitespace-nowrap font-mono text-slate-500';
                if (r.__SOURCE === 'IMPORT') {
                    tdNo.innerHTML =
                        `<span class="badge bg-emerald-100 text-emerald-700 border-emerald-200">IMP</span> ${r["NO"]}`;
                } else {
                    tdNo.textContent = r["NO"] ?? '';
                }
                tr.appendChild(tdNo);

                // KETERANGAN dropdown
                const tdKet = document.createElement('td');
                tdKet.className = 'px-3 py-2 whitespace-nowrap';
                const sel = document.createElement('select');
                sel.className = 'statusSel w-full';
                STATUS_OPTIONS.forEach(opt => {
                    const o = document.createElement('option');
                    o.value = opt;
                    o.textContent = opt || '—';
                    sel.appendChild(o);
                });
                sel.value = r.__KETERANGAN || '';

                applyStatusColor(sel, sel.value); // Use Global Function
                sel.onchange = () => {
                    r.__KETERANGAN = sel.value;
                    applyStatusColor(sel, sel.value);
                    // Don't re-render whole table to keep focus
                    if (typeof autoSaveRow === 'function') autoSaveRow(r);
                };
                tdKet.appendChild(sel);
                tr.appendChild(tdKet);

                // other columns (double-click editable)
                const orderedCols = [
                    "KOTA", "COMPANY NAME", "PRODUK TYPE", "ADRESS", "PHONE NUMBER", "EMAIL", "WEBSITE",
                    "SOCIAL MEDIA", "PIC", "KONTAK", "TGL CALL", "STATUS/KETERANGAN", "PIC (Internal)",
                    "FOLL UP", "VISIT", "PENAWARAN", "DEALING"
                ];
                orderedCols.forEach(col => {
                    const td = document.createElement('td');
                    td.className = 'px-3 py-2 whitespace-nowrap';
                    td.textContent = r[col] ?? '';
                    // Pass autoSaveRow callback
                    if (col === "TGL CALL") {
                        makeEditable(td, r, col, 'date', autoSaveRow);
                    } else {
                        makeEditable(td, r, col, 'text', autoSaveRow);
                    }
                    tr.appendChild(td);
                });

                frag.appendChild(tr);
            });
            tb.appendChild(frag);
            $('#countInfo').textContent = `${data.length} baris tampil • total ${rows.length}`;

            populateDynamicFilters(rows, 'admin');
        }

        // ===== BULK DELETE LOGIC =====
        const checkAll = $('#checkAll');
        const btnBulkDelete = $('#btnBulkDelete');

        function updateBulkDeleteUI() {
            const selected = cleanRows.filter(r => r.__SELECTED);
            const count = selected.length;
            if (btnBulkDelete) {
                if (count > 0) {
                    btnBulkDelete.textContent = `Hapus (${count})`;
                    btnBulkDelete.classList.remove('hidden');
                } else {
                    btnBulkDelete.classList.add('hidden');
                }
            }
            // Update checkAll state
            if (checkAll) {
                const allSelected = cleanRows.length > 0 && selected.length === cleanRows.length;
                checkAll.checked = allSelected;
            }
        }

        if (checkAll) {
            checkAll.onclick = () => {
                const val = checkAll.checked;
                cleanRows.forEach(r => r.__SELECTED = val);
                render(cleanRows);
                updateBulkDeleteUI();
            };
        }

        if (btnBulkDelete) {
            btnBulkDelete.onclick = async () => {
                const selected = cleanRows.filter(r => r.__SELECTED);
                if (selected.length === 0) return;

                showAppModal(`Yakin ingin menghapus ${selected.length} data terpilih?`, 'danger', async (ok) => {
                    if (!ok) return;

                    const originalText = btnBulkDelete.textContent;
                    btnBulkDelete.textContent = 'Memproses...';
                    btnBulkDelete.disabled = true;

                    try {
                        // Send bulk delete request
                        const itemsToDelete = selected.map(r => ({
                            id: r.id,
                            company_name: r['COMPANY NAME'],
                            adress: r['ADRESS']
                        }));

                        await api('/leads/destroy', {
                            method: 'DELETE',
                            body: {
                                items: itemsToDelete
                            }
                        });

                        // Remove from UI
                        cleanRows = cleanRows.filter(r => !r.__SELECTED);
                        showAppModal('Data terpilih berhasil dihapus.', 'success');

                        // Clear selection
                        if (checkAll) checkAll.checked = false;
                        render(cleanRows);
                        updateBulkDeleteUI();
                        refreshAdminStats();
                    } catch (e) {
                        showAppModal(
                            'Gagal menghapus beberapa data. Pastikan data sudah tersimpan di database.',
                            'danger');
                        console.error(e);
                    } finally {
                        btnBulkDelete.textContent = originalText;
                        btnBulkDelete.disabled = false;
                    }
                });
            };
        }

        // ===== TABLE SORT LOGIC =====
        let sortState = {
            col: 'PRODUK TYPE',
            asc: true
        }; // Default sort
        function initSortHandlers() {
            document.querySelectorAll('#dataTable th[data-sort]').forEach(th => {
                th.onclick = () => {
                    const col = th.getAttribute('data-sort');
                    if (sortState.col === col) sortState.asc = !sortState.asc;
                    else {
                        sortState.col = col;
                        sortState.asc = true;
                    }

                    // Update UI Icons
                    document.querySelectorAll('#dataTable th[data-sort] span').forEach(s => s.textContent =
                    '⇵');
                    th.querySelector('span').textContent = sortState.asc ? '⬆' : '⬇';

                    // Sort Data
                    cleanRows.sort((a, b) => {
                        let valA = (a[col] || '').toString().toLowerCase();
                        let valB = (b[col] || '').toString().toLowerCase();

                        if (valA < valB) return sortState.asc ? -1 : 1;
                        if (valA > valB) return sortState.asc ? 1 : -1;
                        return 0;
                    });
                    render(cleanRows);
                };
            });
        }
        // Call init headers immediately
        initSortHandlers();

        $('#ketFilter').oninput = () => render(cleanRows);
        $('#provFilter').oninput = () => render(cleanRows);
        $('#typeFilter').oninput = () => render(cleanRows);
        $('#searchInput').oninput = () => render(cleanRows);

        // ===== NEW: Admin load data dari DB agar data lama tetap tampil =====
        async function loadAdminData() {
            try {
                const leads = await api('/leads'); // array objek Lead (dari DB)
                // map ke bentuk UI yang sama dengan Tele
                cleanRows = leads.map((lead, i) => ({
                    "id": lead.id, // IMPORTANT: Needed for updates
                    "NO": i + 1,
                    "KOTA": lead.kota || "",
                    "COMPANY NAME": lead.company_name || "",
                    "PRODUK TYPE": lead.produk_type || "",
                    "ADRESS": lead.adress || "",
                    "PHONE NUMBER": lead.phone_number || "",
                    "EMAIL": lead.email || "",
                    "WEBSITE": lead.website || "",
                    "SOCIAL MEDIA": lead.social_media || "",
                    "PIC": lead.pic || "",
                    "KONTAK": lead.kontak || "",
                    "TGL CALL": (lead.tgl_call || "").substring(0, 10), // Fix: Truncate time part
                    "STATUS/KETERANGAN": lead.status_keterangan || "",
                    "PIC (Internal)": lead.pic_internal || "",
                    "FOLL UP": lead.foll_up || "",
                    "VISIT": lead.visit || "",
                    "PENAWARAN": lead.penawaran || "",
                    "DEALING": lead.dealing || "",
                    "__KETERANGAN": lead.ui_keterangan || "",
                    "__PROVINSI": lead.provinsi || "",
                    "telemarketing_name": lead.telemarketing_name || ""
                }));

                // AUTO-SORT by PRODUCT TYPE
                cleanRows.sort((a, b) => {
                    const pa = (a["PRODUK TYPE"] || '').toLowerCase();
                    const pb = (b["PRODUK TYPE"] || '').toLowerCase();
                    if (pa < pb) return -1;
                    if (pa > pb) return 1;
                    return 0;
                });

                render(cleanRows);
            } catch (e) {
                console.error('Gagal memuat data Admin dari DB:', e);
            }
        }

        // ===== CUSTOM MODAL HELPER =====
        function showAppModal(msg, type = 'info', callback = null) {
            const modal = document.getElementById('appModal');
            const icon = document.getElementById('appModalIcon');
            const title = document.getElementById('appModalTitle');
            const message = document.getElementById('appModalMessage');
            const btns = document.getElementById('appModalButtons');

            if (!modal) return alert(msg); // Fallback

            // Reset
            btns.innerHTML = '';
            message.textContent = msg;
            modal.classList.remove('hidden');
            // Trigger generic reflow for transition
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            });

            // Config based on type
            if (type === 'success') {
                title.textContent = 'Berhasil!';
                icon.className =
                    'w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-emerald-100 text-emerald-600';
                icon.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>';
                btns.innerHTML =
                    `<button onclick="closeAppModal()" class="w-full px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">OK</button>`;
            } else if (type === 'danger') {
                title.textContent = 'Peringatan';
                icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-red-100 text-red-600';
                icon.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

                // If callback provided, it's a Confirm dialog
                if (callback) {
                    const btnCancel = document.createElement('button');
                    btnCancel.className =
                        'flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors';
                    btnCancel.textContent = 'Batal';
                    btnCancel.onclick = () => {
                        closeAppModal();
                        callback(false);
                    };

                    const btnConfirm = document.createElement('button');
                    btnConfirm.className =
                        'flex-1 px-4 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all';
                    btnConfirm.textContent = 'Ya, Lanjutkan';
                    btnConfirm.onclick = () => {
                        closeAppModal();
                        callback(true);
                    };

                    btns.appendChild(btnCancel);
                    btns.appendChild(btnConfirm);
                } else {
                    btns.innerHTML =
                        `<button onclick="closeAppModal()" class="w-full px-4 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition-all">Tutup</button>`;
                }
            } else if (type === 'warning') {
                title.textContent = 'Perhatian';
                icon.className =
                    'w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-yellow-100 text-yellow-600';
                icon.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';

                if (callback) {
                    const btnCancel = document.createElement('button');
                    btnCancel.className =
                        'flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors';
                    btnCancel.textContent = 'Batal';
                    btnCancel.onclick = () => {
                        closeAppModal();
                        callback(false);
                    };

                    const btnConfirm = document.createElement('button');
                    btnConfirm.className =
                        'flex-1 px-4 py-2.5 rounded-xl bg-yellow-600 text-white font-bold hover:bg-yellow-700 shadow-lg shadow-yellow-200 transition-all';
                    btnConfirm.textContent = 'Ya, Lanjutkan';
                    btnConfirm.onclick = () => {
                        closeAppModal();
                        callback(true);
                    };

                    btns.appendChild(btnCancel);
                    btns.appendChild(btnConfirm);
                } else {
                    btns.innerHTML =
                        `<button onclick="closeAppModal()" class="w-full px-4 py-2.5 rounded-xl bg-yellow-600 text-white font-bold hover:bg-yellow-700 shadow-lg shadow-yellow-200 transition-all">OK</button>`;
                }
            } else { // info
                title.textContent = 'Informasi';
                icon.className = 'w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-blue-100 text-blue-600';
                icon.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';

                // If callback provided, show Confirm dialog
                if (callback) {
                    const btnCancel = document.createElement('button');
                    btnCancel.className =
                        'flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors';
                    btnCancel.textContent = 'Batal';
                    btnCancel.onclick = () => {
                        closeAppModal();
                        callback(false);
                    };

                    const btnConfirm = document.createElement('button');
                    btnConfirm.className =
                        'flex-1 px-4 py-2.5 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all';
                    btnConfirm.textContent = 'Ya, Lanjutkan';
                    btnConfirm.onclick = () => {
                        closeAppModal();
                        callback(true);
                    };

                    btns.appendChild(btnCancel);
                    btns.appendChild(btnConfirm);
                } else {
                    btns.innerHTML =
                        `<button onclick="closeAppModal()" class="w-full px-4 py-2.5 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all">Mengerti</button>`;
                }
            }
        }

        function closeAppModal() {
            const modal = document.getElementById('appModal');
            if (modal) {
                modal.classList.add('opacity-0');
                modal.querySelector('div').classList.remove('scale-100');
                modal.querySelector('div').classList.add('scale-95');
                setTimeout(() => modal.classList.add('hidden'), 300);
            }
        }

        // PROCESS (Admin)
        const progressWrap = $('#progressWrap');
        $('#btnProcess').addEventListener('click', async () => {
            const f = fileInput.files[0];
            if (!f) {
                showAppModal('Silakan pilih file (.xlsx, .xls, .csv) terlebih dahulu.', 'warning');
                return;
            }

            logArea.innerHTML = '';
            progressWrap.classList.remove('hidden');
            $('#spinProcess').style.display = 'inline-block';
            setStatus('Sedang Memproses', true);
            try {
                setProgress(10);
                const s1 = startStep('Membaca file ke memori...');
                const buf = await f.arrayBuffer();
                s1('ok', 'Buffer terbaca.');
                await maybeWait(SLOW.afterUpload);
                setProgress(20);
                const s2 = startStep('Parse workbook (mode raw + dates)...');
                let wb;
                try {
                    wb = XLSX.read(buf, {
                        type: 'array',
                        raw: true,
                        cellText: false,
                        cellDates: true,
                        WTF: false
                    });
                    s2('ok', 'Workbook OK.');
                } catch (e) {
                    s2('warn', 'Gagal parse biner → coba sebagai teks (CSV).');
                    const text = new TextDecoder('utf-8').decode(new Uint8Array(buf));
                    wb = XLSX.read(text, {
                        type: 'string'
                    });
                }
                await maybeWait(SLOW.parse);

                setProgress(30);
                const s3 = startStep('Pilih sheet dengan data terbanyak...');
                const sheetName = pickBestSheet(wb);
                const ws = wb.Sheets[sheetName];
                s3('ok', 'Sheet terpilih: ' + sheetName);
                await maybeWait(SLOW.pick);

                setProgress(40);
                const s4 = startStep('Ekstrak ke matrix (header:1)...');
                let matrix = XLSX.utils.sheet_to_json(ws, {
                    header: 1,
                    defval: '',
                    blankrows: false
                });
                if (!matrix || matrix.length === 0) {
                    matrix = sheetToMatrix(ws);
                }
                matrix = matrix.filter(row => row.some(v => String(v || '').trim() !== ''));
                s4('ok', `Matrix baris: ${matrix.length}`);
                await maybeWait(SLOW.extract);

                setProgress(50);
                const s5 = startStep('Deteksi pola & header aneh...');
                const isGmaps = looksLikeGMapsMatrix(matrix);
                let startRow = isGmaps ? 0 : 1;
                if (isWeirdHeaderRow(matrix[0])) startRow = 1;
                s5('ok', (isGmaps ? 'Pola Google Maps terdeteksi. ' : 'Pola umum. ') + (startRow === 1 ?
                    'Header aneh di-skip.' : 'Tanpa header.'));
                await maybeWait(SLOW.detect);

                setStatus('Data Cleaning', true);
                setProgress(60);
                const s6 = startStep('Mapping → Format Master (streaming)...');
                cleanRows = [];
                const total = Math.max(0, matrix.length - startRow);
                let processed = 0;
                const batchSize = 500;
                for (let i = startRow; i < matrix.length; i += batchSize) {
                    const batch = matrix.slice(i, i + batchSize);
                    batch.forEach((cells, idxLocal) => {
                        const idx = (i - startRow) + idxLocal;
                        const href = String(cells[0] || '');
                        const name = String(cells[1] || '').trim();
                        const isMapsLink = href.includes('https://www.google.com/maps/place');
                        const badName = !name || isTokenish(name);
                        if (!isMapsLink || badName) return;
                        const row = mapGMapsArrayToMaster(cells, idx);
                        if (row["COMPANY NAME"] && !isTokenish(row["COMPANY NAME"])) cleanRows.push(
                        row);
                    });
                    processed += batch.length;
                    setProgress(60 + Math.round(30 * (processed / total)));
                    await maybeWait(SLOW.mapBatch);
                }
                s6('ok', `Ter-mapping: ${cleanRows.length} baris.`);

                setProgress(92);
                const s7 = startStep('Dedup & isi kota kosong...');
                cleanRows = dedup(cleanRows);
                cleanRows = fillEmptyCity(cleanRows);
                enrichProvince(cleanRows);

                // AUTO-SORT by PRODUCT TYPE
                cleanRows.sort((a, b) => {
                    const pa = (a["PRODUK TYPE"] || '').toLowerCase();
                    const pb = (b["PRODUK TYPE"] || '').toLowerCase();
                    if (pa < pb) return -1;
                    if (pa > pb) return 1;
                    return 0;
                });

                s7('ok', `Final: ${cleanRows.length} baris unik.`);
                await maybeWait(SLOW.dedup);

                setProgress(100);
                startStep('Selesai ✓ Data siap dilihat & diexport.')('ok');
                setStatus('Proses Selesai', false);
                await maybeWait(SLOW.final);
                $('#spinProcess').style.display = 'none';
                stopStatus();
                render(cleanRows);

                // tampilkan tombol "Simpan ke Sistem" (DB)
                $('#btnSaveToSystem').classList.remove('hidden');
            } catch (err) {
                console.error(err);
                startStep('Gagal membaca / memproses file.')('err');
                startStep('Detail: ' + (err?.message || 'unknown error'))('err');
                setStatus('Terjadi Kesalahan', false);
                $('#spinProcess').style.display = 'none';
            }
        });

        // ===== IMPORT LOGIC (DATA MATANG) =====
        // Uses same #fileInput logic

        function excelDateToJSDate(serial) {
            // Excel base date usually 1900-01-01. JS is 1970.
            // Rough approximation: (serial - 25569) * 86400 * 1000
            if (!serial) return "";
            if (typeof serial === 'string') return serial; // Already string
            const utc_days = Math.floor(serial - 25569);
            const utc_value = utc_days * 86400;
            const date_info = new Date(utc_value * 1000);
            // Check validity
            if (isNaN(date_info.getTime())) return "";
            return date_info.toISOString().substring(0, 10);
        }

        $('#btnImport').addEventListener('click', async () => {
            const f = fileInput.files[0];
            if (!f) {
                showAppModal('Silakan pilih file Excel yang ingin diimport terlebih dahulu.', 'warning');
                return;
            }

            logArea.innerHTML = '';
            progressWrap.classList.remove('hidden');
            $('#spinImport').style.display = 'inline-block';
            setStatus('Mengimport Data Matang...', true);

            try {
                setProgress(10);
                const s1 = startStep('Membaca file tracker...');
                const buf = await f.arrayBuffer();
                s1('ok');

                setProgress(30);
                const s2 = startStep('Parsing Excel...');
                const wb = XLSX.read(buf, {
                    type: 'array',
                    cellDates: true,
                    cellNF: false,
                    cellText: false
                });
                const firstSheet = wb.SheetNames[0];
                const ws = wb.Sheets[firstSheet];
                const json = XLSX.utils.sheet_to_json(ws, {
                    defval: ''
                }); // Key-Value based on header
                s2('ok', `Ditemukan ${json.length} baris.`);

                setStatus('Mapping Data...', true);
                setProgress(60);

                const s3 = startStep('Mapping kolom ke sistem...');
                // Map Direct
                let importedCount = 0;

                // Helper to find value robustly (Case Insensitive + Trimmed)
                const findVal = (row, keys) => {
                    const rowKeys = Object.keys(row);
                    for (let k of keys) {
                        const target = k.trim().toLowerCase();
                        // 1. Direct check
                        if (row[k]) return row[k];
                        // 2. Scan keys
                        const match = rowKeys.find(rk => rk.trim().toLowerCase() === target);
                        if (match) return row[match];
                    }
                    return "";
                };

                json.forEach((row, rawIdx) => {
                    // Basic validation: must have Company Name (Use findVal to be safe)
                    const cName = findVal(row, ["COMPANY NAME", "Company Name", "Nama Perusahaan",
                        "Nama Client", "Nama", "BRAND", "Brand", "Merk"
                    ]);

                    // If NO Company Name, skip row
                    if (!cName) return;

                    const tglRaw = findVal(row, ["TGL CALL", "Tgl Call", "Tanggal Call", "Tanggal"]);
                    let fixedTgl = tglRaw;
                    if (typeof tglRaw === 'number') fixedTgl = excelDateToJSDate(tglRaw);
                    else if (tglRaw instanceof Date) fixedTgl = tglRaw.toISOString().substring(0, 10);

                    const newItem = {
                        "NO": cleanRows.length + 1,
                        "KOTA": findVal(row, ["KOTA", "Kota", "City"]),
                        "COMPANY NAME": cName,
                        "PRODUK TYPE": findVal(row, ["PRODUK TYPE", "Produk Type", "Type",
                            "Kategori", "Jenis", "JENIS BRAND", "Jenis Brand"
                        ]),
                        "ADRESS": findVal(row, ["ADRESS", "Adress", "Alamat", "Address", "Lokasi"]),
                        "PHONE NUMBER": findVal(row, ["PHONE NUMBER", "Phone", "Telp", "No Telp",
                            "Kontak HP"
                        ]),
                        "EMAIL": findVal(row, ["EMAIL", "Email"]),
                        "WEBSITE": findVal(row, ["WEBSITE", "Website", "Web"]),
                        "SOCIAL MEDIA": findVal(row, ["SOCIAL MEDIA", "Social Media", "Sosmed"]),
                        "PIC": findVal(row, ["PIC", "Pic", "Nama PIC"]),
                        "KONTAK": findVal(row, ["KONTAK", "Kontak", "Contact"]),
                        "TGL CALL": fixedTgl,
                        "STATUS/KETERANGAN": findVal(row, ["STATUS/KETERANGAN", "Status",
                            "Keterangan", "Ket"
                        ]),
                        "PIC (Internal)": findVal(row, ["PIC (Internal)", "PIC Internal",
                            "Pic Internal", "Sales", "Marketing", "PIC TELE", "Pic Tele"
                        ]),
                        "FOLL UP": findVal(row, ["FOLL UP", "Foll Up", "Follow Up", "PIC FOLL UP"]),
                        "VISIT": findVal(row, ["VISIT", "Visit", "Kunjungan"]),
                        "PENAWARAN": findVal(row, ["PENAWARAN", "Penawaran", "Proposal"]),
                        "DEALING": findVal(row, ["DEALING", "Dealing", "Hasil", "Deal"]),

                        // Meta
                        "__KETERANGAN": findVal(row, ["STATUS/KETERANGAN", "Status", "Keterangan",
                            "Ket"
                        ]),
                        "__SOURCE": "IMPORT"
                    };

                    cleanRows.push(newItem);
                    importedCount++;
                });

                if (importedCount === 0 && json.length > 0) {
                    const detectedHeaders = Object.keys(json[0]).join(", ");
                    startStep(`Gagal! Tidak ada kolom nama perusahaan yang cocok. Header: [${detectedHeaders}]`)
                        ('err');
                    throw new Error("Format kolom tidak dikenali.");
                }

                enrichProvince(cleanRows);
                s3('ok', `Berhasil import ${importedCount} data.`);

                setProgress(100);
                setStatus('Import Selesai', false);
                $('#spinImport').style.display = 'none';
                stopStatus();

                render(cleanRows);
                $('#btnSaveToSystem').classList.remove('hidden');

            } catch (e) {
                console.error(e);
                startStep('Gagal Import.')('err');
                $('#spinImport').style.display = 'none';
                stopStatus();
            }
        });

        function pickBestSheet(wb) {
            let best = wb.SheetNames[0],
                bestScore = -1;
            for (const name of wb.SheetNames) {
                const ws = wb.Sheets[name];
                const ref = ws['!ref'] || 'A1:A1';
                const range = XLSX.utils.decode_range(ref);
                const score = (range.e.r - range.s.r + 1) * (range.e.c - range.s.c + 1);
                if (score > bestScore) {
                    bestScore = score;
                    best = name;
                }
            }
            return best;
        }

        // Save to System (Admin) → simpan ke DB
        $('#btnSaveToSystem').onclick = async () => {
            if (!cleanRows.length) {
                showAppModal('Belum ada data hasil cleaning.', 'warning');
                return;
            }
            cleanRows.forEach((r, i) => r.NO = i + 1);

            showAppModal('Yakin ingin menyimpan data ini ke database utama?', 'info', async (ok) => {
                if (!ok) return;
                try {
                    await api('/leads/bulk-store', {
                        method: 'POST',
                        body: {
                            rows: cleanRows
                        }
                    });
                    showAppModal('Data berhasil disimpan ke database.', 'success');
                    await loadAdminData();
                    refreshAdminStats();
                } catch (e) {
                    showAppModal('Gagal simpan ke database.', 'danger');
                }
            });
        };

        /* ===========================
           TELEMARKETING WORKSPACE (DB)
        ============================ */
        let teleRows = []; // UI format
        function dbLeadToUiRow(lead, idx) {
            return {
                "NO": idx + 1,
                "KOTA": lead.kota || "",
                "COMPANY NAME": lead.company_name || "",
                "PRODUK TYPE": lead.produk_type || "",
                "ADRESS": lead.adress || "",
                "PHONE NUMBER": lead.phone_number || "",
                "EMAIL": lead.email || "",
                "WEBSITE": lead.website || "",
                "SOCIAL MEDIA": lead.social_media || "",
                "PIC": lead.pic || "",
                "KONTAK": lead.kontak || "",
                "TGL CALL": lead.tgl_call || "",
                "STATUS/KETERANGAN": lead.status_keterangan || "",
                "PIC (Internal)": lead.pic_internal || "",
                "FOLL UP": lead.foll_up || "",
                "VISIT": lead.visit || "",
                "PENAWARAN": lead.penawaran || "",
                "DEALING": lead.dealing || "",
                "__KETERANGAN": lead.ui_keterangan || "",
                "__PROVINSI": lead.provinsi || "",
                "telemarketing_name": lead.telemarketing_name || ""
            };
        }

        async function loadTeleData() {
            try {
                const rows = await api('/leads');
                teleRows = rows.map((r, i) => dbLeadToUiRow(r, i));

                // SORT BY PRODUCT TYPE (Persistent)
                teleRows.sort((a, b) => {
                    const pa = (a["PRODUK TYPE"] || '').toLowerCase();
                    const pb = (b["PRODUK TYPE"] || '').toLowerCase();
                    if (pa < pb) return -1;
                    if (pa > pb) return 1;
                    return 0;
                });

                renderTele(teleRows);
            } catch (e) {
                showAppModal('Gagal memuat data dari database.', 'danger');
            }
        }

        function renderTele(rows) {
            enrichProvince(rows);

            const q = $('#teleSearch').value.trim().toLowerCase();
            const ketVal = $('#teleKetFilter').value;
            const provVal = $('#teleProvFilter').value;
            const typeVal = $('#teleTypeFilter').value;
            let data = rows.slice();
            if (q) {
                data = data.filter(r => ["COMPANY NAME", "KOTA", "ADRESS", "PRODUK TYPE"].some(k => (r[k] || '').toString()
                    .toLowerCase().includes(q)));
            }
            if (ketVal) {
                data = data.filter(r => (r.__KETERANGAN || '') === ketVal);
            }
            if (provVal) {
                data = data.filter(r => (r.__PROVINSI || '') === provVal);
            }
            if (typeVal) {
                data = data.filter(r => (r["PRODUK TYPE"] || '') === typeVal);
            }

            const tb = $('#teleTbody');
            tb.innerHTML = '';
            const frag = document.createDocumentFragment();

            data.forEach(r => {
                const tr = document.createElement('tr');
                tr.className = 'odd:bg-white even:bg-slate-50 hover:bg-indigo-50/40';

                // NO
                const tdNo = document.createElement('td');
                tdNo.className = 'px-3 py-2 whitespace-nowrap';
                tdNo.textContent = r["NO"] ?? '';
                tr.appendChild(tdNo);

                // KETERANGAN dropdown (UI)
                const tdKet = document.createElement('td');
                tdKet.className = 'px-3 py-2 whitespace-nowrap';
                const sel = document.createElement('select');
                sel.className = 'statusSel';
                STATUS_OPTIONS.forEach(opt => {
                    const o = document.createElement('option');
                    o.value = opt;
                    o.textContent = opt || '—';
                    sel.appendChild(o);
                });
                sel.value = r.__KETERANGAN || '';

                applyStatusColor(sel, sel.value);
                sel.onchange = () => {
                    r.__KETERANGAN = sel.value;
                    applyStatusColor(sel, sel.value);
                    autoSaveRow(r); // Trigger Auto Save on Dropdown Change
                };
                tdKet.appendChild(sel);
                tr.appendChild(tdKet);

                // other columns (double-click editable)
                const orderedCols = [
                    "KOTA", "COMPANY NAME", "PRODUK TYPE", "ADRESS", "PHONE NUMBER", "EMAIL", "WEBSITE",
                    "SOCIAL MEDIA", "PIC", "KONTAK", "TGL CALL", "STATUS/KETERANGAN", "PIC (Internal)",
                    "FOLL UP", "VISIT", "PENAWARAN", "DEALING"
                ];
                orderedCols.forEach(col => {
                    const td = document.createElement('td');
                    td.className = 'px-3 py-2 whitespace-nowrap';
                    td.textContent = r[col] ?? '';
                    // Pass autoSaveRow callback to enable DB updates
                    if (col === "TGL CALL") {
                        makeEditable(td, r, col, 'date', autoSaveRow);
                    } else {
                        makeEditable(td, r, col, 'text', autoSaveRow);
                    }
                    tr.appendChild(td);
                });

                frag.appendChild(tr);
            });
            tb.appendChild(frag);
            $('#teleCount').textContent = `${data.length} baris tampil • total ${rows.length}`;

            populateDynamicFilters(rows, 'tele');
        }

        $('#teleSearch').oninput = () => renderTele(teleRows);
        $('#teleKetFilter').oninput = () => renderTele(teleRows);
        $('#teleProvFilter').oninput = () => renderTele(teleRows);
        $('#teleTypeFilter').oninput = () => renderTele(teleRows);

        // Tele: Simpan Data → update DB, set telemarketing_name untuk baris yang Deal
        // ====== AUTO SAVE HELPER ======
        function mapRowToDb(r) {
            return {
                id: r.id,
                company_name: r["COMPANY NAME"],
                produk_type: r["PRODUK TYPE"],
                adress: r["ADRESS"],
                phone_number: r["PHONE NUMBER"],
                email: r["EMAIL"],
                website: r["WEBSITE"],
                social_media: r["SOCIAL MEDIA"],
                pic: r["PIC"],
                kontak: r["KONTAK"],
                tgl_call: r["TGL CALL"],
                status_keterangan: r.__KETERANGAN || r["STATUS/KETERANGAN"],
                pic_internal: r["PIC (Internal)"],
                foll_up: r["FOLL UP"],
                visit: r["VISIT"],
                penawaran: r["PENAWARAN"],
                dealing: r["DEALING"],
                provinsi: r.__PROVINSI,
                telemarketing_name: (r.__KETERANGAN === 'Deal' && !r.telemarketing_name) ? (currentUser?.username ||
                    'Tele') : r.telemarketing_name,
                updated_at: new Date().toISOString()
            };
        }

        async function autoSaveRow(r) {
            const ind = $('#saveIndicator');
            if (ind) {
                ind.classList.remove('hidden');
                ind.textContent = 'Saving...';
            }
            try {
                const dbRow = mapRowToDb(r);
                await api('/leads/bulk-update', {
                    method: 'POST',
                    body: {
                        rows: [dbRow]
                    }
                });
                if (ind) ind.textContent = '✓ Saved';
                setTimeout(() => {
                    if (ind && ind.textContent === '✓ Saved') ind.textContent = '✓ Auto Save Active';
                }, 1000);
            } catch (e) {
                console.error(e);
                if (ind) {
                    ind.textContent = '❌ Save Failed!';
                    ind.classList.add('text-red-600');
                }
                showAppModal('Gagal menyimpan data baris ini. Cek koneksi.', 'danger');
            }
        }

        // Tele: Simpan Data (Backup)
        $('#btnTeleSave').onclick = async () => {
            if (!teleRows.length) {
                showAppModal('Tidak ada data untuk disimpan.', 'warning');
                return;
            }
            const bodyRows = teleRows.map(mapRowToDb);
            try {
                await api('/leads/bulk-update', {
                    method: 'POST',
                    body: {
                        rows: bodyRows
                    }
                });
                showAppModal('Perubahan disimpan ke database.', 'success');
                refreshAdminStats();
                loadTeleData();
            } catch (e) {
                console.error(e);
                showAppModal('Gagal menyimpan ke database.', 'danger');
            }
        };

        // LOGOUT LOGIC
        if ($('#btnLogout')) {
            $('#btnLogout').onclick = () => {
                showAppModal('Yakin ingin keluar?', 'danger', async (ok) => {
                    if (ok) {
                        try {
                            $('#btnLogout').disabled = true;
                            $('#btnLogout').innerHTML =
                                '<span class="spinner w-4 h-4 border-slate-500"></span>';
                            await api('/dc-logout', {
                                method: 'POST'
                            });
                            window.location.href = '/login-global';
                        } catch (e) {
                            console.error(e);
                            window.location.href = '/login-global';
                        }
                    }
                });
            };
        }

        // ====== REPORT PAGE LOGIC ======
        let currentReportRows = [];

        async function loadReportData() {
            const btn = $('#btnRefreshReport');
            const btnExp = $('#btnExportReport');
            const oldText = btn.textContent;
            btn.textContent = 'Loading...';
            btn.disabled = true;

            try {
                const rows = await api('/leads');


                // Filter: Must have TGL CALL
                currentReportRows = rows.filter(r => r.tgl_call);

                renderReport(currentReportRows);

                btn.textContent = 'Refresh Laporan (Selesai)';
                setTimeout(() => btn.textContent = oldText, 2000);

                // Show Export button if data exists
                if (currentReportRows.length > 0) btnExp.classList.remove('hidden');
                else btnExp.classList.add('hidden');

            } catch (e) {
                console.error(e);
                alert('Gagal memuat laporan. Pastikan server merespon.');
                btn.textContent = oldText;
            } finally {
                btn.disabled = false;
            }
        }
        $('#btnRefreshReport').onclick = loadReportData;

        // Helper for Report Date Format
        function formatReportDate(dateStr) {
            if (!dateStr) return '-';
            // Take YYYY-MM-DD part (first 10 chars) to handle ISO strings like 2025-12-16T00:00:00.000000Z
            const ymd = dateStr.substring(0, 10);
            const parts = ymd.split('-');
            if (parts.length === 3) {
                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
            return dateStr;
        }

        // EXPORT LOGIC
        $('#btnExportReport').onclick = () => {
            if (!currentReportRows.length) return;

            // Prepare Data for Excel
            const dataToExport = currentReportRows.map((r, i) => {
                return {
                    "NO": i + 1,
                    "TANGGAL": formatReportDate(r.tgl_call),
                    "COMPANY NAME": r.company_name || '-',
                    "PRODUCT TYPE": r.produk_type || '-',
                    "KETERANGAN": r.status_keterangan || r.ui_keterangan || '-',
                    "FOLLOW UP": r.foll_up || '-',
                    "HASIL": r.dealing || '-',
                    "PIC": (r.pic || '') + (r.ui_keterangan === 'Deal' ? ' [DEAL]' : ''),
                    "SUMBER DATA": "Data Custom"
                };
            });

            // Sort by Date Descending then No
            dataToExport.sort((a, b) => 0);

            // Create Workbook
            const ws = XLSX.utils.json_to_sheet(dataToExport);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Laporan");

            const dateStr = new Date().toISOString().slice(0, 10);
            XLSX.writeFile(wb, `Laporan_Telemarketing_${dateStr}.xlsx`);
        };

        function renderReport(valid) {
            const wrap = $('#reportContent');
            wrap.innerHTML = '';

            if (!valid.length) {
                wrap.innerHTML =
                    '<div class="text-slate-500 text-center py-10 bg-white border rounded rounded-xl">Belum ada data history panggilan (Tgl Call kosong). <br>Silakan telemarketing mengisi Tgl Call di tabel workspace.</div>';
                return;
            }

            // Group by Date
            const groups = {};
            valid.forEach(r => {
                // Group Key: YYYY-MM-DD
                const date = (r.tgl_call || '').substring(0, 10);
                if (!groups[date]) groups[date] = [];
                groups[date].push(r);
            });

            // Sort Dates Descending
            const sortedDates = Object.keys(groups).sort().reverse();

            sortedDates.forEach(date => {
                const dayRows = groups[date];

                // Container
                const section = document.createElement('div');
                section.className = 'card overflow-hidden border border-slate-200';

                // Header: Nice Date Format
                const header = document.createElement('div');
                header.className =
                    'bg-yellow-100 p-3 font-bold text-center border-b border-yellow-200 text-slate-800 uppercase tracking-widest';

                let dateStr = date;
                try {
                    dateStr = new Date(date).toLocaleDateString('id-ID', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                } catch (e) {}

                header.textContent = dateStr;
                section.appendChild(header);

                // Table
                const divTable = document.createElement('div');
                divTable.className = 'overflow-auto';
                divTable.innerHTML = `
                <table class="min-w-full text-sm border-collapse">
                    <thead class="bg-indigo-50 text-slate-600">
                        <tr>
                            <th class="border-b px-4 py-2 text-left w-12 font-semibold">NO</th>
                            <th class="border-b px-4 py-2 text-left w-32 font-semibold">TANGGAL</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">COMPANY NAME</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">PRODUCT TYPE</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">KOMENTAR/KET</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">FOLLOW UP</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">HASIL</th>
                            <th class="border-b px-4 py-2 text-left w-1/3 font-semibold">PIC</th>
                            <th class="border-b px-4 py-2 text-left font-semibold">SUMBER DATA</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        ${dayRows.map((r, i) => {
                            return `
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2 text-center text-slate-400">${i+1}</td>
                                    <td class="px-4 py-2 whitespace-nowrap font-mono text-slate-600">${formatReportDate(r.tgl_call)}</td>
                                    <td class="px-4 py-2 font-medium text-slate-700">${r.company_name||'-'}</td>
                                    <td class="px-4 py-2 text-slate-600">${r.produk_type||'-'}</td>
                                    <td class="px-4 py-2 text-slate-600">${r.status_keterangan || r.ui_keterangan || '-'}</td>
                                    <td class="px-4 py-2 text-slate-600">${r.foll_up || '-'}</td>
                                    <td class="px-4 py-2 text-slate-600">${r.dealing || '-'}</td>
                                    <td class="px-4 py-2">
                                        <div class="space-y-1">
                                          <div class="font-medium">
                                            ${(r.ui_keterangan ==='Deal'||r.status_keterangan==='Deal')
                                                ? '<span class="text-emerald-600 font-bold tracking-wide">[DEAL]</span>'
                                                : ''}
                                            ${r.pic || '(No PIC)'}
                                          </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-xs text-slate-400">Data Custom</td>
                                </tr>
                            `}).join('')}
                    </tbody>
                </table>
            `;
                section.appendChild(divTable);
                wrap.appendChild(section);
            });
        }


        // ====== auto route session ======
        // ====== DATA SESSION HANDLING ======

        // ====== auto route session ======
        (async function init() {
            try {
                // Check session
                // Use API check instead of Blade injection (References 'FITUR LAIN' pattern)
                const user = await api('/me');


                if (user && (user.id || user.username)) {
                    setUser(user);
                    const role = user.role;

                    // Role Logic
                    const perms = user.permissions || [];
                    // Check explicit roles OR permission ID 1 (Data Cleaning)
                    if (['admin', 'superadmin', 'pimpinan', 'data_cleaning', 'data-cleaning'].includes(role) ||
                        perms.includes(1) || perms.includes('1')) {

                        show('#pageAdmin');
                        const nav = document.getElementById('adminNav');
                        if (nav) nav.classList.remove('hidden');
                        await loadAdminData();
                        refreshAdminStats();
                    } else {
                        // Telemarketing & Staff (No Admin Access)

                        show('#pageTele');
                        if (typeof loadTeleData === 'function') loadTeleData();
                    }
                    return;
                }
            } catch (err) {
                console.error('Session check failed:', err);
            }

            // If we reach here, we are not logged in.

            window.location.href = '/login';
        })();
    </script>
    <!-- BLUE GRADIENT ACCENT -->
    <div
        class="pointer-events-none fixed bottom-0 left-0 w-full h-48 bg-gradient-to-t from-blue-200/60 via-blue-100/30 to-transparent z-0">
    </div>


    <!-- APP MODAL CHECKPOINT -->
    <div id="appModal"
        class="fixed inset-0 z-[9999] hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-300">
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-sm transform scale-95 transition-all duration-300 flex flex-col items-center p-6 text-center relative">
            <div id="appModalIcon"
                class="w-16 h-16 rounded-full flex items-center justify-center mb-4 bg-blue-100 text-blue-600"></div>
            <h3 id="appModalTitle" class="text-xl font-bold text-slate-800 mb-2">Notification</h3>
            <p id="appModalMessage" class="text-slate-600 text-sm mb-6 leading-relaxed">Message goes here...</p>
            <div id="appModalButtons" class="flex gap-3 w-full justify-center">
                <button onclick="closeAppModal()"
                    class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-colors">Tutup</button>
            </div>
        </div>
    </div>
</body>

</html>
