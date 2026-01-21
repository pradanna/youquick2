@extends('generate-image.layouts.app')

@section('title','Form Titik Baliho')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-lg md:text-xl font-bold">Form Input Titik Baliho</h1>
            <p class="text-sm text-gray-500">Vendor bisa mengisi data titik di sini.</p>
        </div>
        @auth
            <a href="{{ route('generate-image.admin.dashboard') }}"
               class="text-xs bg-gray-900 text-white px-4 py-2 rounded-lg">Kembali</a>
        @endauth
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 rounded bg-emerald-50 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('generate-image.form.store') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4 text-sm">
        @csrf

        <div class="grid md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Vendor</label>
                <input name="vendor_name" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">WhatsApp Vendor</label>
                <input name="vendor_whatsapp" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm" />
            </div>
        </div>

        <div class="grid md:grid-cols-1 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tipe Media</label>
                <select name="media_type" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
                    <option value="">Pilih Tipe Media</option>
                    <option value="Baliho">Baliho</option>
                    <option value="Billboard">Billboard</option>
                    <option value="Bando Jalan">Bando Jalan</option>
                    <option value="LED Banner">LED Banner</option>
                    <option value="JPO">JPO</option>
                    <option value="Videotron">Videotron</option>
                    <option value="Neonbox">Neonbox</option>
                    <option value="Vertikal Banner">Vertikal Banner</option>
                    <option value="Minibaliho">Minibaliho</option>
                </select>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Panjang (m)</label>
                <input type="number" step="0.01" name="width_m" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Tinggi (m)</label>
                <input type="number" step="0.01" name="height_m" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah Muka</label>
                <input type="number" name="faces" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Orientasi</label>
            <select name="orientation" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
                <option value="">Pilih Orientasi</option>
                <option value="V">Vertikal (V)</option>
                <option value="H">Horizontal (H)</option>
            </select>

        </div>

        <div class="grid md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Latitude</label>
                <input name="latitude" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Longitude</label>
                <input name="longitude" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Kota / Kabupaten</label>
                <input name="city" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Provinsi</label>
                <input name="province" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap (Nama Jalan, Daerah & Kecamatan)</label>
            <textarea name="address" rows="2" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm"></textarea>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi View</label>
            <textarea name="view_desc" rows="2" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm"></textarea>
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Link Google Maps (jika ada)</label>
            <input name="maps_link" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm">
        </div>

        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Catatan Tambahan</label>
            <textarea name="notes" rows="2" class="w-full border rounded-lg px-3 py-2 text-base md:text-sm"></textarea>
        </div>

        <button type="submit"
                class="mt-2 bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg text-sm">
            Kirim Data Titik
        </button>
    </form>
</div>
@endsection
@if($mapsKey)
    @push('scripts')
    <script>
        let geocoder;

        function initMap() {
            geocoder = new google.maps.Geocoder();
            
            const latInput = document.querySelector('input[name="latitude"]');
            const lngInput = document.querySelector('input[name="longitude"]');

            function checkAndGeocode() {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);

                if (!isNaN(lat) && !isNaN(lng)) {
                    geocodeLatLng(lat, lng);
                }
            }

            latInput.addEventListener('change', checkAndGeocode);
            lngInput.addEventListener('change', checkAndGeocode);

            // New: Parse Maps Link
            const mapsLinkInput = document.querySelector('input[name="maps_link"]');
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
                            latInput.value = data.data.latitude;
                            lngInput.value = data.data.longitude;
                            
                            // Trigger Geocoding (Address/City/Prov)
                            checkAndGeocode();
                        } else {
                            if (url.includes('google.com/maps')) {
                                alert('Gagal mengambil koordinat: ' + data.message);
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
            const addressInput = document.querySelector('textarea[name="address"]');
            addressInput.placeholder = "Sedang mengambil alamat...";

            geocoder.geocode({ location: latlng }, (results, status) => {
                if (status === "OK") {
                    if (results[0]) {
                        console.log(results[0]);
                        fillAddressFields(results[0]);
                    } else {
                        alert("Tidak ditemukan hasil alamat untuk koordinat tersebut.");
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
            document.querySelector('input[name="city"]').value = city;
            document.querySelector('input[name="province"]').value = province;
            document.querySelector('textarea[name="address"]').value = result.formatted_address;
        }

        // Script Validasi Alamat Pendek
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const address = document.querySelector('textarea[name="address"]').value.trim();
                    // Heuristik: Alamat lengkap (Jalan, Kec, Kota) biasanya > 25 karakter
                    if (address.length > 0 && address.length < 30) {
                        const confirmMsg = "Peringatan: Alamat Lengkap sepertinya belum detail.\n\n" +
                                           "Standar minimal: Nama Jalan, Daerah/Kelurahan, & Kecamatan.\n" +
                                           "(Contoh: Jl. Merdeka No. 10, Kec. Sumurbandung)\n\n" +
                                           "Yakin ingin menyimpan alamat ini?";
                        if (!confirm(confirmMsg)) {
                            e.preventDefault(); 
                        }
                    }
                });
            }
        });
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}&callback=initMap" async defer></script>
    @endpush
@endif
