@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="fas fa-check-circle me-2"></i> Konfirmasi Pendaftaran Santri
                            </h4>
                            <p class="mb-0 opacity-75">Periksa kembali semua data sebelum submit final</p>
                        </div>
                        <div class="text-end">
                            <div class="rounded-circle bg-white bg-opacity-25 text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-clipboard-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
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

                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Penting:</strong> Mohon periksa kembali semua data yang Anda masukkan sebelum melakukan submit final. Data tidak dapat diubah setelah submit.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- Data Santri Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h5 class="mb-0 text-primary">Data Santri</h5>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-primary mb-3">Identitas Diri</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Nama Lengkap:</strong></p>
                                            <p class="mb-2"><strong>Nama Panggilan:</strong></p>
                                            <p class="mb-2"><strong>NIK:</strong></p>
                                            <p class="mb-2"><strong>Jenis Kelamin:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->nama_lengkap }}</p>
                                            <p class="mb-2">{{ $registration->nama_panggilan }}</p>
                                            <p class="mb-2">{{ $registration->nik }}</p>
                                            <p class="mb-2">{{ $registration->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-info mb-3">Informasi Tambahan</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Tempat Lahir:</strong></p>
                                            <p class="mb-2"><strong>Tanggal Lahir:</strong></p>
                                            <p class="mb-2"><strong>Agama:</strong></p>
                                            <p class="mb-2"><strong>Asal Sekolah:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->tempat_lahir }}</p>
                                            <p class="mb-2">{{ $registration->tanggal_lahir->format('d M Y') }}</p>
                                            <p class="mb-2">{{ $registration->agama }}</p>
                                            <p class="mb-2">{{ $registration->asal_sekolah }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat & Kontak Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h5 class="mb-0 text-success">Alamat & Kontak</h5>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-success mb-3">
                                        <i class="fas fa-home me-2"></i>Alamat Lengkap
                                    </h6>
                                    <p class="mb-2"><strong>Alamat:</strong></p>
                                    <p class="mb-3">{{ $registration->alamat }}, RT {{ $registration->rt }}/RW {{ $registration->rw }}</p>
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Kelurahan:</strong></p>
                                            <p class="mb-2"><strong>Kecamatan:</strong></p>
                                            <p class="mb-2"><strong>Kabupaten:</strong></p>
                                            <p class="mb-2"><strong>Provinsi:</strong></p>
                                            <p class="mb-2"><strong>Kode Pos:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->kelurahan }}</p>
                                            <p class="mb-2">{{ $registration->kecamatan }}</p>
                                            <p class="mb-2">{{ $registration->kabupaten }}</p>
                                            <p class="mb-2">{{ $registration->provinsi }}</p>
                                            <p class="mb-2">{{ $registration->kode_pos }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-warning mb-3">
                                        <i class="fas fa-phone me-2"></i>Kontak & Pendidikan
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>No. Telepon:</strong></p>
                                            <p class="mb-2"><strong>Email:</strong></p>
                                            <p class="mb-2"><strong>Tahun Tamat:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->no_telepon }}</p>
                                            <p class="mb-2">{{ $registration->email }}</p>
                                            <p class="mb-2">{{ $registration->tahun_tamat }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Orang Tua Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 class="mb-0 text-info">Data Orang Tua</h5>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <h6 class="card-title text-info mb-0">Data Ayah</h6>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Nama Ayah:</strong></p>
                                            <p class="mb-2"><strong>NIK Ayah:</strong></p>
                                            <p class="mb-2"><strong>Pekerjaan:</strong></p>
                                            <p class="mb-2"><strong>No. Telepon:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->nama_ayah }}</p>
                                            <p class="mb-2">{{ $registration->nik_ayah }}</p>
                                            <p class="mb-2">{{ $registration->pekerjaan_ayah }}</p>
                                            <p class="mb-2">{{ $registration->no_telepon_ayah }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <h6 class="card-title text-danger mb-0">Data Ibu</h6>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Nama Ibu:</strong></p>
                                            <p class="mb-2"><strong>NIK Ibu:</strong></p>
                                            <p class="mb-2"><strong>Pekerjaan:</strong></p>
                                            <p class="mb-2"><strong>No. Telepon:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->nama_ibu }}</p>
                                            <p class="mb-2">{{ $registration->nik_ibu }}</p>
                                            <p class="mb-2">{{ $registration->pekerjaan_ibu }}</p>
                                            <p class="mb-2">{{ $registration->no_telepon_ibu }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Wali Section (if exists) -->
                    @if($registration->nama_wali || $registration->alamat_orang_tua)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h5 class="mb-0 text-secondary">Data Tambahan</h5>
                            </div>
                        </div>
                        
                        @if($registration->alamat_orang_tua)
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-warning mb-3">
                                        <i class="fas fa-home me-2"></i>Alamat Orang Tua
                                    </h6>
                                    <p class="mb-0">{{ $registration->alamat_orang_tua }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        @if($registration->nama_wali)
                        <div class="col-lg-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-secondary mb-3">
                                        <i class="fas fa-user-shield me-2"></i>Data Wali
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2"><strong>Nama Wali:</strong></p>
                                            <p class="mb-2"><strong>Hubungan:</strong></p>
                                            <p class="mb-2"><strong>No. Telepon:</strong></p>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">{{ $registration->nama_wali }}</p>
                                            <p class="mb-2">{{ $registration->hubungan_wali }}</p>
                                            <p class="mb-2">{{ $registration->no_telepon_wali }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Dokumen Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-file"></i>
                                </div>
                                <h5 class="mb-0 text-warning">Dokumen yang Diupload</h5>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                                <i class="fas fa-image fa-lg"></i>
                                            </div>
                                            <h6 class="card-title mb-2">Foto Santri</h6>
                                            <span class="badge bg-success w-100">Uploaded</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                                <i class="fas fa-certificate fa-lg"></i>
                                            </div>
                                            <h6 class="card-title mb-2">Akta Kelahiran</h6>
                                            <span class="badge bg-success w-100">Uploaded</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                                <i class="fas fa-id-card fa-lg"></i>
                                            </div>
                                            <h6 class="card-title mb-2">Kartu Keluarga</h6>
                                            <span class="badge bg-success w-100">Uploaded</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                                <i class="fas fa-graduation-cap fa-lg"></i>
                                            </div>
                                            <h6 class="card-title mb-2">Ijazah</h6>
                                            <span class="badge bg-success w-100">Uploaded</span>
                                        </div>
                                    </div>
                                </div>
                                @if($registration->surat_rekomendasi)
                                <div class="col-md-3">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center">
                                            <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 50px; height: 50px;">
                                                <i class="fas fa-file-contract fa-lg"></i>
                                            </div>
                                            <h6 class="card-title mb-2">Surat Rekomendasi</h6>
                                            <span class="badge bg-success w-100">Uploaded</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Pernyataan Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-warning bg-opacity-10 border-warning">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 40px; height: 40px;">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title text-warning mb-2">Pernyataan</h6>
                                            <p class="mb-0">Saya menyatakan bahwa semua data yang saya masukkan adalah benar dan dapat dipertanggungjawabkan. Saya memahami bahwa data palsu dapat menyebabkan penolakan pendaftaran.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                        <a href="{{ route('registration.step3') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Step 3
                        </a>
                        <form action="{{ route('registration.submit') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg px-4" onclick="return confirm('Apakah Anda yakin ingin submit pendaftaran? Data tidak dapat diubah setelah submit.')">
                                <i class="fas fa-paper-plane me-2"></i> Submit Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
