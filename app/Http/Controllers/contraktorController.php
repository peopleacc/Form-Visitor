<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Handphone;
use App\Models\Ct_hash;
use App\Models\Notifikasi;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContraktorController extends Controller
{
    public function formContraktor()
    {
        return view('form.form-contraktor');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'nama_pt' => 'required|string|max:255',
            'nama_pekerjaan' => 'required|string|max:255',
            'area_pekerjaan' => 'required|string|max:255',
            'no_police' => 'nullable|string|max:25',
            'email' => 'required|email|max:255',
            'pic' => 'nullable|string|max:255',
            'jumlah_mp' => 'required|integer|min:0',
            'safety_officer_nama' => 'nullable|string|max:255',
            'safety_officer_hp' => 'nullable|string|max:25',
            'no_telp_user' => 'required|string|max:25',  // tambah validasi
            'user_meeting' => 'required|string|max:255', // tambah validasi
            'keperluan' => 'required|string|max:255', // tambah validasi
        ]);

        // Cari NPK berdasarkan no HP safety officer
        $handphone = Handphone::select('npk')
            ->where('no_hp', $validated['safety_officer_hp'])
            ->first();

        if (!$handphone) {
            return redirect()->back()->withInput()->with('error', 'Nomor HP tidak ditemukan.');
        }

        // Cari department berdasarkan NPK
        $dept = Ct_hash::select('dept')
            ->where('npk', $handphone->npk)
            ->value('dept');

        if (!$dept) {
            return redirect()->back()->withInput()->with('error', 'Department tidak ditemukan.');
        }

        try {
            DB::transaction(function () use ($validated, $dept) { // tambah $dept di use()
                $vendor = Vendor::create([
                    'tanggal' => $validated['tanggal'],
                    'nama_pt' => $validated['nama_pt'],
                    'nama_pekerjaan' => $validated['nama_pekerjaan'],
                    'area_pekerjaan' => $validated['area_pekerjaan'],
                    'email' => $validated['email'],
                    'tanggal_masuk' => now()->toDateString(),
                    'pic' => $validated['pic'] ?? null,
                    'jumlah_mp' => $validated['jumlah_mp'],
                    'safety_officer_nama' => $validated['safety_officer_nama'] ?? null,
                    'safety_officer_hp' => $validated['safety_officer_hp'] ?? null,
                ]);

                Notifikasi::create([
                    'vendor_id' => $vendor->id,
                    'no_hp' => $validated['no_telp_user'],
                    'message' => $this->buildNotificationMessage($validated),
                ]);

                Transaction::create([
                    'vendor_id' => $vendor->id,
                    'status' => 'waiting',
                    'type' => 'Vendor/Contraktor',
                    'dept' => $dept,
                    'no_hp' => $validated['safety_officer_hp'] ?? null, // fix: pakai field yang ada
                    'user_meeting' => $validated['safety_officer_nama'],
                    'name' => $validated['nama_pt'],   // fix: pakai field yang ada
                    'date' => now(),
                ]);

                Log::info('Vendor & Transaction created successfully', [
                    'vendor_id' => $vendor->id,
                    'nama_pt' => $validated['nama_pt'],
                    'email' => $validated['email'],
                ]);
            });

            return redirect()->route('form.waiting')->with('success', 'Informasi kontraktor berhasil disimpan.');

        } catch (\Throwable $e) {
            Log::error('Failed to create vendor', [
                'error' => $e->getMessage(),
                'data' => $validated,
            ]);

            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }
    }

    private function buildNotificationMessage(array $data): string
    {
        return "Pendaftaran kontraktor baru: {$data['nama_pt']} - {$data['nama_pekerjaan']} di {$data['area_pekerjaan']}.";
    }
}