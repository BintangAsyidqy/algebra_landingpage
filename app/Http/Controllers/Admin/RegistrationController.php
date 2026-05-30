<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        // Hanya tampilkan yang sudah submit (submitted, verified, rejected)
        $query = Registration::whereIn('status', ['submitted', 'verified', 'rejected'])->latest();
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Search by name or NIK
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nik', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        
        $registrations = $query->paginate(10);
        
        // Statuses untuk filter (hanya yang relevan untuk admin)
        $statuses = [
            'submitted' => 'Submitted',
            'verified' => 'Verified', 
            'rejected' => 'Rejected'
        ];
        
        // Statistics data (hanya yang sudah submit)
        $stats = [
            'submitted' => Registration::where('status', 'submitted')->count(),
            'verified' => Registration::where('status', 'verified')->count(),
            'rejected' => Registration::where('status', 'rejected')->count(),
        ];
        
        return view('admin.registrations.index', compact('registrations', 'statuses', 'stats'));
    }

    public function show(Registration $registration)
    {
        return view('admin.registrations.show', compact('registration'));
    }

    public function verify(Request $request, Registration $registration)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        $registration->status = Registration::STATUS_VERIFIED;
        $registration->verified_at = now();
        $registration->catatan = $request->catatan;
        $registration->save();

        return redirect()->route('admin.registrations.show', $registration)
                        ->with('success', 'Pendaftaran telah diverifikasi.');
    }

    public function reject(Request $request, Registration $registration)
    {
        $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        $registration->status = Registration::STATUS_REJECTED;
        $registration->catatan = $request->catatan;
        $registration->save();

        return redirect()->route('admin.registrations.show', $registration)
                        ->with('success', 'Pendaftaran telah ditolak.');
    }

    public function downloadDocument(Registration $registration, $documentType)
    {
        $allowedDocuments = [
            'foto_santri' => 'Foto Santri',
            'akta_kelahiran' => 'Akta Kelahiran',
            'kartu_keluarga' => 'Kartu Keluarga',
            'ijazah' => 'Ijazah',
            'surat_rekomendasi' => 'Surat Rekomendasi'
        ];

        if (!isset($allowedDocuments[$documentType])) {
            abort(404);
        }

        $documentPath = $registration->$documentType;
        
        if (!$documentPath || !Storage::disk('public')->exists($documentPath)) {
            abort(404);
        }

        return Storage::disk('public')->download($documentPath, $allowedDocuments[$documentType] . '_' . $registration->nama_lengkap . '.' . pathinfo($documentPath, PATHINFO_EXTENSION));
    }
}
