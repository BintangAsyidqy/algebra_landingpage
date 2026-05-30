@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                            <i class="fas fa-check-circle fa-4x"></i>
                        </div>
                    </div>
                    
                    <!-- Success Message -->
                    <h1 class="text-success mb-3">Pendaftaran Berhasil!</h1>
                    <p class="lead text-muted mb-4">
                        Terima kasih telah melakukan pendaftaran santri. Data Anda telah berhasil disimpan dan akan segera kami proses.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mx-auto" role="alert" style="max-width: 600px;">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Info Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-envelope fa-2x"></i>
                                    </div>
                                    <h6 class="card-title mb-2">Konfirmasi Email</h6>
                                    <p class="card-text small text-muted">Anda akan menerima konfirmasi melalui email dalam 1-2 hari kerja</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-search fa-2x"></i>
                                    </div>
                                    <h6 class="card-title mb-2">Verifikasi Dokumen</h6>
                                    <p class="card-text small text-muted">Proses verifikasi dokumen akan dilakukan oleh tim kami</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-phone fa-2x"></i>
                                    </div>
                                    <h6 class="card-title mb-2">Kontak Follow-up</h6>
                                    <p class="card-text small text-muted">Jika ada dokumen yang kurang jelas, kami akan menghubungi Anda</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-bell fa-2x"></i>
                                    </div>
                                    <h6 class="card-title mb-2">Hasil Verifikasi</h6>
                                    <p class="card-text small text-muted">Hasil verifikasi akan dikirim melalui email dan SMS</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Notice -->
                    <div class="alert alert-info alert-dismissible fade show mx-auto" role="alert" style="max-width: 600px;">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi Penting:</strong> Simpan bukti pendaftaran ini sebagai referensi. Jika ada pertanyaan, silakan hubungi admin pondok.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('welcome') }}" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-home me-2"></i> Kembali ke Beranda
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-print me-2"></i> Cetak Halaman
                        </button>
                        <button onclick="window.location.reload()" class="btn btn-outline-info btn-lg px-4">
                            <i class="fas fa-redo me-2"></i> Refresh Halaman
                        </button>
                    </div>

                    <!-- Footer Info -->
                    <div class="mt-5 pt-4 border-top">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-clock text-muted fa-2x mb-2"></i>
                                    <h6 class="text-muted">Waktu Proses</h6>
                                    <p class="small text-muted">1-3 hari kerja</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-headset text-muted fa-2x mb-2"></i>
                                    <h6 class="text-muted">Butuh Bantuan?</h6>
                                    <p class="small text-muted">Hubungi admin pondok</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <i class="fas fa-heart text-muted fa-2x mb-2"></i>
                                    <h6 class="text-muted">Terima Kasih</h6>
                                    <p class="small text-muted">Kepercayaan Anda</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
