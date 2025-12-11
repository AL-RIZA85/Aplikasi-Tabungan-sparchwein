@extends('template.saving')

@section('savingContent')
    <main class="lg:ml-0 p-6 transition-all duration-300">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Dashboard</h1>
            <p class="text-gray-600">Buat tujuan anda disini</p>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                {{-- tambAH TABUNGAN --}}
                <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" type="button"
                    class="bg-indigo-100 p-4 rounded-lg text-left hover:bg-indigo-200 transition">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/add.png') }}" alt="" class="w-10 h-10">
                        <h3 class="font-semibold text-indigo-800">Tambah tabungan anda</h3>
                    </div>
                </button>

                {{-- calculator --}}
                <button class="bg-green-100 p-4 rounded-lg text-left hover:bg-green-200 transition">
                    <a href="{{ route(  'savingGoals.calculator') }}">
                        <div class="flex items-center gap-4">

                            <img src="{{ asset('images/calculate.png') }}" alt="" class="w-20 h-20">
                            <h3 class="font-semibold text-green-800">Hitung Target Anda</h3>
                        </div>
                    </a>
                </button>

                {{-- tutorial--}}
                <button class="bg-yellow-100 p-4 rounded-lg text-left hover:bg-yellow-200 transition">
                    <a href="{{ route('tutorial.index') }}">

                        <h3 class="font-semibold text-yellow-800">Tutorial</h3>
                        <p class="text-yellow-600 mt-2">Lihat Cara Memakai sparschwein</p>
                </button>
                </a>

            </div>
        </div>
    </main>

    {{-- MODAL CREATE TABUNGAN --}}
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex justify-center items-center bg-black/40">

        <div class="relative p-4 w-full max-w-3xl max-h-full">
            <div class="relative bg-white rounded-lg shadow p-6">

                {{-- header --}}
                <div class="flex items-center justify-between border-b pb-4">
                    <h3 class="text-lg font-medium text-gray-900">Buat Tabungan Anda</h3>
                    <button type="button" data-modal-hide="crud-modal"
                        class="text-gray-600 hover:bg-gray-200 rounded-lg w-9 h-9 flex items-center justify-center">✕</button>
                </div>

                {{-- modal body --}}
                <form action="{{ route('savingGoals.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="grid gap-4 grid-cols-2 py-4 md:py-6">

                        {{-- title --}}
                        <div class="col-span-1">
                            <label class="block mb-2 text-sm font-medium">Name</label>
                            @error('title')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <input type="text" name="title" value="{{ old('title') }}"
                                class="bg-gray-100 border text-sm rounded w-full px-3 py-2"
                                placeholder="isi nama tabungan anda">
                        </div>

                        <div class="col-span-1">
                            <label class="block mb-2 text-sm font-medium">Category</label>
                            @error('category')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror

                            <input type="hidden" id="category" name="category" value="{{ old('category') }}">

                            <button type="button" id="category_button" data-modal-target="categoryModal"
                                data-modal-toggle="categoryModal"
                                class="w-full p-2 border rounded bg-gray-100 hover:bg-gray-200 text-left transition duration-150">
                                {{-- str_replace('_', ' ', old('category'))
                                utk ubah _ jadi spasi di datanya = barang_impian jadi barang_impian --}}
                                {{ old('category') ? str_replace('_', ' ', old('category')) : 'Pilih kategori' }}
                            </button>
                        </div>

                        <div class="col-span-2">
                            @error('poster')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <label class="block mb-2 text-sm font-medium text-heading" for="poster">Tambahkan
                                Gambar<span class="text-xs text-gray-500">
                                    (opsional)
                                </span>
                            </label>
                            <input
                                class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body p-2"
                                id="poster" name="poster" value="{{ old('poster') }}" type="file">
                        </div>

                        {{-- current amount --}}
                        <div>
                            <label class="block mb-2 text-sm font-medium">Setoran Uang</label>
                            @error('plan_amount')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror

                            {{-- input tampilan --}}
                            <input type="text" id="plan_amount_display"
                                class="bg-gray-100 border text-sm rounded w-full px-3 py-2" placeholder="isi jumlah uang"
                                oninput="formatRupiah('plan_amount')">
                            {{-- ninput="formatRupiah('plan_amount')"
                                 artinya setiap kali pengguna ngetik di input setoran uang, fungsi formatRupiah  dipanggil.trus jadi format rupiah
                                 trus kenapa ada 2 input yg satu agar tampilan yg dilihat user itu format rupiah tapi yg dikirim format biasa --}}

                            {{-- input asli --}}
                            <input type="hidden" name="plan_amount" id="plan_amount_real">
                        </div>



                        {{-- target amount --}}
                        <div>
                            <label class="block mb-2 text-sm font-medium">Target Tabungan</label>
                            @error('target_amount')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror

                            {{-- inpit tampilan --}}
                            <input type="text" id="target_amount_display"
                                class="bg-gray-100 border text-sm rounded w-full px-3 py-2"
                                placeholder="Isi Target Tabungan" oninput="formatRupiah('target_amount')">

                            {{-- input asli --}}
                            <input type="hidden" name="target_amount" id="target_amount_real">
                        </div>

                        <script>
                            function formatRupiah(field) {
                                // utk ngambil elemen input yg display
                                let display = document.getElementById(field + "_display");
                                // utk ngambil elemen input yg real
                                let real = document.getElementById(field + "_real");

                                let angka = display.value.replace(/\D/g, '');
                                //display.value  nilai yang diketik user di input tampilan
                                //ngapus semua karakter yang bukan angka \D artinya non-digit
                                real.value = angka;
                                //untuk nyimpen angka asli ke input hidden

                                if (angka) {
                                    display.value = new Intl.NumberFormat('id-ID').format(angka);
                                    // mengubah angka menjadi format
                                } else {
                                    display.value = '';
                                    //kalo inputnya kosong tampilannya juga dikosongin
                                }
                            }
                        </script>



                        {{-- TARGET PLAN --}}
                        <div>
                            <label class="block mb-2 text-sm font-medium">Rencana Pengisian</label>
                            @error('target_plan')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <select name="target_plan" class="bg-gray-100 border text-sm rounded w-full px-3 py-2">
                                <option value="">-- Pilih Rencana --</option>
                                <option value="harian" {{ old('target_plan') == 'harian' ? 'selected' : '' }}>Harian
                                </option>
                                <option value="mingguan" {{ old('target_plan') == 'mingguan' ? 'selected' : '' }}>Mingguan
                                </option>
                                <option value="bulanan" {{ old('target_plan') == 'bulanan' ? 'selected' : '' }}>Bulanan
                                </option>
                            </select>
                        </div>


                        {{-- TARGET DATE BUTTON --}}
                        <div>
                            <label class="block mb-2 text-sm font-medium">Estimasi</label>
                            <button type="button" onclick="updateEstimate()" data-modal-target="estimateModal"
                                data-modal-toggle="estimateModal"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition w-full">
                                Lihat Estimasi Tercapai
                            </button>
                        </div>





                        {{-- DESCRIPTION --}}
                        <div class="col-span-2">
                            @error('description')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror

                            <label class="block mb-2 text-sm font-medium">Description</label>
                            <textarea name="description" rows="4" class="bg-gray-100 border text-sm rounded w-full p-3"
                                placeholder="Opsional">{{ old('description') }}</textarea>
                        </div>

                    </div>

                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        Buat
                    </button>

                </form>
            </div>
        </div>
    </div>

    {{-- fungsi setCategoryCreate dan Error Modal --}}
    <script>
        // Fungsi untuk pilih kategori tabungan
        function setCategoryCreate(value, label) {
            // Simpan nilai kategori yang dipilih ke input tersembunyi supaya bisa dikirim ke server
            document.getElementById('category').value = value;

            // Tampilkan nama kategori yang dipilih di tombol supaya pengguna tahu pilihannya
            document.getElementById('category_button').textContent =
                label; //itu untuk mengganti tulisan yang ada di tombol sama teks kategori yang dipilih.

        }
    </script>



    {{-- MODAL ESTIMASI TERCAPAI --}}
    <div id="estimateModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">

        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 animate-fade">
            <h2 class="text-xl font-bold mb-4">Estimasi Tercapai</h2>

            <div class="space-y-3">
                <p><span class="font-semibold">Target Tabungan:</span>
                    <span id="modalTarget" class="text-indigo-600 font-semibold"></span>
                </p>

                <p><span class="font-semibold">Rencana Pengisian:</span>
                    <span id="modalPlanLabel" class="font-semibold"></span>
                </p>

                <p><span class="font-semibold">Estimasi Tanggal:</span>
                    <span id="modalEstimateDate" class="font-semibold text-green-600"></span>
                </p>
            </div>

            <div class="mt-6 flex justify-end">
                <button data-modal-hide="estimateModal"
                    class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function updateEstimate() {
            // ngambil jumlah target tabungan yang asli
            let target = document.getElementById("target_amount_real").value;
            // ngambil jumlah setoran per rencana (angka asli)
            let plan = document.getElementById("plan_amount_real").value;
            // ngambil jumlah target (angka asli)
            let planType = document.querySelector("select[name='target_plan']").value;

            // !target mengecek apakah variabel target kosong atau tidak diisi pengguna.
            // !plan  mengecek apakah variabel plan (jumlah setoran) kosong.
            // !planType mengecek apakah pengguna belum memilih rencana pengisian
            // || (OR) artinya salah satu dari ketiganya kosong
            if (!target || !plan || !planType) {
                alert("Harap isi target, setoran, dan rencana pengisian terlebih dahulu.");
                return;
            }

            // Hitung sisa penyetoran
            let transactionsLeft = Math.ceil(target / plan);

            // Konversi ke hari tergantung plan
            let daysNeeded = 0;

            // Cek jenis rencana pengisian tabungan dan hitung jumlah hari
            if (planType === "harian")
                daysNeeded = transactionsLeft;
            // Jika pengisian harian, setiap transaksi = 1 hari
            // Jadi total hari yang dibutuhkan = jumlah transaksi tersisa

            if (planType === "mingguan")
                daysNeeded = transactionsLeft * 7;
            // Jika pengisian mingguan, setiap transaksi = 7 hari
            // Jadi total hari = jumlah transaksi tersisa x 7

            if (planType === "bulanan")
                daysNeeded = transactionsLeft * 30;
            // Jika pengisian bulanan, setiap transaksi = 30 hari
            // Jadi total hari = jumlah transaksi tersisa x 30


            // Hitung tanggal estimasi kapan target tabungan akan tercapai
            let today = new Date();
            // Buat objek tanggal baru (tanggal saat ini)

            // Tambahkan jumlah hari yang dibutuhkan ke tanggal sekarang
            today.setDate(today.getDate() + daysNeeded);
            // today.getDate() = tanggal hari ini
            // + daysNeeded = menambahkan jumlah hari yang diperlukan untuk mencapai target
            // setDate() = mengubah tanggal menjadi hasil penjumlahan ini

            // Format tanggal jadi string biar mudah dibaca
            let estimateStr = today.toLocaleDateString("id-ID", {
                day: "2-digit", // Tampilkan hari dengan 2 digit
                month: "long", // Tampilkan nama bulan lengkap
                year: "numeric" // Tampilkan tahun dalam 4 digit
            });


            // isi data
            // Ambil elemen modal yang nampilin target tabungan
            // Lalu isi teksnya dengan nilai target yang sudah diformat sebagai Rupiah
            document.getElementById("modalTarget").textContent =
                "Rp " + new Intl.NumberFormat('id-ID').format(target);


            // Ambil elemen modal yang menampilkan jenis rencana (harian/mingguan/bulanan)
            // Lalu buat huruf pertama jadi kapital dan sisanya tetap
            document.getElementById("modalPlanLabel").textContent =
                planType.charAt(0).toUpperCase() + planType.slice(1);
            // contoh: planType = "mingguan"  tampil sebagai "Mingguan"

            // Ambil elemen modal yang nampilin estimasi tanggal tercapai
            // terus isi sama string tanggal yang sudah dihitung sebelumnya
            document.getElementById("modalEstimateDate").textContent = estimateStr;


        }
    </script>




    {{--   MODAL CATEGORY UNTUK CREATE --}}
    <div id="categoryModal" tabindex="-2" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex justify-center items-center bg-black/40">

        <div class="relative p-4 w-full max-w-lg max-h-full" tab-index="-2">
            <div class="relative bg-white rounded-lg shadow p-6">


                <div class="flex items-center justify-between border-b pb-4">
                    <h3 class="text-lg font-medium">Pilih Kategori</h3>
                    <button type="button" data-modal-hide="categoryModal"
                        class="text-gray-600 hover:bg-gray-200 rounded-lg w-9 h-9 flex items-center justify-center">✕</button>
                </div>

                {{-- List category --}}
                <div class="mt-4 grid grid-cols-3 gap-4">

                    <div class="border rounded p-3 hover:bg-gray-100 cursor-pointer"
                        onclick="setCategoryCreate('liburan', 'Liburan')" data-modal-hide="categoryModal">
                        <img src="{{ asset('images/holiday.webp') }}" class="w-24 mx-auto mb-2">
                        <p class="text-center font-medium">Liburan</p>
                    </div>

                    <div class="border rounded p-3 hover:bg-gray-100 cursor-pointer"
                        onclick="setCategoryCreate('barang_impian', 'Barang Impian')" data-modal-hide="categoryModal">
                        <img src="{{ asset('images/gift.jpg') }}" class="w-24 mx-auto mb-2">
                        <p class="text-center font-medium">Barang Impian</p>
                    </div>

                    <div class="border rounded p-3 hover:bg-gray-100 cursor-pointer"
                        onclick="setCategoryCreate('target', 'Target')" data-modal-hide="categoryModal">
                        <img src="{{ asset('images/target.jpg') }}" class="w-24 mx-auto mb-2">
                        <p class="text-center font-medium">Target</p>
                    </div>

                </div>
            </div>
        </div>
    </div>



    {{-- MENAMPILKAN DATA TABUNGAN --}}

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 m-6">

        @if ($savings->isEmpty())
        {{-- ngecel apakah user belum punya tabungan sama sekali.
kalo iya tampilkan teks Belum ada tabungan --}}
            <p class="text-gray-500 text-center col-span-3 mt-4">Belum ada tabungan.</p>
        @else
        {{-- $item adalah satu objek tabungan (Saving Goal).
        $savings = semua data tabungan
        $item = satu tabungan dari daftar itu
        --}}
            @foreach ($savings as $item)
                @php
         // tentuin  gambar yang akan ditampilkan untuk tabungan ini berdasarkan kategorinya
        // kalo kategori "liburan", pakai 'holiday.webp'
        // kalo kategori "barang_impian", pakai 'gift.jpg'
        // kalo kategori "target", pakai 'target.jpg'
        // kalo kategori tidak ada di daftar, pakai 'default.jpg'
                    $image =[
                            'liburan' => 'holiday.webp',
                            'barang_impian' => 'gift.jpg',
                            'target' => 'target.jpg',
                        ][$item->category] ?? 'default.jpg';//kalo kategori tidak ada di array, maka gunakan 'default.jpg'

                    // Hitung total transaksi
                    // transactions relasi one-to-many ke tabel transaksi tabungan.
                    // sum('amount') menjumlahkan semua nilai amount dari transaksi
                    $totalAmount = $item->transactions->sum('amount');
                    //total uang yang sudah dikumpulkan untuk tabungan itu.
                    $progress = ($totalAmount / $item->target_amount) * 100;
                @endphp

                <div class="bg-white border rounded-xl shadow p-5 flex flex-col relative">

                    @if ($progress >= 100)
                        <img src="{{ asset('images/checkmark.png') }}"
                            class="w-10 h-10 absolute top-4 left-4 drop-shadow-lg">
                    @endif


                    <div class="absolute top-4 right-4 flex flex-col space-y-2">

                        {{-- RANCANG --}}
                        <a href="{{ route('savingGoals.savingUpdate', $item->id) }}"
                            class="p-2 rounded-full bg-white/40 backdrop-blur-md border border-white/50 shadow hover:bg-white/70 transition">
                            <img src="{{ asset('images/rancang.png') }}" class="w-6 h-6">
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('savingGoals.edit', $item->id) }}"
                            class="p-2 rounded-full bg-white/40 backdrop-blur-md border border-white/50 shadow hover:bg-white/70 transition">
                            <img src="{{ asset('images/edit.png') }}" class="w-5 h-5">
                        </a>

                        {{-- HAPUS --}}
                        <button data-modal-target="deleteModal-{{ $item->id }}"
                            data-modal-toggle="deleteModal-{{ $item->id }}"
                            class="text-red-500 hover:text-red-700 font-semibold p-2 rounded-full bg-white/40 backdrop-blur-md border border-white/50 shadow hover:bg-white/70 transition">
                            <img src="{{ asset('images/delete.png') }}" alt="" class="w-5 h-5">
                        </button>


                    </div>

                    {{-- POSTER --}}
                    @if ($item->poster)
                    {{-- Mengecek apakah tabungan punya gambar poster yang diupload pengguna. --}}
                        <img src="{{ asset('storage/' . $item->poster) }}" class="w-50 mx-auto mb-3 rounded">
                    @else
                        <img src="{{ asset('images/' . $image) }}" class="w-50 mx-auto mb-3 rounded">
                    @endif

                    {{-- TITLE --}}
                    <h3 class="text-lg font-semibold text-center">{{ $item->title }}</h3>
                    <p class="text-sm text-gray-500 text-center capitalize">
                        {{ str_replace('_', ' ', $item->category) }}{{-- str_replace ut mengganti _ menjadi spasi untuk data kategory yg punya _ -- }}
                    </p>

                    {{-- TARGET & TERKUMPUL --}}
                    <p>Terkumpul:
                        <span class="font-semibold">
                            {{ 'Rp ' . number_format($totalAmount, 0, ',', '.') }}
                        </span>
                    </p>

                    <p>Target:
                        <span class="font-semibold">
                            {{ 'Rp ' . number_format($item->target_amount, 0, ',', '.') }} {{-- - utk menggan formatnya  --}}
                        </span>
                    </p>

                    {{-- $progres terdapat di logika perhitungan untuk bar tabungannya --}}

                    {{-- PROGRESS BAR --}}
                    <div class="w-full bg-gray-200 rounded-full h-3 mt-3">
                        {{-- jika progres  bar sudah mencapai 100 warna bar berubah menjadi hijau --}}
                        <div class="{{ $progress >= 100 ? 'bg-green-500' : 'bg-indigo-600' }}
               h-3 rounded-full"
                        style="width: {{ min($progress, 100) }}%">{{-- Fungsi min() mengambil nilai paling kecil dari dua angka Artinya:
Ambil nilai terkecil antara $progress dan 100, tujuannya supaya progres ga lebih dari 100% --}}
                        </div>

                    </div>


                    <div class="mt-1">
                        <p class="text-xs text-gray-500">{{ $item->target_plan }}</p>
                        {{-- $progres adalah persen progress tabungan yang sudah dihitung --}}
                        <p class="text-xs text-gray-500 text-right">{{ round(min($progress, 100)) }}% tercapai</p>{{-- min($progress, 100) utk ngambil angka kecil supya progres ga lewat dari 100% dan round utk membulatkan bilangan --}}
                        <p class="text-xs text-gray-500">Dibuat pada: {{ $item->created_at->format('d M Y') }}</p>{{-- utk menampilkan tanggal dibuatnya dan di formatkan menjadi contoh = 20 Jan 2025 --}}
                    </div>

                </div>


                {{--modal delete--}}

                <div id="deleteModal-{{ $item->id }}" tabindex="-1" aria-hidden="true"
                    class="fixed inset-0 z-50 hidden bg-black/40 flex items-center justify-center">

                    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">

                        <h2 class="text-xl font-bold text-gray-800 mb-4">Hapus Tujuan Ini?</h2>

                        <p class="text-gray-600 mb-6">
                            Apakah Anda yakin ingin menghapus <b>{{ $item->title }}</b>?
                            Semua transaksi terkait juga akan terhapus.
                        </p>

                        <div class="flex justify-end gap-3">
                            <button data-modal-hide="deleteModal-{{ $item->id }}"
                                class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                                Batal
                            </button>

                            <form action="{{ route('savingGoals.delete', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            @endforeach
        @endif

    </div>


   <script>
    // Fungsi untuk mem-format input menjadi format angka ribuan Indonesia
    function formatRupiahInput(input) {


        // \D = karakter selain angka (0-9), g = global (hapus semuanya)
        let value = input.value.replace(/\D/g, '');

        // Jika value tidak kosong
        if (value) {
            // Ubah string angka menjadi number dengan parseInt,
            // lalu ubah number menjadi format ribuan Indonesia
            input.value = parseInt(value).toLocaleString('id-ID');
        } else {
            // Jika input kosong, tampilkan kosong juga (menghindari NaN)
            input.value = '';
        }
    }

    // querySelector = mencari elemen HTML berdasarkan selector CSS
    // Mengambil input dengan name="plan_amount"
    let planInput = document.querySelector('input[name="plan_amount"]');

    // Mengambil input dengan name="target_amount"
    let targetInput = document.querySelector('input[name="target_amount"]');

    // Event listener untuk menjalankan formatRupiahInput saat user mengetik
    planInput.addEventListener('input', function() {
        formatRupiahInput(this); // this = elemen input yang sedang aktif
    });

    // Event listener untuk input target_amount
    targetInput.addEventListener('input', function() {
        formatRupiahInput(this);
    });
</script>



@endsection
