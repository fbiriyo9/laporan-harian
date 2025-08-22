@extends('layouts.app')

@section('title', 'Detail Laporan Kegiatan')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .status-draft { background-color: #fef3c7; color: #92400e; }
    .status-dikirim { background-color: #dbeafe; color: #1e40af; }
    .status-disetujui { background-color: #d1fae5; color: #065f46; }
    .status-ditolak { background-color: #fee2e2; color: #991b1b; }
    .photo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
    .photo-item { position: relative; border-radius: 0.5rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
    .photo-item img { width: 100%; height: 200px; object-fit: cover; }
    .progress-badge {
        position: absolute; top: 0.5rem; left: 0.5rem;
        padding: 0.25rem 0.5rem; border-radius: 0.25rem;
        font-size: 0.75rem; font-weight: 600; color: white;
    }
    .progress-0 { background-color: #3b82f6; }
    .progress-50 { background-color: #eab308; }
    .progress-100 { background-color: #10b981; }

    
    
    .photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.25rem;
    margin-top: 1.5rem;
}

.photo-card {
    position: relative;
    border: 1px solid #e5e7eb; /* Border tipis 1px */
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 250px; /* Tinggi tetap untuk desktop */
}

.photo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-color: #d1d5db;
}

.photo-container {
    position: relative;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.photo-container img {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Foto tidak terpotong */
    transition: transform 0.3s ease;
}

.photo-container:hover img {
    transform: scale(1.02);
}

.progress-badge {
    position: absolute;
    top: 8px;    /* Pojok atas */
    right: 8px;  /* Pojok kanan */
    color: white;
    padding: 4px 8px;      /* Padding tetap */
    border-radius: 10px;   /* Rounded shape */
    font-size: 0.75rem;    /* Font size */
    font-weight: 700;
    z-index: 20;
    line-height: 1;
    width: 40px;           /* Lebar TETAP 40px */
    height: 20px;          /* Tinggi TETAP 20px */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    white-space: nowrap;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Mobile responsive badge */
@media (max-width: 640px) {
    .progress-badge {
        width: 35px;        /* Mobile: 35px */
        height: 18px;       /* Mobile: 18px */
        font-size: 0.625rem;
        top: 6px;
        right: 6px;
        padding: 2px 6px;
    }
}

.progress-0 { background: rgba(239, 68, 68, 0.9); }
.progress-25 { background: rgba(245, 158, 11, 0.9); }
.progress-50 { background: rgba(59, 130, 246, 0.9); }
.progress-75 { background: rgba(16, 185, 129, 0.9); }
.progress-100 { background: rgba(34, 197, 94, 0.9); }

/* Responsive */
@media (max-width: 640px) {
    .photo-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .photo-card {
        height: 220px;
    }
}

@media (min-width: 641px) and (max-width: 1024px) {
    .photo-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    .photo-card {
        height: 240px;
    }
}
</style>
@endpush

@section('content')
<div class="py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6 rounded-lg mb-8 shadow-lg">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold mb-2">📋 Detail Laporan Kegiatan</h1>
                    <p class="opacity-90">Laporan ID: #{{ $laporan->id }}</p>
                </div>
                <div class="text-right">
                    <div class="status-badge status-{{ $laporan->status }}">
                        {{ ucfirst($laporan->status) }}
                    </div>
                    <p class="mt-2 text-sm opacity-90">{{ $laporan->tanggal_laporan->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Informasi Pegawai -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Informasi Pegawai
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                    <h3 class="font-semibold text-gray-700 mb-1">Nama Pegawai</h3>
                    <p class="text-lg font-bold text-blue-700">{{ $laporan->pegawai->nama }}</p>
                    <p class="text-sm text-gray-600">NIP: {{ $laporan->pegawai->nip }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                    <h3 class="font-semibold text-gray-700 mb-1">Jabatan</h3>
                    <p class="text-lg font-bold text-green-700">{{ $laporan->jabatan->nama }}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg border-l-4 border-purple-500">
                    <h3 class="font-semibold text-gray-700 mb-1">Lokasi</h3>
                    <p class="text-lg font-bold text-purple-700">{{ $laporan->lokasi->nama }}</p>
                </div>
            </div>
        </div>

        <!-- Daftar Kegiatan -->
        <div class="space-y-6">
            @foreach($laporan->kegiatan as $index => $kegiatan)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 text-white p-4">
                    <h3 class="text-xl font-bold flex items-center">
                        <span class="bg-white text-gray-800 rounded-full w-8 h-8 flex items-center justify-center mr-3 font-bold">{{ $index + 1 }}</span>
                        Kegiatan {{ $index + 1 }}
                    </h3>
                    <p class="mt-2 opacity-90">📅 {{ $kegiatan->tanggal_kegiatan->format('d F Y') }}</p>
                </div>
                
                <div class="p-6">
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-700 mb-2 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Deskripsi Kegiatan
                        </h4>
                        <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-gray-400">
                            <p class="text-gray-800 leading-relaxed">{{ $kegiatan->deskripsi }}</p>
                        </div>
                    </div>

            {{-- HTML STRUCTURE - CLEAN & MINIMAL --}}
@if($kegiatan->foto->count() > 0)
<div class="mt-8">
    <div class="flex flex-col sm:flex-row items-center justify-between mb-6 gap-3">
        <h4 class="text-xl font-bold text-gray-800 flex items-center">
            <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Dokumentasi Foto
        </h4>
        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
            {{ $kegiatan->foto->count() }} Foto
        </span>
    </div>
    
    <div class="photo-grid">
        @foreach($kegiatan->foto as $foto)
        <div class="photo-card">
            @php
                $photoPath = public_path('storage/' . $foto->path);
                $photoExists = file_exists($photoPath);
            @endphp
            
            <div class="photo-container">
                @if($photoExists)
                    <img src="{{ asset('storage/' . $foto->path) }}" 
                         alt="Foto Kegiatan" 
                         loading="lazy"
                         onclick="window.open(this.src, '_blank')"
                         class="cursor-pointer"
                         title="Klik untuk memperbesar"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    
                    {{-- Error Fallback --}}
                    <div class="hidden w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path>
                        </svg>
                    </div>
                @else
                    {{-- File Not Found --}}
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                
                {{-- Progress Badge - Kecil di Pojok Atas --}}
                <div class="progress-badge progress-{{ $foto->progress }}">
                    {{ $foto->progress }}%
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@else
{{-- No Photos State --}}
<div class="mt-8">
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-xl p-8 text-center">
        <svg class="w-16 h-16 mx-auto mb-4 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h4 class="text-lg font-semibold text-yellow-800 mb-2">Belum Ada Dokumentasi Foto</h4>
        <p class="text-yellow-700">Foto kegiatan akan ditampilkan di sini setelah diunggah</p>
    </div>
</div>
@endif
                </div>
            </div>
            @endforeach
        </div>

        @if($laporan->catatan)
        <div class="bg-white rounded-lg shadow-lg p-6 mt-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
                Catatan
            </h3>
            <div class="bg-orange-50 p-4 rounded-lg border-l-4 border-orange-400">
                <p class="text-gray-800">{{ $laporan->catatan }}</p>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex justify-center space-x-4 mt-8">
            <a href="{{ route('laporan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 shadow-md hover:shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Buat Laporan Baru
            </a>
            <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 shadow-md hover:shadow-lg inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Laporan
            </a>
        </div>
    </div>
</div>

<!-- Print Styles -->
<style media="print">
    body { font-size: 12px; }
    .no-print { display: none !important; }
    .bg-gradient-to-r { background: #374151 !important; }
    .shadow-lg { box-shadow: none !important; }
</style>
@endsection