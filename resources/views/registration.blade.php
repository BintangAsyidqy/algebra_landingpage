<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Pendaftaran Santri Baru 2026 | Algebra IIBS</title>
    <meta name="description" content="Formulir pendaftaran online Santri Baru 2026 Algebra International Islamic Boarding School. Lengkapi data, unggah dokumen, dan bergabunglah dengan keluarga besar Algebra IIBS.">
    <link rel="icon" type="image/png" href="https://placehold.co/400x400/1e3a8a/white?text=Algebra">

    <!-- Tailwind + Google Fonts + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind Custom Override (personalized) -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 10% 30%, rgba(219, 234, 254, 0.6), rgba(241, 245, 249, 0.9)),
                        linear-gradient(125deg, #eef2ff 0%, #e0e7ff 100%);
            min-height: 100vh;
        }
        .glass-navbar {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .nav-link {
            transition: all 0.2s ease;
            padding: 0.5rem 0.75rem;
            border-radius: 40px;
            font-weight: 500;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-1px);
        }
        .form-container {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.2), 0 0 0 0.5px rgba(255, 255, 255, 0.5) inset;
        }
        .form-input, select.form-input, textarea.form-input {
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .form-input:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
        }
        .form-label {
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #1e293b;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .required-star { color: #ef4444; font-size: 1rem; }
        .btn-primary {
            background: linear-gradient(105deg, #1e3a8a 0%, #2563eb 100%);
            box-shadow: 0 8px 18px -6px #1e3a8a40;
            border-radius: 60px;
            padding: 0.85rem 2rem;
            font-weight: 700;
            transition: all 0.25s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 28px -12px #1e3a8a70;
            background: linear-gradient(105deg, #1e40af, #3b82f6);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 60px;
            padding: 0.85rem 2rem;
            font-weight: 600;
            color: #0f172a;
            transition: 0.2s;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.45);
            transform: translateY(-2px);
        }
        .progress-step .progress-number {
            width: 38px;
            height: 38px;
            background: #cbd5e1;
            color: #334155;
            font-weight: 800;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .progress-step.active .progress-number {
            background: linear-gradient(145deg, #1e3a8a, #2563eb);
            color: white;
            box-shadow: 0 8px 16px -6px #2563eb60;
            transform: scale(1.02);
        }
        .progress-step.completed .progress-number {
            background: #10b981;
            color: white;
        }
        .progress-line {
            height: 4px;
            background: #cbd5e1;
            border-radius: 4px;
        }
        .progress-line.completed {
            background: linear-gradient(90deg, #10b981, #34d399);
        }
        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 1rem;
            border: 2px dashed #cbd5e1;
            border-radius: 1.25rem;
            padding: 1.25rem;
            background: #f8fafc;
            transition: all 0.2s;
            cursor: pointer;
        }
        .file-upload-label:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        .file-upload-label.has-file {
            border-color: #10b981;
            background: #f0fdf4;
        }
        .error-message {
            display: none;
            font-size: 0.7rem;
            margin-top: 0.3rem;
            background: #fee2e2;
            color: #b91c1c;
            padding: 0.3rem 0.8rem;
            border-radius: 40px;
            width: fit-content;
        }
        .error-message.show {
            display: block;
        }
        .success-message {
            background: linear-gradient(115deg, #059669, #10b981);
            color: white;
        }
        @keyframes fadeSlide {
            0% { opacity: 0; transform: translateY(8px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .form-step {
            animation: fadeSlide 0.35s ease-out;
        }
        @media (max-width: 640px) {
            .form-container { padding: 1.5rem; }
            .btn-primary, .btn-secondary { width: 100%; justify-content: center; }
            .button-container { flex-direction: column; gap: 0.75rem; }
            .progress-step span { display: none; }
        }
        /* Custom scroll */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #eef2ff; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #2563eb; border-radius: 10px; }
    </style>
</head>
<body class="antialiased">

    <!-- NAVBAR MODERN -->
    <header class="glass-navbar sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-5 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-blue-400 to-indigo-600 flex items-center justify-center shadow-md">
                        <i class="fas fa-mosque text-white text-sm"></i>
                    </div>
                    <span class="font-extrabold text-white tracking-tight text-xl">Algebra<span class="text-blue-300"> IIBS</span></span>
                </div>
                <nav class="hidden md:flex gap-1">
                    <a href="#" class="nav-link text-white text-sm">Beranda</a>
                    <a href="#" class="nav-link text-white text-sm">Keunggulan</a>
                    <a href="#" class="nav-link text-white text-sm">Program</a>
                    <a href="#" class="nav-link text-white text-sm">Fasilitas</a>
                    <a href="#" class="nav-link text-white text-sm">Testimoni</a>
                </nav>
                <a href="#" class="md:hidden text-white text-xl"><i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </header>

    <main class="py-12 px-5 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Hero Title -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2 bg-white/70 backdrop-blur-sm border border-white/50 text-blue-900 text-xs font-bold px-5 py-2 rounded-full shadow-sm mb-4">
                    <i class="fas fa-pen-fancy text-blue-600"></i> Pendaftaran Gelombang 1 · 2026
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-800">
                    Daftarkan <span class="bg-gradient-to-r from-blue-900 to-blue-600 bg-clip-text text-transparent">Putra/Putri</span> Anda
                </h1>
                <p class="text-slate-500 max-w-xl mx-auto mt-3 text-base">Lengkapi formulir dengan data valid. Tim kami akan segera mengonfirmasi pendaftaran.</p>
            </div>

            <!-- Progress Steps (enhanced) -->
            <div class="flex justify-center mb-10">
                <div class="flex items-center w-full max-w-lg gap-2 sm:gap-4">
                    <div class="progress-step active flex flex-col items-center gap-1" id="step1">
                        <div class="progress-number rounded-full flex items-center justify-center font-bold">1</div>
                        <span class="text-xs font-medium text-slate-600 hidden sm:block">Data Santri</span>
                    </div>
                    <div class="progress-line flex-1" id="line1"></div>
                    <div class="progress-step flex flex-col items-center gap-1" id="step2">
                        <div class="progress-number rounded-full flex items-center justify-center font-bold">2</div>
                        <span class="text-xs font-medium text-slate-600 hidden sm:block">Orang Tua</span>
                    </div>
                    <div class="progress-line flex-1" id="line2"></div>
                    <div class="progress-step flex flex-col items-center gap-1" id="step3">
                        <div class="progress-number rounded-full flex items-center justify-center font-bold">3</div>
                        <span class="text-xs font-medium text-slate-600 hidden sm:block">Dokumen</span>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div id="successMessage" class="success-message hidden items-center gap-3 p-4 rounded-2xl mb-6 shadow-md transition-all">
                <i class="fas fa-circle-check text-2xl"></i>
                <span class="font-semibold">Pendaftaran berhasil dikirim! Tim kami akan menghubungi Anda dalam 1x24 jam.</span>
                <i class="fas fa-times ml-auto cursor-pointer" onclick="this.parentElement.classList.add('hidden')"></i>
            </div>

            <!-- Glassmorphic Form Container -->
            <div class="form-container p-6 sm:p-10 transition-all">
                <form id="registrationForm" enctype="multipart/form-data">
                    <!-- STEP 1 - CALON SANTRI -->
                    <div id="formStep1" class="form-step">
                        <div class="flex items-center gap-2 border-b border-blue-100 pb-3 mb-6">
                            <i class="fas fa-user-graduate text-2xl text-blue-700"></i>
                            <h2 class="text-xl font-bold text-slate-800">Identitas Calon Santri</h2>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div><label class="form-label">Nama Lengkap <span class="required-star">*</span></label><input type="text" name="nama_santri" required placeholder="cth: Ahmad Faiz Al-Ghifari" class="form-input w-full"></div>
                            <div><label class="form-label">Nama Panggilan <span class="required-star">*</span></label><input type="text" name="nama_panggilan" required placeholder="Faiz" class="form-input w-full"></div>
                            <div><label class="form-label">Tempat Lahir <span class="required-star">*</span></label><input type="text" name="tempat_lahir" required placeholder="Kota kelahiran" class="form-input w-full"></div>
                            <div><label class="form-label">Tanggal Lahir <span class="required-star">*</span></label><input type="date" name="tanggal_lahir" required class="form-input w-full"></div>
                            <div><label class="form-label">Jenis Kelamin <span class="required-star">*</span></label><select name="jenis_kelamin" required class="form-input w-full"><option value="">Pilih</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                            <div><label class="form-label">Jenjang Tujuan <span class="required-star">*</span></label><select name="jenjang" required class="form-input w-full"><option value="">Pilih</option><option value="smp">SMP (Kelas 7)</option><option value="sma">SMA (Kelas 10)</option></select></div>
                            <div><label class="form-label">Provinsi <span class="required-star">*</span></label><select name="provinsi" required id="provinsiSelect" class="form-input w-full"><option value="">Pilih Provinsi</option></select></div>
                            <div><label class="form-label">Kota/Kab. <span class="required-star">*</span></label><select name="kota" required id="kotaSelect" class="form-input w-full" disabled><option value="">Pilih Kota</option></select></div>
                            <div class="md:col-span-2"><label class="form-label">Nama Sekolah Asal <span class="required-star">*</span></label><input type="text" name="asal_sekolah" id="namaSekolahInput" required placeholder="SD/MI atau SMP/MTs swasta/negeri" class="form-input w-full"><div class="error-message" id="asal_sekolah_error"></div></div>
                            <div class="md:col-span-2"><label class="form-label">Alamat Lengkap Santri <span class="required-star">*</span></label><textarea name="alamat_santri" required rows="2" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" class="form-input w-full resize-none"></textarea></div>
                        </div>
                        <div class="button-container single mt-8 flex justify-end">
                            <button type="button" onclick="nextStep(2)" class="btn-primary flex items-center gap-2"><span>Lanjut ke Data Orang Tua</span> <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>

                    <!-- STEP 2 - ORANG TUA -->
                    <div id="formStep2" class="form-step" style="display: none;">
                        <div class="flex items-center gap-2 border-b border-blue-100 pb-3 mb-6">
                            <i class="fas fa-hand-holding-heart text-2xl text-blue-700"></i>
                            <h2 class="text-xl font-bold text-slate-800">Data Orang Tua / Wali</h2>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div><label class="form-label">Nama Ayah Kandung <span class="required-star">*</span></label><input type="text" name="nama_ayah" required placeholder="Nama lengkap ayah" class="form-input w-full"></div>
                            <div><label class="form-label">Nama Ibu Kandung <span class="required-star">*</span></label><input type="text" name="nama_ibu" required placeholder="Nama lengkap ibu" class="form-input w-full"></div>
                            <div><label class="form-label">No. WhatsApp Ayah <span class="required-star">*</span></label><input type="tel" name="wa_ayah" required placeholder="081234567890" class="form-input w-full"></div>
                            <div><label class="form-label">No. WhatsApp Ibu <span class="required-star">*</span></label><input type="tel" name="wa_ibu" required placeholder="081234567891" class="form-input w-full"></div>
                            <div><label class="form-label">Pekerjaan Ayah <span class="required-star">*</span></label><input type="text" name="pekerjaan_ayah" required placeholder="Wiraswasta / PNS" class="form-input w-full"></div>
                            <div><label class="form-label">Pekerjaan Ibu <span class="required-star">*</span></label><input type="text" name="pekerjaan_ibu" required placeholder="Ibu Rumah Tangga" class="form-input w-full"></div>
                            <div class="md:col-span-2"><label class="form-label">Alamat Orang Tua <span class="required-star">*</span></label><textarea name="alamat_ortu" required rows="2" placeholder="Jalan, RT/RW, Desa/Kelurahan" class="form-input w-full resize-none"></textarea></div>
                        </div>
                        <div class="button-container mt-8 flex justify-between gap-3 flex-wrap">
                            <button type="button" onclick="prevStep(1)" class="btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
                            <button type="button" onclick="nextStep(3)" class="btn-primary">Lanjut ke Dokumen <i class="fas fa-arrow-right ml-1"></i></button>
                        </div>
                    </div>

                    <!-- STEP 3 - DOKUMEN (UPLOAD) -->
                    <div id="formStep3" class="form-step" style="display: none;">
                        <div class="flex items-center gap-2 border-b border-blue-100 pb-3 mb-5">
                            <i class="fas fa-folder-open text-2xl text-blue-700"></i>
                            <h2 class="text-xl font-bold text-slate-800">Unggah Berkas Pendukung</h2>
                        </div>
                        <p class="text-slate-500 text-sm mb-6 bg-blue-50 rounded-xl p-3">✓ Format PDF, JPG, PNG. Maksimal 2MB per dokumen.</p>
                        <div class="space-y-5">
                            <div><label class="form-label">Pas Foto Santri (3x4) <span class="required-star">*</span></label>
                                <div class="file-upload-wrapper"><input type="file" name="pas_foto" id="pas_foto" accept="image/*" required class="hidden"><label for="pas_foto" class="file-upload-label" id="pas_foto_label"><i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Klik untuk upload</p><p class="text-xs text-gray-500">JPG/PNG, maks 2MB</p></div></label></div>
                            </div>
                            <div><label class="form-label">Akta Kelahiran <span class="required-star">*</span></label>
                                <div class="file-upload-wrapper"><input type="file" name="akta_kelahiran" id="akta_kelahiran" accept="image/*,application/pdf" required class="hidden"><label for="akta_kelahiran" class="file-upload-label" id="akta_kelahiran_label"><i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Upload Akta</p><p class="text-xs text-gray-500">PDF/Image</p></div></label></div>
                            </div>
                            <div><label class="form-label">Kartu Keluarga <span class="required-star">*</span></label>
                                <div class="file-upload-wrapper"><input type="file" name="kartu_keluarga" id="kartu_keluarga" accept="image/*,application/pdf" required class="hidden"><label for="kartu_keluarga" class="file-upload-label" id="kartu_keluarga_label"><i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Upload KK</p><p class="text-xs text-gray-500">PDF/Image</p></div></label></div>
                            </div>
                            <div><label class="form-label">Rapor / Ijazah Terakhir <span class="required-star">*</span></label>
                                <div class="file-upload-wrapper"><input type="file" name="rapor" id="rapor" accept="image/*,application/pdf" required class="hidden"><label for="rapor" class="file-upload-label" id="rapor_label"><i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Upload Rapor</p><p class="text-xs text-gray-500">PDF/Image</p></div></label></div>
                            </div>
                            <div><label class="form-label">Surat Keterangan Sehat (opsional)</label>
                                <div class="file-upload-wrapper"><input type="file" name="surat_sehat" id="surat_sehat" accept="image/*,application/pdf" class="hidden"><label for="surat_sehat" class="file-upload-label" id="surat_sehat_label"><i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Upload jika ada</p><p class="text-xs text-gray-500">Opsional</p></div></label></div>
                            </div>
                        </div>
                        <div class="button-container mt-10 flex justify-between gap-3 flex-wrap">
                            <button type="button" onclick="prevStep(2)" class="btn-secondary"><i class="fas fa-chevron-left"></i> Kembali</button>
                            <button type="submit" id="submitBtn" class="btn-primary bg-gradient-to-r from-emerald-700 to-teal-600 shadow-lg"><i class="fas fa-paper-plane"></i> Kirim Pendaftaran</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Info Card -->
            <div class="mt-8 p-5 bg-white/70 backdrop-blur-sm rounded-2xl border border-white/40 shadow-sm">
                <div class="flex gap-3">
                    <i class="fas fa-circle-info text-blue-600 text-xl"></i>
                    <div><h4 class="font-black text-blue-900">Informasi Penting</h4><ul class="text-xs text-gray-600 list-disc list-inside space-y-1 mt-1"><li>Pastikan data sesuai dokumen asli</li><li>Berkas akan diverifikasi oleh tim admisi</li><li>Konfirmasi via WhatsApp dalam 1x24 jam</li><li>Info lebih lanjut: +62 812-9990-0067</li></ul></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ---------- WILAYAH DATA (STATIC) ----------
        const wilayahData = {
            provinces: [{id:"11",name:"Aceh"},{id:"12",name:"Sumatera Utara"},{id:"13",name:"Sumatera Barat"},{id:"14",name:"Riau"},{id:"15",name:"Jambi"},{id:"16",name:"Sumatera Selatan"},{id:"17",name:"Bengkulu"},{id:"18",name:"Lampung"},{id:"19",name:"Kep. Bangka Belitung"},{id:"21",name:"Kep. Riau"},{id:"31",name:"D.K.I. Jakarta"},{id:"32",name:"Jawa Barat"},{id:"33",name:"Jawa Tengah"},{id:"34",name:"D.I. Yogyakarta"},{id:"35",name:"Jawa Timur"},{id:"36",name:"Banten"},{id:"51",name:"Bali"},{id:"52",name:"NTB"},{id:"53",name:"NTT"},{id:"61",name:"Kalbar"},{id:"62",name:"Kalteng"},{id:"63",name:"Kalsel"},{id:"64",name:"Kaltim"},{id:"65",name:"Kalut"},{id:"71",name:"Sulut"},{id:"72",name:"Sulteng"},{id:"73",name:"Sulsel"},{id:"74",name:"Sultra"},{id:"75",name:"Gorontalo"},{id:"76",name:"Sulbar"},{id:"81",name:"Maluku"},{id:"82",name:"Malut"},{id:"91",name:"Papua Barat"},{id:"94",name:"Papua"}],
            regencies: {
                "31":[{id:"3171",name:"Kab. Kepulauan Seribu"},{id:"3172",name:"Jakarta Selatan"},{id:"3173",name:"Jakarta Timur"},{id:"3174",name:"Jakarta Pusat"},{id:"3175",name:"Jakarta Barat"},{id:"3176",name:"Jakarta Utara"}],
                "32":[{id:"3201",name:"Kab. Bogor"},{id:"3271",name:"Kota Bogor"},{id:"3202",name:"Kab. Sukabumi"},{id:"3272",name:"Kota Sukabumi"},{id:"3203",name:"Kab. Cianjur"},{id:"3204",name:"Kab. Bandung"},{id:"3273",name:"Kota Bandung"},{id:"3274",name:"Kota Cirebon"},{id:"3275",name:"Kota Bekasi"},{id:"3276",name:"Kota Depok"},{id:"3277",name:"Kota Cimahi"},{id:"3278",name:"Kota Tasikmalaya"}],
                "33":[{id:"3301",name:"Kab. Cilacap"},{id:"3302",name:"Kab. Banyumas"},{id:"3371",name:"Kota Magelang"},{id:"3372",name:"Kota Surakarta"},{id:"3374",name:"Kota Semarang"},{id:"3375",name:"Kota Pekalongan"},{id:"3376",name:"Kota Tegal"}],
                "34":[{id:"3401",name:"Kab. Kulon Progo"},{id:"3402",name:"Kab. Bantul"},{id:"3403",name:"Kab. Gunungkidul"},{id:"3404",name:"Kab. Sleman"},{id:"3471",name:"Kota Yogyakarta"}],
                "35":[{id:"3501",name:"Kab. Pacitan"},{id:"3571",name:"Kota Kediri"},{id:"3573",name:"Kota Malang"},{id:"3578",name:"Kota Surabaya"},{id:"3579",name:"Kota Batu"}],
                "36":[{id:"3601",name:"Kab. Pandeglang"},{id:"3671",name:"Kota Tangerang"},{id:"3674",name:"Kota Tangerang Selatan"}]
            },
            getRegencies(provId){ return this.regencies[provId] || [{id:"other",name:"Kota/Kab Lainnya"}]; }
        };

        // populate provinsi
        const provSelect = document.getElementById('provinsiSelect');
        const kotaSelect = document.getElementById('kotaSelect');
        wilayahData.provinces.forEach(prov => { let opt = document.createElement('option'); opt.value = prov.id; opt.innerText = prov.name; provSelect.appendChild(opt); });
        provSelect.addEventListener('change', function(){
            kotaSelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
            if(!this.value){ kotaSelect.disabled=true; return; }
            let regs = wilayahData.getRegencies(this.value);
            regs.forEach(r => { let opt = document.createElement('option'); opt.value = r.id; opt.innerText = r.name; kotaSelect.appendChild(opt); });
            kotaSelect.disabled = false;
        });

        // step handling
        let currentStep = 1;
        function showStep(step){ document.getElementById(`formStep${step}`).style.display = 'block'; }
        function hideStep(step){ document.getElementById(`formStep${step}`).style.display = 'none'; }
        function updateProgress(step){
            for(let i=1;i<=3;i++){
                const stepEl = document.getElementById(`step${i}`), line = document.getElementById(`line${i-1}`);
                if(i<step) { stepEl.classList.add('completed'); stepEl.classList.remove('active'); if(line) line.classList.add('completed');}
                else if(i===step) { stepEl.classList.add('active'); stepEl.classList.remove('completed'); if(line) line.classList.remove('completed');}
                else { stepEl.classList.remove('active','completed'); if(line) line.classList.remove('completed');}
            }
        }
        function validateCurrentStep(){
            let stepDiv = document.getElementById(`formStep${currentStep}`);
            let reqs = stepDiv.querySelectorAll('[required]');
            let valid = true;
            reqs.forEach(f => { if(!f.value.trim()){ f.classList.add('border-red-400'); valid=false; } else { f.classList.remove('border-red-400'); } });
            if(!valid) { alert("Lengkapi data yang bertanda *"); }
            return valid;
        }
        window.nextStep = function(step){ if(validateCurrentStep()){ hideStep(currentStep); showStep(step); updateProgress(step); currentStep=step; } };
        window.prevStep = function(step){ hideStep(currentStep); showStep(step); updateProgress(step); currentStep=step; };

        // file upload preview styling
        function setupFileUpload(id){ const inp = document.getElementById(id); if(!inp) return; const label = document.getElementById(`${id}_label`); inp.addEventListener('change',function(e){ if(this.files.length){ let f = this.files[0]; if(f.size>2*1024*1024){ alert("Ukuran maksimal 2MB"); this.value=""; return; } label.classList.add('has-file'); label.innerHTML = `<i class="fas fa-check-circle text-green-600 text-2xl"></i><div><p class="font-medium text-green-800">${f.name.substring(0,25)}</p><p class="text-xs">${(f.size/1024).toFixed(1)} KB</p></div>`; } else { label.classList.remove('has-file'); label.innerHTML = `<i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Klik untuk upload</p><p class="text-xs text-gray-500">PDF/Image max 2MB</p></div>`; } }); }
        ['pas_foto','akta_kelahiran','kartu_keluarga','rapor','surat_sehat'].forEach(f=>setupFileUpload(f));
        
        // submit simulation
        const form = document.getElementById('registrationForm');
        const submitBtn = document.getElementById('submitBtn');
        const successDiv = document.getElementById('successMessage');
        form.addEventListener('submit', async (e)=>{
            e.preventDefault();
            if(!validateCurrentStep()) return;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="spinner h-5 w-5 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></div> Mengirim...';
            await new Promise(r=>setTimeout(r,1800));
            successDiv.classList.remove('hidden');
            form.reset();
            document.querySelectorAll('.file-upload-label').forEach(lbl=>{ lbl.classList.remove('has-file'); lbl.innerHTML = `<i class="fas fa-cloud-arrow-up text-blue-500 text-2xl"></i><div><p class="font-medium">Klik untuk upload</p><p class="text-xs text-gray-500">PDF/Image max 2MB</p></div>`; });
            hideStep(3); showStep(1); updateProgress(1); currentStep=1;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Pendaftaran';
            window.scrollTo({top:0,behavior:'smooth'});
            setTimeout(()=>{ successDiv.classList.add('hidden'); },5000);
        });
        document.getElementById('namaSekolahInput')?.addEventListener('input', function(){ let err = document.getElementById('asal_sekolah_error'); if(this.value.trim().length<3 && this.value.trim().length>0){ err.innerText="Minimal 3 karakter"; err.classList.add('show'); } else { err.classList.remove('show'); } });
    </script>
</body>
</html>