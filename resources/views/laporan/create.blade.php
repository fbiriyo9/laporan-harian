@extends('layouts.app')

@section('title', 'Buat Laporan Kegiatan')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .photo-upload { border: 2px dashed #cbd5e1; transition: all 0.3s ease; }
    .photo-upload:hover { border-color: #3b82f6; background-color: #f8fafc; }
    .photo-preview { display: none; }
    .photo-preview.active { display: block; }
    .disabled { opacity: 0.5; pointer-events: none; }
    .activity-card { animation: slideIn 0.3s ease-out; }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .notification {
        position: fixed; top: 20px; right: 20px; z-index: 1000;
        min-width: 300px; padding: 16px; border-radius: 8px;
        color: white; font-weight: 500;
        transform: translateX(400px); transition: transform 0.3s ease;
    }
    .notification.show { transform: translateX(0); }
    .notification.success { background-color: #10b981; }
    .notification.error { background-color: #ef4444; }
    .loading { opacity: 0.6; pointer-events: none; }
</style>
@endpush

@section('content')
<div class="py-8">
    <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <h1 class="text-3xl font-bold text-center">Laporan Kegiatan Harian</h1>
        </div>

        <!-- Content -->
        <div class="p-8">
            <form id="laporanForm" action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Detail Information -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <label class="block text-sm font-medium text-gray-600 mb-2">Lokasi:</label>
                        <select name="lokasi_id" id="lokasi" onchange="updateJabatan()" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">Pilih Lokasi</option>
                        </select>
                        @error('lokasi_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <label class="block text-sm font-medium text-gray-600 mb-2">Jabatan:</label>
                        <select name="jabatan_id" id="jabatan" onchange="updateNama()" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled" disabled required>
                            <option value="">Pilih Jabatan</option>
                        </select>
                        @error('jabatan_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                        <label class="block text-sm font-medium text-gray-600 mb-2">Nama Pegawai:</label>
                        <select name="pegawai_id" id="nama" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled" disabled required>
                            <option value="">Pilih Nama</option>
                        </select>
                        @error('pegawai_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Activities Container -->
                <div id="kegiatanContainer" class="space-y-8">
                    <!-- Kegiatan will be added by JavaScript -->
                </div>

                <!-- Add Activity Button -->
                <div class="text-center mt-6">
                    <button type="button" onclick="addKegiatan()" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 shadow-md hover:shadow-lg inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tambah Kegiatan
                    </button>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-8">
                    <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                        <span id="submitText">Simpan Laporan</span>
                        <span id="submitLoading" class="hidden">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Notification Container -->
<div id="notificationContainer"></div>
@endsection

@push('scripts')
<script>
    let kegiatanCount = 0;
    const colors = ['blue', 'green', 'purple', 'orange', 'red', 'indigo', 'pink', 'yellow'];
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    document.addEventListener('DOMContentLoaded', function() {
        addKegiatan();
        populateLokasi();
        setupFormSubmission();
    });

    function setupAjax() {
        return {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };
    }

    async function populateLokasi() {
        try {
            const response = await fetch('/api/v1/lokasi', {
                method: 'GET',
                headers: setupAjax()
            });
            
            if (!response.ok) throw new Error('Failed to fetch lokasi');
            
            const lokasi = await response.json();
            const lokasiSelect = document.getElementById('lokasi');
            
            lokasiSelect.innerHTML = '<option value="">Pilih Lokasi</option>';
            
            lokasi.forEach(lok => {
                const option = document.createElement('option');
                option.value = lok.id;
                option.textContent = lok.nama;
                lokasiSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading lokasi:', error);
            showNotification('Gagal memuat data lokasi', 'error');
        }
    }

    async function updateJabatan() {
        const lokasiSelect = document.getElementById('lokasi');
        const jabatanSelect = document.getElementById('jabatan');
        const namaSelect = document.getElementById('nama');
        
        jabatanSelect.innerHTML = '<option value="">Pilih Jabatan</option>';
        namaSelect.innerHTML = '<option value="">Pilih Nama</option>';
        namaSelect.disabled = true;
        namaSelect.classList.add('disabled');
        
        if (lokasiSelect.value) {
            try {
                jabatanSelect.classList.add('loading');
                
                const response = await fetch(`/api/v1/jabatan/${lokasiSelect.value}`, {
                    method: 'GET',
                    headers: setupAjax()
                });
                
                if (!response.ok) throw new Error('Failed to fetch jabatan');
                
                const jabatan = await response.json();
                
                jabatanSelect.disabled = false;
                jabatanSelect.classList.remove('disabled');
                
                jabatan.forEach(jab => {
                    const option = document.createElement('option');
                    option.value = jab.id;
                    option.textContent = jab.nama;
                    jabatanSelect.appendChild(option);
                });
                
            } catch (error) {
                console.error('Error loading jabatan:', error);
                showNotification('Gagal memuat data jabatan', 'error');
            } finally {
                jabatanSelect.classList.remove('loading');
            }
        } else {
            jabatanSelect.disabled = true;
            jabatanSelect.classList.add('disabled');
        }
    }

    async function updateNama() {
        const lokasiSelect = document.getElementById('lokasi');
        const jabatanSelect = document.getElementById('jabatan');
        const namaSelect = document.getElementById('nama');
        
        namaSelect.innerHTML = '<option value="">Pilih Nama</option>';
        
        if (lokasiSelect.value && jabatanSelect.value) {
            try {
                namaSelect.classList.add('loading');
                
                const response = await fetch(`/api/v1/pegawai/${lokasiSelect.value}/${jabatanSelect.value}`, {
                    method: 'GET',
                    headers: setupAjax()
                });
                
                if (!response.ok) throw new Error('Failed to fetch pegawai');
                
                const pegawai = await response.json();
                
                namaSelect.disabled = false;
                namaSelect.classList.remove('disabled');
                
                pegawai.forEach(peg => {
                    const option = document.createElement('option');
                    option.value = peg.id;
                    option.textContent = `${peg.nama} (${peg.nip})`;
                    namaSelect.appendChild(option);
                });
                
            } catch (error) {
                console.error('Error loading pegawai:', error);
                showNotification('Gagal memuat data pegawai', 'error');
            } finally {
                namaSelect.classList.remove('loading');
            }
        } else {
            namaSelect.disabled = true;
            namaSelect.classList.add('disabled');
        }
    }

    function addKegiatan() {
        kegiatanCount++;
        const color = colors[(kegiatanCount - 1) % colors.length];
        const container = document.getElementById('kegiatanContainer');
        
        const kegiatanHTML = `
            <div class="bg-white border border-gray-200 rounded-lg p-6 activity-card" id="kegiatan${kegiatanCount}">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-semibold text-gray-800 bg-${color}-50 py-3 px-4 rounded-lg flex-1 text-center">Kegiatan ${kegiatanCount}</h3>
                    ${kegiatanCount > 1 ? `
                    <button type="button" onclick="removeKegiatan(${kegiatanCount})" class="ml-4 bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                    ` : ''}
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Tanggal Kegiatan:</label>
                    <input type="date" name="kegiatan[${kegiatanCount}][tanggal]" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent mb-4" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-600 mb-2">Deskripsi Kegiatan:</label>
                    <textarea name="kegiatan[${kegiatanCount}][deskripsi]" placeholder="Jelaskan kegiatan ${kegiatanCount}..." rows="2" class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none" required></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center">
                        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-1 mb-3">
                            <span class="inline-block bg-blue-600 text-white px-3 py-1 rounded-md font-semibold">0%</span>
                        </div>
                        <div class="photo-upload bg-gray-100 rounded-lg p-6 cursor-pointer" onclick="document.getElementById('foto${kegiatanCount}_0').click()">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="text-gray-500 text-sm">Upload Foto</p>
                            </div>
                        </div>
                        <input type="file" name="kegiatan[${kegiatanCount}][foto][0]" id="foto${kegiatanCount}_0" accept="image/*" class="hidden" onchange="previewFoto(this, 'preview${kegiatanCount}_0')">
                        <div id="previewContainer${kegiatanCount}_0" class="photo-preview mt-2 relative">
                            <img id="preview${kegiatanCount}_0" class="w-full h-32 object-cover rounded-lg">
                            <button type="button" onclick="removeFoto('${kegiatanCount}_0')" class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full p-1 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-1 mb-3">
                            <span class="inline-block bg-yellow-500 text-white px-3 py-1 rounded-md font-semibold">50%</span>
                        </div>
                        <div class="photo-upload bg-gray-100 rounded-lg p-6 cursor-pointer" onclick="document.getElementById('foto${kegiatanCount}_50').click()">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="text-gray-500 text-sm">Upload Foto</p>
                            </div>
                        </div>
                        <input type="file" name="kegiatan[${kegiatanCount}][foto][50]" id="foto${kegiatanCount}_50" accept="image/*" class="hidden" onchange="previewFoto(this, 'preview${kegiatanCount}_50')">
                        <div id="previewContainer${kegiatanCount}_50" class="photo-preview mt-2 relative">
                            <img id="preview${kegiatanCount}_50" class="w-full h-32 object-cover rounded-lg">
                            <button type="button" onclick="removeFoto('${kegiatanCount}_50')" class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full p-1 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="bg-green-50 border-2 border-green-200 rounded-lg p-1 mb-3">
                            <span class="inline-block bg-green-600 text-white px-3 py-1 rounded-md font-semibold">100%</span>
                        </div>
                        <div class="photo-upload bg-gray-100 rounded-lg p-6 cursor-pointer" onclick="document.getElementById('foto${kegiatanCount}_100').click()">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="text-gray-500 text-sm">Upload Foto</p>
                            </div>
                        </div>
                        <input type="file" name="kegiatan[${kegiatanCount}][foto][100]" id="foto${kegiatanCount}_100" accept="image/*" class="hidden" onchange="previewFoto(this, 'preview${kegiatanCount}_100')">
                        <div id="previewContainer${kegiatanCount}_100" class="photo-preview mt-2 relative">
                            <img id="preview${kegiatanCount}_100" class="w-full h-32 object-cover rounded-lg">
                            <button type="button" onclick="removeFoto('${kegiatanCount}_100')" class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full p-1 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', kegiatanHTML);
    }

    function removeKegiatan(kegiatanId) {
        const kegiatanElement = document.getElementById(`kegiatan${kegiatanId}`);
        if (kegiatanElement) {
            kegiatanElement.style.animation = 'slideOut 0.3s ease-in';
            setTimeout(() => {
                kegiatanElement.remove();
                renumberKegiatan();
            }, 300);
        }
    }

    function renumberKegiatan() {
        const kegiatan = document.querySelectorAll('[id^="kegiatan"]');
        kegiatanCount = 0;
        
        kegiatan.forEach((keg, index) => {
            kegiatanCount = index + 1;
            const newId = `kegiatan${kegiatanCount}`;
            keg.id = newId;
            
            const title = keg.querySelector('h3');
            title.textContent = `Kegiatan ${kegiatanCount}`;
            
            const dateInput = keg.querySelector('input[type="date"]');
            const textarea = keg.querySelector('textarea');
            const fotos = keg.querySelectorAll('input[type="file"]');
            
            dateInput.name = `kegiatan[${kegiatanCount}][tanggal]`;
            textarea.name = `kegiatan[${kegiatanCount}][deskripsi]`;
            textarea.placeholder = `Jelaskan kegiatan ${kegiatanCount}...`;
            
            ['0', '50', '100'].forEach((progress, progressIndex) => {
                const foto = fotos[progressIndex];
                const preview = keg.querySelectorAll('img[id^="preview"]')[progressIndex];
                const previewContainer = keg.querySelectorAll('[id^="previewContainer"]')[progressIndex];
                const uploadArea = keg.querySelectorAll('.photo-upload')[progressIndex];
                const removeBtn = keg.querySelectorAll('button[onclick^="removeFoto"]')[progressIndex];
                
                const newFotoId = `foto${kegiatanCount}_${progress}`;
                const newPreviewId = `preview${kegiatanCount}_${progress}`;
                const newContainerId = `previewContainer${kegiatanCount}_${progress}`;
                
                foto.name = `kegiatan[${kegiatanCount}][foto][${progress}]`;
                foto.id = newFotoId;
                preview.id = newPreviewId;
                previewContainer.id = newContainerId;
                uploadArea.setAttribute('onclick', `document.getElementById('${newFotoId}').click()`);
                foto.setAttribute('onchange', `previewFoto(this, '${newPreviewId}')`);
                removeBtn.setAttribute('onclick', `removeFoto('${kegiatanCount}_${progress}')`);
            });
            
            const deleteBtn = keg.querySelector('button[onclick^="removeKegiatan"]');
            if (deleteBtn) {
                deleteBtn.setAttribute('onclick', `removeKegiatan(${kegiatanCount})`);
            }
        });
    }

    function previewFoto(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);
        const previewContainer = document.getElementById('previewContainer' + previewId.replace('preview', ''));
        const uploadArea = input.parentElement.querySelector('.photo-upload');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.add('active');
                uploadArea.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    }

    function removeFoto(fotoId) {
        const preview = document.getElementById('preview' + fotoId);
        const previewContainer = document.getElementById('previewContainer' + fotoId);
        const uploadArea = document.querySelector(`[onclick*="foto${fotoId}"]`);
        const fileInput = document.getElementById('foto' + fotoId);
        
        fileInput.value = '';
        previewContainer.classList.remove('active');
        uploadArea.style.display = 'block';
        preview.src = '';
    }

    function setupFormSubmission() {
        const form = document.getElementById('laporanForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            submitLoading.classList.remove('hidden');
            
            try {
                const formData = new FormData(form);
                
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    showNotification('Laporan berhasil disimpan!', 'success');
                    setTimeout(() => {
                        window.location.href = `/laporan/${result.laporan_id}`;
                    }, 2000);
                } else {
                    throw new Error(result.message || 'Terjadi kesalahan saat menyimpan laporan');
                }
                
            } catch (error) {
                console.error('Error submitting form:', error);
                showNotification(error.message || 'Terjadi kesalahan saat menyimpan laporan', 'error');
            } finally {
                submitBtn.disabled = false;
                submitText.classList.remove('hidden');
                submitLoading.classList.add('hidden');
            }
        });
    }

    function showNotification(message, type = 'success') {
        const container = document.getElementById('notificationContainer');
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div class="flex items-center justify-between">
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;
        
        container.appendChild(notification);
        
        setTimeout(() => notification.classList.add('show'), 100);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOut {
            from { opacity: 1; transform: translateY(0); }
            to { opacity: 0; transform: translateY(-20px); }
        }
    `;
    document.head.appendChild(style);
</script>
@endpush