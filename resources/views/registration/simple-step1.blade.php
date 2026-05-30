@extends('layouts.app')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8" style="background-color: #ffffff;">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-6 sm:mb-8">
            <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm border border-white/50 text-blue-900 text-xs font-bold px-4 sm:px-5 py-2 rounded-full shadow-sm mb-3 sm:mb-4">
                <i class="fas fa-user-graduate text-blue-600"></i> 
                <span class="hidden sm:inline">Pendaftaran Santri Baru 2026</span>
                <span class="sm:hidden">Pendaftaran 2026</span>
            </div>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-800">
                Lengkapi Data <span class="bg-gradient-to-r from-blue-900 to-blue-600 bg-clip-text text-transparent">Pendaftaran</span>
            </h1>
            <p class="text-slate-500 max-w-full sm:max-w-xl mx-auto mt-2 sm:mt-3 text-sm sm:text-base">Isi data diri dengan benar untuk melanjutkan ke tahap berikutnya</p>
        </div>

        <!-- Progress Steps -->
        <div class="flex justify-center mb-8 sm:mb-10">
            <div class="flex items-center w-full max-w-xs sm:max-w-md gap-1 sm:gap-2 lg:gap-4">
                <div class="flex flex-col items-center gap-1">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gradient-to-r from-blue-700 to-blue-500 text-white flex items-center justify-center font-bold shadow-lg text-xs sm:text-sm">1</div>
                    <span class="text-xs font-semibold text-blue-700 hidden sm:block">Data Pribadi</span>
                    <span class="text-xs font-semibold text-blue-700 sm:hidden">Data</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 rounded-full">
                    <div class="w-0 h-full bg-blue-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-xs sm:text-sm">2</div>
                    <span class="text-xs text-gray-500 hidden sm:block">Orang Tua</span>
                    <span class="text-xs text-gray-500 sm:hidden">Ortu</span>
                </div>
                <div class="flex-1 h-1 bg-gray-200 rounded-full">
                    <div class="w-0 h-full bg-blue-500 rounded-full transition-all duration-500"></div>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-xs sm:text-sm">3</div>
                    <span class="text-xs text-gray-500 hidden sm:block">Konfirmasi</span>
                    <span class="text-xs text-gray-500 sm:hidden">Konfirm</span>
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
                            <i class="fas fa-edit mr-2"></i> Formulir Pendaftaran
                        </h4>
                        <p class="text-blue-100 text-sm">Step 1: Data Pribadi Calon Santri</p>
                    </div>
                    <div class="text-right">
                        <small class="text-blue-100 text-xs block">Progress</small>
                        <strong class="text-white text-lg">0%</strong>
                    </div>
                </div>
                <div class="mt-3 bg-blue-950/30 rounded-full h-2 overflow-hidden">
                    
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

                <form action="{{ route('registration.simple.step1.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- Section: Identitas Diri -->
                    <div class="group">
                        <div class="flex items-center mb-5 pb-2 border-b-2 border-blue-100">
                            <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md">
                                <i class="fas fa-user text-sm w-4 h-4 text-center"></i>
                            </div>
                            <h5 class="text-lg font-bold text-blue-800 m-0">Identitas Diri</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="nama_depan" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Nama Depan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('nama_depan') border-red-500 bg-red-50 @enderror" 
                                           id="nama_depan" name="nama_depan" placeholder="Masukkan nama depan"
                                           value="{{ old('nama_depan') ?? $step1Data['nama_depan'] ?? '' }}" required>
                                </div>
                                @error('nama_depan')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label for="nama_belakang" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Nama Belakang <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-user-friends absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('nama_belakang') border-red-500 bg-red-50 @enderror" 
                                           id="nama_belakang" name="nama_belakang" placeholder="Masukkan nama belakang"
                                           value="{{ old('nama_belakang') ?? $step1Data['nama_belakang'] ?? '' }}" required>
                                </div>
                                @error('nama_belakang')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Informasi Akademik -->
                    <div class="group">
                        <div class="flex items-center mb-5 pb-2 border-b-2 border-teal-100">
                             <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md">
                                <i class="fas fa-graduation-cap text-sm"></i>
                            </div>
                            <h5 class="text-lg font-bold text-teal-800 m-0">Informasi Akademik</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="jenis_kelamin" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 bg-white @error('jenis_kelamin') border-red-500 bg-red-50 @enderror" 
                                        id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ (old('jenis_kelamin') ?? $step1Data['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ (old('jenis_kelamin') ?? $step1Data['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label for="jenjang" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Jenjang Pendidikan <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 bg-white @error('jenjang') border-red-500 bg-red-50 @enderror" 
                                        id="jenjang" name="jenjang" required>
                                    <option value="">Pilih Jenjang</option>
                                    <option value="smp" {{ (old('jenjang') ?? $step1Data['jenjang'] ?? '') == 'smp' ? 'selected' : '' }}>SMP</option>
                                    <option value="sma" {{ (old('jenjang') ?? $step1Data['jenjang'] ?? '') == 'sma' ? 'selected' : '' }}>SMA</option>
                                </select>
                                @error('jenjang')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-5 space-y-2">
                            <label for="asal_sekolah" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                Asal Sekolah <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-school absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('asal_sekolah') border-red-500 bg-red-50 @enderror" 
                                       id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan nama asal sekolah"
                                       value="{{ old('asal_sekolah') ?? $step1Data['asal_sekolah'] ?? '' }}" required>
                            </div>
                            @error('asal_sekolah')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section: Kontak & Alamat -->
                    <div class="group">
                        <div class="flex items-center mb-5 pb-2 border-b-2 border-emerald-100">
                             <div class="rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white p-2 mr-3 shadow-md">
                                <i class="fas fa-phone-alt text-sm"></i>
                            </div>
                            <h5 class="text-lg font-bold text-emerald-800 m-0">Kontak & Alamat</h5>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label for="no_hp" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    No. HP / WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fab fa-whatsapp absolute left-3 top-1/2 transform -translate-y-1/2 text-green-500 text-sm"></i>
                                    <input type="tel" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('no_hp') border-red-500 bg-red-50 @enderror" 
                                           id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx"
                                           value="{{ old('no_hp') ?? $step1Data['no_hp'] ?? '' }}" required>
                                </div>
                                @error('no_hp')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label for="email" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                                    <input type="email" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('email') border-red-500 bg-red-50 @enderror" 
                                           id="email" name="email" placeholder="email@contoh.com"
                                           value="{{ old('email') ?? $step1Data['email'] ?? '' }}" required>
                                </div>
                                @error('email')
                                    <div class="text-red-500 text-xs mt-1 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-5 space-y-2">
                            <label for="alamat" class="form-label fw-semibold text-gray-700 text-sm font-semibold uppercase tracking-wide">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <i class="fas fa-map-marker-alt absolute left-3 top-4 text-gray-400 text-sm"></i>
                                <textarea class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 @error('alamat') border-red-500 bg-red-50 @enderror" 
                                          id="alamat" name="alamat" rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten" required>{{ old('alamat') ?? $step1Data['alamat'] ?? '' }}</textarea>
                            </div>
                            @error('alamat')
                                <div class="text-red-500 text-xs mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t-2 border-gray-100">
                        <a href="{{ route('welcome') }}" class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
                        </a>
                        <div class="text-center sm:text-right">
                            <small class="text-gray-500 block mb-2 text-sm">Step 1 dari 3 Formulir</small>
                            <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                Lanjut ke Step 2 <i class="fas fa-arrow-right ml-2"></i>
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
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Pastikan data yang diisi sesuai dengan dokumen asli</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Data akan digunakan untuk proses pendaftaran selanjutnya</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2 text-xs"></i> Pastikan nomor WhatsApp aktif untuk informasi lebih lanjut</li>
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