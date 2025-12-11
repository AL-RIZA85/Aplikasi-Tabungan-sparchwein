@extends('template.app')
@section('content')

    <body class="bg-gray-100 font-sans">


        <!-- HEADER -->
        <div class="py-16 bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-center">
            <h1 class="text-5xl font-extrabold">Cara Menggunakan Sparschwein</h1>
            <p class="text-lg mt-4 opacity-90"></p>
        </div>
        <div class="flex justify-center gap-6 my-6">
            {{-- @if (Auth::check() && Auth::user()->role == 'user')
            mengecek ada user yg login kalo iya dia nampilin tombole kembali ke tabungan kalo ngga dia gada tombolnya --}}
             @if (Auth::check() && Auth::user()->role == 'user')
            <a href="{{ route('savingGoals.index') }}" class="text-blue-600 hover:underline">
                Kembali ke Tabungan
            </a>
             @else
             <a href="{{ route('auth') }}" class="text-blue-600 hover:underline"></a>
             @endif

            <a href="{{ route('index') }}" class="text-blue-600 hover:underline">
                Kembali ke Home
            </a>
        </div>

        <div class="w-full space-y-32 py-20 px-6">

            <!-- ITEM 1 -->
            <section
                class="flex flex-col md:flex-row items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-whiFte shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000">
                        Gambar 1
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 1</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Setelah login, klik tombol <b>Mulai Menabung</b> untuk mulai membuat tabungan Anda.
                    </p>
                </div>
            </section>

            <!-- ITEM 2 -->
            <section
                class="flex flex-col md:flex-row-reverse items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0 animate-ease-linear">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-500">
                        Gambar 2
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 2</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Klik tombol <b>Tambah Tabungan</b> untuk membuat target tabungan baru.
                    </p>
                </div>
            </section>

            <!-- ITEM 3 -->
            <section
                class="flex flex-col md:flex-row items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-700">
                        Gambar 3
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 3</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Isi formulir target tabungan sesuai rencana Anda, termasuk tujuan, target dana, dan waktu.
                    </p>
                </div>
            </section>

            <!-- ITEM 4 -->
            <section
                class="flex flex-col md:flex-row-reverse items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0 animate-ease-linear">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-900">
                        Gambar 4
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 4</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Untuk melihat estimasi tabungan, pastikan semua form terisi. Gambar bersifat opsional.
                    </p>
                </div>
            </section>

            <!-- ITEM 5 -->
            <section
                class="flex flex-col md:flex-row items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-1100">
                        Gambar 5
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 5</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Setelah tabungan dibuat, card akan muncul. Klik <b>icon merah</b> untuk menambah setoran harian.
                    </p>
                </div>
            </section>

            <!-- ITEM 6 -->
            <section
                class="flex flex-col md:flex-row-reverse items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0 animate-ease-linear">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-1300">
                        Gambar 6
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 6</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Masukkan jumlah setoran Anda, dan bar progres akan bertambah secara otomatis.
                    </p>
                </div>
            </section>

            <!-- ITEM 7 -->
            <section
                class="flex flex-col md:flex-row items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-1500">
                        Gambar 7
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 7</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Klik <b>icon putih</b> untuk mengedit tabungan Anda.
                    </p>
                </div>
            </section>

            <!-- ITEM 8 -->
            <section
                class="flex flex-col md:flex-row-reverse items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0 animate-ease-linear">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-1700">
                        Gambar 8
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 8</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Klik card <b>hijau</b> untuk membuka kalkulator tabungan.
                    </p>
                </div>
            </section>

            <!-- ITEM 9 -->
            <section
                class="flex flex-col md:flex-row items-center w-full animate-shake animate-twice animate-duration-1000 animate-delay-0">
                <div class="w-full md:w-1/2">
                    <div
                        class="w-full h-[400px] bg-white shadow-lg rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-600 text-xl overflow-hidden hover:scale-105 transition-transform animate-fade-right animate-once animate-duration-1000 animate-delay-1900">
                        Gambar 9
                    </div>
                </div>
                <div class="w-full md:w-1/2 px-10 animate-fade-left animate-once animate-duration-1000">
                    <h2 class="text-3xl font-bold mb-3 text-gray-800">Langkah 9</h2>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Isi semua data target, lalu kalkulator akan menampilkan estimasi tabungan secara otomatis.
                    </p>
                </div>
            </section>

        </div>
    @endsection
