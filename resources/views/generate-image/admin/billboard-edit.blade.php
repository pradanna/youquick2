@extends('generate-image.layouts.app')

@section('title', 'Edit Data Titik Baliho #' . $billboard->id)

@section('content')
<div class="flex h-screen bg-gray-50 text-gray-900 overflow-hidden">
    <!-- Sidebar -->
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

                <a href="{{ route('generate-image.admin.dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group text-gray-500 hover:bg-gray-50 hover:text-gray-900">
                    <i data-lucide="database" class="w-5 h-5 text-gray-400 group-hover:text-gray-600"></i>
                    Menu Data
                </a>

                <a href="{{ route('generate-image.admin.extract.page') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-gray-500 hover:bg-gray-50 hover:text-gray-900">
                    <i data-lucide="image" class="w-5 h-5 text-gray-400 group-hover:text-gray-600"></i>
                    Ekstrak Image
                </a>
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
        <!-- Header -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-6 lg:px-10 z-10 sticky top-0">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div>
                    <h2 class="text-base md:text-xl font-semibold text-gray-800">Edit Data #{{ $billboard->id }}</h2>
                    <p class="text-xs text-gray-500 hidden md:block">Ubah informasi titik baliho secara manual.</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                 <a href="{{ route('generate-image.admin.dashboard') }}"
                   class="hidden md:flex px-3 py-1.5 rounded-full border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-100 items-center gap-1">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i> Kembali
                </a>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-10 scroll-smooth">
            <div class="max-w-4xl mx-auto space-y-6">

                <!-- Form Edit -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">Formulir Edit Data</h3>
                        <span class="px-2 py-1 rounded-full text-[10px] font-medium {{ $billboard->source_type === 'ai' ? 'bg-indigo-50 text-indigo-600' : 'bg-green-50 text-green-600' }}">
                            Sumber: {{ $billboard->source_type === 'ai' ? 'AI Extract' : 'Form Publik' }}
                        </span>
                    </div>

                    @if ($errors->any())
                        <div class="px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('generate-image.admin.billboard.update', $billboard->id) }}" class="space-y-3 text-xs">
                        @csrf
                        @method('PUT')
                        
                        {{-- ========================================== --}}
                        {{-- LAYOUT A: DATA DARI AI EXTRACT --}}
                        {{-- ========================================== --}}
                        @if ($billboard->source_type === 'ai')
                        
                        {{-- Fields: Media Type (Text), Title, Sizes, Faces, Orientation, Address, City, Province, View Desc, Lat/Lng, Maps Link, Notes --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Nama Vendor</label>
                                <input type="text" name="vendor_name" id="vendor_name" 
                                       value="{{ old('vendor_name', $billboard->vendor_name) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">WhatsApp Vendor</label>
                                <input type="text" name="vendor_whatsapp" id="vendor_whatsapp" 
                                       value="{{ old('vendor_whatsapp', $billboard->vendor_whatsapp) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Tipe Media</label>
                                <input type="text" name="media_type" id="media_type" 
                                       value="{{ old('media_type', $billboard->media_type) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Judul</label>
                                <input type="text" name="title" id="title" 
                                       value="{{ old('title', $billboard->title) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Panjang (m)</label>
                                <input type="number" step="0.01" name="width_m" id="width_m" 
                                       value="{{ old('width_m', $billboard->width_m) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Tinggi (m)</label>
                                <input type="number" step="0.01" name="height_m" id="height_m" 
                                       value="{{ old('height_m', $billboard->height_m) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Jumlah Muka</label>
                                <input type="number" name="faces" id="faces" 
                                       value="{{ old('faces', $billboard->faces) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Orientasi</label>
                            <input type="text" name="orientation" id="orientation" 
                                   value="{{ old('orientation', $billboard->orientation) }}"
                                   class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs"
                                   placeholder="Horizontal / Vertikal">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Alamat Lengkap (Nama Jalan, Daerah & Kecamatan)</label>
                            <textarea name="address" id="address" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('address', $billboard->address) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Kota / Kabupaten</label>
                                <input type="text" name="city" id="city" 
                                       value="{{ old('city', $billboard->city) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="province" id="province" 
                                       value="{{ old('province', $billboard->province) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Deskripsi View</label>
                            <textarea name="view_desc" id="view_desc" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('view_desc', $billboard->view_desc) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Latitude</label>
                                <input type="text" name="latitude" id="latitude" 
                                       value="{{ old('latitude', $billboard->latitude) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Longitude</label>
                                <input type="text" name="longitude" id="longitude" 
                                       value="{{ old('longitude', $billboard->longitude) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Link Google Maps (jika ada)</label>
                            <input type="text" name="maps_link" id="maps_link" 
                                   value="{{ old('maps_link', $billboard->maps_link) }}"
                                   class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Catatan</label>
                            <textarea name="notes" id="notes" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('notes', $billboard->notes) }}</textarea>
                        </div>


                        {{-- ========================================== --}}
                        {{-- LAYOUT B: DATA DARI FORM PUBLIK (DEFAULT) --}}
                        {{-- ========================================== --}}
                        @else

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Nama Vendor</label>
                                <input type="text" name="vendor_name" id="vendor_name" 
                                       value="{{ old('vendor_name', $billboard->vendor_name) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">WhatsApp Vendor</label>
                                <input type="text" name="vendor_whatsapp" id="vendor_whatsapp" 
                                       value="{{ old('vendor_whatsapp', $billboard->vendor_whatsapp) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Tipe Media</label>
                            <select name="media_type" id="media_type" class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                                <option value="">Pilih Tipe Media</option>
                                @php
                                    $types = ['Baliho', 'Billboard', 'Bando Jalan', 'LED Banner', 'JPO', 'Videotron', 'Neonbox', 'Vertikal Banner', 'Minibaliho'];
                                    $current = old('media_type', $billboard->media_type);
                                @endphp
                                @foreach($types as $t)
                                    <option value="{{ $t }}" {{ $current == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                                @if($current && !in_array($current, $types))
                                    <option value="{{ $current }}" selected>{{ $current }}</option>
                                @endif
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Panjang (m)</label>
                                <input type="number" step="0.01" name="width_m" id="width_m" 
                                       value="{{ old('width_m', $billboard->width_m) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Tinggi (m)</label>
                                <input type="number" step="0.01" name="height_m" id="height_m" 
                                       value="{{ old('height_m', $billboard->height_m) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Jumlah Muka</label>
                                <input type="number" name="faces" id="faces" 
                                       value="{{ old('faces', $billboard->faces) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Orientasi</label>
                            <select name="orientation" id="orientation" class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                                <option value="">Pilih Orientasi</option>
                                @php $selOr = old('orientation', $billboard->orientation); @endphp
                                <option value="V" {{ $selOr == 'V' || $selOr == 'Vertikal' ? 'selected' : '' }}>Vertikal (V)</option>
                                <option value="H" {{ $selOr == 'H' || $selOr == 'Horizontal' ? 'selected' : '' }}>Horizontal (H)</option>
                            </select>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Latitude</label>
                                <input type="text" name="latitude" id="latitude" 
                                       value="{{ old('latitude', $billboard->latitude) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Longitude</label>
                                <input type="text" name="longitude" id="longitude" 
                                       value="{{ old('longitude', $billboard->longitude) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Kota / Kabupaten</label>
                                <input type="text" name="city" id="city" 
                                       value="{{ old('city', $billboard->city) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="province" id="province" 
                                       value="{{ old('province', $billboard->province) }}"
                                       class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Alamat Lengkap (Nama Jalan, Daerah & Kecamatan)</label>
                            <textarea name="address" id="address" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('address', $billboard->address) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Deskripsi View</label>
                            <textarea name="view_desc" id="view_desc" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('view_desc', $billboard->view_desc) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Link Google Maps (jika ada)</label>
                            <input type="text" name="maps_link" id="maps_link"  
                                   value="{{ old('maps_link', $billboard->maps_link) }}"
                                   class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                            <textarea name="notes" id="notes" rows="2"
                                      class="w-full border border-gray-200 rounded-lg px-2 py-1.5 text-xs">{{ old('notes', $billboard->notes) }}</textarea>
                        </div>
                        @endif

                        <div class="flex flex-wrap gap-2 pt-4">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium flex items-center gap-2">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('generate-image.admin.dashboard') }}"
                               class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-medium">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    </div>
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>
</div>
@endsection

@push('scripts')
<script>
    // Sidebar Toggle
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
@endpush

@if(isset($mapsKey) && $mapsKey)
    @push('scripts')
    <script>
        let geocoder;

        function initMap() {
            geocoder = new google.maps.Geocoder();
            
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            function checkAndGeocode() {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);

                if (!isNaN(lat) && !isNaN(lng)) {
                    geocodeLatLng(lat, lng);
                }
            }

            if(latInput) latInput.addEventListener('change', checkAndGeocode);
            if(lngInput) lngInput.addEventListener('change', checkAndGeocode);

            // New: Parse Maps Link
            const mapsLinkInput = document.getElementById('maps_link');
            if (mapsLinkInput) {
                mapsLinkInput.addEventListener('change', function() {
                    const url = this.value;
                    if (!url) return;

                    // Validasi URL dasar
                    if (!url.startsWith('http')) return;

                    // Show loading state (optional UI feedback)
                    this.style.opacity = '0.5';
                    
                    fetch('{{ route("generate-image.api.parse-maps-link") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ url: url })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.style.opacity = '1';
                        if (data.ok) {
                            if(latInput) latInput.value = data.data.latitude;
                            if(lngInput) lngInput.value = data.data.longitude;
                            
                            // Trigger Geocoding (Address/City/Prov)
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
            
            // Tampilkan loading/feedback user (opsional)
            const addressInput = document.getElementById('address');
            if(addressInput) addressInput.placeholder = "Sedang mengambil alamat...";

            geocoder.geocode({ location: latlng }, (results, status) => {
                if (status === "OK") {
                    if (results[0]) {
                        console.log(results[0]);
                        fillAddressFields(results[0]);
                    } else {
                        showAppModal("Tidak ditemukan hasil alamat untuk koordinat tersebut.", 'error');
                    }
                } else {
                    console.error("Geocoder failed due to: " + status);
                }
            });
        }

        function fillAddressFields(result) {
            const addressComponents = result.address_components;
            let city = '';
            let province = '';

            // Loop components untuk cari kota & provinsi
            addressComponents.forEach(component => {
                const types = component.types;
                if (types.includes('administrative_area_level_2')) { // Kota/Kab
                    city = component.long_name;
                }
                if (types.includes('administrative_area_level_1')) { // Provinsi
                    province = component.long_name;
                }
            });

            // Isi field
            const cityInput = document.getElementById('city');
            const provInput = document.getElementById('province');
            const addrInput = document.getElementById('address');

            if(cityInput) cityInput.value = city;
            if(provInput) provInput.value = province;
            if(addrInput) addrInput.value = result.formatted_address;
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}&callback=initMap" async defer></script>
    @endpush
@endif
