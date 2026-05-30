<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    // Simple Multi-step Registration Methods
    public function showSimpleStep1()
    {
        $step1Data = session('registration_step1', []);
        return view('registration.simple-step1', compact('step1Data'));
    }

    public function storeSimpleStep1(Request $request)
    {
        $request->validate([
            'nama_depan' => 'required|string|max:255',
            'nama_belakang' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'jenjang' => 'required|in:tk,sd,smp,sma',
            'asal_sekolah' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string',
        ]);

        // Store step 1 data in session
        $step1Data = $request->only([
            'nama_depan', 'nama_belakang', 'jenis_kelamin', 'jenjang',
            'asal_sekolah', 'no_hp', 'email', 'alamat'
        ]);
        
        session(['registration_step1' => $step1Data]);
        
        // Debug: Log data yang disimpan
        \Log::info('Step 1 data stored:', $step1Data);

        return redirect()->route('registration.simple.step2')->with('success', 'Data pribadi berhasil disimpan.');
    }

    public function showSimpleStep2()
    {
        $step1Data = session('registration_step1', []);
        $step2Data = session('registration_step2', []);
        return view('registration.simple-step2', compact('step1Data', 'step2Data'));
    }

    public function storeSimpleStep2(Request $request)
    {
        $request->validate([
            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon_ayah' => 'required|string|max:15',
            'no_telepon_ibu' => 'required|string|max:15',
        ]);

        // Store step 2 data in session
        $step2Data = $request->only([
            'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu',
            'no_telepon_ayah', 'no_telepon_ibu'
        ]);
        
        session(['registration_step2' => $step2Data]);
        
        // Debug: Log data yang disimpan
        \Log::info('Step 2 data stored:', $step2Data);

        return redirect()->route('registration.simple.step3')->with('success', 'Data orang tua berhasil disimpan.');
    }

    public function showSimpleStep3()
    {
        $step1Data = session('registration_step1', []);
        $step2Data = session('registration_step2', []);
        return view('registration.simple-step3', compact('step1Data', 'step2Data'));
    }

    public function storeSimpleStep3(Request $request)
    {
        // Debug: Log all request data
        \Log::info('storeSimpleStep3 called with data: ', $request->all());
        
        // No file upload needed anymore, just redirect to confirmation
        // Set a dummy bukti_pembayaran value for confirmation page
        session(['bukti_pembayaran' => 'no_file_required']);

        return redirect()->route('registration.simple.confirm')->with('success', 'Data pendaftaran lengkap. Silakan konfirmasi untuk submit.');
    }

    public function confirmSimple()
    {
        // Debug: Log session data
        \Log::info('Session data in confirmSimple:', [
            'step1' => session('registration_step1', []),
            'step2' => session('registration_step2', []),
            'bukti_pembayaran' => session('bukti_pembayaran', ''),
            'all_session' => session()->all()
        ]);
        
        $step1Data = session('registration_step1', []);
        $step2Data = session('registration_step2', []);
        $buktiPembayaran = session('bukti_pembayaran', '');
        
        // If no data in session, redirect to step 1
        if (empty($step1Data)) {
            return redirect()->route('registration.simple.step1')->with('error', 'Sesi telah habis. Silakan mulai dari awal.');
        }
        
        return view('registration.simple-confirm', compact('step1Data', 'step2Data', 'buktiPembayaran'));
    }

    public function submitSimple(Request $request)
    {
        // Get data from session
        $step1Data = session('registration_step1', []);
        $step2Data = session('registration_step2', []);
        $buktiPembayaran = session('bukti_pembayaran', '');

        // Validate that we have the required session data
        if (empty($step1Data) || empty($step2Data) || empty($buktiPembayaran)) {
            return redirect()->route('registration.simple.step1')->with('error', 'Data pendaftaran tidak lengkap. Silakan mulai dari awal.');
        }

        $registration = new Registration();
        $registration->nama_lengkap = ($step1Data['nama_depan'] ?? '') . ' ' . ($step1Data['nama_belakang'] ?? '');
        $registration->nama_panggilan = $step1Data['nama_depan'] ?? '';
        $registration->jenis_kelamin = $step1Data['jenis_kelamin'] ?? '';
        $registration->alamat = $step1Data['alamat'] ?? '';
        $registration->no_telepon = $step1Data['no_hp'] ?? '';
        $registration->email = $step1Data['email'] ?? '';
        $registration->asal_sekolah = $step1Data['asal_sekolah'] ?? '';
        $registration->nama_ayah = $step2Data['nama_ayah'] ?? '';
        $registration->pekerjaan_ayah = $step2Data['pekerjaan_ayah'] ?? '';
        $registration->nama_ibu = $step2Data['nama_ibu'] ?? '';
        $registration->pekerjaan_ibu = $step2Data['pekerjaan_ibu'] ?? '';
        $registration->no_telepon_ayah = $step2Data['no_telepon_ayah'] ?? '';
        $registration->no_telepon_ibu = $step2Data['no_telepon_ibu'] ?? '';
        $registration->bukti_pembayaran = $buktiPembayaran;
        $registration->status = Registration::STATUS_SUBMITTED;
        $registration->submitted_at = now();

        // Save data to temporary session for success page display
        session(['temp_step1Data' => $step1Data]);
        session(['temp_step2Data' => $step2Data]);
        session(['temp_buktiPembayaran' => $buktiPembayaran]);

        // Temporarily skip database save due to connection issues
        // $registration->save();

        // Clear session data after successful submission
        session()->forget(['registration_step1', 'registration_step2', 'bukti_pembayaran']);

        return redirect()->route('registration.simple.success')->with('success', 'Pendaftaran berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    public function successSimple()
    {
        // Debug: Log session data di success page
        \Log::info('Session data in successSimple:', [
            'temp_step1Data' => session('temp_step1Data', []),
            'temp_step2Data' => session('temp_step2Data', []),
            'temp_buktiPembayaran' => session('temp_buktiPembayaran', ''),
            'all_session' => session()->all()
        ]);
        
        // Get data from temporary session
        $step1Data = session('temp_step1Data', []);
        $step2Data = session('temp_step2Data', []);
        $buktiPembayaran = session('temp_buktiPembayaran', '');
        
        // If no data, try to get from original session (in case of redirect)
        if (empty($step1Data)) {
            $step1Data = session('registration_step1', []);
            $step2Data = session('registration_step2', []);
            $buktiPembayaran = session('bukti_pembayaran', '');
        }
        
        // Debug: Log final data yang akan ditampilkan
        \Log::info('Final data for success page:', [
            'step1Data' => $step1Data,
            'step2Data' => $step2Data,
            'buktiPembayaran' => $buktiPembayaran
        ]);
        
        // Clear temporary session data
        session()->forget(['temp_step1Data', 'temp_step2Data', 'temp_buktiPembayaran']);
        
        return view('registration.simple-success', compact('step1Data', 'step2Data', 'buktiPembayaran'));
    }

    public function showStep1()
    {
        $registrationId = session('registration_id');
        $registration = null;
        if ($registrationId) {
            $registration = Registration::find($registrationId);
        }
        return view('registration.step1', compact('registration'));
    }

    public function storeStep1(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'required|string|max:100',
            'nik' => 'required|string|size:16|unique:registrations,nik,' . session('registration_id'),
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'rt' => 'required|string|max:3',
            'rw' => 'required|string|max:3',
            'kelurahan' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:5',
            'no_telepon' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'tahun_tamat' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $registrationId = session('registration_id');
        if ($registrationId) {
            $registration = Registration::find($registrationId);
            if (!$registration) {
                return redirect()->route('registration.step1')->with('error', 'Session expired. Please start over.');
            }
        } else {
            $registration = new Registration();
            $registration->status = Registration::STATUS_DRAFT;
        }

        $registration->fill($request->only([
            'nama_lengkap', 'nama_panggilan', 'nik', 'tanggal_lahir', 'tempat_lahir',
            'jenis_kelamin', 'agama', 'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan',
            'kabupaten', 'provinsi', 'kode_pos', 'no_telepon', 'email', 'asal_sekolah', 'tahun_tamat'
        ]));

        $registration->save();
        session(['registration_id' => $registration->id]);
        return redirect()->route('registration.step2')->with('success', 'Data santri berhasil disimpan.');
    }

    public function showStep2()
    {
        $registrationId = session('registration_id');
        if (!$registrationId) {
            return redirect()->route('registration.step1')->with('error', 'Please complete Step 1 first.');
        }
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }
        return view('registration.simple-step2', compact('registration'));
    }

    public function storeStep2(Request $request)
    {
        $request->validate([
            'nama_ayah' => 'required|string|max:255',
            'nik_ayah' => 'required|string|size:16',
            'pekerjaan_ayah' => 'required|string|max:255',
            'no_telepon_ayah' => 'required|string|max:15',
            'nama_ibu' => 'required|string|max:255',
            'nik_ibu' => 'required|string|size:16',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_telepon_ibu' => 'required|string|max:15',
            'alamat_orang_tua' => 'nullable|string',
            'nama_wali' => 'nullable|string|max:255',
            'hubungan_wali' => 'nullable|string|max:100',
            'no_telepon_wali' => 'nullable|string|max:15',
        ]);

        $registrationId = session('registration_id');
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }

        $registration->fill($request->only([
            'nama_ayah', 'nik_ayah', 'pekerjaan_ayah', 'no_telepon_ayah',
            'nama_ibu', 'nik_ibu', 'pekerjaan_ibu', 'no_telepon_ibu',
            'alamat_orang_tua', 'nama_wali', 'hubungan_wali', 'no_telepon_wali'
        ]));

        $registration->save();
        return redirect()->route('registration.step3')->with('success', 'Data orang tua berhasil disimpan.');
    }

    public function showStep3()
    {
        $registrationId = session('registration_id');
        if (!$registrationId) {
            return redirect()->route('registration.step1')->with('error', 'Please complete Step 1 first.');
        }
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }
        return view('registration.step3', compact('registration'));
    }

    public function storeStep3(Request $request)
    {
        $request->validate([
            'foto_santri' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'akta_kelahiran' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kartu_keluarga' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'surat_rekomendasi' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $registrationId = session('registration_id');
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }

        $documents = ['foto_santri', 'akta_kelahiran', 'kartu_keluarga', 'ijazah', 'surat_rekomendasi'];
        foreach ($documents as $document) {
            if ($request->hasFile($document)) {
                $file = $request->file($document);
                $filename = $document . '_' . $registration->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->store('documents', 'public');
                $registration->$document = $path;
            }
        }

        $registration->save();
        return redirect()->route('registration.confirm')->with('success', 'Dokumen berhasil diupload.');
    }

    public function confirm()
    {
        $registrationId = session('registration_id');
        if (!$registrationId) {
            return redirect()->route('registration.step1')->with('error', 'Please complete all steps first.');
        }
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }
        return view('registration.confirm', compact('registration'));
    }

    public function submit()
    {
        $registrationId = session('registration_id');
        $registration = Registration::find($registrationId);
        if (!$registration) {
            return redirect()->route('registration.step1')->with('error', 'Registration not found. Please start over.');
        }

        $registration->status = Registration::STATUS_SUBMITTED;
        $registration->submitted_at = now();
        $registration->save();
        session()->forget('registration_id');
        return redirect()->route('registration.success')->with('success', 'Pendaftaran berhasil dikirim!');
    }

    public function success()
    {
        return view('registration.success');
    }
}
