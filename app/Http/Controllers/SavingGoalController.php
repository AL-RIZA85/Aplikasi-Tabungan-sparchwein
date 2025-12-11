<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SavingGoalController extends Controller
{

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|min:3',
            'plan_amount' => 'required|numeric|min:0',
            'target_amount' => 'required|numeric|min:1',
            'poster' => 'nullable|mimes:jpg,jpeg,png,svg,webp',
            'category' => 'required|in:liburan,barang_impian,target',
            'description' => 'nullable|string',
            'target_plan' => 'required|in:harian,mingguan,bulanan',
        ], [
            'title.required' => 'Nama tabungan harus diisi',
            'poster.mimes' => 'Poster harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'plan_amount.required' => 'Masukkan jumlah uang',
            'target_plan.required' => 'Isi rencana pengisian',
            'target_amount.required' => 'Isi target menabung anda',
            'category.required' => 'Pilih kategori tabungan anda',
        ]);

        // Upload poster kalo  ada
        $path = null;
        if ($request->hasFile('poster')) {
            $poster = $request->file('poster');
            $namaFile = Str::random(10) . '-poster.' . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('poster', $namaFile, 'public');
        }

        // Ambil data untuk estimasi target date
        $planAmount = $request->plan_amount;
        $targetAmount = $request->target_amount;
        $targetPlan = $request->target_plan;
        $targetDateCarbon = Carbon::now();

        if ($planAmount > 0) {
            if ($targetPlan == 'harian') {
                $daysNeeded = ceil($targetAmount / $planAmount);
                $targetDateCarbon->addDays($daysNeeded - 1);
            } elseif ($targetPlan == 'mingguan') {
                $weeksNeeded = ceil($targetAmount / $planAmount);
                $targetDateCarbon->addWeeks($weeksNeeded - 1);
            } elseif ($targetPlan == 'bulanan') {
                $monthsNeeded = ceil($targetAmount / $planAmount);
                $targetDateCarbon->addMonths($monthsNeeded - 1);
            }
        }

        $targetDate = $targetDateCarbon->format('Y-m-d');

        // Simpan data
        SavingGoal::create([
            'user_id' => Auth::id(),
            'category' => $request->category,
            'title' => $request->title,
            'poster' => $path,
            'target_plan' => $targetPlan,
            'plan_amount' => $planAmount,
            'target_amount' => $targetAmount,
            'target_date' => $targetDate,
            'description' => $request->description,
        ]);

        return redirect()->route('savingGoals.index')->with('success', 'Tujuan tabungan berhasil dibuat!');
    }



    public function index()
    {
        $savings = SavingGoal::where('user_id', Auth::id())->get();
        return view('savingGoals.saving', compact('savings'));


    }


    public function edit($id)
    {
        $savingGoal = SavingGoal::findOrFail($id);
        return view('savingGoals.edit', compact('savingGoal'));
    }


    public function update(Request $request, $id)
    {
        $savingGoal = SavingGoal::findOrFail($id);


        // validasi
        $request->validate([
            'title' => 'required|min:3',
            'plan_amount' => 'required|numeric|min:0',
            'target_amount' => 'required|numeric|min:1',
            // 'category' => 'required|in:liburan,barang_impian,target',
            'target_date' => 'nullable|date|after:today',
            'target_plan' => 'required|in:harian,mingguan,bulanan',
            'poster' => 'nullable|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'nullable|string',
        ]);

        // ambil data dari request
        $data = [
            'title' => $request->title,
            'plan_amount' => $request->plan_amount, // ambil dari hidden input
            'target_amount' => $request->target_amount, // ambil dari hidden input
            // 'category' => $request->category,
            'target_plan' => $request->target_plan,
            'description' => $request->description,
        ];

        // target_date opsional
        if ($request->filled('target_date')) {
            $data['target_date'] = date('Y-m-d', strtotime($request->target_date));
        }



        // Cek apakah user meng-upload file poster baru (opsional)
        if ($request->hasFile('poster')) {

            // kalo tabungan sebelumnya sudah punya poster dan filenya ada di storage
            if ($savingGoal->poster && Storage::disk('public')->exists($savingGoal->poster)) {
                // Hapus poster lama dari storage
                Storage::disk('public')->delete($savingGoal->poster);
            }

            // Ambil file poster yang di-upload
            $poster = $request->file('poster');

            // Buat nama file baru secara acak + ekstensi file asli
            $fileName = Str::random(10) . '-poster.' . $poster->getClientOriginalExtension();

            // Simpan file poster ke folder 'poster' di storage/public
            // dan simpan path-nya ke data yang akan di-update ke database
            $data['poster'] = $poster->storeAs('poster', $fileName, 'public');
        }

        // Update data tabungan di database dengan data baru (termasuk poster kalau ada)
        $savingGoal->update($data);

        // Redirect ke halaman daftar tabungan dengan pesan sukses
        return redirect()->route('savingGoals.index')->with('success', 'Tabungan berhasil diperbarui.');

    }


    public function destroy($id)
    {
        $goal = SavingGoal::findOrFail($id);


        // hapus semua transaksi terkait
        $goal->transactions()->delete();

        // hapus goal
        $goal->delete();

        return redirect()->route('savingGoals.index')->with('success', 'Tujuan tabungan berhasil dihapus.');
    }


    public function calculateEstimate($goal)
    {
        // Hitung sisa setoran yang dibutuhkan
        $remaining = $goal->target_amount - $goal->current_amount;

        // Jika sudah mencapai target
        if ($remaining <= 0) {
            return now();
        }

        // Jika tidak ada nilai rencana pengisian estimasi tidak bisa dihitung
        if (!$goal->target_daily) {
            return now();
        }

        // Hitung berapa kali setor yang masih diperlukan
        $transactions_left = ceil($remaining / $goal->target_daily);

        // Gunakan rencana setoran untuk menghitung estimasi tanggal
        if ($goal->target_plan == 'harian') {
            return now()->addDays($transactions_left);
        }

        if ($goal->target_plan == 'mingguan') {
            return now()->addWeeks($transactions_left);
        }

        if ($goal->target_plan == 'bulanan') {
            return now()->addMonths($transactions_left);
        }

        return now();
    }


}
