<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            
            // Student Data (Step 1)
            $table->string('nama_lengkap');
            $table->string('nama_panggilan');
            $table->string('nik', 16)->unique();
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('agama');
            $table->text('alamat');
            $table->string('rt', 3);
            $table->string('rw', 3);
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->string('kode_pos', 5);
            $table->string('no_telepon');
            $table->string('email');
            $table->string('asal_sekolah');
            $table->integer('tahun_tamat');
            
            // Parent Data (Step 2)
            $table->string('nama_ayah');
            $table->string('nik_ayah', 16);
            $table->string('pekerjaan_ayah');
            $table->string('no_telepon_ayah');
            $table->string('nama_ibu');
            $table->string('nik_ibu', 16);
            $table->string('pekerjaan_ibu');
            $table->string('no_telepon_ibu');
            $table->text('alamat_orang_tua')->nullable();
            $table->string('nama_wali')->nullable();
            $table->string('hubungan_wali')->nullable();
            $table->string('no_telepon_wali')->nullable();
            
            // Documents (Step 3)
            $table->string('foto_santri')->nullable();
            $table->string('akta_kelahiran')->nullable();
            $table->string('kartu_keluarga')->nullable();
            $table->string('ijazah')->nullable();
            $table->string('surat_rekomendasi')->nullable();
            
            // Status and Tracking
            $table->enum('status', ['draft', 'submitted', 'verified', 'rejected'])->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
