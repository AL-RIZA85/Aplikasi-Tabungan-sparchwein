@extends('template.saving')

@section('savingContent')

<div class="max-w-2xl mx-auto bg-white shadow-xl p-8 rounded-2xl mt-10 border border-gray-100">

    <!-- Kembali -->
    <a href="{{ route('savingGoals.index') }}"
        class="inline-flex items-center gap-2 mb-6 text-blue-600 hover:text-blue-800 font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>

    <!-- Judul -->
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Kalkulator Tabungan</h1>

    <form method="GET" class="space-y-6">

        <!-- Target Tabungan -->
        <div>
            <label class="block font-semibold mb-1 text-gray-700">Target Tabungan</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                <input type="text" name="target" id="target"
                    class="w-full p-3 pl-10 border rounded-xl bg-gray-50 focus:ring focus:ring-blue-200 transition"
                    placeholder="7.000.000"
                    required
                    value="{{ request('target') }}"
                    oninput="formatRupiah(this)">
            </div>
        </div>

        <!-- Setoran -->
        <div>
            <label class="block font-semibold mb-1 text-gray-700">Setoran per Pengisian</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                <input type="text" name="amount" id="amount"
                    class="w-full p-3 pl-10 border rounded-xl bg-gray-50 focus:ring focus:ring-blue-200 transition"
                    placeholder="10.000"
                    required
                    value="{{ request('amount') }}"
                    oninput="formatRupiah(this)"> {{-- setiap kali input berubah, browser langsung memanggil fungsi --}}
            </div>
        </div>

        <!-- Pola Tabungan -->
        <div>
            <label class="block font-semibold mb-1 text-gray-700">Pola Tabungan</label>
            <select name="type"
                class="w-full p-3 border rounded-xl bg-gray-50 cursor-pointer focus:ring focus:ring-blue-200 transition"
                required>
                <option value="daily" {{ request('type') == 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ request('type') == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                <option value="monthly" {{ request('type') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </div>

        <button
            class="w-full bg-blue-600 text-white p-3 rounded-xl font-semibold hover:bg-blue-700 transition shadow">
            Hitung Estimasi
        </button>
    </form>

    {{-- HASIL --}}

  {{-- Cek apakah semua input (target, amount, type) ada di form yg dikirim user --}}
@if (request('target') && request('amount') && request('type'))

    @php
        // Fungsi untuk mem-format angka menjadi format Rupiah
        function rupiah($number) {
            // number_format(angka, jumlah_desimal, pemisah_desimal, pemisah_ribuan)
            return 'Rp ' . number_format($number, 0, ',', '.');
        }

        // Mengambil input target, hapus semua karakter non-angka dengan regex
        // preg_replace('/[^0-9]/', '', ...) -> buang titik, koma, huruf, dsb
        // intval() -> ubah jadi integer
        $target = intval(preg_replace('/[^0-9]/', '', request('target')));

        // Mengambil input jumlah tabungan per periode, juga membersihkan non-angka
        $amount = intval(preg_replace('/[^0-9]/', '', request('amount')));

        // Mengambil tipe perhitungan (daily, weekly, monthly)
        $type = request('type');

        // Hitung berapa kali harus menabung untuk mencapai target
        // contoh: 50.000 / 12.000 = 4.16 -> ceil() jadi 5
        $remainingTimes = ceil($target / $amount);

        // Menentukan estimasi tanggal selesai berdasarkan tipe menabung
        if ($type == 'daily') {
            // Jika harian → tambah hari sesuai jumlah nabung yang dibutuhkan
            $estimate = now()->addDays($remainingTimes);
            // Label untuk ditampilkan ke user
            $label = 'hari';

        } elseif ($type == 'weekly') {
            // Jika mingguan → tambah minggu
            $estimate = now()->addWeeks($remainingTimes);
            $label = 'minggu';

        } else {
            // Selain daily & weekly → otomatis monthly
            $estimate = now()->addMonths($remainingTimes);
            $label = 'bulan';
        }
    @endphp


        <div class="mt-10 p-6 bg-green-50 rounded-2xl border border-green-200 shadow-inner">

            <p class="font-bold text-xl mb-3 text-green-700">Estimasi Pencapaian</p>

            <div class="space-y-2 text-gray-700">
                <p>Target Tabungan: <b>{{ rupiah($target) }}</b></p>
                <p>Setoran: <b>{{ rupiah($amount) }}</b></p>

                <p class="mt-3">
                    Kamu perlu menabung:
                    <b class="text-green-700">
                        {{ $remainingTimes }} {{ $label }}
                    </b>
                </p>

                <p class="mt-4 font-semibold text-gray-800">Estimasi tanggal tercapai:</p>
                <p class="text-3xl font-extrabold text-green-700">
                    {{ $estimate->translatedFormat('d F Y') }}
                </p>
            </div>

        </div>
    @endif
</div>


<script>
    function formatRupiah(input) {
        // Ambil nilai yang sedang diketik di input, lalu hapus semua karakter yang bukan angka.
        // [^0-9] = selain angka
        // g = global (hapus semua kemunculan)
        let value = input.value.replace(/[^0-9]/g, "");

        // Jika setelah dihapus, nilai kosong (misal user hapus semua angka)
        // maka input ditampilkan kosong dan fungsi berhenti.
        if (value === "") {
            input.value = "";
            return; // menghentikan fungsi agar tidak lanjut mem-format
        }

        // Ubah angka menjadi format ribuan Indonesia (contoh: 10000 → 10.000)
        let formatted = new Intl.NumberFormat("id-ID").format(value);

        // Tampilkan kembali angka yang sudah diformat ke input
        input.value = formatted;
    }
</script>

@endsection
