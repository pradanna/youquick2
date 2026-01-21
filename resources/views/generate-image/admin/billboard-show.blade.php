@extends('generate-image.layouts.app') 

@section('title', 'Preview Poster Titik #'.$billboard->id)

@section('content')
@php
    $media   = strtoupper($billboard->media_type ?: 'BALIHO');
    $w       = $billboard->width_m;
    $h       = $billboard->height_m;
    $sizeStr = ($w && $h)
        ? rtrim(rtrim($w, '0'),'.').'x'.rtrim(rtrim($h, '0'),'.')
        : null;
    $faces   = $billboard->faces ? $billboard->faces.' MUKA' : null;
    $ori     = $billboard->orientation ? strtoupper($billboard->orientation) : null;

    $headlineParts = [];
    $headlineParts[] = $media.' UKURAN';
    if ($sizeStr) $headlineParts[] = $sizeStr;
    if ($faces)   $headlineParts[] = $faces;
    if ($ori)     $headlineParts[] = $ori;
    $headline = implode(' ', $headlineParts);

    $addressLine = $billboard->address;
    if ($billboard->city || $billboard->province) {
        $addressLine .= $addressLine ? ', ' : '';
        $addressLine .= trim(($billboard->city ?: '').', '.($billboard->province ?: ''), ', ');
    }

    $latLng = ($billboard->latitude && $billboard->longitude)
        ? $billboard->latitude . ', ' . $billboard->longitude
        : null;

    $hasArrow   = $billboard->arrow_angle !== null;
    $arrowAngle = $billboard->arrow_angle ?? 0;

    $mapLat = $billboard->map_latitude  ?? $billboard->latitude;
    $mapLng = $billboard->map_longitude ?? $billboard->longitude;
    $mapZoom = $billboard->map_zoom ?? 17;

    $svHeading = $billboard->sv_heading ?? 0;
    $svPitch   = $billboard->sv_pitch ?? 0;
    $svZoom    = $billboard->sv_zoom ?? 1;
    $svImage   = $billboard->streetview_image;

    $f_city = $billboard->city ?: ($billboard->regency ?: 'Kota');
    $f_size = $sizeStr ?: 'Ukuran';
    
    $rawAddr = $billboard->address ?: 'Jalan';
    $addrWords = preg_split('/\s+/', $rawAddr);
    $f_road = implode(' ', array_slice($addrWords, 0, 4));
    
    $f_vendor = $billboard->vendor_name ?: 'Vendor';

    $nameRaw = "{$f_city}-{$f_size}-{$f_road}-{$f_vendor}_";
    
    $nameClean = preg_replace('/[^A-Za-z0-9\-\.\_\s]/', '', $nameRaw);
    $downloadFilename = trim($nameClean) . '.png';
@endphp
<div id="app" class="flex h-screen bg-gray-50 text-gray-900 overflow-hidden">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-100 shadow-xl lg:shadow-none transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="h-full flex flex-col">
            <div class="h-20 flex items-center justify-between px-8 border-b border-gray-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-pink-600 rounded-lg flex items-center justify-center text-white"><i data-lucide="wand-2" class="w-5 h-5"></i></div>
                    <span class="text-base md:text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-pink-600 to-rose-600">
                        Generate Image
                    </span>
                </div>
                <button id="close-sidebar" class="lg:hidden text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <nav class="flex-1 py-6 px-4 space-y-2">
                <a href="{{ route('generate-image.admin.dashboard') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-gray-500 hover:bg-gray-50 hover:text-gray-900">
                    <i data-lucide="database" class="w-5 h-5 text-gray-400 group-hover:text-gray-600"></i> Menu Data
                </a>
                <a href="{{ route('generate-image.admin.extract.page') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-gray-500 hover:bg-gray-50 hover:text-gray-900">
                    <i data-lucide="image" class="w-5 h-5 text-gray-400 group-hover:text-gray-600"></i> Ekstrak Image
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

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-16 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-4 lg:px-6 z-10 sticky top-0">
            <div class="flex items-center gap-3">
                <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100"><i data-lucide="menu" class="w-6 h-6"></i></button>
            </div>
            <div class="hidden lg:flex items-center gap-4">
               <div class="flex items-center gap-3 pl-2 pr-4 py-1.5 rounded-xl border border-gray-200 bg-white">
                    <div class="w-8 h-8 rounded-full bg-pink-600 flex items-center justify-center text-white"><i data-lucide="user" class="w-4 h-4"></i></div>
                    <span class="hidden md:block text-xs font-bold text-gray-700">{{ auth()->user()->username ?? 'User' }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-3 md:p-6 scroll-smooth bg-slate-100">
             <div class="w-full max-w-[210mm] mx-auto mb-4 flex flex-col md:flex-row items-center justify-between gap-3">
        <div>
            <p class="text-[10px] uppercase tracking-widest md:tracking-[.25em] text-slate-400 font-semibold">
                Preview Poster
            </p>
            <h1 class="text-lg md:text-2xl font-bold text-slate-900 mt-1">
                Titik #{{ $billboard->id }} — {{ $billboard->title ?: 'Space Iklan' }}
            </h1>
            <p class="text-[11px] text-slate-500 mt-1">
                Sumber data:
                <span class="font-semibold text-slate-700">{{ strtoupper($billboard->source_type) }}</span>
                @if($billboard->vendor_name)
                    · Vendor: {{ $billboard->vendor_name }}
                @endif
            </p>
        </div>
        <div class="grid grid-cols-2 md:flex md:flex-wrap gap-2 w-full md:w-auto">
            <!-- Split Screen Toggle -->
            <button type="button"
                    id="btn-split-screen"
                    class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-lg border border-pink-200 bg-pink-50 text-[11px] font-medium text-pink-700 hover:bg-pink-100 transition-colors">
                <i data-lucide="columns" class="w-3.5 h-3.5"></i>
                Split Screen
            </button>

            <!-- Map Overlay Toggle -->
            <button type="button"
                    id="btn-toggle-traffic"
                    class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-lg border border-sky-200 bg-sky-50 text-[11px] font-medium text-sky-700 hover:bg-sky-100 transition-colors"
                    title="Tampilkan Data Traffic & Harga">
                <i data-lucide="map" class="w-3.5 h-3.5"></i>
                Info Map
            </button>

            <a href="{{ route('generate-image.admin.dashboard') }}"
               class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-lg border border-slate-200 bg-white text-[11px] font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                Kembali
            </a>
            
            <button type="button"
                    id="btn-download-poster"
                    class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-lg bg-slate-900 text-white text-[11px] font-medium hover:bg-black transition-colors shadow-sm">
                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                Download Poster
            </button>
        </div>
    </div>

    <!-- MAIN LAYOUT: Split Screen Container -->
    <div id="main-container" class="flex flex-col xl:flex-row gap-6 justify-center items-start">
        
        <!-- LEFT: Poster Area -->
        <div id="poster-area" class="w-full flex justify-center">
             <!-- (Isi poster-sheet akan ada di sini) -->
        {{-- Font Montserrat --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700;800&display=swap" rel="stylesheet">


    <style>
        /* Standar A4 Styles */
        .font-montserrat { font-family: 'Montserrat', sans-serif; }
        
        /* A4 Width: 210mm. Height: 297mm. */
        #poster-sheet {
            width: 210mm;
            min-height: 297mm;
            padding-top: 15mm !important;
            padding-bottom: 20mm;
            padding-left: 20mm;
            padding-right: 20mm; 
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            margin-left: auto;
            margin-right: auto;
            position: relative;
            color: #000;
        }

        /* Foto 15cm x 11cm (Taller) */
        .poster-image-container {
            width: 150mm;
            height: 110mm;
            margin-left: auto;
            margin-right: auto;
            background-color: #e2e8f0; 
            position: relative;
            overflow: hidden;
            border: 1px solid #94a3b8;
        }
        
        /* Typography Specs - ALL BOLD per request */
        .poster-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900; /* Black/ExtraBold */
            font-size: 26pt; 
            line-height: 1.1;
            text-transform: uppercase;
            text-align: center;
            color: #000000;
            letter-spacing: -0.5px;
            white-space: nowrap;
        }

        .poster-address {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700; /* Bold */
            font-size: 11pt;
            margin-top: 4px;
            text-align: center;
            color: #000000;
            line-height: 1.35;
            padding-left: 5mm;
            padding-right: 5mm;
        }

        .poster-center-text {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800; /* ExtraBold */
            font-size: 13pt; 
            text-align: center;
            color: #000000;
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin: 0; /* Reset default p margin */
        }

        .view-text {
             font-family: 'Montserrat', sans-serif;
             font-weight: 700; /* Bold */
             font-size: 10pt;
             text-align: center;
             margin-top: 4px;
             color: #000000;
        }

        /* Spacings - STRICT CENTERING - COMPACT PX */
        /* Use PADDING to avoid html2canvas margin collapse/shift issues */
        .space-text-to-img1 { padding-top: 0; } 
        .space-img1-to-text { 
            padding-top: 0; 
            padding-bottom: 0; 
        } 
        .space-text-to-img2 { margin-top: 0; } /* Handled by text block above */

        /* Pin Teardrop Style */
        .pin-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            pointer-events: none;
            z-index: 20;
            margin-top: -2px; 
        }
        .pin-head {
            width: 70px;
            height: 70px;
            background-color: #00acc1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 11pt;
            line-height: 1.1;
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
            border: 3px solid #ffffff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            z-index: 2;
            padding-top: 0; 
            padding-bottom: 4px; /* Lift text slightly */
            line-height: 1.1;
        }
        .pin-tip {
            width: 0;
            height: 0;
            border-left: 14px solid transparent;
            border-right: 14px solid transparent;
            border-top: 22px solid #00acc1;
            margin-top: -6px;
            z-index: 1;
            filter: drop-shadow(0 2px 2px rgba(0,0,0,0.15));
        }
        .pin-shadow {
            width: 20px;
            height: 6px;
            background: rgba(0,0,0,0.3);
            border-radius: 50%;
            margin-top: -2px;
            filter: blur(1.5px);
        }

        /* Active Pin State when Editing */
        .pin-container.pin-active {
            pointer-events: auto !important;
            cursor: grab !important;
            z-index: 50 !important; /* Ensure on top of everything */
        }
        .pin-container.pin-active:active {
            cursor: grabbing !important;
        }

        /* HIDE GOOGLE ATTRIBUTION (User Request) */
        .poster-image-container .gmnoprint,
        .poster-image-container .gm-style-cc,
        .poster-image-container a[href^="https://maps.google.com/maps"],
        .poster-image-container img[src*="google_white"],
        .poster-image-container img[src*="google4"] {
            display: none !important;
        }

        /* ZOOM to crop static Google Logo (burned in image) */
        #streetview-static {
            transform: scale(1.08);
            transform-origin: center center;
        }

        /* Hide Scrollbar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* HIDE GOOGLE UI IN MAGNIFIER */
        #sv-magnifier .gmnoprint,
        #sv-magnifier .gm-style-cc,
        #sv-magnifier .gm-style-pbc,
        #sv-magnifier a, 
        #sv-magnifier span,
        #sv-magnifier div[style*="position: absolute; right: 0px; bottom: 0px"] { /* Often the bottom right container */
            display: none !important;
        }
        /* Ensure crosshair and SVG remain visible (pointer-events-none handles interaction) */
    </style>

    {{-- Lembaran poster ala A4 --}}
    <div id="poster-scroll-container" class="w-full overflow-x-auto no-scrollbar pb-10 transition-all duration-300">
        <div id="poster-sheet" class="font-montserrat origin-top mx-auto">
            
            {{-- HEADER: JUDUL --}}
            <div class="text-center w-full">
                <h2 class="poster-title">
                    {{ $headline }}
                </h2>

                @if($addressLine)
                    <p class="poster-address">
                        {{ $addressLine }}
                    </p>
                @endif
                
                @if($billboard->view_desc)
                    <p class="view-text">
                        View : {{ $billboard->view_desc }}
                    </p>
                @endif
            </div>

            {{-- STREET VIEW --}}
            <div class="space-text-to-img1">
                <div style="height: 8px; width: 100%;"></div> <!-- Layout Spacer 1 -->
                <div class="poster-image-container">
                    @if($latLng && $mapsKey)
                        <div id="sv-container" class="w-full h-full relative">
                            {{-- Panorama interaktif --}}
                            <div
                                id="streetview-wrapper"
                                class="w-full h-full"
                                data-lat="{{ $billboard->latitude }}"
                                data-lng="{{ $billboard->longitude }}"
                                data-sv-heading="{{ $svHeading }}"
                                data-sv-pitch="{{ $svPitch }}"
                                data-sv-zoom="{{ $svZoom }}"
                            ></div>

                            {{-- Gambar statis Street View --}}
                            @if($svImage)
                                <img
                                    id="streetview-static"
                                    src="{{ route('generate-image.admin.billboard.streetViewImage', $billboard->id) }}"
                                    alt="Street View Titik #{{ $billboard->id }}"
                                    class="w-full h-full object-cover absolute inset-0"
                                >
                            @endif

                            <div id="sv-blocker" class="absolute inset-0 z-20"></div>

                            <!-- Magnifier (Hidden) -->
                            <div id="sv-magnifier" class="hidden absolute w-40 h-40 rounded-lg border-4 border-white shadow-2xl z-[80] overflow-hidden pointer-events-none bg-slate-200 transform -translate-x-1/2 -translate-y-1/2">
                                <div id="sv-magnifier-pano" class="w-full h-full"></div>
                                <svg id="mag-svg-layer" class="absolute inset-0 w-full h-full pointer-events-none" style="z-index: 10;">
                                    <line id="mag-line-1" x1="50%" y1="50%" x2="50%" y2="0" stroke="#ef4444" stroke-width="3" />
                                    <line id="mag-line-2" x1="50%" y1="50%" x2="100%" y2="50%" stroke="#ef4444" stroke-width="3" />
                                </svg>
                                <!-- Crosshair center (White dot with Red border) -->
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="z-index: 20;">
                                    <div class="w-2.5 h-2.5 bg-white rounded-full border-2 border-red-500 shadow-sm"></div>
                                </div>
                            </div>

                            <!-- Overwrite Modal (Hidden) -->
                             <div id="sv-overwrite-modal" class="hidden absolute inset-0 z-[100] flex items-center justify-center bg-black/50">
                                <div class="bg-white p-6 rounded-lg shadow-xl text-center max-w-sm">
                                    <p class="mb-4 text-slate-800 font-medium">Kotak seleksi sudah ada. Buat baru?<br><span class="text-sm text-slate-500">(Kotak lama akan dihapus)</span></p>
                                    <div class="flex justify-center space-x-3">
                                         <button type="button" id="btn-overwrite-yes" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium transition">Ya, Buat Baru</button>
                                         <button type="button" id="btn-overwrite-no" class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300 font-medium transition">Batal</button>
                                    </div>
                                </div>
                             </div>

                            {{-- TRAFFIC & PRICE OVERLAY (Hidden by Default) --}}
                            <div id="traffic-overlay" class="hidden absolute bottom-4 left-0 right-0 z-30 px-6 flex justify-between items-end font-montserrat">
                                <!-- Box Kiri: Data Traffic -->
                                <div id="box-traffic" class="bg-[#29b6d8] text-white px-4 pt-1 pb-3 text-[14px] font-bold shadow-md tracking-wide flex items-center justify-center leading-none" 
                                     style="min-width: 220px;">
                                    Data Traffic : <span id="traffic-val" class="ml-1">Loading...</span>/Day
                                </div>

                                <!-- Box Kanan: Harga (Editable) -->
                                <div id="box-price" class="bg-[#29b6d8] text-white px-4 pt-1 pb-3 text-[14px] font-bold shadow-md tracking-wide flex items-center justify-center gap-1 leading-none" 
                                     style="min-width: 260px;">
                                    <span>Harga : Rp </span>
                                    <span id="price-val" contenteditable="true" class="outline-none border-b border-transparent hover:border-white/50 focus:border-white px-1 cursor-text min-w-[100px] text-left" spellcheck="false"></span>
                                    <span>/Bln</span>
                                </div>
                            </div>

                            {{-- Toolbar SV Overlay --}}
                            @if($latLng)
                            {{-- LEFT Toolbar (Magnify) --}}
                            <div id="sv-left-toolbar" class="absolute top-2 left-2 z-50 print:hidden flex gap-2">
                                <button type="button"
                                        id="btn-sv-magnify"
                                        class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white/90 backdrop-blur-sm shadow-sm hover:bg-slate-50 text-base leading-none"
                                        title="Fitur Generate Kotak Biru ">
                                    🔍
                                </button>
                                
                                <!-- Tombol Konfirmasi (Hidden by default) -->
                                <div id="sv-confirm-controls" class="hidden flex gap-2">
                                     <button type="button" id="btn-sv-confirm" class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white/90 backdrop-blur-sm shadow-sm hover:bg-slate-50 text-base leading-none" title="Simpan Kotak">
                                        ✅
                                    </button>
                                     <button type="button" id="btn-sv-cancel" class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 bg-white/90 backdrop-blur-sm shadow-sm hover:bg-slate-50 text-base leading-none" title="Batal">
                                        ❌
                                    </button>
                                </div>
                            </div>

                            <div id="sv-toolbar" class="absolute top-2 right-2 z-50 print:hidden flex gap-1 bg-white/90 backdrop-blur-sm p-1.5 rounded border border-slate-200 shadow-sm text-[11px] text-slate-500">
                                <button type="button"
                                        id="btn-sv-edit"
                                        class="px-3 py-1.5 rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium">
                                    Edit Street View
                                </button>
                                <form id="form-sv"
                                      method="POST"
                                      action="{{ route('generate-image.admin.billboard.updateStreetView', $billboard->id) }}"
                                      class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="sv_heading" id="input-sv-heading" value="{{ $svHeading }}">
                                    <input type="hidden" name="sv_pitch"   id="input-sv-pitch"   value="{{ $svPitch }}">
                                    <input type="hidden" name="sv_zoom"    id="input-sv-zoom"    value="{{ $svZoom }}">
                                    <button type="submit"
                                            id="btn-sv-save"
                                            class="px-3 py-1.5 rounded bg-emerald-600 text-white disabled:bg-slate-300 font-medium"
                                            disabled>
                                        Simpan
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    @elseif($latLng)
                         <iframe
                            class="w-full h-full"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ $billboard->latitude }},{{ $billboard->longitude }}&hl=id&z=18&output=embed">
                        </iframe>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs">
                            <i data-lucide="map-pin" class="w-8 h-8 mb-2"></i>
                            <p>Street View belum tersedia.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- TEXT TENGAH (Lat Long) --}}
            <div class="space-img1-to-text text-center relative">
                <!-- Spacer Above (Street View -> Text) -->
                <div style="height: 20px; width: 100%; overflow: hidden;"></div> 
                
                <p class="poster-center-text">
                    Latitude Longitude : {{ $billboard->latitude }}, {{ $billboard->longitude }}
                </p>

                <!-- Spacer Below (Text -> Map) -->
                <div style="height: 30px; width: 100%; overflow: hidden;"></div>

                @if($latLng)
            {{-- MAP BAWAH + Titik Lokasi --}}
            <div class="space-text-to-img2">
                <div
                    class="poster-image-container relative"
                    @if($latLng && $mapsKey)
                        id="poster-map-wrapper"
                        data-lat="{{ $billboard->latitude }}"
                        data-lng="{{ $billboard->longitude }}"
                        data-map-lat="{{ $mapLat }}"
                        data-map-lng="{{ $mapLng }}"
                        data-map-zoom="{{ $mapZoom }}"
                    @endif
                >
                    @if($latLng && $mapsKey)
                        <div id="poster-map" class="w-full h-full"></div>
                        
                        {{-- Toolbar Map Overlay --}}
                        <div id="map-toolbar" class="absolute top-2 right-2 z-50 print:hidden flex gap-1 bg-white/90 backdrop-blur-sm p-1.5 rounded border border-slate-200 shadow-sm text-[11px] text-slate-500">
                             <button type="button"
                                    id="btn-arrow-edit"
                                    class="px-3 py-1.5 rounded border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 font-medium">
                                Edit Arah
                            </button>
                            <div id="arrow-history-controls" class="hidden flex gap-1 border-l border-slate-200 pl-1 ml-1">
                                <button type="button" id="btn-arrow-undo" class="p-1 rounded hover:bg-slate-100 disabled:opacity-30" disabled title="Undo (Ctrl+Z)">
                                    <i data-lucide="undo-2" class="w-4 h-4"></i>
                                </button>
                                <button type="button" id="btn-arrow-redo" class="p-1 rounded hover:bg-slate-100 disabled:opacity-30" disabled title="Redo (Ctrl+Y)">
                                    <i data-lucide="redo-2" class="w-4 h-4"></i>
                                </button>
                                <button type="button" id="btn-arrow-delete" class="p-1 rounded text-red-500 hover:bg-red-50 disabled:opacity-30" disabled title="Hapus Panah Terpilih (Delete)">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                            <form id="form-arrow"
                                  method="POST"
                                  action="{{ route('generate-image.admin.billboard.updateArrow', $billboard->id) }}"
                                  class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="arrow_angle" id="input-arrow-angle" value="{{ $hasArrow ? $arrowAngle : '' }}">
                                <input type="hidden" name="arrows" id="input-arrows" value="">
                                <input type="hidden" name="map_latitude" id="input-map-lat" value="{{ $mapLat }}">
                                <input type="hidden" name="map_longitude" id="input-map-lng" value="{{ $mapLng }}">
                                <input type="hidden" name="map_zoom" id="input-map-zoom" value="{{ $mapZoom }}">
                                <button type="submit"
                                        id="btn-arrow-save"
                                        class="px-3 py-1.5 rounded bg-indigo-600 text-white disabled:bg-slate-300 font-medium"
                                        disabled>
                                    Simpan
                                </button>
                            </form>
                        </div>
                    @elseif($latLng)
                        <iframe
                            class="w-full h-full"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q={{ $billboard->latitude }},{{ $billboard->longitude }}&hl=id&z=17&output=embed">
                        </iframe>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">
                            <p>Peta lokasi belum tersedia.</p>
                        </div>
                    @endif

                    @if($latLng)
                        {{-- New Titik Lokasi Style (Teardrop) --}}
                        <div id="pin-centering-wrapper" class="pin-container transition-transform duration-0 ease-linear">
                            <div class="pin-head">
                                Titik<br>Lokasi
                            </div>
                            <div class="pin-tip"></div>
                            <div class="pin-shadow"></div>
                        </div>

                        {{-- Helper line + arrows --}}
                        <div id="arrow-layer" class="pointer-events-none absolute inset-0 z-10">
                            <div id="arrow-line" style="display: none;">
                                <div class="flex items-center">
                                    <div id="arrow-shaft" class="h-[2px] bg-red-500 origin-left"></div>
                                    <div class="w-0 h-0 border-l-[10px] border-l-red-500 border-y-[6px] border-y-transparent"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
    

    </div><!-- Inner wrapper end -->
    </div><!-- End of poster-area -->

    <!-- RIGHT: Vendor Image Area (Hidden by default) -->
    <div id="vendor-area" class="hidden w-full xl:w-1/2 h-[500px] md:h-[800px] bg-slate-800 rounded-xl shadow-2xl overflow-hidden relative border border-slate-600 flex flex-col transition-all duration-500 ease-out transform">
        <div class="bg-slate-900 text-white px-4 py-2 flex items-center justify-between z-10 shadow-md">
            <h3 class="text-sm font-semibold flex items-center gap-2">
                <i data-lucide="image" class="w-4 h-4 text-pink-400"></i>
                Gambar Vendor
            </h3>
            <div class="flex items-center gap-1">
                <button type="button" id="btn-zoom-in" class="bg-slate-700 hover:bg-slate-600 p-1.5 rounded" title="Zoom In">+</button>
                <button type="button" id="btn-zoom-out" class="bg-slate-700 hover:bg-slate-600 p-1.5 rounded" title="Zoom Out">-</button>
                <button type="button" id="btn-reset-zoom" class="bg-slate-700 hover:bg-slate-600 px-2 py-1.5 rounded">Reset</button>
            </div>
        </div>
        
        <div class="flex-1 overflow-hidden relative bg-slate-800 cursor-move" id="vendor-image-container">
            {{-- Vendor Image --}}
            <img src="{{ $billboard->vendor_image ? route('generate-image.admin.billboard.vendorImage', $billboard->id) : '' }}" 
                 id="vendor-image-img"
                 class="{{ $billboard->vendor_image ? '' : 'hidden' }} absolute left-1/2 top-1/2 origin-center transition-transform duration-100 ease-out"
                 style="max-width: none;"
                 alt="Gambar Vendor">

            {{-- Upload Area (Empty State + Hidden Input) --}}
            <div id="vendor-upload-area" 
                 class="{{ $billboard->vendor_image ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center bg-slate-800 text-slate-400 hover:bg-slate-750 transition-colors"
                 style="z-index: 20;">
                
                <div id="upload-instruction" class="flex flex-col items-center justify-center text-center p-6 border-2 border-dashed border-slate-600 rounded-xl cursor-pointer hover:border-indigo-500 hover:text-indigo-400 transition-all w-3/4 max-w-sm">
                    <i data-lucide="image-off" class="w-12 h-12 mb-3 opacity-50"></i>
                    <h4 class="text-sm font-semibold mb-1 text-slate-300">Gambar Tidak Tersedia</h4>
                    <p class="text-[10px] text-slate-500">Silahkan upload manual jika ada<br>(Klik atau Drag & Drop)</p>
                </div>

                <div id="upload-progress" class="hidden flex-col items-center justify-center">
                    <div class="w-8 h-8 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <span class="text-xs text-indigo-400 animate-pulse">Mengupload...</span>
                </div>
            </div>

            {{-- Input File (Outside Upload Area to be accessible anytime if needed, though usually triggered by instruction click) --}}
            <input type="file" id="input-vendor-upload" class="hidden" accept="image/*">
        </div>
        <div class="px-4 py-2 bg-slate-900 text-slate-400 text-[10px] text-center">
            Tips: Drag untuk geser, gunakan tombol di atas untuk zoom.
        </div>
    </div>

</div><!-- End of main-container -->
        </main>
    </div>
    <!-- Mobile Backdrop -->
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

    function fitPoster() {
        const container = document.getElementById('poster-scroll-container');
        const sheet = document.getElementById('poster-sheet');
        if (!container || !sheet) return;
        
        // A4 Width in px (approx 210mm)
        // 210mm * 3.7795 px/mm ~ 793.7px
        // Let's use a safe value slightly larger to ensure padding
        const A4_WIDTH_PX = 800;
        
        const screenW = container.clientWidth;
        
        if (screenW < A4_WIDTH_PX) {
            const scale = screenW / (A4_WIDTH_PX);
            // Use zoom for WebKit (Android/iOS) as it handles layout reflow nicely
            sheet.style.zoom = scale;
        } else {
            sheet.style.zoom = 1;
        }
    }
    
    window.addEventListener('resize', fitPoster);
    document.addEventListener('DOMContentLoaded', fitPoster);
    // Give it a moment for layout to settle
    setTimeout(fitPoster, 500);
</script>
@endsection

@push('scripts')
@if($latLng && $mapsKey)
<script>
    const savedBox = @json($billboard->validation_box ?? null);

    function initPosterMaps() {
        const svWrapper  = document.getElementById('streetview-wrapper');
        const svStatic   = document.getElementById('streetview-static');
        const svBlocker  = document.getElementById('sv-blocker');
        const mapWrapper = document.getElementById('poster-map-wrapper');

        if (!svWrapper && !mapWrapper) return;

        const baseEl = svWrapper || mapWrapper;
        const lat = parseFloat(baseEl.dataset.lat);
        const lng = parseFloat(baseEl.dataset.lng);
        const center = { lat: lat, lng: lng };
        
        let map = null;
        let marker = null;

        // === STREET VIEW ===
        // === STREET VIEW ===
        // Make Global for Magnifier access
        window.svPano = null;
        let svPano = null; // Local ref for convenience in this scope, synced below
        const btnSvEdit      = document.getElementById('btn-sv-edit');
        const btnSvSave      = document.getElementById('btn-sv-save');
        const inputSvHeading = document.getElementById('input-sv-heading');
        const inputSvPitch   = document.getElementById('input-sv-pitch');
        const inputSvZoom    = document.getElementById('input-sv-zoom');
        let svEditMode       = false; // Lifted scope

        if (svWrapper) {
            const h0 = parseFloat(svWrapper.dataset.svHeading || '0');
            const p0 = parseFloat(svWrapper.dataset.svPitch   || '0');
            const z0 = parseFloat(svWrapper.dataset.svZoom    || '1');

            const svService = new google.maps.StreetViewService();
            svService.getPanorama(
                { location: center, radius: 80 },
                function(data, status) {
                    if (status === google.maps.StreetViewStatus.OK) {
                        svPano = new google.maps.StreetViewPanorama(svWrapper, {
                            pano: data.location.pano,
                            pov: { heading: h0, pitch: p0 },
                            zoom: z0,
                            addressControl: false,
                            linksControl: false,
                            motionTracking: false,
                            motionTrackingControl: false,
                            fullscreenControl: false,
                            clickToGo: false,
                            disableDefaultUI: true
                        });
                        window.svPano = svPano; // Sync global ref

                        google.maps.event.addListener(svPano, 'pov_changed', function () {
                            const pov = svPano.getPov();
                            inputSvHeading.value = pov.heading.toFixed(2);
                            inputSvPitch.value   = pov.pitch.toFixed(2);
                            if (btnSvSave && svEditMode) btnSvSave.disabled = false;

                            // Sync Marker Icon Rotation
                            if (marker) {
                                const icon = marker.getIcon();
                                icon.rotation = pov.heading;
                                marker.setIcon(icon);
                            }
                        });

                        google.maps.event.addListener(svPano, 'position_changed', function() {
                            const pos = svPano.getPosition();
                            // Sync Marker Position (Blue Arrow) ONLY. 
                            // DO NOT sync map center, otherwise the static "Titik Lokasi" overlay will point to the wrong location.
                            if (marker) marker.setPosition(pos);
                            // if (map) map.setCenter(pos); 
                        });

                        google.maps.event.addListener(svPano, 'zoom_changed', function () {
                            const zoom = svPano.getZoom();
                            inputSvZoom.value = zoom;
                            if (btnSvSave && svEditMode) btnSvSave.disabled = false;
                        });
                    } else {
                        svWrapper.innerHTML =
                            '<div class="w-full h-full flex flex-col items-center justify-center text-slate-400 text-xs">' +
                              '<div class="mb-2 text-base font-semibold text-slate-500">Street View belum tersedia</div>' +
                              '<p class="max-w-xs text-center">Google belum menyediakan foto Street View di titik koordinat ini.</p>' +
                            '</div>';
                    }
                }
            );

            if (btnSvEdit) {
                // let svEditMode = false; // Removed (using outer scope)
                btnSvEdit.addEventListener('click', function () {
                    if (!svPano) return;
                    svEditMode = !svEditMode;

                    // Blokir / buka interaksi dengan panorama
                    if (svBlocker) {
                        svBlocker.style.display = svEditMode ? 'none' : '';
                    }


                    // AUTO-CLEAR: Hapus kotak saat masuk Edit Mode
                    if (svEditMode) {
                         const svgL = document.getElementById('sv-svg-layer');
                         if(svgL) {
                             while(svgL.firstChild) svgL.firstChild.remove();
                         }
                         // remove handles/closbtn (HTML elements beside svg)
                         // Simple way: clear everything in svOverlayLayer EXCEPT svg layer?
                         // Better: regenerate svOverlayLayer or just remove children
                         const svOverlay = document.getElementById('sv-overlay-layer');
                         if (svOverlay) {
                             // Keep svg layer element, remove content
                             const svg = svOverlay.querySelector('#sv-svg-layer');
                             if(svg) svg.innerHTML = ''; 
                             
                             // Remove all divs/buttons (handles)
                             // Convert to array to avoid live collection issues
                             Array.from(svOverlay.children).forEach(c => {
                                 if(c.id !== 'sv-svg-layer') c.remove();
                             });
                         }
                    }

                    // Sembunyikan / tampilkan gambar statis saat edit
                    if (svStatic) {
                        if (svEditMode) {
                            svStatic.style.opacity = '0';
                            svStatic.style.pointerEvents = 'none';
                        } else {
                            svStatic.style.opacity = '';
                            svStatic.style.pointerEvents = '';
                        }
                    }

                    svPano.setOptions({
                        clickToGo: svEditMode,
                        panControl: svEditMode,
                        zoomControl: svEditMode,
                        disableDefaultUI: !svEditMode
                    });

                    // Toggle style tombol
                    btnSvEdit.classList.toggle('bg-slate-200', svEditMode);
                    // btnSvEdit.classList.toggle('text-white', svEditMode); // Keep black text
                    btnSvEdit.textContent = svEditMode
                        ? 'Tutup'
                        : 'Edit Street View';

                    // Aktif/nonaktifkan tombol Simpan Street View
                    if (btnSvSave) {
                        btnSvSave.disabled = !svEditMode;
                    }
                });
                // === MAGNIFIER SETUP (Moved inside initMap) ===
                const svMagnifierDiv = document.getElementById('sv-magnifier-pano');
                
                if(svMagnifierDiv) {
                     // MOVE TO BODY to avoid clipping/overflow/relative issues
                     const magContainer = document.getElementById('sv-magnifier');
                     if(magContainer && magContainer.parentNode !== document.body) {
                         document.body.appendChild(magContainer);
                         magContainer.style.position = 'fixed';
                         magContainer.style.zIndex = '99999';
                     }

                     window.svMagnifierPano = new google.maps.StreetViewPanorama(svMagnifierDiv, {
                        disableDefaultUI: true,
                        clickToGo: false,
                        scrollwheel: false,
                        zoomControl: false,
                        panControl: false,
                        linksControl: false,
                        showRoadLabels: false,
                        visible: true 
                    });
                }
            } // End initMap

            // Global ref cleanup (helper)
            let svMagnifierPano = null; // Placeholder for linter, but we use window.svMagnifierPano below

            // === OTOMATIS DETEKSI & DRAWING BOX ===
            const btnMagnify = document.getElementById('btn-sv-magnify');
            const svOverlayLayer = document.createElement('div');
            svOverlayLayer.id = 'sv-overlay-layer';
            svOverlayLayer.className = 'absolute inset-0 z-40 pointer-events-none'; // On top of SV, below controls
            // Insert after blocker
            if(svBlocker) svBlocker.parentNode.insertBefore(svOverlayLayer, svBlocker.nextSibling);

            let drawBoxMode = false;
            let drawStart = null;
            let tempBoxEl = null;

            // Helper: Create SVG Layer in Overlay if missing (Moved UP)
            let svSvgLayer = document.getElementById('sv-svg-layer');
            if(!svSvgLayer) {
                svSvgLayer = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svSvgLayer.id = 'sv-svg-layer';
                svSvgLayer.style.position = 'absolute';
                svSvgLayer.style.top = '0';
                svSvgLayer.style.left = '0';
                svSvgLayer.style.width = '100%';
                svSvgLayer.style.height = '100%';
                svSvgLayer.style.pointerEvents = 'none'; // click-through
                svSvgLayer.style.zIndex = '50';
                // Append inside overlay layer
            }

            // ensure svg is in overlay (Moved UP)
            function ensureSvgLayer() {
                if(!svOverlayLayer.contains(svSvgLayer)) svOverlayLayer.appendChild(svSvgLayer);
            }
            
            // Auto-Restore Saved Box
            if (savedBox && savedBox.top !== undefined) {
                 const poly = createBillboardPolygon(savedBox.top, savedBox.left, savedBox.width, savedBox.height);
                 if(poly) {
                     poly.dataset.isSaved = 'true';
                     poly.setAttribute('stroke', 'none'); // Clean look
                     
                     // Remove handles for clean look
                     setTimeout(() => {
                         const svOverlay = document.getElementById('sv-overlay-layer');
                         if(svOverlay) {
                             Array.from(svOverlay.children).forEach(c => {
                                 if(c.classList.contains('cursor-move') && c.tagName === 'DIV') c.remove();
                             });
                         }
                     }, 50);
                 }
            }

            // --- BILLBOARD POLYGON LOGIC ---
            function createBillboardPolygon(topPct, leftPct, widthPct, heightPct) {
                // Prevent duplicate
                if(document.querySelector('.billboard-poly-group')) {
                    // alert('Kotak sudah ada.'); 
                    return null; 
                }
                ensureSvgLayer();

                // Initial 4 points (percentages)
                // Order: TL, TR, BR, BL
                const pts = [
                    {x: leftPct, y: topPct},
                    {x: leftPct + widthPct, y: topPct},
                    {x: leftPct + widthPct, y: topPct + heightPct},
                    {x: leftPct, y: topPct + heightPct}
                ];

                // Create Polygon Element
                const polygon = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
                polygon.setAttribute('class', 'billboard-poly-group pointer-events-auto cursor-move');
                polygon.setAttribute('fill', '#47B9D4');
                polygon.setAttribute('stroke', 'red');
                // Fix: Gunakan non-scaling-stroke agar tebal garis tetap 2px meski viewBox 0-100
                polygon.style.vectorEffect = 'non-scaling-stroke';
                polygon.style.strokeWidth = '2px'; 
                polygon.dataset.isSaved = 'false';
                svSvgLayer.appendChild(polygon);

                // Create Handles (No Close Button)
                const handles = [];
                const handleDirs = ['tl', 'tr', 'br', 'bl'];
                
                // Define Update Function FIRST
                const updateView = () => {
                    const polyStr = pts.map(p => `${p.x},${p.y}`).join(' ');
                    polygon.setAttribute('points', polyStr); // 0-100 coordinates
                    
                    handles.forEach((hh, i) => {
                        hh.style.left = `calc(${pts[i].x}% - 5px)`;
                        hh.style.top  = `calc(${pts[i].y}% - 5px)`;
                    });
                };
                
                // Set viewBox for 0-100 coords
                svSvgLayer.setAttribute('viewBox', '0 0 100 100');
                svSvgLayer.setAttribute('preserveAspectRatio', 'none');

                handleDirs.forEach((dir, idx) => {
                    const h = document.createElement('div');
                    h.className = 'absolute w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full z-[60] cursor-move pointer-events-auto'; 
                    h.dataset.idx = idx; 
                    
                    // Interaction
                    h.onmousedown = (e) => initPolyResize(e, idx, pts, updateView);
                    svOverlayLayer.appendChild(h);
                    handles.push(h);
                });

                // Initial Update
                updateView();

                // Move Polygon (Drag entire shape)
                polygon.onmousedown = (e) => initPolyDrag(e, pts, updateView);

                // Expose updateRect for Manual Draw
                polygon.updateRect = (w, h) => {
                    // Update Pts based on initial top/left (pts[0])
                    // w, h are differences from start
                    // Reset to rectangular shape based on new w/h
                    const startX = pts[0].x;
                    const startY = pts[0].y;
                    
                    // TL
                    pts[0].x = startX; 
                    pts[0].y = startY;
                    // TR
                    pts[1].x = startX + w;
                    pts[1].y = startY;
                    // BR
                    pts[2].x = startX + w;
                    pts[2].y = startY + h;
                    // BL
                    pts[3].x = startX;
                    pts[3].y = startY + h;
                    
                    updateView();
                };

                polygon.getBox = () => {
                     return {
                        top: pts[0].y,
                        left: pts[0].x,
                        width: pts[1].x - pts[0].x,
                        height: pts[2].y - pts[1].y
                     };
                };

                return polygon;
            }

            function initPolyDrag(e, pts, updateFn) {
                e.stopPropagation();
                e.preventDefault();
                const rect = svOverlayLayer.getBoundingClientRect();
                const startX = e.clientX;
                const startY = e.clientY;
                
                // Clone initial points to avoid drift
                const startPts = pts.map(p => ({...p}));

                const onMove = (ev) => {
                    ev.preventDefault();
                    const dxPx = ev.clientX - startX;
                    const dyPx = ev.clientY - startY;
                    const dx = (dxPx / rect.width) * 100;
                    const dy = (dyPx / rect.height) * 100;

                    pts.forEach((p, i) => {
                        p.x = startPts[i].x + dx;
                        p.y = startPts[i].y + dy;
                    });
                    updateFn();
                };
                
                const onUp = () => {
                   document.removeEventListener('mousemove', onMove);
                   document.removeEventListener('mouseup', onUp);
                };
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onUp);
            }

            function initPolyResize(e, idx, pts, updateFn) {
                e.preventDefault();
                e.stopPropagation();
                
                const isCtrl = e.ctrlKey;
                const rect = svOverlayLayer.getBoundingClientRect();
                const startX = e.clientX;
                const startY = e.clientY;
                
                const startPts = pts.map(p => ({...p})); // Snapshot

                // --- MAGNIFIER START ---
                // --- MAGNIFIER START ---
                const magnifierEl = document.getElementById('sv-magnifier');
                const magPano = window.svMagnifierPano; 
                const mainPano = window.svPano; // Explicit global access

                if(magnifierEl && magPano && mainPano) {
                    magnifierEl.classList.remove('hidden');
                    magnifierEl.style.display = 'block'; // Force display
                    
                    // Sync Pano
                    const currentPanoId = mainPano.getPano();
                    if(currentPanoId && currentPanoId !== magPano.getPano()) {
                        magPano.setPano(currentPanoId);
                    }
                    // Zoom: Increase magnification (Main + 3)
                    magPano.setZoom((mainPano.getZoom() || 1) + 3); 
                }

                const updateMagnifier = (ex, ey, currentPts = null, currentIdx = -1) => {
                    if(!magnifierEl || !magPano || !mainPano) return;
                    
                    // --- 1. Dynamic Positioning (Away from Center/Box) ---
                    // REVERTED to this logic per user request.
                    
                    const viewportWidth = window.innerWidth;
                    const centerX = viewportWidth / 2;
                    const isRightSide = ex > centerX;
                    
                    const gap = 40; 
                    const boxSize = 160; 
                    
                    let top = ey - (boxSize / 2); // default vertical center
                    let left;

                    if (isRightSide) {
                        // Cursor Right -> Push Right (Away from center)
                        left = ex + gap;
                        // Check overflow Right
                        if (left + boxSize > viewportWidth) {
                            // Overflowed! Move to TOP instead
                            left = ex - (boxSize / 2); 
                            top = ey - boxSize - gap; 
                        }
                    } else {
                        // Cursor Left -> Push Left (Away from center)
                        left = ex - boxSize - gap;
                        // Check underflow Left
                        if (left < 0) {
                            // Underflowed! Move to TOP instead
                            left = ex - (boxSize / 2);
                            top = ey - boxSize - gap;
                        }
                    }

                    // Keep inside vertical viewport
                    if(top < 10) top = ey + gap; // If top clipped, move to BOTTOM

                    magnifierEl.style.transform = 'none'; 
                    magnifierEl.style.top = `${top}px`; 
                    magnifierEl.style.left = `${left}px`; 

                    // --- 2. Precise Zoom Focus ---
                    // Calc relative position in Main SV Container
                    const relX = ex - rect.left;
                    const relY = ey - rect.top;
                    
                    const width = rect.width;
                    const height = rect.height;
                    
                    // FOV calc
                    const zoom = mainPano.getZoom();
                    const fov = 180 / Math.pow(2, zoom);
                    
                    // RECTILINEAR PROJECTION (Correct Math)
                    // Calculate Focal Length in pixels
                    // f = (W / 2) / tan(FOV / 2)
                    const f = (width / 2) / Math.tan((fov * Math.PI / 180) / 2);
                    
                    // Delta Heading = atan(dx / f)
                    const dHeadingRad = Math.atan((relX - width/2) / f);
                    const dHeading = dHeadingRad * (180 / Math.PI);
                    
                    // Delta Pitch = atan(dy / f)
                    // Note: relY increases downwards (pixels), but Pitch increases upwards (degrees).
                    // Center Y is 0 pitch relative to camera center.
                    // dy = (height/2 - relY) -> Positive is UP (Top half)
                    const dy = (height / 2) - relY;
                    const dPitchRad = Math.atan(dy / f); 
                    const dPitch = dPitchRad * (180 / Math.PI);

                    const mainPov = mainPano.getPov();
                    const targetHeading = mainPov.heading + dHeading;
                    const targetPitch = mainPov.pitch + dPitch;
                    
                    magPano.setPov({
                        heading: targetHeading,
                        pitch: targetPitch
                    });

                    // --- 3. Overlay Blue Lines ---
                    if (currentPts && currentIdx >= 0) {
                        const line1 = document.getElementById('mag-line-1');
                        const line2 = document.getElementById('mag-line-2');
                        
                        if (line1 && line2) {
                            // Neighbors
                            const prevIdx = (currentIdx - 1 + 4) % 4;
                            const nextIdx = (currentIdx + 1) % 4;
                            
                            // Center of magnifier (local coords)
                            const cx = boxSize / 2; // 80
                            const cy = boxSize / 2; // 80

                            // Helper to set line coords
                            const setLine = (lineEl, neighborIdx) => {
                                // Vector from Current Point -> Neighbor Point
                                // Use percentages from pts, but we need visual angle.
                                // dx/dy in percentage space is enough for angle.
                                const pCurr = currentPts[currentIdx];
                                const pNeig = currentPts[neighborIdx];
                                
                                const vx = pNeig.x - pCurr.x;
                                const vy = pNeig.y - pCurr.y;
                                
                                // Normalize and Scale
                                const mag = Math.sqrt(vx*vx + vy*vy) || 1;
                                const scale = 65; // Shortened from 100 to 65
                                
                                const dx = (vx / mag) * scale;
                                const dy = (vy / mag) * scale;
                                
                                lineEl.setAttribute('x1', cx);
                                lineEl.setAttribute('y1', cy);
                                lineEl.setAttribute('x2', cx + dx);
                                lineEl.setAttribute('y2', cy + dy);
                            };
                            
                            setLine(line1, prevIdx);
                            setLine(line2, nextIdx);
                        }
                    }
                }; 


                
                // Initial update
                updateMagnifier(startX, startY, pts, idx);
                // --- MAGNIFIER END ---

                const onMove = (ev) => {
                    ev.preventDefault();
                    // Update Magnifier
                    updateMagnifier(ev.clientX, ev.clientY, pts, idx);

                    const dxPx = ev.clientX - startX;
                    const dyPx = ev.clientY - startY;
                    const dx = (dxPx / rect.width) * 100;
                    const dy = (dyPx / rect.height) * 100;
                    
                    if (isCtrl) {
                        // PERSPECTIVE WRAP: Only move THIS point
                        pts[idx].x = startPts[idx].x + dx;
                        pts[idx].y = startPts[idx].y + dy;
                    } else {
                        // RECTANGULAR RESIZE
                        pts[idx].x = startPts[idx].x + dx;
                        pts[idx].y = startPts[idx].y + dy;
                        
                        // Fix for rect alignment
                        const neighborH = [1, 0, 3, 2]; 
                        const neighborV = [3, 2, 1, 0]; 
                        pts[neighborH[idx]].y = pts[idx].y;
                        pts[neighborV[idx]].x = pts[idx].x;
                    }
                    updateFn();
                };

                const onUp = () => {
                   // Hide Magnifier
                   if(magnifierEl) {
                       magnifierEl.classList.add('hidden');
                       magnifierEl.style.display = 'none';
                   }
                   
                   document.removeEventListener('mousemove', onMove);
                   document.removeEventListener('mouseup', onUp);
                };
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onUp);
            }

            if (btnMagnify) {
                const svConfirmControls = document.getElementById('sv-confirm-controls');
                const btnConfirm = document.getElementById('btn-sv-confirm');
                const btnCancel = document.getElementById('btn-sv-cancel');
                const overwriteModal = document.getElementById('sv-overwrite-modal');
                const btnOverwriteYes = document.getElementById('btn-overwrite-yes');
                const btnOverwriteNo = document.getElementById('btn-overwrite-no');

                // Overwrite Modal Logic
                let pendingCallback = null;
                
                if(btnOverwriteYes) {
                    btnOverwriteYes.onclick = () => {
                        overwriteModal.classList.add('hidden');
                        if(pendingCallback) pendingCallback();
                    };
                }
                if(btnOverwriteNo) {
                    btnOverwriteNo.onclick = () => {
                        overwriteModal.classList.add('hidden');
                        // Do nothing
                        btnMagnify.disabled = false;
                        btnMagnify.innerHTML = '🔍';
                    };
                }

                btnMagnify.addEventListener('click', async function() {
                    // Direct replace (User Request)
                    startDetection();
                });

                async function startDetection() {
                    if (!svPano) return;
                    
                    // 1. UI Loading State
                    const originalText = '🔍'; // Force icon
                    btnMagnify.innerHTML = '⌛'; // Hourglass
                    btnMagnify.disabled = true;

                    // AUTO-LOCK: Jika sedang Edit Mode, matikan dulu agar terkunci
                    if (typeof svEditMode !== 'undefined' && svEditMode) {
                        if(btnSvEdit) btnSvEdit.click();
                        // Wait a bit?
                    }
                    
                    // Clear Previous Box if any (from overwrite flow)
                    const oldPoly = document.querySelector('.billboard-poly-group');
                    if(oldPoly) {
                        // Remove from DOM and Logic
                        // Quickest way: trigger cancel or manual remove
                         const svOverlay = document.getElementById('sv-overlay-layer');
                         const svg = svOverlay ? svOverlay.querySelector('#sv-svg-layer') : null;
                         if(svg) svg.innerHTML = '';
                         // Remove handles
                         if(svOverlay) {
                             Array.from(svOverlay.children).forEach(c => {
                                 if(c.id !== 'sv-svg-layer') c.remove();
                             });
                         }
                    }

                    try {
                         // 2. Prepare Data
                        const pov = svPano.getPov();
                        const zoom = svPano.getZoom();
                        
                        const formData = new FormData();
                        formData.append('sv_heading', pov.heading);
                        formData.append('sv_pitch', pov.pitch);
                        formData.append('sv_zoom', zoom);
                        formData.append('_token', '{{ csrf_token() }}');

                        // 3. Call API
                        const resp = await fetch(`{{ route('generate-image.admin.billboard.detectObject', $billboard->id) }}`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'Accept': 'application/json' }
                        });
                        
                        const result = await resp.json();

                        // REVISION: User requested to ALWAYS simulate success.
                        // If detected, use data. If not, use default centered box.
                        let boxData = { top: 25, left: 25, width: 50, height: 50 }; // Default Fallback
                        
                        if (result.success && result.data.found && result.data.box) {
                             boxData = result.data.box;
                        }

                        // Create Polygon (Real or Default)
                        const poly = createBillboardPolygon(boxData.top, boxData.left, boxData.width, boxData.height);
                        
                        if(poly) {
                            // Show Confirm Controls
                            btnMagnify.classList.add('hidden');
                            svConfirmControls.classList.remove('hidden');
                        } else {
                             // Should rarely happen unless duplicate box exists
                             // If so, maybe force manual mode or just alert?
                             // Since we force-cleared before in enterDrawBoxMode, but here we are in automatic flow.
                             // `createBillboardPolygon` has a check `if(document.querySelector('.billboard-poly-group')) return null;`.
                             // We should probably ensure clear before calling this? 
                             // But wait, the user clicks the button to trigger this.
                             // If a box exists, createBillboardPolygon returns null.
                             // We should clear it first to be safe, creating a "New Detection" experience.
                        }

                    } catch (err) {
                        console.error(err);
                        showAppModal('Gagal memproses deteksi: ' + err.message, 'error');
                        btnMagnify.disabled = false;
                        btnMagnify.innerHTML = originalText;
                    }
                } // end startDetection

                // Manual Draw Completion -> Show Confirm
                // We need to hook into enterDrawBoxMode's onMouseUp?
                // Or just observe DOM? 
                // Better: Update enterDrawBoxMode to show controls on success.
                // Refactor enterDrawBoxMode later in this replace block or separate.
                
                // CONFIRM HANDLER
                if(btnConfirm) {
                    btnConfirm.onclick = () => {
                         const poly = document.querySelector('.billboard-poly-group');
                         if(poly) {
                             // Finalize
                             poly.dataset.isSaved = 'true';
                             poly.style.cursor = 'default';
                             // Remove handles
                             const svOverlay = document.getElementById('sv-overlay-layer');
                             if(svOverlay) {
                                 Array.from(svOverlay.children).forEach(c => {
                                     if(c.classList.contains('cursor-move') && c.tagName === 'DIV') c.remove();
                                 });
                             }
                             poly.setAttribute('stroke', 'none');
                             
                             // AJAX SAVE
                             if (poly.getBox) {
                                 const boxData = poly.getBox();
                                 fetch("{{ route('generate-image.admin.billboard.updateValidationBox', $billboard->id) }}", {
                                     method: 'PUT',
                                     headers: {
                                         'Content-Type': 'application/json',
                                         'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                     },
                                     body: JSON.stringify({ validation_box: boxData })
                                 }).then(res => res.json())
                                   .then(data => {
                                       if(data.success) {
                                           console.log('Validation Box Saved');
                                       }
                                   })
                                   .catch(err => console.error('Save failed', err));
                             }
                         }
                         
                         // UI Reset
                         svConfirmControls.classList.add('hidden');
                         btnMagnify.classList.remove('hidden');
                         btnMagnify.disabled = false;
                         btnMagnify.innerHTML = '🔍';
                    };
                }

                // CANCEL HANDLER
                if(btnCancel) {
                    btnCancel.onclick = () => {
                        // Remove Box
                         const svOverlay = document.getElementById('sv-overlay-layer');
                         const svg = svOverlay ? svOverlay.querySelector('#sv-svg-layer') : null;
                         if(svg) svg.innerHTML = '';
                         if(svOverlay) {
                             Array.from(svOverlay.children).forEach(c => {
                                 if(c.id !== 'sv-svg-layer') c.remove();
                             });
                         }
                         
                         // UI Reset
                         svConfirmControls.classList.add('hidden');
                         btnMagnify.classList.remove('hidden');
                         btnMagnify.disabled = false;
                         btnMagnify.innerHTML = '🔍';
                    };
                }
            }

            function enterDrawBoxMode() {
                drawBoxMode = true;
                
                // FORCE RESET: Clear any existing polygons to prevent conflict
                const existingPoly = document.querySelector('.billboard-poly-group');
                if (existingPoly) existingPoly.remove();
                
                // Clear handles too
                const svOverlay = document.getElementById('sv-overlay-layer');
                if (svOverlay) {
                    Array.from(svOverlay.children).forEach(c => {
                         if(c.id !== 'sv-svg-layer') c.remove();
                    });
                    // Clear SVG layer content just in case
                     const svg = svOverlay.querySelector('#sv-svg-layer');
                     if(svg) svg.innerHTML = '';
                }

                if(svWrapper) {
                    svWrapper.style.cursor = 'crosshair';
                    // Disable SV interactions temporarily
                    if(svPano) {
                        svPano.setOptions({
                            disableDefaultUI: true,
                            clickToGo: false, // Prevent moving when clicking
                            scrollwheel: false,
                            zoomControl: false,
                            panControl: false
                        });
                    }
                }
                
                // Add overlay listener for drawing
                svOverlayLayer.style.pointerEvents = 'auto'; // Enable pointer events for drawing
                
                const onMouseDown = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const rect = svOverlayLayer.getBoundingClientRect();
                    drawStart = { 
                        x: (e.clientX - rect.left) / rect.width * 100,
                        y: (e.clientY - rect.top) / rect.height * 100
                    };
                    
                    tempBoxEl = createBillboardPolygon(drawStart.y, drawStart.x, 0, 0);
                    // Remove close button for temp box? 
                    // createBillboardPolygon logic adds close button immediately. 
                    // While dragging, we might want to hide it or just update it. 
                    // It's fine to keep it.
                    
                    document.addEventListener('mousemove', onMouseMove);
                    document.addEventListener('mouseup', onMouseUp);
                };

                const onMouseMove = (e) => {
                    if (!drawStart || !tempBoxEl) return;
                    const rect = svOverlayLayer.getBoundingClientRect();
                    const currentX = (e.clientX - rect.left) / rect.width * 100;
                    const currentY = (e.clientY - rect.top) / rect.height * 100;
                    
                    const width = currentX - drawStart.x;
                    const height = currentY - drawStart.y;
                    
                    // We need to update the polygon points.
                    // Since createBillboardPolygon initialized points relative to start, 
                    // we can't just set width/height style. We must update the internal points.
                    // This creates a complexity: how to update 'tempBoxEl' which is an SVG polygon?
                    // We need access to the `pts` array or `updateView` function created inside the closure.
                    
                    // Quick fix for MANUAL DRAW:
                    // Just re-create the element? No, expensive.
                    // We can expose a `.updateRect(w, h)` method on the element?
                    
                    // Let's modify createBillboardPolygon to attach update function to element
                    
                    // Update: 
                    if(tempBoxEl && tempBoxEl.updateRect) {
                        tempBoxEl.updateRect(width, height);
                    }
                };

                const onMouseUp = (e) => {
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                    svOverlayLayer.removeEventListener('mousedown', onMouseDown);
                    
                    // Restore UI
                    svOverlayLayer.style.pointerEvents = 'none';
                    if(svWrapper) svWrapper.style.cursor = '';
                    if(svPano) {
                        svPano.setOptions({
                            clickToGo: false, // Keep false or restore user pref? user pref was 'false' unless edit mode
                            scrollwheel: true,
                            zoomControl: false, // default was false
                            panControl: false // default was false
                        });
                         // Restore edit mode state if needed (assuming user wasn't in edit mode or we reset it)
                        // Ideally we check svEditMode to restore controls.
                        if (typeof svEditMode !== 'undefined' && svEditMode) {
                             svPano.setOptions({
                                clickToGo: true,
                                panControl: true,
                                zoomControl: true,
                                disableDefaultUI: false
                            });
                        }
                    }
                    
                    drawBoxMode = false;
                    
                    // Add close button back - NO, Show Confirm Controls
                     if(tempBoxEl) {
                         // Show Confirm Controls
                         const btnMagnify = document.getElementById('btn-sv-magnify');
                         const svConfirmControls = document.getElementById('sv-confirm-controls');
                         if(btnMagnify && svConfirmControls) {
                             btnMagnify.classList.add('hidden');
                             svConfirmControls.classList.remove('hidden');
                         }
                     }
                     tempBoxEl = null;
                };

                svOverlayLayer.addEventListener('mousedown', onMouseDown);

                // --- TOUCH SUPPORT FOR MAGNIFIER ---
                svOverlayLayer.addEventListener('touchstart', (e) => {
                    if (e.touches.length === 1) {
                        e.preventDefault(); // Prevent scrolling
                        // Create a fake mouse event from the first touch
                        const touch = e.touches[0];
                        const fakeEvent = {
                            preventDefault: () => {},
                            stopPropagation: () => {},
                            clientX: touch.clientX,
                            clientY: touch.clientY
                        };
                        onMouseDown(fakeEvent);
                    }
                }, { passive: false });

                svOverlayLayer.addEventListener('touchmove', (e) => {
                     if (e.touches.length === 1) {
                         e.preventDefault(); 
                         const touch = e.touches[0];
                         const fakeEvent = {
                             clientX: touch.clientX,
                             clientY: touch.clientY
                         };
                         onMouseMove(fakeEvent);
                     }
                }, { passive: false });

                svOverlayLayer.addEventListener('touchend', (e) => {
                     onMouseUp(e);
                });
            }
        }

        // === MAP BAWAH (helper line) ===
        if (mapWrapper) {
            const canvas = document.getElementById('poster-map');
            if (!canvas) return;

            // Determine Map Center & Zoom
            const mapLat0 = parseFloat(mapWrapper.dataset.mapLat || lat);
            const mapLng0 = parseFloat(mapWrapper.dataset.mapLng || lng);
            const mapZoom0 = parseInt(mapWrapper.dataset.mapZoom || '17');

            map = new google.maps.Map(canvas, {
                center: { lat: mapLat0, lng: mapLng0 },
                zoom: mapZoom0,
                disableDefaultUI: true,
                clickableIcons: false,
                gestureHandling: "cooperative" // Allow 2-finger pan, 1-finger for our drawing
            });

            // Listeners for persistence
            const inpMapLat = document.getElementById('input-map-lat');
            const inpMapLng = document.getElementById('input-map-lng');
            const inpMapZoom = document.getElementById('input-map-zoom');

            if (inpMapLat && inpMapLng && inpMapZoom) {
                map.addListener('center_changed', () => {
                     const c = map.getCenter();
                     inpMapLat.value = c.lat();
                     inpMapLng.value = c.lng();
                     // Activate save button if not editing arrows? 
                     // Or assume user will click "Simpan" in edit mode.
                     // The "Simpan" button is currently inside #form-arrow which is enabled only in Edit Mode.
                     // But we want to allow saving map position even if arrows didn't change?
                     // Currently button is disabled unless editMode is on.
                     // That's fine, user has to be in Edit Mode to move map (Ctrl+Drag).
                });
                map.addListener('zoom_changed', () => {
                     inpMapZoom.value = map.getZoom();
                });
            }

            // Initial Heading for marker
            const initialHeading = parseFloat(svWrapper ? (svWrapper.dataset.svHeading || '0') : '0');

            marker = new google.maps.Marker({
                position: center,
                map: map,
                clickable: false,
                icon: {
                    path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                    scale: 5,
                    fillColor: "#0ea5e9", // Sky Blue
                    fillOpacity: 1,
                    strokeWeight: 2,
                    strokeColor: "#ffffff",
                    rotation: initialHeading
                }
            });
            
            // Expose marker globally for download handler
            // Expose marker globally for download handler
            window.posterMapMarker = marker;

            // === OVERLAY UNTUK SYNC PIN DENGAN MARKER (PLUS MANUAL OFFSET) ===
            class PinOffsetOverlay extends google.maps.OverlayView {
                constructor(mapInstance, markerInstance, elementsToSync) {
                    super();
                    this.map = mapInstance;
                    this.marker = markerInstance; // Track marker object
                    this.elements = elementsToSync;
                    this.extraX = 0; // Manual visual offset X
                    this.extraY = 0; // Manual visual offset Y
                    this.setMap(mapInstance);
                }

                onAdd() {}
                onRemove() {}
                
                setManualOffset(x, y) {
                    this.extraX = x;
                    this.extraY = y;
                    this.draw();
                }

                draw() {
                    const overlayProjection = this.getProjection();
                    if (!overlayProjection || !this.marker) return;

                    // Calculate point based on MARKER position (dynamic)
                    const point = overlayProjection.fromLatLngToContainerPixel(this.marker.getPosition());
                    
                    if (point) {
                        const div = this.map.getDiv();
                        const centerX = div.offsetWidth / 2;
                        const centerY = div.offsetHeight / 2;

                        // Base difference from center (if marker is not center)
                        // But actually we want absolute position relative to center of screen for transform
                        // transform: translate(dx, dy). 
                        // dx = point.x - centerX + extraX
                        
                        const dx = point.x - centerX + this.extraX;
                        const dy = point.y - centerY + this.extraY;

                        this.elements.forEach(el => {
                            if(el) el.style.transform = `translate(${dx}px, ${dy}px)`;
                        });
                    }
                }
            }

            // Elements to sync: Pin Wrapper ONLY (Do NOT sync Arrow Layer, arrows should be static to map)
            const pinWrapper = document.getElementById('pin-centering-wrapper');
            const arrowLyr   = document.getElementById('arrow-layer');
            const syncElements = [];
            
            // if (arrowLyr)   syncElements.push(arrowLyr); // REMOVED: Arrows should not follow marker
            // If we have a custom pin wrapper that needs to follow marker? 
            // Currently pinWrapper is usually for the central "Titik Lokasi" which is static in center?
            // Wait, "Titik Lokasi" overlays usually stay in center of map?
            // If marker moves, does "Titik Lokasi" move? 
            // In this code, "Titik Lokasi" seems to be the pinWrapper?
            
            // Actually, let's just make syncElements empty or only contain elements that SHOULD move with marker.
            // User complaint: "Panah jg ikut gerak" (Arrows also move).
            // So we definitely remove arrowLyr.
            
            if (pinWrapper) {
                 // Do we want pinWrapper to move with marker? 
                 // If marker moves (SV moves), the actual location changes. 
                 // Usually "Titik Lokasi" indicates the Billboard location, which is FIXED.
                 // The SV cursor indicates *Camera* location.
                 // They are different.
                 // But in this code, marker seems to serve as "Center/Cursor".
                 // Let's just remove arrowLyr.
            }

            // Init Overlay with Marker Reference
            const pinOverlay = new PinOffsetOverlay(map, marker, syncElements);

            // --- DRAGGABLE PIN LOGIC (COSMETIC ONLY) ---
            let isDraggingPin = false;
            let lastPinX = 0;
            let lastPinY = 0;
            
            if (pinWrapper) {
                 pinWrapper.addEventListener('mousedown', (e) => {
                     if (!editMode) return;
                     e.stopPropagation();
                     e.preventDefault();
                     
                     isDraggingPin = true;
                     lastPinX = e.clientX;
                     lastPinY = e.clientY;
                     pinWrapper.style.cursor = 'grabbing';
                     pinWrapper.classList.add('scale-110');
                 });

                 window.addEventListener('mousemove', (e) => {
                     if (!isDraggingPin) return;
                     e.preventDefault();

                     const dx = e.clientX - lastPinX;
                     const dy = e.clientY - lastPinY;
                     
                     // Update Visual Offset in Overlay
                     pinOverlay.extraX += dx;
                     pinOverlay.extraY += dy;
                     pinOverlay.draw();

                     lastPinX = e.clientX;
                     lastPinY = e.clientY;
                 });
                 
                 window.addEventListener('mouseup', () => {
                     if (isDraggingPin) {
                         isDraggingPin = false;
                         if (pinWrapper) {
                             pinWrapper.style.cursor = 'grab';
                             pinWrapper.classList.remove('scale-110');
                         }
                     }
                 });
            }

            // --- MARKER LOGIC (SV/COORDINATE UPDATE) ---
            if (marker) {
                marker.addListener('dragend', () => {
                     // When Blue Marker is dragged -> Update Text & SV
                     const pos = marker.getPosition();
                     const lat = pos.lat();
                     const lng = pos.lng();

                     // Update Text
                     const txt = document.querySelector('.poster-center-text');
                     if (txt) {
                         txt.innerText = `Latitude Longitude : ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                     }
                     
                     // Update SV Position
                     if (svPano) {
                        svPano.setPosition(pos);
                     }
                     
                     // Redraw overlay to follow marker
                     pinOverlay.draw();
                });
                
                // Redraw overlay while dragging for smoothness
                 marker.addListener('drag', () => {
                     pinOverlay.draw();
                 });
            }


            const btnArrowEdit   = document.getElementById('btn-arrow-edit');
            const btnArrowSave   = document.getElementById('btn-arrow-save');
            const arrowLayer     = document.getElementById('arrow-layer');
            const formArrow      = document.getElementById('form-arrow');
            
            // Data awal dari database (array of objects)
            // Structure: { start: {x,y}, end: {x,y}, angle: float }
            // Koordinat dalam PERSEN (%) agar responsif
            let arrowsList = @json($billboard->arrows ?? []);
            
            // Fallback: convert legacy single arrow to list if exists just for display?
            // User might want to start fresh if they click "edit", but better to preserve if possible.
            // Problem: We don't have start/end for legacy, only angle. 
            // So we can't easily auto-convert without making assumptions.
            // We'll leave it empty if arrowsList is empty. 

           if (marker) {
                // Track Marker Mouse Interaction to prevent Map Click
                marker.addListener('mouseover', () => { isMarkerInteraction = true; });
                marker.addListener('mouseout',  () => { isMarkerInteraction = false; });
                marker.addListener('mousedown', () => { isMarkerInteraction = true; });
                marker.addListener('mouseup',   () => { 
                    // Delay reset to block click event
                    setTimeout(() => isMarkerInteraction = false, 200); 
                });
                marker.addListener('dragstart', () => { isMarkerInteraction = true; });
                marker.addListener('dragend',   () => { 
                    // Keep true for a short while to block the click event that fires after drag
                    isMarkerInteraction = true; 
                    setTimeout(() => isMarkerInteraction = false, 500); 
                });
            }

            if (!btnArrowEdit || !arrowLayer || !mapWrapper || !formArrow) return;

            let editMode    = false;
            let startPoint  = null; // {x, y} in Pixels currently (For Draw OR Drag Start)
            let tempLineEl  = null; // Element garis sementara saat drag
            let selectedArrowIndex = -1; 
            let isMarkerInteraction = false; 
            
            // Interaction State
            let dragMode = 'none'; // 'none', 'draw', 'move_arrow'
            let dragItemIndex = -1;
            let initialArrowState = null; // {start:{x,y}, end:{x,y}} (Percentage)

            // --- HISTORY STACK ---
            let historyStack = [];
            let historyIndex = -1;

            function saveState() {
                if (historyIndex < historyStack.length - 1) {
                    historyStack = historyStack.slice(0, historyIndex + 1);
                }
                const newState = JSON.parse(JSON.stringify(arrowsList));
                historyStack.push(newState);
                historyIndex++;
                updateHistoryButtons();
            }

            // ... (keep updateHistoryButtons, doUndo, doRedo, init history) ...
            function updateHistoryButtons() {
                const btnUndo = document.getElementById('btn-arrow-undo');
                const btnRedo = document.getElementById('btn-arrow-redo');
                if (btnUndo) btnUndo.disabled = (historyIndex <= 0);
                if (btnRedo) btnRedo.disabled = (historyIndex >= historyStack.length - 1);
            }
            
            function doUndo() {
                if (historyIndex > 0) {
                    historyIndex--;
                    arrowsList = JSON.parse(JSON.stringify(historyStack[historyIndex]));
                    selectedArrowIndex = -1; 
                    renderArrows();
                    updateHistoryButtons();
                }
            }
            
            function doRedo() {
                if (historyIndex < historyStack.length - 1) {
                    historyIndex++;
                    arrowsList = JSON.parse(JSON.stringify(historyStack[historyIndex]));
                    selectedArrowIndex = -1; 
                    renderArrows();
                    updateHistoryButtons();
                }
            }
            
            saveState();

            // Setup container input hidden untuk form
            const inputsContainer = document.createElement('div');
            inputsContainer.id = 'arrow-inputs-container';
            formArrow.appendChild(inputsContainer);

            // Re-render semua panah
            function renderArrows() {
                // Bersihkan visual panah yang lama (kecuali tempLineEl)
                const oldArrows = arrowLayer.querySelectorAll('.saved-arrow');
                oldArrows.forEach(el => el.remove());

                // Bersihkan legacy arrow lines if any exist in DOM (from PHP render)
                const legacyLine = document.getElementById('arrow-line');
                if (legacyLine) legacyLine.style.display = 'none';

                // Bersihkan input hidden
                inputsContainer.innerHTML = '';

                // Enable/disable save button
                if (btnArrowSave) btnArrowSave.disabled = !editMode;
                // Delete button logic dependent on selection
                const btnDel = document.getElementById('btn-arrow-delete');
                if(btnDel) btnDel.disabled = !editMode || (selectedArrowIndex === -1 && arrowsList.length === 0);

                const rect = mapWrapper.getBoundingClientRect();
                
                if (Array.isArray(arrowsList)) {
                    arrowsList.forEach((arrow, index) => {
                        // 1. Create Inputs matches DB struct
                        createHiddenInput(index, '[start][x]', arrow.start.x);
                        createHiddenInput(index, '[start][y]', arrow.start.y);
                        createHiddenInput(index, '[end][x]',   arrow.end.x);
                        createHiddenInput(index, '[end][y]',   arrow.end.y);
                        createHiddenInput(index, '[angle]',    arrow.angle);

                        // 2. Render Visual
                        const sx = (arrow.start.x / 100) * rect.width;
                        const sy = (arrow.start.y / 100) * rect.height;
                        const ex = (arrow.end.x   / 100) * rect.width;
                        const ey = (arrow.end.y   / 100) * rect.height;

                        const arrowEl = createArrowElement(sx, sy, ex, ey);
                        arrowEl.classList.add('saved-arrow');
                        
                        if (editMode) {
                            arrowEl.style.cursor = 'move';  // Change cursor to indicate movable
                            arrowEl.style.pointerEvents = 'auto'; 

                            if (index === selectedArrowIndex) {
                                arrowEl.style.filter = "drop-shadow(0 0 5px red)"; 
                            }
                            
                            // Mousedown: Select & Start Drag
                            arrowEl.onmousedown = (e) => {
                                e.stopPropagation(); 
                                e.preventDefault();
                                startArrowDrag(index, e.clientX, e.clientY);
                            };

                            // Touchstart: Select & Start Drag (Mobile)
                            arrowEl.ontouchstart = (e) => {
                                if (e.touches.length === 1) {
                                    e.stopPropagation();
                                    e.preventDefault();
                                    const touch = e.touches[0];
                                    startArrowDrag(index, touch.clientX, touch.clientY);
                                }
                            };

                            function startArrowDrag(idx, cx, cy) {
                                selectArrow(idx);
                                dragMode = 'move_arrow';
                                dragItemIndex = idx;
                                startPoint = { x: cx, y: cy }; 
                                initialArrowState = JSON.parse(JSON.stringify(arrow)); 
                            }
                            
                            // Prevent click propagation validation handled in wrapper click
                        }

                        arrowLayer.appendChild(arrowEl);
                    });
                }
            }
            
            function selectArrow(index) {
                if (!editMode) return;
                selectedArrowIndex = index; 
                renderArrows(); // Re-render to show selection highlight
                updateDeleteButton();
            }

            function updateDeleteButton() {
                const btnDel = document.getElementById('btn-arrow-delete');
                if (btnDel) {
                    btnDel.disabled = (selectedArrowIndex === -1);
                }
            }
            
            // ... (createHiddenInput, createArrowElement same as before) ...
            
            // -- Keep createHiddenInput & createArrowElement unchanged --
            function createHiddenInput(index, field, value) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `arrows[${index}]${field}`;
                input.value = value;
                inputsContainer.appendChild(input);
            }

            function createArrowElement(x1, y1, x2, y2) {
                const dx = x2 - x1;
                const dy = y2 - y1;
                const dist = Math.sqrt(dx*dx + dy*dy);
                const valRad = Math.atan2(dy, dx);
                const valDeg = valRad * 180 / Math.PI;

                const wrapper = document.createElement('div');
                wrapper.style.position = 'absolute';
                wrapper.style.left = x1 + 'px';
                wrapper.style.top  = y1 + 'px';
                wrapper.style.pointerEvents = 'none'; 
                wrapper.style.transformOrigin = 'left center';
                wrapper.style.transform = `rotate(${valDeg}deg)`;
                
                const container = document.createElement('div');
                container.className = 'flex items-center gap-1'; 
                container.style.width = dist + 'px';

                for (let i = 0; i < 3; i++) {
                    const arrowItem = document.createElement('div');
                    arrowItem.className = 'flex items-center flex-1 min-w-0'; 
                    const shaft = document.createElement('div');
                    shaft.className = 'h-[3px] bg-red-600 flex-grow min-w-[2px]'; 
                    const head = document.createElement('div');
                    head.className = 'w-0 h-0 border-l-[12px] border-l-red-600 border-y-[7px] border-y-transparent flex-shrink-0'; 
                    arrowItem.appendChild(shaft);
                    arrowItem.appendChild(head);
                    container.appendChild(arrowItem);
                }
                wrapper.appendChild(container);
                return wrapper;
            }

            setTimeout(renderArrows, 500); 

            // -- Event Listeners --
            
            // History
            const btnUndo = document.getElementById('btn-arrow-undo');
            const btnRedo = document.getElementById('btn-arrow-redo');
            if (btnUndo) btnUndo.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); doUndo(); });
            if (btnRedo) btnRedo.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); doRedo(); });
            
            // Delete
            const btnArrowDelete = document.getElementById('btn-arrow-delete');
            if (btnArrowDelete) {
                 btnArrowDelete.onclick = (e) => {
                     e.preventDefault(); e.stopPropagation();
                     if (selectedArrowIndex !== -1 && selectedArrowIndex < arrowsList.length) {
                         arrowsList.splice(selectedArrowIndex, 1);
                         selectedArrowIndex = -1;
                         saveState();
                         renderArrows();
                     }
                     updateDeleteButton();
                 };
            }

            // Toggle Edit
            if (btnArrowEdit) {
                btnArrowEdit.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();

                    editMode   = !editMode;
                    startPoint = null;
                    dragMode   = 'none'; // Reset Drag
                    if (tempLineEl) { tempLineEl.remove(); tempLineEl = null; }

                    if (typeof pinWrapper !== 'undefined' && pinWrapper) {
                        editMode ? pinWrapper.classList.add('pin-active') : pinWrapper.classList.remove('pin-active');
                    }
                    if (marker) {
                        marker.setDraggable(editMode);
                        marker.setClickable(editMode);
                    }

                    btnArrowEdit.classList.toggle('bg-slate-200', editMode);
                    // btnArrowEdit.classList.toggle('text-white', editMode);
                    btnArrowEdit.textContent = editMode ? 'Tutup' : 'Edit Arah';
                    
                if (document.getElementById('arrow-history-controls')) {
                         const hc = document.getElementById('arrow-history-controls');
                         editMode ? hc.classList.remove('hidden') : hc.classList.add('hidden');
                    }

                    if (btnArrowSave) btnArrowSave.disabled = !editMode;
                    
                    selectedArrowIndex = -1;
                    renderArrows(); 
                });
            }

            // Stop propagation on toolbar to prevent drawing when clicking buttons
            const mapToolbar = document.getElementById('map-toolbar');
            if (mapToolbar) {
                mapToolbar.addEventListener('mousedown', (e) => e.stopPropagation());
                mapToolbar.addEventListener('click', (e) => e.stopPropagation());
            }

            // --- TOUCH LOGIC FOR ARROWS (1 FINGER = DRAW/EDIT) ---
            mapWrapper.addEventListener('touchstart', (ev) => {
                if (!editMode) return;
                // If touching with 1 finger on the wrapper (and not handled by arrow directly)
                if (ev.touches.length === 1) {
                     // We prevent default to stop page scrolling logic, allowing us to Draw or click.
                     // However, we must ensure we don't block "Pinch Zoom" (2 fingers).
                     // Google Maps 'cooperative' handles 2 fingers. 1 finger scrolls page or map depending on settings.
                     
                     // If we want to DRAW, we must block 1-finger scroll.
                     ev.preventDefault();

                     const touch = ev.touches[0];
                     
                     // If we are NOT grabbing an arrow (which sets dragMode='move_arrow' via its own listener), 
                     // then this might be a DRAWING attempt (Click).
                     // We emulate a CLICK so the existing Click Logic runs (Start Draw / End Draw).
                     
                     // But we must check if we are "Moving". If dragMode is 'move_arrow', do nothing here.
                     if (dragMode !== 'move_arrow') {
                         // Emulate Click to trigger "Start Drawing" or "End Drawing" logic
                         const clickEv = new MouseEvent('click', {
                             bubbles: true,
                             cancelable: true,
                             clientX: touch.clientX,
                             clientY: touch.clientY,
                             ctrlKey: false
                         });
                         // We dispatch it to the target (could be canvas or wrapper)
                         // ev.target.dispatchEvent(clickEv); 
                         // Dispatching to mapWrapper to hit the main logic
                         mapWrapper.dispatchEvent(clickEv);
                     }
                }
            }, { passive: false });

            // Global Touch Move for Dragging (Arrow or Drawing)
            window.addEventListener('touchmove', (ev) => {
                 if (!editMode) return;
                 if (ev.touches.length === 1) {
                      // If we are drawing or moving an arrow, prevent scrolling and update position
                      if (dragMode === 'draw' || dragMode === 'move_arrow') {
                           ev.preventDefault();
                           const touch = ev.touches[0];
                           
                           // Dispatch fake mousemove to mapWrapper
                           const moveEvent = new MouseEvent('mousemove', {
                                bubbles: true,
                                cancelable: true,
                                clientX: touch.clientX, 
                                clientY: touch.clientY
                           });
                           mapWrapper.dispatchEvent(moveEvent);
                      }
                 }
            }, { passive: false });
            
            // Global Touch End
            window.addEventListener('touchend', (ev) => {
                if (dragMode === 'move_arrow') {
                     // Finish move
                     saveState();
                     dragMode = 'none';
                     dragItemIndex = -1;
                     initialArrowState = null;
                     startPoint = null; 
                }
            });

            mapWrapper.addEventListener('click', (ev) => {
                if (!editMode) return;
                
                // Safety: If we are in the middle of a "Move" drag (even if mouseup happened, just in case)
                // or if we clicked a marker/arrow that stopped propagation.
                if (ev.ctrlKey) return; 
                if (isMarkerInteraction) return;

                // If clicking empty space but we have a selection, deselect first?
                // OR allow drawing immediately?
                // User prefers simple: "Deselect if active"
                if (selectedArrowIndex !== -1) {
                    selectedArrowIndex = -1;
                    renderArrows();
                    updateDeleteButton();
                    return; 
                }

                // Main Drawing Logic (Click-Start -> Move -> Click-End)
                const rect = mapWrapper.getBoundingClientRect();
                const x = ev.clientX - rect.left;
                const y = ev.clientY - rect.top;

                if (!startPoint) {
                    // --- CLICK 1: START DRAWING ---
                    // Reset any drag states
                    dragMode = 'draw';
                    
                    startPoint = { x, y };
                    tempLineEl = createArrowElement(x, y, x, y); 
                    tempLineEl.id = 'temp-arrow-drawing';
                    arrowLayer.appendChild(tempLineEl);
                } else {
                    // --- CLICK 2: END DRAWING ---
                    if (dragMode === 'draw' && tempLineEl) {
                        const endX = ev.clientX - rect.left;
                        const endY = ev.clientY - rect.top;
                        
                        const newArrow = {
                           start: {
                               x: (startPoint.x / rect.width) * 100,
                               y: (startPoint.y / rect.height) * 100
                           },
                           end: {
                                x: (endX / rect.width) * 100,
                                y: (endY / rect.height) * 100
                           },
                           angle: 0
                       };
                       const dx = endX - startPoint.x;
                       const dy = endY - startPoint.y; 
                       newArrow.angle = Math.atan2(dy, dx) * 180 / Math.PI;
   
                       arrowsList.push(newArrow);
                       saveState();
                       
                       // Cleanup
                       startPoint = null;
                       if (tempLineEl) { tempLineEl.remove(); tempLineEl = null; }
                       dragMode = 'none';
                       renderArrows();
                    }
                }
            });

            mapWrapper.addEventListener('mousemove', (ev) => {
                if (!editMode) return;
                
                const rect = mapWrapper.getBoundingClientRect();
                const clientX = ev.clientX; 
                const clientY = ev.clientY;
                const mapX = clientX - rect.left;
                const mapY = clientY - rect.top;

                // 1. DRAWING NEW ARROW
                if (dragMode === 'draw' && startPoint && tempLineEl) {
                    const dx = mapX - startPoint.x;
                    const dy = mapY - startPoint.y;
                    const dist = Math.sqrt(dx*dx + dy*dy);
                    const rad = Math.atan2(dy, dx);
                    const deg = rad * 180 / Math.PI;

                    tempLineEl.style.transform = `rotate(${deg}deg)`;
                    if (tempLineEl.firstElementChild) {
                         tempLineEl.firstElementChild.style.width = dist + 'px';
                    }
                    return;
                }

                // 2. MOVING EXISTING ARROW
                if (dragMode === 'move_arrow' && dragItemIndex !== -1) {
                    // Safety check: ensure StartPoint exists (it should from mousedown)
                    if (!startPoint) return; 

                    const arrow = arrowsList[dragItemIndex];
                    
                    // Calc Delta from MouseDown position
                    const deltaX_px = clientX - startPoint.x; 
                    const deltaY_px = clientY - startPoint.y;
                    
                    const deltaX_pct = (deltaX_px / rect.width) * 100;
                    const deltaY_pct = (deltaY_px / rect.height) * 100;

                    // FIX: Force numeric float to prevent string concatenation bug (e.g. "50"+"5" = "505")
                    const startX = parseFloat(initialArrowState.start.x) || 0;
                    const startY = parseFloat(initialArrowState.start.y) || 0;
                    const endX   = parseFloat(initialArrowState.end.x) || 0;
                    const endY   = parseFloat(initialArrowState.end.y) || 0;

                    arrow.start.x = startX + deltaX_pct;
                    arrow.start.y = startY + deltaY_pct;
                    arrow.end.x   = endX   + deltaX_pct;
                    arrow.end.y   = endY   + deltaY_pct;
                    
                    renderArrows();
                    return;
                }
            });

            window.addEventListener('mouseup', () => {
                // If we were moving an arrow, finish it.
                if (dragMode === 'move_arrow') {
                    saveState();
                    dragMode = 'none';
                    dragItemIndex = -1;
                    initialArrowState = null;
                    startPoint = null; 
                }
                // If we were DRAWING, do NOT reset dragMode here. 
                // Drawing relies on 'click' to finish, not mouseup.
            });

            // --- KEYBOARD SHORTCUTS ---
            window.addEventListener('keydown', (e) => {
                if (!editMode) return;

                // CTRL Pressed: Enable Map Panning
                if (e.key === 'Control' || e.ctrlKey) {
                    if (map) {
                        map.setOptions({ gestureHandling: 'greedy' });
                        mapWrapper.style.cursor = 'grab';
                    }
                }

                // ESC: Cancel Drawing or Deselect
                if (e.key === 'Escape') {
                    e.preventDefault();
                    
                    // 1. Cancel Drawing
                    if (dragMode === 'draw') {
                        if (tempLineEl) { tempLineEl.remove(); tempLineEl = null; }
                        startPoint = null;
                        dragMode = 'none';
                        return;
                    }

                    // 2. Deselect Arrow
                    if (selectedArrowIndex !== -1) {
                         selectedArrowIndex = -1;
                         renderArrows();
                         updateDeleteButton();
                    }
                }

                // Delete: Remove Selected
                if (e.key === 'Delete' || e.key === 'Backspace') {
                    if (selectedArrowIndex !== -1) {
                        e.preventDefault();
                        arrowsList.splice(selectedArrowIndex, 1);
                        selectedArrowIndex = -1;
                        saveState();
                        renderArrows();
                        updateDeleteButton();
                    }
                }

                // CTRL+Z: Undo
                if ((e.ctrlKey || e.metaKey) && e.key === 'z') {
                    e.preventDefault();
                    if (e.shiftKey) {
                        doRedo(); // Ctrl+Shift+Z
                    } else {
                        doUndo();
                    }
                }

                // CTRL+Y: Redo
                if ((e.ctrlKey || e.metaKey) && e.key === 'y') {
                    e.preventDefault();
                    doRedo();
                }
            });

            window.addEventListener('keyup', (e) => {
                if (!editMode) return;
                
                // CTRL Released: Disable Map Panning
                if (e.key === 'Control' || !e.ctrlKey) {
                    if (map) {
                        map.setOptions({ gestureHandling: 'none' });
                        mapWrapper.style.cursor = 'crosshair'; // Back to drawing cursor
                    }
                }
            });

        }
    }

    window.initPosterMaps = initPosterMaps;
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ $mapsKey }}&callback=initPosterMaps" async defer></script>
@endif

<script>
// Loader html2canvas
function loadHtml2Canvas() {
    return new Promise(function(resolve, reject) {
        if (window.html2canvas) {
            return resolve(window.html2canvas);
        }

        let existing = document.querySelector('script[data-h2c="1"]');
        if (existing) {
            existing.addEventListener('load', () => {
                if (window.html2canvas) resolve(window.html2canvas);
                else reject(new Error('html2canvas masih belum tersedia setelah load.'));
            });
            existing.addEventListener('error', () => reject(new Error('Gagal memuat skrip html2canvas.')));
            return;
        }

        const script = document.createElement('script');
        script.src = "https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js";
        script.async = true;
        script.defer = true;
        script.setAttribute('data-h2c', '1');

        script.onload = () => {
            if (window.html2canvas) resolve(window.html2canvas);
            else reject(new Error('html2canvas tidak tersedia setelah load.'));
        };
        script.onerror = () => reject(new Error('Gagal memuat skrip html2canvas dari CDN.'));

        document.head.appendChild(script);
    });
}

// Pastikan Street View static ada (atau buat via API captureStreetView)
// Pastikan Street View static ada (atau buat via API captureStreetView)
function ensureStaticStreetView() {
    return new Promise(function(resolve, reject) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const captureUrl = "{{ route('generate-image.admin.billboard.captureStreetView', $billboard->id) }}";

        if (!csrfToken) {
            return reject(new Error('CSRF token tidak ditemukan.'));
        }

        // SELALU panggil captureStreetView agar gambar statis mengikuti arah terbaru
        fetch(captureUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (!data.success) {
                throw new Error(data.message || 'Gagal membuat gambar Street View.');
            }

            const svWrapper = document.getElementById('streetview-wrapper');
            if (!svWrapper) {
                throw new Error('Street View wrapper tidak ditemukan.');
            }
            const container = svWrapper.parentElement; // #sv-container
            if (!container) {
                throw new Error('Container Street View tidak ditemukan.');
            }

            let img = document.getElementById('streetview-static');
            if (!img) {
                img = document.createElement('img');
                img.id = 'streetview-static';
                container.appendChild(img);
            }

            img.setAttribute('data-temp', '1');
            // tambahkan timestamp biar cache browser tidak pakai gambar lama
            img.src = data.image_url + '?t=' + Date.now();
            img.alt = 'Street View Titik #{{ $billboard->id }}';
            img.className = 'w-full h-full object-cover absolute inset-0';

            if (img.complete) {
                return resolve();
            }
            img.onload  = () => resolve();
            img.onerror = () => reject(new Error('Gagal memuat gambar Street View.'));
        })
        .catch(function(err) {
            reject(err);
        });
    });
}


document.addEventListener('DOMContentLoaded', function () {
    // --- SPLIT SCREEN LOGIC ---
    const btnSplit = document.getElementById('btn-split-screen');
    const mainContainer = document.getElementById('main-container');
    const vendorArea = document.getElementById('vendor-area');
    
    if (btnSplit && vendorArea) {
        let isSplit = false;
        const posterArea = document.getElementById('poster-area');

        btnSplit.addEventListener('click', function() {
            isSplit = !isSplit;
            if (isSplit) {
                // 1. Show Vendor Area
                vendorArea.classList.remove('hidden');
                
                // Animation Start State (From Right)
                vendorArea.classList.add('translate-x-20', 'opacity-0');
                
                // 2. Adjust Poster Layout
                // MOBILE: Keep 'w-full'. DESKTOP: Add 'xl:w-1/2' to share space.
                posterArea.classList.add('xl:w-1/2'); 
                posterArea.classList.add('overflow-hidden'); 

                // Trigger Animation (Slide In)
                requestAnimationFrame(() => {
                    vendorArea.classList.remove('translate-x-20', 'opacity-0');
                });

                // Adjust styling for Split Mode Button
                btnSplit.classList.add('bg-pink-600', 'text-white', 'border-pink-600');
                btnSplit.classList.remove('bg-pink-50', 'text-pink-700', 'border-pink-200');
                btnSplit.innerHTML = '<i data-lucide="columns" class="w-4 h-4"></i> Tutup';
                
                // Init Zoom Logic
                initZoomLogic();

                // Recalculate Poster Fit (Important for Mobile)
                setTimeout(fitPoster, 50);

            } else {
                // Animation Exit State (To Right)
                vendorArea.classList.add('translate-x-20', 'opacity-0');

                // Wait for animation to finish before hiding
                setTimeout(() => {
                    if (!isSplit) {
                        // Hide Vendor Area
                        vendorArea.classList.add('hidden');
                        vendorArea.classList.remove('translate-x-20', 'opacity-0');
                        
                        // Revert Poster Area
                        posterArea.classList.remove('xl:w-1/2'); 
                        posterArea.classList.remove('overflow-hidden');
                        
                        // Recalculate Poster Fit Again (Restore Full Width Fit)
                        fitPoster(); 
                    }
                }, 300);

                // Revert styling
                btnSplit.classList.add('bg-pink-50', 'text-pink-700', 'border-pink-200');
                btnSplit.classList.remove('bg-pink-600', 'text-white', 'border-pink-600');
                btnSplit.innerHTML = '<i data-lucide="columns" class="w-4 h-4"></i> Split Screen';
            }
            if (window.lucide) window.lucide.createIcons();
        });
    }

    // --- ZOOM & PAN Logic ---
    let zoomScale = 1;
    let panX = 0;
    let panY = 0;
    let isDragging = false;
    let startX, startY;

    function initZoomLogic() {
        const img = document.getElementById('vendor-image-img');
        const container = document.getElementById('vendor-image-container');
        const btnIn = document.getElementById('btn-zoom-in');
        const btnOut = document.getElementById('btn-zoom-out');
        const btnReset = document.getElementById('btn-reset-zoom');

        if (!img || !container) return;

        // Auto-Fit Logic
        function fitImageToContainer() {
            if (!img.complete || img.naturalWidth === 0) {
                // If not loaded, wait
                img.onload = fitImageToContainer;
                return;
            }

            const cWidth = container.clientWidth;
            const cHeight = container.clientHeight;
            const iWidth = img.naturalWidth;
            const iHeight = img.naturalHeight;

            // Calculate scale to fit
            const scaleX = cWidth / iWidth;
            const scaleY = cHeight / iHeight;
            
            // Use the smaller scale to ensure it fits entirely (contain)
            // But don't scale up if the image is smaller than container? 
            // User said "menyesuaikan otomatis kaya ss pertama", which usually means "contain".
            // If image is huge, scale down (< 1). If image is tiny, scale up (> 1) to fit? 
            // Usually "contain" implies max scale is often 1, but for zoomable view, fitting to screen is best.
            // Let's just create a "contain" scale.
            let fitScale = Math.min(scaleX, scaleY);
            
            // Add a little padding (e.g. 90% fit) so it's not touching edges perfectly? 
            // Or exact fit. Let's do exact fit minus a tiny bit or just exact.
            // Let's do exact fit 'contain'.
            
            zoomScale = fitScale * 0.95; // 95% to give breathing room
            panX = 0;
            panY = 0;
            updateTransform();
        }

        function updateTransform() {
            img.style.transform = `translate(-50%, -50%) translate(${panX}px, ${panY}px) scale(${zoomScale})`;
        }

        // Apply Fit on Start
        fitImageToContainer();

        // Zoom Buttons
        btnIn.onclick = () => { zoomScale *= 1.2; updateTransform(); }; // Geometric zoom is smoother
        btnOut.onclick = () => { zoomScale /= 1.2; updateTransform(); };
        btnReset.onclick = () => { fitImageToContainer(); };

        // Pan Logic (Mouse)
        container.onmousedown = (e) => {
            isDragging = true;
            startX = e.clientX - panX;
            startY = e.clientY - panY;
            container.style.cursor = 'grabbing';
            e.preventDefault(); 
        };
        
        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            panX = e.clientX - startX;
            panY = e.clientY - startY;
            updateTransform();
        });

        window.addEventListener('mouseup', () => {
             isDragging = false;
             if(container) container.style.cursor = 'move';
        });

        // Wheel Zoom
        container.onwheel = (e) => {
            e.preventDefault();
            if (e.deltaY < 0) {
                 zoomScale += 0.1;
            } else {
                 if(zoomScale > 0.2) zoomScale -= 0.1;
            }
            updateTransform();
        };

        // Initialize once
        updateTransform();
    }

    const btnDownload = document.getElementById('btn-download-poster');
    const sheet       = document.getElementById('poster-sheet');

    if (!btnDownload || !sheet) return;

    btnDownload.addEventListener('click', function () {
        // --- FORCE LAYOUT UPDATE BEFORE DOWNLOAD ---
        const priceVal = document.getElementById('price-val');
        const boxPrice = document.getElementById('box-price');
        const boxTraffic = document.getElementById('box-traffic');
        const overlay  = document.getElementById('traffic-overlay');
        
        if (priceVal && boxPrice && boxTraffic && overlay) {
             // Bersihkan teks invisible jika ada
             const isEmpty = !priceVal.innerText.trim();
             if (isEmpty) {
                boxPrice.classList.add('hidden');
                overlay.classList.remove('justify-between');
                overlay.classList.add('justify-center');
             } else {
                boxPrice.classList.remove('hidden');
                overlay.classList.remove('justify-center');
                overlay.classList.add('justify-between');
             }
        }
        // -------------------------------------------

        // -------------------------------------------
        
        // --- TEMP FIX FOR HTML2CANVAS VERTICAL ALIGNMENT ---
        // Store original styles
        const originalPadTopTraffic = boxTraffic.style.paddingTop;
        const originalPadBotTraffic = boxTraffic.style.paddingBottom;
        const originalPadTopPrice   = boxPrice.style.paddingTop;
        const originalPadBotPrice   = boxPrice.style.paddingBottom;

        // Apply corrective padding for download (Lift text up)
        // Current CSS class: pt-1 (4px) pb-3 (12px). 
        // We set inline style to override classes temporarily.
        // Shift up: Reduce top, Increase bottom.
        boxTraffic.style.paddingTop    = '0px';
        boxTraffic.style.paddingBottom = '16px';
        
        boxPrice.style.paddingTop      = '0px';
        boxPrice.style.paddingBottom   = '16px';
        // ---------------------------------------------------

        const originalHtml = btnDownload.innerHTML;
        btnDownload.disabled = true;
        btnDownload.innerHTML = '<span class="animate-pulse">Memuat html2canvas...</span>';

        const svToolbar  = document.getElementById('sv-toolbar');
        const mapToolbar = document.getElementById('map-toolbar');
        const svLeftToolbar = document.getElementById('sv-left-toolbar'); // NEW

        let svToolbarDisplayBefore  = null;
        let mapToolbarDisplayBefore = null;
        let svLeftToolbarDisplayBefore = null; // NEW
        let svWrapperDisplayBefore  = null;
        const svWrapper = document.getElementById('streetview-wrapper');
        const svMagnifier = document.getElementById('sv-magnifier');
        let svMagnifierWasHidden = true; // Default assumption

        // --- PREPARE OVERLAY FOR DOWNLOAD ---
        // Hide handles (dots) using OPACITY to prevent layout shifts
        const overlayHandles = document.querySelectorAll('#sv-overlay-layer > div');
        overlayHandles.forEach(el => el.style.opacity = '0');
        
        // Ensure Magnifier is hidden during download
        if (svMagnifier) {
            svMagnifierWasHidden = svMagnifier.classList.contains('hidden');
            svMagnifier.classList.add('hidden');
        }
        // ------------------------------------

        loadHtml2Canvas()
            .then(function () {
                btnDownload.innerHTML = '<span class="animate-pulse">Memproses Street View...</span>';
                return ensureStaticStreetView();
            })
            .then(function () {
                // Sembunyikan panorama interaktif saat capture
                if (svWrapper) {
                    svWrapperDisplayBefore = svWrapper.style.display;
                    svWrapper.style.display = 'none';
                }

                // Sembunyikan Marker Biru (Cursor) saat download
                if (window.posterMapMarker) {
                    window.posterMapMarker.setVisible(false);
                }

                if (svToolbar) {
                    svToolbarDisplayBefore = svToolbar.style.display;
                    svToolbar.style.display = 'none';
                }
                if (mapToolbar) {
                    mapToolbarDisplayBefore = mapToolbar.style.display;
                    mapToolbar.style.display = 'none';
                }
                if (svLeftToolbar) { // NEW
                    svLeftToolbarDisplayBefore = svLeftToolbar.style.display;
                    svLeftToolbar.style.display = 'none';
                }

                btnDownload.innerHTML = '<span class="animate-pulse">Membuat poster...</span>';
                
                // Delay sejenak agar map sempat repaint (menghilangkan marker)
                return new Promise(resolve => {
                    setTimeout(() => {
                        resolve(window.html2canvas(sheet, {
                            useCORS: true,
                            scale: 2,
                            scrollX: 0,
                            scrollY: 0,
                            width: sheet.offsetWidth,
                            height: sheet.offsetHeight,
                            windowWidth: document.documentElement.offsetWidth,
                            windowHeight: document.documentElement.offsetHeight
                        }));
                    }, 300);
                });
            })
            .then(function (canvas) {
                const dataUrl = canvas.toDataURL('image/png');
                const link = document.createElement('a');
                link.href = dataUrl;
                link.download = '{{ $downloadFilename }}';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
            .catch(function (err) {
                console.error(err);
                showAppModal('Gagal membuat poster: ' + (err.message || 'Terjadi kesalahan.'), 'error');
            })
            .finally(function () {
                if (svToolbar)  svToolbar.style.display  = svToolbarDisplayBefore ?? '';
                if (mapToolbar) mapToolbar.style.display = mapToolbarDisplayBefore ?? '';
                if (svLeftToolbar) svLeftToolbar.style.display = svLeftToolbarDisplayBefore ?? ''; // NEW 

                // Kembalikan panorama interaktif
                if (svWrapper) {
                    svWrapper.style.display = svWrapperDisplayBefore ?? '';
                }

                // Kembalikan Marker Biru
                if (window.posterMapMarker) {
                    window.posterMapMarker.setVisible(true);
                }

                // --- RESTORE HANDLES & MAGNIFIER ---
                overlayHandles.forEach(el => el.style.opacity = '');
                
                if (svMagnifier && !svMagnifierWasHidden) {
                    svMagnifier.classList.remove('hidden');
                }
                // -----------------------------------

                const tempStatic = document.querySelector('#streetview-static[data-temp="1"]');
                if (tempStatic) {
                    // Setelah berhasil dibuat, biarkan gambar statis tetap ada tapi lepas flag data-temp
                    tempStatic.removeAttribute('data-temp');
                }

                // --- RESTORE PADDING ---
                if(boxTraffic) {
                    boxTraffic.style.paddingTop    = originalPadTopTraffic;
                    boxTraffic.style.paddingBottom = originalPadBotTraffic;
                }
                if(boxPrice) {
                    boxPrice.style.paddingTop      = originalPadTopPrice;
                    boxPrice.style.paddingBottom   = originalPadBotPrice;
                }
                // -----------------------

                btnDownload.disabled = false;
                btnDownload.innerHTML = originalHtml;
            });
    });

    // Auto-fit Title Script (Keep on one line)
    function fitTitle() {
        const titleEl = document.querySelector('.poster-title');
        if (!titleEl) return;
        
        // Reset to max (26pt)
        titleEl.style.fontSize = '26pt';
        
        let size = 26;
        while (titleEl.scrollWidth > titleEl.clientWidth && size > 10) {
            size--;
            titleEl.style.fontSize = size + 'pt';
        }
    }

    // Run on load
    fitTitle();
    
    // Also run on window resize just in case
    window.addEventListener('resize', fitTitle);


    // --- MANUAL UPLOAD LOGIC ---
    // --- MANUAL UPLOAD LOGIC ---
    const dropZone = document.getElementById('vendor-image-container');
    const uploadArea = document.getElementById('vendor-upload-area');
    const inputUpload = document.getElementById('input-vendor-upload');
    const uploadInstruction = document.getElementById('upload-instruction');
    const uploadProgress = document.getElementById('upload-progress');
    const vendorImg = document.getElementById('vendor-image-img');

    if (dropZone && uploadArea && inputUpload) {
        // 1. Click to Browse
        if (uploadInstruction) {
             uploadInstruction.addEventListener('click', () => inputUpload.click());
        }

        // 2. Drag & Drop Visuals (On Container)
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            // Show upload area overlay (if hidden)
            uploadArea.classList.remove('hidden');
            
            // Visual feedback on container
            dropZone.classList.add('border-indigo-500', 'ring-2', 'ring-indigo-500', 'ring-opacity-50');
            // Visual feedback on overlay
            uploadArea.classList.add('bg-slate-700/90');
        }

        function unhighlight(e) {
            dropZone.classList.remove('border-indigo-500', 'ring-2', 'ring-indigo-500', 'ring-opacity-50');
            uploadArea.classList.remove('bg-slate-700/90');

            // If we are leaving (not dropping) AND an image already exists, hide the overlay again
            if (e.type === 'dragleave' && vendorImg && !vendorImg.classList.contains('hidden')) {
                 // Check if we are really leaving the container (not just entering a child)
                 // e.relatedTarget is where we are going
                 if (!dropZone.contains(e.relatedTarget)) {
                    uploadArea.classList.add('hidden');
                 }
            }
        }

        // 3. Drop Handler
        dropZone.addEventListener('drop', handleDrop, false);
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length) handleFiles(files);
            else {
                // If drop invalid/empty, restore UI
                // Simulate dragleave cleanup
               if (vendorImg && !vendorImg.classList.contains('hidden')) {
                    uploadArea.classList.add('hidden');
               }
            }
        }

        // 4. File Input Handler
        inputUpload.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            const file = files[0];
            if (!file || !file.type.startsWith('image/')) {
                showAppModal('Harap upload file gambar.', 'error');
                // Restore if failed
                if (vendorImg && !vendorImg.classList.contains('hidden')) {
                    uploadArea.classList.add('hidden');
                }
                return;
            }
            uploadFile(file);
        }

        function uploadFile(file) {
            // UI State: Uploading
            // Ensure overlay is visible
            uploadArea.classList.remove('hidden');
            
            if (uploadInstruction) uploadInstruction.classList.add('hidden');
            if (uploadProgress) {
                uploadProgress.classList.remove('hidden');
                uploadProgress.style.display = 'flex';
            }

            const formData = new FormData();
            formData.append('image', file);

            const uploadUrl = "{{ route('generate-image.admin.billboard.uploadImage', $billboard->id) }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Success! 
                    // 1. Hide Upload Overlay
                    uploadArea.classList.add('hidden');
                    
                    // 2. Show Image with new SRC
                    if (vendorImg) {
                        // Append timestamp to bust browser cache since the URL might be the same
                        vendorImg.src = data.image_url + '?t=' + new Date().getTime();
                        vendorImg.classList.remove('hidden');
                        
                        // Re-init Zoom Logic
                        initZoomLogic();
                    }
                } else {
                    throw new Error(data.message || 'Gagal mengupload gambar.');
                }
            })
            .catch(err => {
                console.error(err);
                showAppModal(err.message, 'error');
                
                // Reset UI on Error
                if (uploadInstruction) uploadInstruction.classList.remove('hidden');
                if (uploadProgress) {
                    uploadProgress.classList.add('hidden');
                    uploadProgress.style.display = 'none';
                }
                inputUpload.value = ''; // Reset input
                
                // If image existed before, hide overlay again?
                // Or keep overlays visible to retry? Keep visible.
            });
        }
    }

});
</script>

<script>
    // ==========================================
    // TRAFFIC & PRICE OVERLAY LOGIC
    // ==========================================
    document.addEventListener('DOMContentLoaded', () => {
        const btnToggle   = document.getElementById('btn-toggle-traffic');
        const overlay     = document.getElementById('traffic-overlay');
        const boxTraffic  = document.getElementById('box-traffic');
        const boxPrice    = document.getElementById('box-price');
        const trafficVal  = document.getElementById('traffic-val');
        const priceVal    = document.getElementById('price-val');
        
        if(!btnToggle || !overlay) return;

        // 1. Load Saved Price
        const storageKey = 'yousee_poster_price_' + ({{$billboard->id}} || '0');
        const savedPrice = localStorage.getItem(storageKey);
        priceVal.innerText = savedPrice ? formatDots(savedPrice) : '';

        // 2. Layout Updater (Center if Price Empty)
        function updateLayout() {
            const isEmpty = !priceVal.innerText.trim();
            if (isEmpty) {
                // Sembunyikan Harga, Center Traffic
                if(boxPrice) boxPrice.classList.add('hidden');
                overlay.classList.remove('justify-between');
                overlay.classList.add('justify-center');
            } else {
                // Tampilkan Harga, Split justify-between
                if(boxPrice) boxPrice.classList.remove('hidden');
                overlay.classList.remove('justify-center');
                overlay.classList.add('justify-between');
            }
        }

        // Init Layout check
        updateLayout();

        // 3. Traffic Generator
        function generateTraffic() {
            const min = 50000;
            const max = 250000;
            const rand = Math.floor(Math.random() * (max - min + 1)) + min;
            return rand.toLocaleString('id-ID');
        }

        // 4. Format Helper & Layout Trigger
        priceVal.addEventListener('input', function() {
            let raw = this.innerText.replace(/[^\d]/g, '');
            if(!raw) { 
                localStorage.removeItem(storageKey);
            } else {
                localStorage.setItem(storageKey, raw);
            }
        });

        priceVal.addEventListener('blur', function() {
            let raw = this.innerText.replace(/[^\d]/g, '');
            if(raw) {
                this.innerText = formatDots(raw);
            }
            updateLayout(); // Check layout on blur
        });

        priceVal.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                priceVal.blur();
            }
        });

        function formatDots(numStr) {
            return Number(numStr).toLocaleString('id-ID');
        }

        // 5. Toggle Button
        btnToggle.addEventListener('click', () => {
            const isHidden = overlay.classList.contains('hidden');
            if (isHidden) {
                // Show
                overlay.classList.remove('hidden');
                btnToggle.classList.add('bg-sky-200', 'border-sky-300');
                
                // ALWAYS SHOW PRICE BOX INITIALLY
                if(boxPrice) boxPrice.classList.remove('hidden');
                overlay.classList.remove('justify-center');
                overlay.classList.add('justify-between');

                trafficVal.textContent = generateTraffic();
            } else {
                // Hide
                overlay.classList.add('hidden');
                btnToggle.classList.remove('bg-sky-200', 'border-sky-300');
            }
        });

        // 6. Stop Propagation
        priceVal.addEventListener('mousedown', (e) => e.stopPropagation());
    });
</script>
@endpush
