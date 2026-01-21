@extends('generate-image.layouts.app')

@section('title','Ekstrak Image Titik Baliho')

@section('content')
<div class="flex h-screen bg-gray-50 text-gray-900 overflow-hidden">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 shadow-xl lg:shadow-none transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="h-full flex flex-col">
            <!-- Logo Area -->
            <div class="h-20 flex items-center justify-between px-8 border-b border-gray-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-pink-600 rounded-lg flex items-center justify-center text-white">
                        <i data-lucide="wand-2" class="w-5 h-5"></i>
                    </div>
                    <span class="text-base md:text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-pink-600 to-rose-600">
                        Generate Image
                    </span>
                </div>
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
                    Data Titik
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

                <!-- Pengaturan API (Super Admin) -->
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

    <!-- Main -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-6 lg:px-10 z-10 sticky top-0">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div>
                    <h2 class="text-base md:text-xl font-bold text-gray-800">Ekstrak Image Titik Baliho</h2>
                    <p class="text-xs text-gray-500 hidden md:block">Upload gambar katalog / poster vendor &amp; AI akan mengisi form titik secara otomatis.</p>
                </div>
            </div>
            <div class="hidden lg:flex items-center gap-4">
                <!-- User Profile Moved Here -->
                <div class="flex items-center gap-3 px-3 py-1.5 rounded-xl hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                    <div class="hidden md:block overflow-hidden">
                        <p class="text-xs font-semibold text-gray-700 truncate">{{ auth()->user()->name }}</p>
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

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 scroll-smooth">
            <div class="max-w-4xl mx-auto space-y-6">

                <!-- Upload card -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800 text-sm">Upload Gambar Vendor</h3>
                        <span class="px-2 py-1 rounded-full bg-pink-50 text-pink-600 text-[10px] font-medium">
                            AI Extraction
                        </span>
                    </div>
                    <div id="uploadArea"
                         class="relative border border-dashed border-gray-300 rounded-lg h-28 flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition-colors">
                        <input type="file" id="imageInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                        <div id="uploadInitial" class="flex flex-col items-center text-center text-xs text-gray-500">
                            <i data-lucide="image" class="w-6 h-6 text-gray-300 mb-1"></i>
                            <span class="font-medium text-gray-600">Pilih, drag, atau <span class="text-pink-600">Paste (Ctrl+V)</span> gambar</span>
                            <span class="text-[10px] text-gray-400 mt-0.5">Format: JPG, PNG, WEBP (max 5MB)</span>
                        </div>
                        <div id="uploadProcessing" class="hidden flex flex-col items-center text-xs text-pink-600">
                            <div class="w-6 h-6 border-2 border-pink-200 border-t-pink-600 rounded-full animate-spin mb-1"></div>
                            <span>AI sedang membaca gambar...</span>
                        </div>
                        <div id="uploadDone" class="hidden flex flex-col items-center text-xs text-emerald-600">
                            <i data-lucide="check-circle" class="w-5 h-5 mb-1"></i>
                            <span>Berhasil! Form di bawah sudah terisi.</span>
                        </div>
                    </div>
                    <p id="uploadMessage" class="text-[11px] text-gray-500"></p>
                </div>

                <!-- Form Data Titik (hasil AI) -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">Hasil AI &amp; Form Data Titik</h3>
                        <span class="px-2 py-1 rounded-full bg-sky-50 text-sky-600 text-[10px] font-medium">
                            Minimal: Tipe Media, Ukuran, Alamat, Kota
                        </span>
                    </div>

                    @if ($errors->any())
                        <div class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="aiForm" method="POST" action="{{ route('generate-image.admin.extract.save') }}" class="space-y-3 text-xs">
                        @csrf
                        <input type="hidden" name="vendor_image" id="vendor_image">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Tipe Media</label>
                                <input type="text" name="media_type" id="media_type"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="title" id="title"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Panjang (m)</label>
                                <input type="number" step="0.01" name="width_m" id="width_m"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Tinggi (m)</label>
                                <input type="number" step="0.01" name="height_m" id="height_m"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Jumlah Muka</label>
                                <input type="number" name="faces" id="faces"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Orientasi</label>
                            <input type="text" name="orientation" id="orientation"
                                   class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs"
                                   placeholder="Horizontal / Vertikal">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Alamat Lengkap (Nama Jalan, Daerah & Kecamatan)</label>
                            <textarea name="address" id="address" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs"></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Kota / Kabupaten</label>
                                <input type="text" name="city" id="city"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="province" id="province"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Deskripsi View</label>
                            <textarea name="view_desc" id="view_desc" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs"></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Latitude</label>
                                <input type="text" name="latitude" id="latitude"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Longitude</label>
                                <input type="text" name="longitude" id="longitude"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Link Google Maps (jika ada)</label>
                            <input type="text" name="maps_link" id="maps_link"
                                   class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" id="notes" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs"></textarea>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-2">
                           
                            <button type="submit"
                                    class="px-3 py-2 rounded-lg bg-pink-600 hover:bg-pink-700 text-white text-[11px] font-medium flex items-center gap-1">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan Data
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>
</div>
@endsection

@push('scripts')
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

document.addEventListener('DOMContentLoaded', function () {
    const imageInput = document.getElementById('imageInput');
    const uploadArea = document.getElementById('uploadArea');
    const uploadInitial = document.getElementById('uploadInitial');
    const uploadProcessing = document.getElementById('uploadProcessing');
    const uploadDone = document.getElementById('uploadDone');
    const uploadMessage = document.getElementById('uploadMessage');

    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function setState(state) {
        uploadInitial.classList.add('hidden');
        uploadProcessing.classList.add('hidden');
        uploadDone.classList.add('hidden');
        if (state === 'initial') uploadInitial.classList.remove('hidden');
        if (state === 'processing') uploadProcessing.classList.remove('hidden');
        if (state === 'done') uploadDone.classList.remove('hidden');
    }

    function handleFile(file) {
        if (!file) return;

        setState('processing');
        uploadArea.classList.remove('border-gray-300','bg-gray-50');
        uploadArea.classList.add('border-pink-300','bg-pink-50');
        uploadMessage.textContent = '';

        const formData = new FormData();
        formData.append('image', file);

        fetch("{{ route('generate-image.admin.extract') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (!data.ok) {
                uploadMessage.textContent = data.message || 'Gagal memproses gambar.';
                uploadMessage.className = 'text-[11px] text-red-600';
                setState('initial');
                uploadArea.classList.add('border-gray-300','bg-gray-50');
                uploadArea.classList.remove('border-pink-300','bg-pink-50');
                return;
            }

            const d = data.data || {};
            document.getElementById('media_type').value  = d.media_type || '';
            document.getElementById('title').value       = d.title || '';
            document.getElementById('width_m').value     = d.width_m || '';
            document.getElementById('height_m').value    = d.height_m || '';
            document.getElementById('faces').value       = d.faces || '';
            document.getElementById('orientation').value = d.orientation || '';
            document.getElementById('address').value     = d.address || '';
            document.getElementById('city').value        = d.city || '';
            document.getElementById('province').value    = d.province || '';
            document.getElementById('view_desc').value   = d.view_desc || '';
            document.getElementById('latitude').value    = d.latitude || '';
            document.getElementById('longitude').value   = d.longitude || '';
            document.getElementById('latitude').value    = d.latitude || '';
            document.getElementById('longitude').value   = d.longitude || '';
            document.getElementById('maps_link').value   = d.maps_link || '';
            
            // Simpan path gambar vendor ke hidden input
            document.getElementById('vendor_image').value = d.vendor_image || '';

            uploadMessage.textContent = 'Berhasil ekstrak. Silakan cek & lengkapi jika ada yang kurang.';
            uploadMessage.className = 'text-[11px] text-emerald-600';
            setState('done');
        })
        .catch(err => {
            console.error(err);
            uploadMessage.textContent = 'Error saat menghubungi server / OpenAI.';
            uploadMessage.className = 'text-[11px] text-red-600';
            setState('initial');
            uploadArea.classList.add('border-gray-300','bg-gray-50');
            uploadArea.classList.remove('border-pink-300','bg-pink-50');
        });
    }

    if (imageInput) {
        imageInput.addEventListener('change', function (e) {
            handleFile(e.target.files[0]);
        });
    }

    // LISTENER PASTE ENEVNT
    document.addEventListener('paste', function(e) {
        const items = (e.clipboardData || e.originalEvent.clipboardData).items;
        for (let i = 0; i < items.length; i++) {
            if (items[i].type.indexOf('image') !== -1) {
                const file = items[i].getAsFile();
                handleFile(file);
                break; // Ambil image pertama aja
            }
        }
    });

    // tombol dummy data
    const btnDummy = document.getElementById('btnDummy');
    if (btnDummy) {
        btnDummy.addEventListener('click', function () {
            document.getElementById('media_type').value = 'Baliho';
            document.getElementById('title').value = 'BANDUNG UKURAN 4x8 1 MUKA HORIZONTAL';
            document.getElementById('width_m').value = 4;
            document.getElementById('height_m').value = 8;
            document.getElementById('faces').value = 1;
            document.getElementById('orientation').value = 'Horizontal';
            document.getElementById('address').value = 'Jl. Dipatiukur, Bandung';
            document.getElementById('city').value = 'Bandung';
            document.getElementById('province').value = 'Jawa Barat';
            document.getElementById('view_desc').value = 'Menghadap arus kendaraan utama Jl. Dipatiukur';
            uploadMessage.textContent = 'Contoh dummy diisi untuk demo.';
            uploadMessage.className = 'text-[11px] text-gray-600';
            setState('done');
        });
    }
});
</script>
@if(isset($mapsKey) && $mapsKey)
<script>
    let geocoder;

    function initMap() {
        geocoder = new google.maps.Geocoder();
        
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');

        // Geocoding Helper
        function checkAndGeocode() {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);

            if (!isNaN(lat) && !isNaN(lng)) {
                geocodeLatLng(lat, lng);
            }
        }

        if (latInput) latInput.addEventListener('change', checkAndGeocode);
        if (lngInput) lngInput.addEventListener('change', checkAndGeocode);

        // Maps Link Parser
        const mapsLinkInput = document.getElementById('maps_link');
        if (mapsLinkInput) {
            mapsLinkInput.addEventListener('change', function() {
                const url = this.value;
                if (!url) return;

                if (!url.startsWith('http')) return;

                this.style.opacity = '0.5';
                
                // Note: using the same endpoint as public form
                fetch('{{ route("generate-image.api.parse-maps-link") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ url: url })
                })
                .then(res => res.json())
                .then(data => {
                    this.style.opacity = '1';
                    if (data.ok) {
                        latInput.value = data.data.latitude;
                        lngInput.value = data.data.longitude;
                        checkAndGeocode();
                    } else {
                        if (url.includes('google.com/maps')) {
                            showAppModal('Gagal mengambil koordinat: ' + data.message, 'error');
                        }
                    }
                })
                .catch(e => {
                    this.style.opacity = '1';
                    console.error(e);
                });
            });
        }
    }

    function geocodeLatLng(lat, lng) {
        const latlng = { lat: lat, lng: lng };
        const addressInput = document.getElementById('address');
        if(addressInput) addressInput.placeholder = "Sedang mengambil alamat...";

        geocoder.geocode({ location: latlng }, (results, status) => {
            if (status === "OK") {
                if (results[0]) {
                    fillAddressFields(results[0]);
                } else {
                    console.warn("Tidak ditemukan hasil alamat.");
                }
            } else {
                console.error("Geocoder failed: " + status);
            }
        });
    }

    function fillAddressFields(result) {
        const addressComponents = result.address_components;
        let city = '';
        let province = '';

        addressComponents.forEach(component => {
            const types = component.types;
            if (types.includes('administrative_area_level_2')) {
                city = component.long_name;
            }
            if (types.includes('administrative_area_level_1')) {
                province = component.long_name;
            }
        });

        const cityInput = document.getElementById('city');
        const provInput = document.getElementById('province');
        const addrInput = document.getElementById('address');

        if(cityInput) cityInput.value = city;
        if(provInput) provInput.value = province;
        if(addrInput) addrInput.value = result.formatted_address;
    }

    // Script Validasi Alamat Pendek
    document.addEventListener('DOMContentLoaded', function() {
        // Form ID di extract.blade.php adalah 'aiForm'
        const form = document.getElementById('aiForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const addressEl = document.getElementById('address');
                if (addressEl) {
                    const address = addressEl.value.trim();
                    // Heuristik: Alamat lengkap (Jalan, Kec, Kota) biasanya > 25 karakter
                    if (address.length > 0 && address.length < 30) {
                        const confirmMsg = "Peringatan: Alamat Lengkap sepertinya belum detail.\n\n" +
                                           "Standar minimal: Nama Jalan, Daerah/Kelurahan, & Kecamatan.\n" +
                                           "(Contoh: Jl. Merdeka No. 10, Kec. Sumurbandung)\n\n" +
                                           "Yakin ingin menyimpan alamat ini?";
                         e.preventDefault();
                         showAppModal(confirmMsg, 'confirm', 'Konfirmasi Alamat', () => {
                             // Re-submit form programmatically, bypassing this listener
                             form.submit();
                         });
                    }
                }
            });
        }
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}&callback=initMap" async defer></script>
@endif
@endpush
