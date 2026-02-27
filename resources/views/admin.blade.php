<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - User Access Control</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { slate: { 850: '#151e2e' } } } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } input, button { transition: 0.2s; } </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex">

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden backdrop-blur-sm transition-opacity opacity-0" onclick="toggleSidebar()"></div>

    <aside id="adminSidebar" class="w-64 bg-white border-r border-slate-200 flex flex-col fixed h-full z-50 transform -translate-x-full md:translate-x-0 transition-transform duration-300">
        <div class="absolute right-0 top-0 p-4 md:hidden">
            <button onclick="toggleSidebar()" class="text-slate-500 hover:text-red-500"><i class="ph-bold ph-x text-xl"></i></button>
        </div>
        <div class="p-6 flex items-center gap-3 border-b border-slate-100">
            <img src="https://www.yousee-indonesia.com/images/local/logo-yousee2.png" class="h-8 object-contain">
            <span class="font-bold text-lg">Admin Panel</span>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <button id="nav-users" onclick="showSection('users')" class="nav-btn w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl bg-indigo-50 text-indigo-600">
                <i class="ph-bold ph-users text-lg"></i> Manajemen User
            </button>
            <button id="nav-settings" onclick="showSection('settings')" class="nav-btn w-full flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl text-slate-500 hover:bg-slate-50">
                <i class="ph-bold ph-gear text-lg"></i> Pengaturan API
            </button>
        </nav>
        <div class="p-4 border-t border-slate-100">
            <button onclick="logoutAdmin()" class="w-full flex items-center gap-2 text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg text-sm font-medium">
                <i class="ph-bold ph-sign-out"></i> Keluar
            </button>
        </div>
    </aside>

    <main class="md:ml-64 flex-1 p-4 md:p-8 transition-all duration-300">
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 md:mb-8">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg bg-white border border-slate-200 text-slate-600 shadow-sm active:scale-95">
                    <i class="ph-bold ph-list text-xl"></i>
                </button>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold">Hak Akses User</h1>
                    <p class="text-slate-500 text-xs md:text-sm">Atur aplikasi apa saja yang bisa dibuka oleh setiap user.</p>
                </div>
            </div>
          
        </header>

        <section id="view-users" class="space-y-6">
            
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="font-bold mb-4 flex items-center gap-2"><i class="ph-fill ph-user-plus text-indigo-500"></i> Tambah User</h3>
                <form id="user-form" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <input type="text" id="new-name" placeholder="Nama Lengkap" required class="px-4 py-2.5 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none text-sm">
                        <input type="text" id="new-username" placeholder="Username" required class="px-4 py-2.5 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none text-sm">
                        <input type="text" id="new-password" placeholder="Password" required class="px-4 py-2.5 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none text-sm">
                        <select id="new-role" class="px-4 py-2.5 rounded-lg border border-slate-200 focus:border-indigo-500 outline-none text-sm" onchange="toggleAccessOptions()">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin (Akses Full)</option>
                        </select>
                    </div>

                    <div id="access-options" class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-3">Izinkan Akses ke Aplikasi:</label>
                        <div id="app-checkbox-container" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            </div>
                    </div>

                    <button type="submit" id="btn-submit-user" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm shadow-md shadow-indigo-500/20">Simpan User</button>
                </form>
            </div>

            <!-- Mobile Card View -->
            <div id="user-mobile-cards" class="md:hidden space-y-4"></div>

            <!-- Desktop Table View -->
            <div class="hidden md:block bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">Nama User</th>
                            <th class="px-6 py-4">Password</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Akses Aplikasi</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="user-table-body" class="divide-y divide-slate-100 text-sm"></tbody>
                </table>
            </div>
        </section>

    <!-- SECTION: API Settings -->
    <section id="view-settings" class="space-y-6 hidden">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold mb-1 flex items-center gap-2"><i class="ph-fill ph-gear text-indigo-500"></i> Pengaturan API Key</h3>
            <p class="text-xs text-slate-500 mb-4">Atur API key yang dipakai oleh sistem (Generate Image, Maps, AI, dll).</p>
            <p class="text-[11px] text-amber-600 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2 mb-5">
                ⚠️ Jaga kerahasiaan API key. Jangan bagikan ke pihak lain.
            </p>

            <div id="settings-alert" class="hidden mb-4 px-3 py-2 rounded-lg text-xs"></div>

            <div class="space-y-5">
                <!-- OpenAI -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">OpenAI / ChatGPT API Key</label>
                        <span id="status-openai" class="text-[11px] text-slate-400">Memuat...</span>
                    </div>
                    <div class="relative">
                        <input type="password" id="inp-openai-key" placeholder="sk-..." 
                               class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none pr-10">
                        <button type="button" onclick="toggleKeyVisibility('inp-openai-key', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="ph-bold ph-eye text-sm"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-400">Dipakai untuk fitur AI Extract pada modul Generate Image.</p>
                </div>

                <!-- Google Maps -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700">Google Maps API Key</label>
                        <span id="status-maps" class="text-[11px] text-slate-400">Memuat...</span>
                    </div>
                    <div class="relative">
                        <input type="password" id="inp-maps-key" placeholder="AIza..." 
                               class="w-full border border-slate-200 rounded-lg px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none pr-10">
                        <button type="button" onclick="toggleKeyVisibility('inp-maps-key', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="ph-bold ph-eye text-sm"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-400">Dipakai untuk Street View, Geocoding, dan Map embed.</p>
                </div>

                <div class="pt-2">
                    <button id="btn-save-settings" onclick="saveSettings()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm shadow-md shadow-indigo-500/20 flex items-center gap-2">
                        <i class="ph-bold ph-floppy-disk"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </section>

    </main>

    </main>

    </main>

    <!-- Shared Centered Modal -->
    <div id="appModal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity opacity-0" id="appModalOverlay"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div id="appModalPanel" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-sm scale-95 opacity-0">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div id="appModalIconBg" class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i id="appModalIcon" class="ph-bold ph-warning text-red-600 text-xl"></i>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-semibold leading-6 text-slate-900" id="appModalTitle">Judul Modal</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-slate-500" id="appModalMessage">Pesan modal disini...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <button type="button" id="appModalConfirmBtn" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:w-auto transition-all">Konfirmasi</button>
                        <button type="button" id="appModalCancelBtn" class="mt-3 inline-flex w-full justify-center rounded-xl bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto transition-all">Batal</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sb = document.getElementById('adminSidebar');
            const ov = document.getElementById('sidebarOverlay');
            
            // Toggle Translate
            if (sb.classList.contains('-translate-x-full')) {
                // Open
                sb.classList.remove('-translate-x-full');
                ov.classList.remove('hidden');
                requestAnimationFrame(()=> ov.classList.remove('opacity-0'));
            } else {
                // Close
                sb.classList.add('-translate-x-full');
                ov.classList.add('opacity-0');
                setTimeout(() => ov.classList.add('hidden'), 300);
            }
        }

        // --- NEW MODAL HELPER ---
        let currentConfirmCallback = null;

        function showAppModal(title, message, type = 'danger', callback = null) {
            const modal = document.getElementById('appModal');
            const overlay = document.getElementById('appModalOverlay');
            const panel = document.getElementById('appModalPanel');
            const titleEl = document.getElementById('appModalTitle');
            const msgEl = document.getElementById('appModalMessage');
            const iconBg = document.getElementById('appModalIconBg');
            const icon = document.getElementById('appModalIcon');
            const confirmBtn = document.getElementById('appModalConfirmBtn');
            const cancelBtn = document.getElementById('appModalCancelBtn');

            titleEl.textContent = title;
            msgEl.textContent = message;
            currentConfirmCallback = callback;

            // Reset Styles
            confirmBtn.classList.remove('bg-red-600', 'hover:bg-red-500', 'bg-indigo-600', 'hover:bg-indigo-500', 'bg-emerald-600', 'hover:bg-emerald-500');
            iconBg.classList.remove('bg-red-100', 'bg-indigo-100', 'bg-emerald-100');
            icon.classList.remove('text-red-600', 'text-indigo-600', 'text-emerald-600', 'ph-warning', 'ph-check-circle', 'ph-info');

            if(type === 'danger') {
                confirmBtn.textContent = 'Lanjutkan'; // Generic Text
                if(callback) confirmBtn.textContent = 'Ya, Lanjutkan'; // Action
                confirmBtn.classList.add('bg-red-600', 'hover:bg-red-500');
                iconBg.classList.add('bg-red-100');
                icon.classList.add('text-red-600', 'ph-warning');
                cancelBtn.classList.remove('hidden');
            } else if (type === 'success') {
                confirmBtn.textContent = 'Oke';
                confirmBtn.classList.add('bg-emerald-600', 'hover:bg-emerald-500');
                iconBg.classList.add('bg-emerald-100');
                icon.classList.add('text-emerald-600', 'ph-check-circle');
                cancelBtn.classList.add('hidden'); 
            }

            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                panel.classList.remove('scale-95', 'opacity-0');
                panel.classList.add('scale-100', 'opacity-100');
            });
        }

        function closeAppModal() {
            const modal = document.getElementById('appModal');
            const overlay = document.getElementById('appModalOverlay');
            const panel = document.getElementById('appModalPanel');

            overlay.classList.add('opacity-0');
            panel.classList.remove('scale-100', 'opacity-100');
            panel.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300);
            currentConfirmCallback = null;
        }

        document.getElementById('appModalCancelBtn').addEventListener('click', closeAppModal);
        document.getElementById('appModalConfirmBtn').addEventListener('click', () => {
            if(currentConfirmCallback) currentConfirmCallback();
            closeAppModal();
        });

        let appsDB = [
            { id: 1, name: 'Data Cleaning', url: '{{ route("data-cleaning.index") }}', icon: 'ph-broom', color: 'text-indigo-500' },
            { id: 2, name: 'Auto Harga', url: '{{ url("/auto-harga") }}', icon: 'ph-currency-dollar', color: 'text-emerald-500' },
            { id: 3, name: 'Gen Image', url: '{{ route("generate-image.admin.dashboard") }}', icon: 'ph-image', color: 'text-purple-500' }
        ];

        let usersDB = [];

        // --- MIGRATION: SYNC LOCALSTORAGE TO SERVER ---
        async function checkAndSync() {
             fetchUsers();
        }

        async function fetchUsers() {
            try {
                const resp = await fetch('/api/admin/users');
                usersDB = await resp.json();
                renderUsers();
            } catch(e) {
                console.error("Gagal ambil data user", e);
            }
        }

        async function saveUserAPI(payload) {
             const resp = await fetch('/api/admin/users', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
                 },
                 body: JSON.stringify(payload)
             });
             return await resp.json();
        }



        async function deleteUserAPI(id) {
             const resp = await fetch(`/api/admin/users/${id}`, {
                 method: 'DELETE',
                 headers: {
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': '{{ csrf_token() }}'
                 }
             });
             return await resp.json();
        }

        // --- RENDER FUNCTIONS ---
        // (Reuse renderUsers logic but adaptation for API data structure)
        function renderUsers() {
            const tbody = document.getElementById('user-table-body');
            const cardContainer = document.getElementById('user-mobile-cards');
            
            tbody.innerHTML = '';
            cardContainer.innerHTML = '';

            usersDB.forEach((u) => {
                let accessBadges = '';
                if(u.role === 'admin') {
                    accessBadges = '<span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">FULL ACCESS</span>';
                } else {
                    // Normalize permissions: API returns 'permissions' (array), LocalStorage used 'access'
                    const displayPerms = u.permissions || u.access || [];
                    
                    if (Array.isArray(displayPerms)) {
                         displayPerms.forEach(appId => {
                            const app = appsDB.find(a => a.id == appId);
                            if(app) {
                                accessBadges += `<span class="inline-block bg-indigo-50 text-indigo-600 border border-indigo-100 px-2 py-1 rounded text-xs mr-1 mb-1">${app.name}</span>`;
                            }
                        });
                    }
                    if(displayPerms.length === 0) accessBadges = '<span class="text-slate-400 text-xs italic">Tidak ada akses</span>';
                }

                const roleBadge = u.role === 'admin' 
                    ? '<span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs font-bold">ADMIN</span>' 
                    : '<span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-bold">STAFF</span>';

                // PassText: If data from DB, we don't have plain password. Show placeholder.
                const passPlaceholder = '******'; 

                // Render Table Row (Desktop)
                tbody.innerHTML += `
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-700">${u.name}</div>
                            <div class="text-xs text-slate-400 font-mono">${u.username}</div>
                        </td>
                        <td class="px-6 py-4">
                             <div class="font-mono text-xs text-slate-400">Hidden (Encrypted)</div>
                        </td>
                        <td class="px-6 py-4">${roleBadge}</td>
                        <td class="px-6 py-4">${accessBadges}</td>
                        <td class="px-6 py-4 text-right">
                            ${u.username !== 'admin' ? `<button onclick="deleteUser('${u.id}')" class="text-red-500 hover:bg-red-50 p-2 rounded"><i class="ph-bold ph-trash"></i></button>` : ''}
                        </td>
                    </tr>
                `;

                // Render Card (Mobile)
                cardContainer.innerHTML += `
                    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="font-bold text-slate-800 text-lg">${u.name}</div>
                                <div class="text-xs text-slate-400 font-mono">@${u.username}</div>
                            </div>
                            <div class="scale-90 origin-top-right">${roleBadge}</div>
                        </div>
                        
                        <div class="border-t border-slate-100 pt-3">
                            <div class="text-[10px] uppercase font-bold text-slate-400 mb-1">Akses Aplikasi</div>
                            <div class="flex flex-wrap gap-1">${accessBadges}</div>
                        </div>

                        ${u.username !== 'admin' ? `
                        <div class="border-t border-slate-100 pt-3 flex justify-end">
                            <button onclick="deleteUser('${u.id}')" class="flex items-center gap-2 text-red-500 bg-red-50 hover:bg-red-100 px-3 py-2 rounded-lg text-sm font-semibold transition">
                                <i class="ph-bold ph-trash"></i> Hapus User
                            </button>
                        </div>
                        ` : ''}
                    </div>
                `;
            });
        }

        function renderAppCheckboxes() {
            const container = document.getElementById('app-checkbox-container');
            container.innerHTML = '';
            appsDB.forEach(app => {
                container.innerHTML += `
                    <label class="flex items-center gap-2 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-indigo-50 transition bg-white">
                        <input type="checkbox" name="app_access" value="${app.id}" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500">
                        <span class="text-sm font-medium text-slate-700">${app.name}</span>
                    </label>
                `;
            });
        }
        
        // --- LOGIC ---
        function toggleAccessOptions() {
            const role = document.getElementById('new-role').value;
            const container = document.getElementById('access-options');
            if(role === 'admin') container.classList.add('opacity-50', 'pointer-events-none');
            else container.classList.remove('opacity-50', 'pointer-events-none');
        }

        // Simpan User Baru via API
        document.getElementById('user-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.submitter || document.getElementById('btn-submit-user'); 
            // Safety check if btn exists
            if(btn) {
                const originalText = btn.innerHTML;
                btn.innerHTML = 'Menyimpan...';
                btn.disabled = true;
            }

            const u = document.getElementById('new-username').value;
            
            // Ambil Aplikasi yang dicentang
            const checkboxes = document.querySelectorAll('input[name="app_access"]:checked');
            let accessList = [];
            checkboxes.forEach((cb) => { accessList.push(parseInt(cb.value)); });

            const payload = {
                name: document.getElementById('new-name').value,
                username: u,
                password: document.getElementById('new-password').value,
                role: document.getElementById('new-role').value,
                permissions: accessList
            };

            try {
                const result = await saveUserAPI(payload);
                if (result.success) {
                    showAppModal('Berhasil', 'Data User berhasil disimpan ke database.', 'success');
                    e.target.reset();
                    document.querySelectorAll('input[name="app_access"]').forEach(cb => cb.checked = false);
                    fetchUsers(); // Reload
                } else {
                     showAppModal('Gagal', 'Gagal simpan: ' + (result.message || 'Error Unknown'), 'danger');
                }
            } catch(err) {
                 showAppModal('Error', 'Network Error: ' + err, 'danger');
            } finally {
                if(btn) {
                    btn.innerHTML = 'Simpan User';
                    btn.disabled = false;
                }
            }
        });

        async function deleteUser(id) {
            showAppModal('Hapus User?', 'Apakah Anda yakin ingin menghapus user ini secara permanen?', 'danger', async () => {
                try {
                    const res = await deleteUserAPI(id);
                    if(res.success) {
                        fetchUsers();
                    }
                    else showAppModal('Gagal', 'Gagal hapus: ' + res.message, 'danger');
                } catch(err) {
                    showAppModal('Error', 'Error: ' + err, 'danger');
                }
            });
        }

        function logoutAdmin() { 
            showAppModal('Konfirmasi Logout', 'Apakah Anda yakin ingin keluar dari Admin Panel?', 'danger', () => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('logout') }}";
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = "{{ csrf_token() }}";
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            });
        }

        function togglePass() { alert('Password terenkripsi tidak bisa dilihat.'); }

        // === SECTION NAVIGATION ===
        function showSection(name) {
            document.getElementById('view-users').classList.toggle('hidden', name !== 'users');
            document.getElementById('view-settings').classList.toggle('hidden', name !== 'settings');

            // Update nav active state
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-50', 'text-indigo-600');
                btn.classList.add('text-slate-500', 'hover:bg-slate-50');
            });
            const activeBtn = document.getElementById('nav-' + name);
            if(activeBtn) {
                activeBtn.classList.add('bg-indigo-50', 'text-indigo-600');
                activeBtn.classList.remove('text-slate-500', 'hover:bg-slate-50');
            }

            // Load settings data when switching to settings
            if(name === 'settings') loadSettings();
        }

        // === API SETTINGS ===
        async function loadSettings() {
            try {
                const resp = await fetch('/api/admin/settings', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await resp.json();
                document.getElementById('inp-openai-key').value = data.openai_api_key || '';
                document.getElementById('inp-maps-key').value = data.maps_api_key || '';

                const sOpenai = document.getElementById('status-openai');
                const sMaps = document.getElementById('status-maps');
                sOpenai.textContent = data.openai_api_key ? 'Status: Terisi' : 'Status: Belum diisi';
                sOpenai.className = 'text-[11px] ' + (data.openai_api_key ? 'text-emerald-600' : 'text-amber-600');
                sMaps.textContent = data.maps_api_key ? 'Status: Terisi' : 'Status: Belum diisi';
                sMaps.className = 'text-[11px] ' + (data.maps_api_key ? 'text-emerald-600' : 'text-amber-600');
            } catch(e) {
                console.error('Failed to load settings:', e);
            }
        }

        async function saveSettings() {
            const btn = document.getElementById('btn-save-settings');
            const alertEl = document.getElementById('settings-alert');
            const oldHtml = btn.innerHTML;
            btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin"></i> Menyimpan...';
            btn.disabled = true;

            try {
                const resp = await fetch('/api/admin/settings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        openai_api_key: document.getElementById('inp-openai-key').value,
                        maps_api_key: document.getElementById('inp-maps-key').value
                    })
                });
                const data = await resp.json();
                if(data.success) {
                    showAppModal('Berhasil', 'Pengaturan API berhasil disimpan.', 'success');
                    loadSettings(); // Refresh status indicators
                } else {
                    showAppModal('Gagal', data.message || 'Gagal menyimpan pengaturan.', 'danger');
                }
            } catch(e) {
                showAppModal('Error', 'Network error: ' + e, 'danger');
            } finally {
                btn.innerHTML = oldHtml;
                btn.disabled = false;
            }
        }

        function toggleKeyVisibility(inputId, btn) {
            const inp = document.getElementById(inputId);
            if(inp.type === 'password') {
                inp.type = 'text';
                btn.innerHTML = '<i class="ph-bold ph-eye-slash text-sm"></i>';
            } else {
                inp.type = 'password';
                btn.innerHTML = '<i class="ph-bold ph-eye text-sm"></i>';
            }
        }

        // Init
        renderAppCheckboxes();
        checkAndSync(); // START SYNC CHECK

    </script>
</body>
</html>
