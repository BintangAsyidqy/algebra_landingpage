@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="card">
            <div class="card-body p-8">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Perhatian:</strong> Mohon perbaiki kesalahan berikut:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('registration.simple.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="nama_depan" class="form-label">Nama Depan</label>
                                <input type="text" class="form-input @error('nama_depan') error @enderror" 
                                       id="nama_depan" name="nama_depan" 
                                       value="{{ old('nama_depan') }}" required>
                                @error('nama_depan')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="nama_belakang" class="form-label">Nama Belakang</label>
                                <input type="text" class="form-input @error('nama_belakang') error @enderror" 
                                       id="nama_belakang" name="nama_belakang" 
                                       value="{{ old('nama_belakang') }}" required>
                                @error('nama_belakang')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-input @error('jenis_kelamin') error @enderror" 
                                        id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="jenjang" class="form-label">Pilih Jenjang</label>
                                <select class="form-input @error('jenjang') error @enderror" 
                                        id="jenjang" name="jenjang" required>
                                    <option value="">Pilih Jenjang</option>
                                    <option value="tk" {{ old('jenjang') == 'tk' ? 'selected' : '' }}>TK</option>
                                    <option value="sd" {{ old('jenjang') == 'sd' ? 'selected' : '' }}>SD</option>
                                    <option value="smp" {{ old('jenjang') == 'smp' ? 'selected' : '' }}>SMP</option>
                                    <option value="sma" {{ old('jenjang') == 'sma' ? 'selected' : '' }}>SMA</option>
                                </select>
                                @error('jenjang')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                <input type="text" class="form-input @error('asal_sekolah') error @enderror" 
                                       id="asal_sekolah" name="asal_sekolah" 
                                       value="{{ old('asal_sekolah') }}" required>
                                @error('asal_sekolah')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="nama_orang_tua" class="form-label">Nama orang tua</label>
                                <input type="text" class="form-input @error('nama_orang_tua') error @enderror" 
                                       id="nama_orang_tua" name="nama_orang_tua" 
                                       value="{{ old('nama_orang_tua') }}" required>
                                @error('nama_orang_tua')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="no_hp" class="form-label">No Hp</label>
                                <input type="tel" class="form-input @error('no_hp') error @enderror" 
                                       id="no_hp" name="no_hp" 
                                       value="{{ old('no_hp') }}" required>
                                @error('no_hp')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-input @error('email') error @enderror" 
                                       id="email" name="email" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label">Masukkan Alamat Lengkap</label>
                            <textarea class="form-input @error('alamat') error @enderror" 
                                      id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran</label>
                            <input type="file" class="form-input @error('bukti_pembayaran') error @enderror" 
                                   id="bukti_pembayaran" name="bukti_pembayaran" 
                                   accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-gray-500 text-sm">Format: JPG, PNG, PDF (Max: 5MB)</small>
                            @error('bukti_pembayaran')
                                <div class="error-message">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="text-center mb-4">
                            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                        </div>
                        
                        <div class="text-center">
                            <small class="text-gray-500">Anda juga dapat datang langsung ke sekolah untuk melakukan pendaftaran.</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
