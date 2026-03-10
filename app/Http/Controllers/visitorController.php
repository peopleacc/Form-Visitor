<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Transaction;
use App\Models\Visitor;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Ct_hash;
use App\Models\Handphone;

class VisitorController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function form()
    {
        // ❌ dapaterment::all()->get()  → all() sudah return Collection, tidak perlu ->get()


        return view('form.form-visitor');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_tamu' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'Alamat' => 'required|string|max:500',
            'no_telp' => 'required|string|max:15',
            'no_telp_user' => 'required|string|max:15',
            'no_police' => 'nullable|string|max:500',
            'user_meeting' => 'required|string|max:500',
            'keperluan' => 'required|string|max:500',
            'jumlah_pengunjung' => 'required|integer|min:1|max:500',
            'tanggal_masuk' => 'required|date',
            'penting' => 'required|accepted',
        ]);

        $handphone = Handphone::select('npk')
            ->where('no_hp', $validated['no_telp_user'])
            ->first();


        if (!$handphone) {
            return redirect()->back()->withInput()->with('error', 'Nomor HP tidak ditemukan.');
        }

        $dept = Ct_hash::select('dept')
            ->where('npk', $handphone->npk)
            ->value('dept'); // langsung ambil nilai string-nya

        if (!$dept) {
            return redirect()->back()->withInput()->with('error', 'Department tidak ditemukan.');
        }

        try {
            DB::transaction(function () use ($validated, $dept) {  // tambah $dept di sini
                $visitor = Visitor::create([
                    'full_name' => $validated['name_tamu'],
                    'email' => $validated['email'],
                    'alamat' => $validated['Alamat'],
                    'no_telp' => $validated['no_telp'],
                    'no_kendaraan' => $validated['no_police'] ?? null,
                    'yang_ditemui' => $validated['user_meeting'],
                    'urusan' => $validated['keperluan'],
                    'jumlah' => $validated['jumlah_pengunjung'],
                    'tanggal' => $validated['tanggal_masuk'],
                ]);

                Notifikasi::create([
                    'visitor_id' => $visitor->id,
                    'no_hp' => $validated['no_telp_user'],
                    'message' => $this->buildNotificationMessage($validated),
                ]);

                Transaction::create([
                    'visitor_id' => $visitor->id,
                    'status' => 'waiting',
                    'type' => 'visitor',
                    'dept' => $dept,
                    'no_hp' => $validated['no_telp'],
                    'user_meeting' => $validated['user_meeting'],
                    'name' => $validated['name_tamu'],
                    'purpose' => $validated['keperluan'],
                    'date' => now(),
                ]);

                Log::info('Visitor created successfully', [
                    'visitor_id' => $visitor->id,
                    'name' => $validated['name_tamu'],
                    'email' => $validated['email'],
                ]);
            });

            return redirect()
                ->route('form.waiting')
                ->with('success', 'Visitor information submitted successfully.');

        } catch (\Throwable $e) {
            Log::error('Failed to create visitor', [
                'error' => $e->getMessage(),
                'data' => $validated,
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    private function buildNotificationMessage(array $data): string
    {
        return implode(', ', [
            "Ada tamu yang ingin bertemu dengan Anda dengan nama {$data['name_tamu']}",
            "keperluan: {$data['keperluan']}",
            "jumlah pengunjung: {$data['jumlah_pengunjung']}",
            "tanggal masuk: {$data['tanggal_masuk']}",
        ]);
    }
}