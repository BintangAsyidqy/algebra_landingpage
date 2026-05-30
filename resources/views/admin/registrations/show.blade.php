@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-user"></i> Detail Pendaftaran: {{ $registration->nama_lengkap }}
                    </h4>
                    <div>
                        <span class="badge bg-{{ $registration->status == 'verified' ? 'success' : ($registration->status == 'rejected' ? 'danger' : ($registration->status == 'submitted' ? 'info' : 'secondary')) }} fs-6">
                            {{ $registration->status_label }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mb-4">
                        <a href="{{ route('admin.registrations.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        @if($registration->submitted_at)
                            @if($registration->status == 'submitted')
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal">
                                    <i class="fas fa-check"></i> Verifikasi
                                </button>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            @endif
                        @endif
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>

                    <!-- Registration Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted mb-3">Informasi Pendaftaran</h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td width="150"><strong>ID Pendaftaran:</strong></td>
                                            <td>#{{ $registration->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Daftar:</strong></td>
                                            <td>{{ $registration->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Submit:</strong></td>
                                            <td>{{ $registration->submitted_at ? $registration->submitted_at->format('d M Y H:i') : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Verifikasi:</strong></td>
                                            <td>{{ $registration->verified_at ? $registration->verified_at->format('d M Y H:i') : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $registration->status == 'verified' ? 'success' : ($registration->status == 'rejected' ? 'danger' : ($registration->status == 'submitted' ? 'info' : 'secondary')) }}">
                                                    {{ $registration->status_label }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if($registration->catatan)
                                        <tr>
                                            <td><strong>Catatan:</strong></td>
                                            <td>{{ $registration->catatan }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Student Data -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user-graduate"></i> Data Santri
                            </h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama Lengkap:</strong></td>
                                    <td>{{ $registration->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Panggilan:</strong></td>
                                    <td>{{ $registration->nama_panggilan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIK:</strong></td>
                                    <td>{{ $registration->nik }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tempat, Tanggal Lahir:</strong></td>
                                    <td>{{ $registration->tempat_lahir }}, {{ $registration->tanggal_lahir->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin:</strong></td>
                                    <td>{{ $registration->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Agama:</strong></td>
                                    <td>{{ $registration->agama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat:</strong></td>
                                    <td>{{ $registration->alamat }}, RT {{ $registration->rt }}/RW {{ $registration->rw }}, {{ $registration->kelurahan }}, {{ $registration->kecamatan }}, {{ $registration->kabupaten }}, {{ $registration->provinsi }} {{ $registration->kode_pos }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon:</strong></td>
                                    <td>{{ $registration->no_telepon }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $registration->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Asal Sekolah:</strong></td>
                                    <td>{{ $registration->asal_sekolah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tahun Tamat:</strong></td>
                                    <td>{{ $registration->tahun_tamat }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Parent Data -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-users"></i> Data Orang Tua
                            </h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama Ayah:</strong></td>
                                    <td>{{ $registration->nama_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIK Ayah:</strong></td>
                                    <td>{{ $registration->nik_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ayah:</strong></td>
                                    <td>{{ $registration->pekerjaan_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon Ayah:</strong></td>
                                    <td>{{ $registration->no_telepon_ayah }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ibu:</strong></td>
                                    <td>{{ $registration->nama_ibu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NIK Ibu:</strong></td>
                                    <td>{{ $registration->nik_ibu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Pekerjaan Ibu:</strong></td>
                                    <td>{{ $registration->pekerjaan_ibu }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon Ibu:</strong></td>
                                    <td>{{ $registration->no_telepon_ibu }}</td>
                                </tr>
                                @if($registration->alamat_orang_tua)
                                <tr>
                                    <td><strong>Alamat Orang Tua:</strong></td>
                                    <td>{{ $registration->alamat_orang_tua }}</td>
                                </tr>
                                @endif
                                @if($registration->nama_wali)
                                <tr>
                                    <td><strong>Nama Wali:</strong></td>
                                    <td>{{ $registration->nama_wali }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Hubungan Wali:</strong></td>
                                    <td>{{ $registration->hubungan_wali }}</td>
                                </tr>
                                <tr>
                                    <td><strong>No. Telepon Wali:</strong></td>
                                    <td>{{ $registration->no_telepon_wali }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-file"></i> Dokumen
                            </h5>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-image fa-2x text-primary mb-2"></i>
                                            <h6 class="card-title">Foto Santri</h6>
                                            @if($registration->foto_santri)
                                                <a href="{{ route('admin.registrations.download', [$registration, 'documentType' => 'foto_santri']) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-file-alt fa-2x text-primary mb-2"></i>
                                            <h6 class="card-title">Akta Kelahiran</h6>
                                            @if($registration->akta_kelahiran)
                                                <a href="{{ route('admin.registrations.download', [$registration, 'documentType' => 'akta_kelahiran']) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
                                            <h6 class="card-title">Kartu Keluarga</h6>
                                            @if($registration->kartu_keluarga)
                                                <a href="{{ route('admin.registrations.download', [$registration, 'documentType' => 'kartu_keluarga']) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-graduation-cap fa-2x text-primary mb-2"></i>
                                            <h6 class="card-title">Ijazah</h6>
                                            @if($registration->ijazah)
                                                <a href="{{ route('admin.registrations.download', [$registration, 'documentType' => 'ijazah']) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <i class="fas fa-file-contract fa-2x text-primary mb-2"></i>
                                            <h6 class="card-title">Surat Rekomendasi</h6>
                                            @if($registration->surat_rekomendasi)
                                                <a href="{{ route('admin.registrations.download', [$registration, 'documentType' => 'surat_rekomendasi']) }}" 
                                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verify Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.registrations.verify', $registration) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin verifikasi pendaftaran untuk <strong>{{ $registration->nama_lengkap }}</strong>?</p>
                    <div class="mb-3">
                        <label for="catatan_verify" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="catatan_verify" name="catatan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.registrations.reject', $registration) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak pendaftaran untuk <strong>{{ $registration->nama_lengkap }}</strong>?</p>
                    <div class="mb-3">
                        <label for="catatan_reject" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatan_reject" name="catatan" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
