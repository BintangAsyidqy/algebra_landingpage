@extends('layouts.app')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8" style="background: #ffffff;">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-white/50 text-blue-900 text-xs font-bold px-5 py-2 rounded-full shadow-sm mb-4">
                <i class="fas fa-user-graduate text-blue-600"></i> Pendaftaran Santri Baru 2026
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-800">
                Lengkapi Data <span class="bg-gradient-to-r from-blue-900 to-blue-600 bg-clip-text text-transparent">Orang Tua</span>
            </h1>
            <p class="text-slate-500 max-w-xl mx-auto mt-3 text-base">Isi data orang tua dengan benar untuk melanjutkan ke tahap berikutnya</p>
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
                    <div class="w-full h-full bg-blue-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-700 to-blue-500 text-white flex items-center justify-center font-bold shadow-lg">2</div>
                    <span class="text-xs font-semibold text-blue-700">Data Orang Tua</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 rounded-full">
                    <div class="w-0 h-full bg-blue-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold">3</div>
                    <span class="text-xs text-gray-500">Konfirmasi</span>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl border border-white/50 overflow-hidden">
            <!-- Card Header dengan Gradient -->
            <div class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 px-6 py-5 sm:px-8">
                <div class="flex justify-between items-center flex-wrap gap-3">
                    <div>
                        <h4 class="text-white text-xl font-bold mb-1">
                            <i class="fas fa-users mr-2"></i> Formulir Pendaftaran
                        </h4>
                        <p class="text-blue-100 text-sm">Step 2: Data Orang Tua/Wali</p>
                    </div>
                    <div class="text-right">
                        <small class="text-blue-100 text-xs block">Progress</small>
                        <strong class="text-white text-lg">33%</strong>
                    </div>
                </div>
                <div class="mt-3 bg-blue-950/30 rounded-full h-2 overflow-hidden">
                    <div class="bg-white rounded-full h-full transition-all duration-500" style="width: 33%"></div>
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

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-amber-500 text-xl mr-3 mt-0.5"></i>
                            <div>
                                <h5 class="font-bold text-amber-800 mb-2">Perhatian! Mohon perbaiki kesalahan berikut:</h5>
                                <ul class="text-amber-700 text-sm space-y-1 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Ringkasan Data Santri -->
                <div class="mb-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
                    <div class="flex gap-3">
                        <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-user-graduate text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-bold text-blue-900 text-sm uppercase tracking-wide mb-3">Ringkasan Data Santri</h5>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('registration.simple.step2.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- Section: Data Ayah -->
                    <div class="group">
                        <div class="flex items-center mb-5 pb-2 border-b-2 border-blue-100">
                            <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h5 class="text-lg font-bold text-blue-800 m-0">Data Ayah</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="nama_ayah" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Nama Ayah <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('nama_ayah') border-red-500 bg-red-50 @enderror" 
                                           id="nama_ayah" name="nama_ayah" placeholder="Masukkan nama ayah"
                                           value="{{ old('nama_ayah') ?? $step2Data['nama_ayah'] ?? '' }}" required>
                                </div>
                                @error('nama_ayah')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label for="pekerjaan_ayah" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Pekerjaan Ayah <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-briefcase absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('pekerjaan_ayah') border-red-500 bg-red-50 @enderror" 
                                           id="pekerjaan_ayah" name="pekerjaan_ayah" placeholder="Masukkan pekerjaan ayah"
                                           value="{{ old('pekerjaan_ayah') ?? $step2Data['pekerjaan_ayah'] ?? '' }}" required>
                                </div>
                                @error('pekerjaan_ayah')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-5 space-y-2">
                            <label for="no_telepon_ayah" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                No. Telepon Ayah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-phone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="tel" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('no_telepon_ayah') border-red-500 bg-red-50 @enderror" 
                                       id="no_telepon_ayah" name="no_telepon_ayah" placeholder="Masukkan nomor telepon ayah"
                                       value="{{ old('no_telepon_ayah') ?? $step2Data['no_telepon_ayah'] ?? '' }}" required>
                            </div>
                            @error('no_telepon_ayah')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section: Data Ibu -->
                    <div class="group">
                        <div class="flex items-center mb-5 pb-2 border-b-2 border-pink-100">
                            <div class="rounded-full bg-gradient-to-br from-pink-500 to-pink-600 text-white p-2 mr-3 shadow-md">
                                <i class="fas fa-user text-sm w-4 h-4 text-center"></i>
                            </div>
                            <h5 class="text-lg font-bold text-pink-800 m-0">Data Ibu</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="nama_ibu" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Nama Ibu <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('nama_ibu') border-red-500 bg-red-50 @enderror" 
                                           id="nama_ibu" name="nama_ibu" placeholder="Masukkan nama ibu"
                                           value="{{ old('nama_ibu') ?? $step2Data['nama_ibu'] ?? '' }}" required>
                                </div>
                                @error('nama_ibu')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label for="pekerjaan_ibu" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Pekerjaan Ibu <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-briefcase absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('pekerjaan_ibu') border-red-500 bg-red-50 @enderror" 
                                           id="pekerjaan_ibu" name="pekerjaan_ibu" placeholder="Masukkan pekerjaan ibu"
                                           value="{{ old('pekerjaan_ibu') ?? $step2Data['pekerjaan_ibu'] ?? '' }}" required>
                                </div>
                                @error('pekerjaan_ibu')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-5 space-y-2">
                            <label for="no_telepon_ibu" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                No. Telepon Ibu <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-phone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="tel" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('no_telepon_ibu') border-red-500 bg-red-50 @enderror" 
                                       id="no_telepon_ibu" name="no_telepon_ibu" placeholder="Masukkan nomor telepon ibu"
                                       value="{{ old('no_telepon_ibu') ?? $step2Data['no_telepon_ibu'] ?? '' }}" required>
                            </div>
                            @error('no_telepon_ibu')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t-2 border-gray-100">
                        <a href="{{ route('registration.simple.step1') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Step 1
                        </a>
                        <div class="text-center sm:text-right">
                            <small class="text-gray-500 block mb-2 text-sm">Step 2 dari 3 Formulir</small>
                            <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                Lanjut ke Step 3 <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Tambahan -->
        <div class="mt-8 p-5 bg-white/60 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
            <div class="flex gap-3">
                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                <div>
                    <h4 class="font-bold text-blue-900 text-sm uppercase tracking-wide">Informasi Penting</h4>
                    <ul class="text-xs text-gray-600 space-y-1 mt-2">
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Pastikan data orang tua yang diisi sesuai dengan dokumen asli</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Nomor telepon akan digunakan untuk komunikasi lebih lanjut</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Data akan diverifikasi pada tahap konfirmasi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Animasi smooth untuk form
    document.addEventListener('DOMContentLoaded', function() {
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
</script>
@endpush

@endsection

<style scoped>
/* Additional custom styles */
.form-input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.group {
    animation: fadeInUp 0.5s ease-out forwards;
}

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
</style>
