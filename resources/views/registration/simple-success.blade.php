@extends('layouts.app')

@php
    // Debug: Log data yang diterima di success page
    \Log::info('Data di success view:', [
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
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-white/50 text-green-900 text-xs font-bold px-5 py-2 rounded-full shadow-sm mb-4">
                <i class="fas fa-check-circle text-green-600"></i> Pendaftaran Selesai
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-800">
                Pendaftaran <span class="bg-gradient-to-r from-green-900 to-green-600 bg-clip-text text-transparent">Berhasil!</span>
            </h1>
            <p class="text-slate-500 max-w-xl mx-auto mt-3 text-base">Terima kasih telah melakukan pendaftaran. Data Anda telah berhasil disimpan.</p>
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
                    <div class="w-full h-full bg-green-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-bold shadow-lg">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <span class="text-xs font-semibold text-green-600">Selesai</span>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl border border-white/50 overflow-hidden">
            <!-- Card Header dengan Gradient -->
            <div class="bg-gradient-to-r from-green-900 via-green-800 to-green-700 px-6 py-5 sm:px-8">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <div>
                        <h4 class="text-white text-xl font-bold mb-1">
                            <i class="fas fa-check-circle mr-2"></i> Pendaftaran Berhasil
                        </h4>
                        <p class="text-green-100 text-sm">Semua data telah tersimpan dengan baik</p>
                    </div>
                    <div class="text-right">
                        <small class="text-green-100 text-xs block">Status</small>
                        <strong class="text-white text-lg">Selesai</strong>
                    </div>
                </div>
                <div class="mt-3 bg-green-950/30 rounded-full h-2 overflow-hidden">
                    <div class="bg-white rounded-full h-full transition-all duration-500" style="width: 100%"></div>
                </div>
            </div>
            <div class="p-6 sm:p-8">
                <!-- Alert Messages -->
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

                <!-- Ringkasan Data Pendaftaran -->
                <div class="mb-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
                    <div class="flex gap-3">
                        <div class="rounded-full bg-gradient-to-br from-green-500 to-green-600 text-white p-2 mr-3 shadow-md w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-green-900 text-sm uppercase tracking-wide mb-3">Ringkasan Data Pendaftaran</h5>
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

                <!-- Info Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm p-4 text-center">
                        <div class="rounded-full bg-blue-100 text-blue-600 w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h6 class="font-bold text-gray-800 text-sm mb-1">Email Konfirmasi</h6>
                        <p class="text-xs text-gray-600">Akan dikirim dalam 1-2 hari kerja</p>
                    </div>
                    <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm p-4 text-center">
                        <div class="rounded-full bg-purple-100 text-purple-600 w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-search"></i>
                        </div>
                        <h6 class="font-bold text-gray-800 text-sm mb-1">Verifikasi</h6>
                        <p class="text-xs text-gray-600">Dokumen akan diverifikasi tim kami</p>
                    </div>
                    <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm p-4 text-center">
                        <div class="rounded-full bg-orange-100 text-orange-600 w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h6 class="font-bold text-gray-800 text-sm mb-1">Follow-up</h6>
                        <p class="text-xs text-gray-600">Kontak jika ada informasi kurang</p>
                    </div>
                    <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm p-4 text-center">
                        <div class="rounded-full bg-green-100 text-green-600 w-12 h-12 flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h6 class="font-bold text-gray-800 text-sm mb-1">Hasil</h6>
                        <p class="text-xs text-gray-600">Notifikasi via email dan SMS</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 pt-6 border-t-2 border-gray-100">
                    <a href="{{ route('welcome') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 text-center">
                        <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                    </a>
                    <button onclick="window.print()" class="w-full sm:w-auto px-6 py-3 bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold rounded-xl transition-all duration-200 text-center">
                        <i class="fas fa-print mr-2"></i> Cetak Halaman
                    </button>
                    <button onclick="window.location.reload()" class="w-full sm:w-auto px-6 py-3 bg-green-100 hover:bg-green-200 text-green-700 font-semibold rounded-xl transition-all duration-200 text-center">
                        <i class="fas fa-redo mr-2"></i> Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Info Tambahan -->
        <div class="mt-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
            <div class="flex gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                <div>
                    <h4 class="font-bold text-blue-900 text-sm uppercase tracking-wide">Informasi Penting</h4>
                    <ul class="text-xs text-gray-600 space-y-1 mt-2">
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Simpan bukti pendaftaran ini sebagai referensi</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Proses verifikasi memakan waktu 1-3 hari kerja</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Hubungi admin jika ada pertanyaan lebih lanjut</li>
                    </ul>
                </div>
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
