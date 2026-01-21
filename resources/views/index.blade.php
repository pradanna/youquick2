<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Youquick Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { slate: { 850: '#151e2e' } } } } }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.3s ease; }
        body { background-image: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%), radial-gradient(at 100% 0%, rgba(168, 85, 247, 0.1) 0px, transparent 50%); }
        .dark body { background-color: #0f172a; background-image: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%), radial-gradient(at 100% 0%, rgba(168, 85, 247, 0.15) 0px, transparent 50%); }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1); transition: 0.3s; }
        .dark .glass-card { background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 10px 40px -10px rgba(0,0,0,0.5); }
        .login-app-item { cursor: pointer; transition: 0.2s; border: 2px solid transparent; }
        .login-app-item:hover { transform: translateY(-3px); background-color: rgba(255,255,255,0.8); }
        .dark .login-app-item:hover { background-color: rgba(255,255,255,0.05); }
        .login-app-item.active { border-color: var(--active-border); background-color: #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .dark .login-app-item.active { background-color: rgba(30, 41, 59, 0.5); box-shadow: none; }
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        /* Hide Scrollbar for WebView aesthetics */
        ::-webkit-scrollbar { display: none; }
        html { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="text-slate-800 dark:text-slate-100 antialiased min-h-screen flex items-center justify-center p-4 bg-f0f4f8 dark:bg-slate-900">

    <button onclick="toggleTheme()" class="fixed top-4 right-4 z-50 p-3 rounded-full glass-card hover:bg-white dark:hover:bg-slate-700 transition shadow-lg group">
        <i class="ph-fill ph-sun text-yellow-400 text-xl hidden dark:block"></i>
        <i class="ph-fill ph-moon-stars text-indigo-600 text-xl block dark:hidden"></i>
    </button>

    <div class="glass-card w-full max-w-lg p-8 rounded-3xl fade-in relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
        
        <div class="text-center mb-6 relative z-10">
            <div id="admin-logo-btn" class="relative z-20 inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-lg shadow-indigo-500/10 mb-3 p-2 cursor-pointer hover:scale-105 transition-transform duration-300 group border-2 border-transparent transition-colors" title="Masuk ke Admin Panel">
                <img src="https://www.yousee-indonesia.com/images/local/logo-yousee2.png" alt="Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-lg md:text-xl font-bold tracking-tight">Portal Akses</h1>
            <p class="text-slate-500 dark:text-slate-400 text-[10px] md:text-xs mt-0.5 md:mt-1">Pilih aplikasi tujuan & login.</p>
        </div>

        <div class="mb-8 relative z-10">
            <label class="block text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 mb-3 tracking-widest text-center">Pilih Sistem Tujuan</label>
            <div id="app-selector" class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4"></div>
        </div>

        <form id="login-form" class="space-y-4 relative z-10">
            <div class="relative group">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i class="ph ph-user text-lg"></i></span>
                <input type="text" id="username" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-xl py-2.5 pl-10 pr-4 focus:border-indigo-500 transition-all dark:text-white text-sm" placeholder="Username">
            </div>
            <div class="relative group">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"><i class="ph ph-lock-key text-lg"></i></span>
                <input type="password" id="password" class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-xl py-2.5 pl-10 pr-4 focus:border-indigo-500 transition-all dark:text-white text-sm" placeholder="Password">
            </div>
            
            <div class="flex items-center gap-2">
                <input type="checkbox" id="rememberMe" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <label for="rememberMe" class="text-xs text-slate-500 dark:text-slate-400 select-none cursor-pointer">Simpan info login</label>
            </div>

            <div id="error-msg" class="hidden flex items-center gap-2 text-red-500 bg-red-50 dark:bg-red-500/10 p-2 rounded-lg border border-red-100 dark:border-red-500/20 text-xs">
                <i class="ph-fill ph-warning-circle"></i> <span id="error-text">Login gagal.</span>
            </div>

            <button type="submit" id="submitBtn" class="w-full bg-slate-900 dark:bg-indigo-600 hover:bg-slate-800 dark:hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition-all shadow-lg hover:-translate-y-0.5 text-sm">
                Masuk Portal
            </button>
            

        </form>


    </div>

    <script>
        // CONFIG
        const defaultApps = [
            { id: 1, name: "Data Cleaning", icon: "ph-sparkle", url: "/data-cleaning", color: "text-cyan-500", bg: "bg-cyan-500/10 dark:bg-cyan-500/20", btnColor: "bg-cyan-500 hover:bg-cyan-600" },
            { id: 2, name: "Auto Harga", icon: "ph-tag", url: "/auto-harga", color: "text-emerald-500", bg: "bg-emerald-500/10 dark:bg-emerald-500/20", btnColor: "bg-emerald-500 hover:bg-emerald-600" },
            { id: 3, name: "Generate Image", icon: "ph-magic-wand", url: "/generate-image/admin", color: "text-pink-500", bg: "bg-pink-500/10 dark:bg-pink-500/20", btnColor: "bg-pink-500 hover:bg-pink-600" }
        ];
        
        // Cek struktur data user, ada 'access' array
        const defaultUsers = [
            { username: 'admin', password: '123', name: 'Super Admin', role: 'admin', access: ['all'] },
            { username: 'staff', password: '123', name: 'Staff Umum', role: 'staff', access: [1, 2] } // Staff ini cuma bisa app 1 & 2
        ];

        let usersDB = JSON.parse(localStorage.getItem('portal_users')) || defaultUsers;
        let appsDB = JSON.parse(localStorage.getItem('portal_apps')) || defaultApps;
        
        // FORCE FIX: Ensure predefined apps have correct keys even if loaded from old localStorage
        appsDB.forEach(a => {
            if(a.id === 1) a.url = defaultApps[0].url;
            if(a.id === 2) a.url = defaultApps[1].url;
            if(a.id === 3) a.url = defaultApps[2].url;
        });
        localStorage.setItem('portal_apps', JSON.stringify(appsDB));

        // Simpan default jika belum ada (redundant but safe)
        if(!localStorage.getItem('portal_users')) localStorage.setItem('portal_users', JSON.stringify(usersDB));

        let selectedApp = null;
        let isAdminMode = false;

        function selectAdminMode() {
            isAdminMode = true;
            selectedApp = null;
            document.querySelectorAll('.login-app-item').forEach(el => { el.classList.remove('active'); el.style.borderColor = ''; });
            
            // Add Border to Logo
            const logo = document.getElementById('admin-logo-btn');
            // Check Dark Mode for Border Color (White in DarkMode? Or keep dark?)
            // If DarkMode, border should probably be white or light slate to be visible.
            if (document.documentElement.classList.contains('dark')) {
                logo.style.borderColor = '#ffffff';
            } else {
                logo.style.borderColor = '#1e293b';
            }

            document.getElementById('submitBtn').innerHTML = `Masuk ke Admin Panel`;
            // High contrast for both modes: Black on Light, White on Dark
            document.getElementById('submitBtn').className = `w-full font-semibold py-3 rounded-xl transition-all shadow-lg hover:-translate-y-0.5 text-sm text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100`;
            document.documentElement.style.setProperty('--active-border', '#1e293b');
        }

        function renderAppSelector() {
            const container = document.getElementById('app-selector');
            container.innerHTML = '';
            appsDB.slice(0, 3).forEach((app, index) => {
                const div = document.createElement('div');
                // Updated classes: flex-row on mobile, flex-col on md+
                div.className = `login-app-item border bg-white dark:bg-slate-700/50 rounded-xl p-3 md:p-4 flex flex-row md:flex-col items-center justify-start md:justify-center gap-3 md:gap-0 text-left md:text-center group shadow-sm`;
                
                const iconContent = (app.icon.includes('http') || app.icon.includes('.png'))
                    ? `<img src="${app.icon}" class="w-10 h-10 md:w-8 md:h-8 object-contain mb-0 md:mb-3 transition-transform duration-300 group-hover:scale-110 shrink-0">`
                    : `<div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl ${app.bg} ${app.color} flex items-center justify-center text-2xl md:text-3xl shadow-sm mb-0 md:mb-3 group-hover:scale-110 transition-transform duration-300 shrink-0"><i class="ph ${app.icon}"></i></div>`;

                div.innerHTML = `${iconContent}<span class="text-xs md:text-[10px] font-bold text-slate-700 dark:text-slate-200 leading-tight">${app.name}</span>`;
                div.onclick = () => selectApp(app, div);
                container.appendChild(div);
                if (index === 0) selectApp(app, div);
            });
        }

        function selectApp(app, element) {
            isAdminMode = false;
            // Reset Logo Border
            document.getElementById('admin-logo-btn').style.borderColor = 'transparent';
            
            document.querySelectorAll('.login-app-item').forEach(el => { el.classList.remove('active'); el.style.borderColor = ''; });
            element.classList.add('active');
            const colorMap = { 'text-cyan-500': '#06b6d4', 'text-emerald-500': '#10b981', 'text-pink-500': '#ec4899' };
            const activeColor = colorMap[app.color] || '#4F46E5';
            document.documentElement.style.setProperty('--active-border', activeColor);

            document.getElementById('submitBtn').innerHTML = `Masuk ke ${app.name}`;
            document.getElementById('submitBtn').className = `w-full text-white font-semibold py-3 rounded-xl transition-all shadow-lg hover:-translate-y-0.5 text-sm ${app.btnColor}`;
            
            // const targetLabel = document.getElementById('targetLabel');
            // targetLabel.innerHTML = app.name;
            // targetLabel.className = `font-bold ${app.color}`; 
            selectedApp = app;
        }

        // LOGIN LOGIC BARU DENGAN CEK AKSES
        // LOGIN LOGIC BARU - SERVER SIDE
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const u = document.getElementById('username').value;
            const p = document.getElementById('password').value;
            
            const errorMsg = document.getElementById('error-msg');
            const errorText = document.getElementById('error-text');
            const submitBtn = document.getElementById('submitBtn');

            // Reset UI
            errorMsg.classList.add('hidden');
            submitBtn.innerHTML = `<i class="ph ph-spinner animate-spin"></i> Memproses...`;
            submitBtn.disabled = true;

            try {
                const response = await fetch("{{ route('portal.login') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ username: u, password: p })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    // Auto-save Credentials Logic
                    if (document.getElementById('rememberMe').checked) {
                        localStorage.setItem('saved_user', u);
                        localStorage.setItem('saved_pass', p);
                        localStorage.setItem('remember_me', 'true');
                    } else {
                        localStorage.removeItem('saved_user');
                        localStorage.removeItem('saved_pass');
                        localStorage.removeItem('remember_me');
                    }

                    // Login Sukses secara Server-Side (Laravel Session Created)
                    const user = data.user;
                    
                    // Simpan di localStorage buat Admin Panel Frontend (Legacy support)
                    localStorage.setItem('currentUser', JSON.stringify(user));

                    // Redirect Logic
                    if (isAdminMode) {
                        if (user.role !== 'admin') {
                            throw new Error('Hanya Admin yang memiliki akses ke Admin Panel.');
                        }
                        submitBtn.innerHTML = `<i class="ph ph-check"></i> Masuk Admin Panel...`;
                        setTimeout(() => { window.location.href = "{{ route('admin') }}"; }, 500);
                    }
                    else if (selectedApp) {
                         submitBtn.innerHTML = `<i class="ph ph-check"></i> Berhasil! Mengalihkan...`;
                         setTimeout(() => { window.location.href = selectedApp.url; }, 500);
                    } else {
                        window.location.href = data.redirect || "{{ route('admin') }}";
                    }

                } else {
                    throw new Error(data.message || 'Login gagal.');
                }

            } catch (err) {
                console.error(err);
                errorMsg.classList.remove('hidden');
                
                let msg = err.message;
                if (msg === 'Failed to fetch' || msg.includes('NetworkError')) {
                    msg = 'Koneksi terputus. Pastikan perangkat online.';
                }
                
                errorText.innerText = msg;
                shakeForm();
                submitBtn.innerHTML = `Masuk Portal`;
                submitBtn.disabled = false;
            }
        });

        function shakeForm() {
            const form = document.getElementById('login-form');
            form.classList.add('translate-x-2');
            setTimeout(() => form.classList.remove('translate-x-2'), 100);
        }

        function fillLogin(u, p) { document.getElementById('username').value = u; document.getElementById('password').value = p; }
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) { 
                html.classList.remove('dark'); 
                localStorage.setItem('theme', 'light'); 
                if (isAdminMode) document.getElementById('admin-logo-btn').style.borderColor = '#1e293b';
            }
            else { 
                html.classList.add('dark'); 
                localStorage.setItem('theme', 'dark'); 
                if (isAdminMode) document.getElementById('admin-logo-btn').style.borderColor = '#ffffff';
            }
        }

        // Display Redirect Errors (from Middleware)
        @if(session('error'))
        document.addEventListener("DOMContentLoaded", () => {
            const errorMsg = document.getElementById('error-msg');
            const errorText = document.getElementById('error-text');
            errorText.innerText = "{{ session('error') }}";
            errorMsg.classList.remove('hidden');
            shakeForm();
        });
        @endif

        if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
        
        // Event Listener for Admin Logo
        document.getElementById('admin-logo-btn').addEventListener('click', selectAdminMode);

        // Auto-fill Logic
        document.addEventListener("DOMContentLoaded", () => {
            if (localStorage.getItem('remember_me') === 'true') {
                const u = localStorage.getItem('saved_user');
                const p = localStorage.getItem('saved_pass');
                if (u) document.getElementById('username').value = u;
                if (p) document.getElementById('password').value = p;
                document.getElementById('rememberMe').checked = true;
            }
        });

        renderAppSelector();
    </script>
</body>
</html>
