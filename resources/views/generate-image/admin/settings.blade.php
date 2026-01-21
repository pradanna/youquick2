@extends('generate-image.layouts.app')

@section('title','Pengaturan API')

@section('content')
<div class="flex h-screen bg-gray-50 text-gray-900 overflow-hidden">
    <!-- Sidebar -->
    <aside class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 shadow-xl lg:shadow-none transform lg:translate-x-0">
        <div class="h-full flex flex-col">
            <!-- Logo Area -->
            <div class="h-20 flex items-center px-8 border-b border-gray-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-violet-600">
                        DashAI
                    </span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 py-6 px-4 space-y-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Main Menu</p>

                <!-- Menu Data -->
                <a href="{{ route('generate-image.admin.dashboard') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="database"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Menu Data
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.dashboard') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>

                <!-- Ekstrak Image -->
                <a href="{{ route('generate-image.admin.extract.page') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.extract.page') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="image"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.extract.page') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Ekstrak Image
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.extract.page') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>

                <!-- Pengaturan API -->
                <a href="{{ route('generate-image.admin.settings.edit') }}"
                   class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group
                          {{ request()->routeIs('generate-image.admin.settings.edit') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-sm' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="settings"
                       class="w-5 h-5 {{ request()->routeIs('generate-image.admin.settings.edit') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                    Pengaturan API
                    <i data-lucide="arrow-right"
                       class="w-4 h-4 ml-auto {{ request()->routeIs('generate-image.admin.settings.edit') ? 'opacity-50' : 'opacity-0' }}"></i>
                </a>
            </nav>

            <!-- User Profile -->

        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-6 lg:px-10 z-10 sticky top-0">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Pengaturan API (Super Admin)</h2>
                <p class="text-xs text-gray-500">
                    Atur OpenAI / ChatGPT &amp; Google Maps API key yang dipakai sistem.
                </p>
            </div>
            <div class="flex items-center gap-4">
                <!-- User Profile Moved Here -->
                <div class="flex items-center gap-3 px-3 py-1.5 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <div class="hidden md:block overflow-hidden">
                        <p class="text-xs font-semibold text-gray-700 truncate">{{ auth()->user()->name }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('generate-image.logout') }}" onsubmit="return confirm('Yakin ingin keluar?');">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-full border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 scroll-smooth">
            <div class="max-w-3xl mx-auto space-y-6">
                <div>
                    {{-- <p class="text-sm text-gray-600">
                        Key akan disimpan di tabel <code>settings</code>.  
                        Disarankan gunakan key khusus demo untuk lingkungan development.
                    </p> --}}
                    <p class="mt-2 text-[11px] text-amber-600 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">
                        Catatan: Jaga api key dengan aman
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    @if(session('success'))
                        <div class="px-3 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('generate-image.admin.settings.update') }}" class="space-y-4 text-sm">
                        @csrf

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold text-gray-700">OpenAI / ChatGPT API Key</label>
                                <span class="text-[11px] {{ $openai ? 'text-emerald-600' : 'text-amber-600' }}">
                                    Status: {{ $openai ? 'Terisi' : 'Belum diisi' }}
                                </span>
                            </div>
                            <input type="password" name="openai_api_key"
                                   value="{{ $openai }}"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="sk-...">
                            <p class="mt-1 text-[11px] text-gray-400">
                                Dipakai untuk fitur AI extract
                            </p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Google Maps API Key</label>
                                <span class="text-[11px] {{ $maps ? 'text-emerald-600' : 'text-amber-600' }}">
                                    Status: {{ $maps ? 'Terisi' : 'Belum diisi' }}
                                </span>
                            </div>
                            <input type="password" name="maps_api_key"
                                   value="{{ $maps }}"
                                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                                   placeholder="AIza...">
                            <p class="mt-1 text-[11px] text-gray-400">
                                Dipakai untuk Street View / Map embed di halaman detail titik.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold flex items-center gap-1">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</div>
@endsection
