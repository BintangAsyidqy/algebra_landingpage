@extends('layouts.app')

@php
    // Debug: Log data yang diterima
    \Log::info('Data di confirm view:', [
        'step1Data' => $step1Data ?? 'empty',
        'step2Data' => $step2Data ?? 'empty', 
        'buktiPembayaran' => $buktiPembayaran ?? 'empty'
    ]);
@endphp

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8" style="background: #ffffff;">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-white/50 text-orange-900 text-xs font-bold px-5 py-2 rounded-full shadow-sm mb-4">
                <i class="fas fa-clipboard-check text-orange-600"></i> Konfirmasi Data
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-800">
                Konfirmasi <span class="bg-gradient-to-r from-orange-900 to-orange-600 bg-clip-text text-transparent">Pendaftaran</span>
            </h1>
            <p class="text-slate-500 max-w-xl mx-auto mt-3 text-base">Periksa kembali semua data sebelum submit final</p>
        </div>

        <!-- Progress Steps -->
        <div class="flex justify-center mb-10">
            <div class="flex items-center w-full max-w-md gap-2 sm:gap-4">
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-bold shadow-lg">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <span class="text-xs font-semibold text-green-600">Data Pribadi</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 rounded-full">
                    <div class="w-full h-full bg-green-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-bold shadow-lg">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <span class="text-xs font-semibold text-green-600">Data Orang Tua</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 rounded-full">
                    <div class="w-full h-full bg-orange-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-orange-700 to-orange-500 text-white flex items-center justify-center font-bold shadow-lg">4</div>
                    <span class="text-xs font-semibold text-orange-700">Konfirmasi</span>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl border border-white/50 overflow-hidden">
            <!-- Card Header dengan Gradient -->
            <div class="bg-gradient-to-r from-orange-900 via-orange-800 to-orange-700 px-6 py-5 sm:px-8">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <div>
                        <h4 class="text-white text-xl font-bold mb-1">
                            <i class="fas fa-clipboard-check mr-2"></i> Konfirmasi Pendaftaran
                        </h4>
                        <p class="text-orange-100 text-sm">Periksa kembali semua data sebelum submit final</p>
                    </div>
                    <div class="text-right">
                        <small class="text-orange-100 text-xs block">Progress</small>
                        <strong class="text-white text-lg">90%</strong>
                    </div>
                </div>
                <div class="mt-3 bg-orange-950/30 rounded-full h-2 overflow-hidden">
                    <div class="bg-white rounded-full h-full transition-all duration-500" style="width: 90%"></div>
                </div>
            </div>
            <div class="p-6 sm:p-8">
                <!-- Alert Messages -->
                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg animate-pulse">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                            <div>
                                <h5 class="font-bold text-red-800">Terjadi Kesalahan</h5>
                                <p class="text-red-700 text-sm">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-emerald-500 text-xl mr-3"></i>
                            <div>
                                <h5 class="font-bold text-emerald-800">Berhasil!</h5>
                                <p class="text-emerald-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-amber-500 text-xl mr-3 mt-0.5"></i>
                        <div>
                            <h5 class="font-bold text-amber-800 mb-2">Penting!</h5>
                            <p class="text-amber-700 text-sm">Mohon periksa kembali semua data yang Anda masukkan sebelum melakukan submit final. Data tidak dapat diubah setelah submit.</p>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Data Pendaftaran -->
                <div class="mb-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
                    <div class="flex gap-3">
                        <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-blue-900 text-sm uppercase tracking-wide mb-3">Ringkasan Data Pendaftaran</h5>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <p class="text-sm"><strong class="text-gray-700">Nama:</strong> <span class="text-gray-600">{{ $step1Data['nama_depan'] ?? '' . ' ' . ($step1Data['nama_belakang'] ?? '') }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">Jenis Kelamin:</strong> <span class="text-gray-600">{{ ($step1Data['jenis_kelamin'] ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">Jenjang:</strong> <span class="text-gray-600">{{ $step1Data['jenjang'] ?? '' }}</span></p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-sm"><strong class="text-gray-700">Asal Sekolah:</strong> <span class="text-gray-600">{{ $step1Data['asal_sekolah'] ?? '' }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">No. HP:</strong> <span class="text-gray-600">{{ $step1Data['no_hp'] ?? '' }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">Email:</strong> <span class="text-gray-600">{{ $step1Data['email'] ?? '' }}</span></p>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-sm"><strong class="text-gray-700">Nama Ayah:</strong> <span class="text-gray-600">{{ $step2Data['nama_ayah'] ?? '' }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">Nama Ibu:</strong> <span class="text-gray-600">{{ $step2Data['nama_ibu'] ?? '' }}</span></p>
                                    <p class="text-sm"><strong class="text-gray-700">Alamat:</strong> <span class="text-gray-600">{{ $step1Data['alamat'] ?? '' }}</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bukti Pembayaran Section -->
                <div class="mb-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
                    <div class="flex gap-3">
                       <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-file-upload text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-orange-900 text-sm uppercase tracking-wide mb-3">Bukti Pembayaran</h5>
                            <div class="text-center p-4 bg-orange-50 rounded-lg">
                                <div class="rounded-full bg-orange-100 text-orange-600 w-12 h-12 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-file"></i>
                                </div>
                                <h6 class="font-bold text-orange-800 text-sm mb-1">Bukti Pembayaran</h6>
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Uploaded</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pernyataan Section -->
                <div class="mb-8 p-5 bg-amber-50 rounded-2xl border border-amber-200">
                    <div class="flex gap-3">
                        <div class="rounded-full bg-gradient-to-br from-red-500 to-red-600 text-white p-2 mr-3 shadow-md w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-amber-900 text-sm uppercase tracking-wide mb-3">Pernyataan</h5>
                            <p class="text-sm text-amber-800 leading-relaxed">Saya menyatakan bahwa semua data yang saya masukkan adalah benar dan dapat dipertanggungjawabkan. Saya memahami bahwa data palsu dapat menyebabkan penolakan pendaftaran.</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t-2 border-gray-100">
                    <a href="{{ route('registration.simple.step3') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Step 3
                    </a>
                    <div class="text-center sm:text-right">
                        <form id="submitForm" action="{{ route('registration.simple.submit') }}" method="POST" class="inline">
                            @csrf
                           <button type="button" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5" onclick="document.getElementById('confirmModal').style.display='flex'">
                                Submit <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Konfirmasi Submit</h3>
            <p class="text-gray-600 text-center mb-6">Apakah Anda yakin ingin submit pendaftaran? Data tidak dapat diubah setelah submit.</p>
            
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('confirmModal').style.display='none'" class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('submitForm').submit()" class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition-all">
                    Ya, Submit
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animasi smooth untuk form
    const formGroups = document.querySelectorAll('.group');
    formGroups.forEach((group, index) => {
        group.style.opacity = '0';
        group.style.transform = 'translateY(20px)';
        setTimeout(() => {
            group.style.transition = 'all 0.5s ease-out';
            group.style.opacity = '1';
            group.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Modal functions
function showConfirmModal() {
    console.log('showConfirmModal called');
    const modal = document.getElementById('confirmModal');
    console.log('modal element:', modal);
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function hideConfirmModal() {
    const modal = document.getElementById('confirmModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function confirmSubmit() {
    // Submit the form
    const form = document.getElementById('submitForm');
    form.submit();
}

// Close modal when clicking outside
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideConfirmModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideConfirmModal();
    }
});

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #3b82f6, #1e3a8a);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #1e3a8a;
}
</script>
@endpush
@endsection
