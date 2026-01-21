@extends('generate-image.layouts.app')

@section('title','Dashboard Titik Baliho')

@section('content')
@php
    $activeMenu = 'data';
@endphp

<div id="app" class="flex h-screen bg-gray-50 text-gray-900 overflow-hidden">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 shadow-xl lg:shadow-none transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="h-full flex flex-col">
            <!-- Logo Area / Close Button for Mobile -->
            <div class="h-20 flex items-center justify-between px-8 border-b border-gray-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-pink-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="wand-2" class="w-5 h-5"></i>
                    </div>
                    <span class="text-base md:text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-pink-600 to-rose-600">
                        Generate Image
                    </span>
                </div>
                <!-- Close Button -->
                <button id="close-sidebar" class="lg:hidden text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-6 px-4 space-y-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>

                <!-- Menu Data -->
                <a href="{{ route('generate-image.admin.dashboard') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.dashboard') ? 'bg-pink-50 text-pink-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="database"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.dashboard') ? 'text-pink-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Menu Data
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.dashboard') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>

                <!-- Ekstrak Image -->
                <a href="{{ route('generate-image.admin.extract.page') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.extract.page') ? 'bg-pink-50 text-pink-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="image"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.extract.page') ? 'text-pink-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Ekstrak Image
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.extract.page') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>

                <!-- Pengaturan API (hanya Super Admin) -->
                @if(auth()->user()->role === 'superadmin')
                <a href="{{ route('generate-image.admin.settings.edit') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.settings.edit') ? 'bg-pink-50 text-pink-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="settings"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.settings.edit') ? 'text-pink-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Pengaturan API
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.settings.edit') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>
                @endif
            </nav>

            <!-- Logout (Mobile Only) -->
            <div class="p-4 border-t border-gray-100 lg:hidden mt-auto">
                <form method="POST" action="{{ route('generate-image.logout') }}" onsubmit="return confirmAppAction(event, this, 'Yakin ingin keluar?');">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Block -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Top Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-4 lg:px-10 z-10 sticky top-0">
            <div class="flex items-center gap-3 md:gap-4">
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <div class="hidden md:flex items-center bg-gray-100 rounded-lg px-3 py-2 w-64 border border-transparent focus-within:border-pink-300 focus-within:bg-white transition-all">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400"></i>
                    <input type="text" placeholder="Cari titik..." class="bg-transparent border-none outline-none text-sm ml-2 w-full text-gray-700 placeholder-gray-400">
                </div>
            </div>
            <div class="hidden lg:flex items-center gap-4">
                <!-- User Profile Moved Here -->
                <div class="flex items-center gap-3 pl-2 pr-4 py-1.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-pink-600 flex items-center justify-center text-white shadow-sm">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <div class="hidden md:block overflow-hidden">
                        <p class="text-xs font-bold text-gray-700 truncate">{{ auth()->user()->username ?? auth()->user()->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('generate-image.logout') }}" onsubmit="return confirmAppAction(event, this, 'Yakin ingin keluar?');">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-full border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-10 scroll-smooth">
            <div class="space-y-6 max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-base md:text-2xl font-bold text-gray-800">Menu Data Titik Baliho</h2>
                        {{-- <p class="text-gray-500 text-sm">
                            Kelola data titik dari Form Publik &amp; hasil AI Extract, lalu generate poster Yousee.
                        </p> --}}
                    </div>
                    <a href="{{ route('generate-image.form.public') }}"
                       class="bg-gray-900 hover:bg-black text-white px-4 py-2 rounded-lg text-xs font-medium shadow-sm">
                        Lihat Halaman Form Publik
                    </a>
                </div>

                @if(session('success'))
                    <div class="px-4 py-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm border border-emerald-100">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Data dari Form Publik -->
                <div class="space-y-4"> 
                    <div class="flex justify-between items-center px-1">
                         <h3 class="font-semibold text-gray-700">Data dari Form Publik</h3>
                         <span class="text-xs text-gray-400">Sumber: Form Vendor</span>
                    </div>
                    
                    <!-- Mobile Cards -->
                    <div class="md:hidden space-y-3">
                        @forelse($fromForm as $b)
                            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex flex-col gap-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="text-xs font-bold text-pink-600 mb-1">#{{ $b->id }} • {{ optional($b->created_at)->format('d M Y') }}</div>
                                        <h4 class="font-bold text-gray-800 text-sm leading-tight">{{ $b->media_type ?? '-' }} - {{ $b->city ?? '-' }}</h4>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $b->address ?? '-' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-1 rounded">{{ $b->width_m ? rtrim(rtrim($b->width_m, '0'), '.') : '-' }} x {{ $b->height_m ? rtrim(rtrim($b->height_m, '0'), '.') : '-' }} m</div>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 border-t border-gray-50 pt-2 flex justify-between">
                                    <span>Vendor: <strong>{{ $b->vendor_name ?? '-' }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="{{ route('generate-image.admin.billboard.show',$b->id) }}" class="flex-1 text-center py-2 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs border border-emerald-100 hover:bg-emerald-100">Generate</a>
                                    <a href="{{ route('generate-image.admin.billboard.edit',$b->id) }}" class="px-4 py-2 rounded-lg bg-pink-50 text-pink-700 font-bold text-xs border border-pink-100 hover:bg-pink-100">Edit</a>
                                    @if(in_array(auth()->user()->role, ['superadmin', 'pimpinan', 'super_gen_image', 'admin']))
                                        <form action="{{ route('generate-image.admin.billboard.destroy', $b->id) }}" method="POST" onsubmit="return confirmAppAction(event, this, 'Hapus data?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-3 py-2 rounded-lg bg-red-50 text-red-600 font-bold text-xs border border-red-100 hover:bg-red-100"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-6 text-gray-400 bg-white rounded-xl text-sm italic">Belum ada data form publik.</div>
                        @endforelse
                    </div>

                    <!-- Desktop Table -->
                    <div class="hidden md:block bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <!-- Min-width ensures table doesn't squash too much -->
                            <table class="w-full text-left text-sm text-gray-600 min-w-[800px]">
                            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Judul</th>
                                    <th class="px-6 py-3">Nama Jalan</th>
                                    <th class="px-6 py-3">Vendor</th>
                                    <th class="px-6 py-3">Panjang</th>
                                    <th class="px-6 py-3">Lebar</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($fromForm as $b)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-3 font-medium text-gray-900">#{{ $b->id }}</td>
                                        <td class="px-6 py-3">
                                            {{ ($b->media_type ?? '-') . ' - ' . ($b->city ?? '-') }}
                                        </td>
                                        <td class="px-6 py-3">{{ $b->address ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->vendor_name ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->width_m ? rtrim(rtrim($b->width_m, '0'), '.') : '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->height_m ? rtrim(rtrim($b->height_m, '0'), '.') : '-' }}</td>
                                        <td class="px-6 py-3">{{ optional($b->created_at)->format('d M Y') }}</td>
                                        <td class="px-6 py-3 text-right flex items-center justify-end gap-3">
                                            <a href="{{ route('generate-image.admin.billboard.show',$b->id) }}"
                                               class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-bold transition-colors whitespace-nowrap">Generate Poster</a>
                                            <a href="{{ route('generate-image.admin.billboard.edit',$b->id) }}"
                                               class="px-3 py-1 rounded-full bg-pink-100 text-pink-700 hover:bg-pink-200 text-xs font-bold transition-colors whitespace-nowrap">Edit</a>

                                            @if(in_array(auth()->user()->role, ['superadmin', 'pimpinan', 'super_gen_image', 'admin']))
                                                <form action="{{ route('generate-image.admin.billboard.destroy', $b->id) }}" method="POST"
                                                      onsubmit="return confirmAppAction(event, this, 'Yakin ingin menghapus data ini?');"
                                                      class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 rounded-full bg-red-100 text-red-700 hover:bg-red-200 text-xs font-bold transition-colors whitespace-nowrap">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-xs text-gray-500">
                                            Belum ada data dari Form Publik.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Data dari AI Extract -->
                <div class="space-y-4">
                     <div class="flex justify-between items-center px-1">
                        <h3 class="font-semibold text-gray-700">Data dari AI Extract</h3>
                        <span class="text-xs text-gray-400">Sumber: AI Extract</span>
                    </div>

                    <!-- Mobile Cards -->
                    <div class="md:hidden space-y-3">
                        @forelse($fromAI as $b)
                            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex flex-col gap-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <div class="text-xs font-bold text-purple-600 mb-1">#{{ $b->id }} • {{ optional($b->created_at)->format('d M Y') }}</div>
                                        <h4 class="font-bold text-gray-800 text-sm leading-tight">{{ $b->media_type ?? '-' }} - {{ $b->city ?? '-' }}</h4>
                                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $b->address ?? '-' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-1 rounded">{{ $b->width_m ? rtrim(rtrim($b->width_m, '0'), '.') : '-' }} x {{ $b->height_m ? rtrim(rtrim($b->height_m, '0'), '.') : '-' }} m</div>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500 border-t border-gray-50 pt-2 flex justify-between">
                                    <span>Vendor: <strong>{{ $b->vendor_name ?? '-' }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <a href="{{ route('generate-image.admin.billboard.show',$b->id) }}" class="flex-1 text-center py-2 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs border border-emerald-100 hover:bg-emerald-100">Generate</a>
                                    <a href="{{ route('generate-image.admin.billboard.edit',$b->id) }}" class="px-4 py-2 rounded-lg bg-purple-50 text-purple-700 font-bold text-xs border border-purple-100 hover:bg-purple-100">Edit</a>
                                    @if(in_array(auth()->user()->role, ['superadmin', 'pimpinan', 'super_gen_image', 'admin']))
                                        <form action="{{ route('generate-image.admin.billboard.destroy', $b->id) }}" method="POST" onsubmit="return confirmAppAction(event, this, 'Hapus data?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-3 py-2 rounded-lg bg-red-50 text-red-600 font-bold text-xs border border-red-100 hover:bg-red-100"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-6 text-gray-400 bg-white rounded-xl text-sm italic">Belum ada data AI Extract.</div>
                        @endforelse
                    </div>

                    <!-- Desktop Table -->
                    <div class="hidden md:block bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <!-- Min-width ensures table doesn't squash too much -->
                            <table class="w-full text-left text-sm text-gray-600 min-w-[800px]">
                            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                                <tr>
                                    <th class="px-6 py-3">ID</th>
                                    <th class="px-6 py-3">Judul</th>
                                    <th class="px-6 py-3">Nama Jalan</th>
                                    <th class="px-6 py-3">Vendor</th>
                                    <th class="px-6 py-3">Panjang</th>
                                    <th class="px-6 py-3">Lebar</th>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($fromAI as $b)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-3 font-medium text-gray-900">#{{ $b->id }}</td>
                                        <td class="px-6 py-3">
                                            {{ ($b->media_type ?? '-') . ' - ' . ($b->city ?? '-') }}
                                        </td>
                                        <td class="px-6 py-3">{{ $b->address ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->vendor_name ?? '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->width_m ? rtrim(rtrim($b->width_m, '0'), '.') : '-' }}</td>
                                        <td class="px-6 py-3">{{ $b->height_m ? rtrim(rtrim($b->height_m, '0'), '.') : '-' }}</td>
                                        <td class="px-6 py-3">{{ optional($b->created_at)->format('d M Y') }}</td>
                                        <td class="px-6 py-3 text-right flex items-center justify-end gap-3">
                                            <a href="{{ route('generate-image.admin.billboard.show',$b->id) }}"
                                               class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 hover:bg-emerald-200 text-xs font-bold transition-colors whitespace-nowrap">Generate Poster</a>
                                            <a href="{{ route('generate-image.admin.billboard.edit',$b->id) }}"
                                               class="px-3 py-1 rounded-full bg-pink-100 text-pink-700 hover:bg-pink-200 text-xs font-bold transition-colors whitespace-nowrap">Edit</a>

                                            @if(in_array(auth()->user()->role, ['superadmin', 'pimpinan', 'super_gen_image', 'admin']))
                                                <form action="{{ route('generate-image.admin.billboard.destroy', $b->id) }}" method="POST"
                                                      onsubmit="return confirmAppAction(event, this, 'Yakin ingin menghapus data ini?');"
                                                      class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 rounded-full bg-red-100 text-red-700 hover:bg-red-200 text-xs font-bold transition-colors whitespace-nowrap">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-xs text-gray-500">
                                            Belum ada data dari AI Extract.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const btnOpen = document.getElementById('mobile-menu-btn');
        const btnClose = document.getElementById('close-sidebar');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        if(btnOpen) btnOpen.addEventListener('click', toggleSidebar);
        if(btnClose) btnClose.addEventListener('click', toggleSidebar);
        if(backdrop) backdrop.addEventListener('click', toggleSidebar);
    });
</script>
@endsection
