@extends('template.saving')

@section('savingContent')
    <div class="pt-4 pb-10">

        {{-- HEADER GOAL --}}
        <div class="rounded-xl shadow-lg p-6 text-white bg-yellow-200    bg-gradient-to-r from-indigo-300 to-green-300">
            <div class="flex justify-between items-start relative">

                <h1 class="text-2xl font-bold capitalize">{{ $goal->title }}</h1>

                @if ($progress >= 100)
                    <img src="{{ asset('images/checkmark.png') }}"
                        class="w-10 h-10 absolute -top-2 left-[4.5rem] drop-shadow-lg">
                @endif

                <div>
                    <a href="{{ route('savingGoals.export', $goal->id) }}"
                        class="bg-white text-gray-800 font-semibold px-4 py-2 rounded-lg shadow inline-block">
                        Export Excel
                    </a>
                    <a href="{{ route('savingGoals.chart', $goal->id) }}"
                        class="bg-white text-red-800 font-semibold px-4 py-2 rounded-lg shadow inline-block">
                        Lihat Diagram Transaksi
                    </a>

                </div>
            </div>

            <div class="mt-3">
                <p class="text-sm opacity-80">Target: Rp {{ number_format($goal->target_amount, 0, ',', '.') }}</p>
                <p class="text-sm opacity-80">Terkumpul: Rp {{ number_format($totalDeposits, 0, ',', '.') }}</p>

                <div class="w-full bg-gray-200 rounded-full h-3 mt-3">
                    <div class="bg-indigo-600 h-3 rounded-full" style="width: {{ $progress }}%"></div>
                </div>

                <p class="text-xs mt-1 {{ $progress >= 100 ? 'text-white' : 'text-gray-100' }}">{{ round($progress) }}%
                    tercapai</p>input
            </div>
        </div>
    </div>

    {{-- GRID 2 KOLOM --}}
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Tambah Setoran --}}
        <div class="bg-white p-6 rounded-xl shadow lg:col-span-1">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Tambah Setoran</h2>

            <form action="{{ route('savingGoals.transaction.store', $goal->id) }}" method="POST"
                @if ($progress >= 100) class="pointer-events-none opacity-50" @endif>
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Jumlah Setoran</label>
                    <!-- Input tampilan -->
                    <input type="text" id="amount_display" class="w-full p-3 border rounded-lg bg-gray-50"
                        placeholder="Rp 0"  oninput="formatRupiah('amount')" required>

                    <!-- Input asli -->
                    <input type="hidden" name="amount" id="amount_real">

                </div>
                <script>
                    // Fungsi untuk mem-format input menjadi format angka ribuan Indonesia
                    function formatRupiah(field) {
                        // Ambil nilai input, lalu hapus semua karakter non-angka menggunakan
                        let display = document.getElementById(field + "_display");

                        let real = document.getElementById(field + "_real");

                        let angka = display.value.replace(/\D/g, ''); // hanya angka

                        real.value = angka; // yang dikirim ke server

                        if (angka) {
                            display.value = new Intl.NumberFormat('id-ID').format(angka);
                        } else {
                            display.value = '';
                        }
                    }
                </script>


                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Tanggal Setoran</label>
                    <input type="date" name="transaction_date" class="w-full p-3 border rounded-lg bg-gray-50"
                        value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Catatan</label>
                    <textarea name="note" class="w-full p-3 border rounded-lg bg-gray-50" rows="3" placeholder="Opsional"></textarea>
                </div>

                <button type="submit"
                    class="w-full text-white font-semibold py-3 rounded-lg shadow-md bg-yellow-200 bg-gradient-to-r  from-indigo-300 to-green-300"
                    @if ($progress >= 100) disabled @endif>
                    Simpan Setoran
                </button>

            </form>
        </div>

        {{-- KOLOM KANAN: History Setoran --}}
        <div class="bg-white p-6 rounded-xl shadow lg:col-span-2">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-xl font-bold text-gray-800">History Setoran</h2>
                <span class="text-gray-500 font-medium">{{ $goal->transactions->count() }} transaksi</span>

            </div>

            @if ($goal->transactions->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    <div class="mx-auto w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <span class="text-2xl font-bold">Rp</span>
                    </div>
                    <p>Belum ada history setoran</p>
                </div>
            @else
                <table class="w-full text-sm text-left text-gray-800">
                    <thead class="bg-gray-100 rounded-t">
                        <tr>
                            <th class="px-4 py-2">Tanggal</th>
                            <th class="px-4 py-2">Jumlah</th>
                            <th class="px-4 py-2">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($goal->transactions as $transaction)
                            <tr class="border-b">
                                <td class="px-4 py-2">
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">{{ $transaction->note ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- FOOTER CARD --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">
                @if ($goal->target_plan == 'harian')
                    Setoran per hari
                @elseif ($goal->target_plan == 'mingguan')
                    Setoran per minggu
                @elseif ($goal->target_plan == 'bulanan')
                    Setoran per bulan
                @endif
            </p>
            <p class="text-lg font-bold text-gray-800">
                Rp {{ number_format($planValue, 0, ',', '.') }}
            </p>

        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Rencana</p>
            <p class="text-lg font-bold text-gray-800">{{ ucfirst($goal->target_plan) }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Status</p>
            <p class="text-lg font-bold text-gray-800">{{ $progress >= 100 ? 'Selesai' : 'Belum tercapai' }}</p>
        </div>
    </div>


    {{-- INFO TAMBAHAN --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Sisa transaksi</p>
            <p class="text-lg font-bold text-gray-800">
                {{ $transactionsLeft }} kali lagi
                <span class="text-sm text-gray-500 block mt-1">
                    (Setoran rencana: Rp {{ number_format($planValue, 0, ',', '.') }})
                </span>
            </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow">
            <p class="text-sm text-gray-500">Perkiraan tanggal target</p>
            <p class="text-lg font-bold text-gray-800">
                {{ \Carbon\Carbon::parse($targetDate)->format('d M Y') }}
            </p>
        </div>
    </div>


    <div class="mt-8 text-center">
        <a href="{{ route('savingGoals.index') }}" class="text-gray-600 hover:text-gray-800">
            Kembali ke Dashboard
        </a>
    </div>
@endsection

@if ($progress >= 100)
    <div id="goalDonePopup" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-xl shadow-xl max-w-sm w-full text-center">
            <h2 class="text-xl font-bold text-green-600 mb-3">Target Tercapai!</h2>
            <p class="text-gray-700 mb-4">
                Tabungan anda sudah mencapai target dan tidak bisa menyetorkan lagi.
            </p>

            <button onclick="document.getElementById('goalDonePopup').classList.add('hidden')"
                class="w-full bg-green-600 text-white py-2 rounded-lg shadow hover:bg-green-700">
                Mengerti
            </button>
        </div>
    </div>
@endif
