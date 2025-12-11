<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blog Aplikasi Tabungan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">




<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-blue-500 opacity-80"></div>

    <div class="relative max-w-6xl mx-auto px-6 py-24 text-white">

        <h1 class="text-4xl md:text-6xl font-bold leading-tight">
            Atur Keuangan Lebih Mudah<br> dengan sparschwein
        </h1>

        <p class="mt-6 text-lg md:text-xl max-w-2xl opacity-90">
            Solusi modern untuk merencanakan, menghitung, dan mencapai tujuan finansialmu
            dengan lebih cepat dan terarah.
        </p>


        <div class="flex items-center gap-4 mt-10">


            <a href="{{ route('index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200
                        text-indigo-600 font-semibold rounded-xl shadow hover:bg-gray-100 transition">
                Kembali
            </a>
            {{-- @if (Auth::check() && Auth::user()->role == 'user')
            mengechek jika yg login user dia akan ketika pencet m=tombol akan dia rahkan ke halaman tabungan kalo ngga ke form login --}}
            @if (Auth::check() && Auth::user()->role == 'user')
                <a href="{{ route('savingGoals.index') }}"
                    class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl shadow hover:bg-indigo-100 transition">
                    MULAI MENABUNG
                </a>
            @else
                <a href="{{ route('auth') }}"
                    class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl shadow hover:bg-indigo-100 transition">
                    MULAI MENABUNG
                </a>
            @endif



        </div>
    </div>
</section>


    <section class="max-w-5xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-bold mb-6">Kenapa Aplikasi Tabungan?</h2>
        <p class="text-gray-700 leading-relaxed mb-10">Aplikasi tabungan membantu kamu mengatur uang tanpa ribet. Kamu
            bisa menentukan target, menghitung kebutuhan harian, dan memantau progress hanya dari satu tempat.</p>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-3">🎯 Target Tabungan</h3>
                <p class="text-gray-600">Tentukan tujuanmu, dan aplikasi akan menghitung kebutuhan menabung otomatis.
                </p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-3">📊 Progress Interaktif</h3>
                <p class="text-gray-600">Pantau perkembangan tabungan melalui grafik dan statistik real-time.</p>
            </div>
            <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semibold mb-3">⏰ Pengingat Harian</h3>
                <p class="text-gray-600">Aplikasi akan mengingatkanmu untuk tetap konsisten menabung.</p>
            </div>
        </div>


        <div class="mt-20 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-4">Hitung Tabungan Dengan Mudah</h2>
                <p class="text-gray-700 mb-6">Masukkan target dan berapa hari kamu ingin mencapainya. Aplikasi
                    menghitung otomatis setoran harian, mingguan, dan bulanan.</p>
                <ul class="space-y-2 text-gray-600">
                    <li>✔ Tanpa hitung manual</li>
                    <li>✔ Hasil cepat & akurat</li>
                    <li>✔ Cocok untuk semua usia</li>
                </ul>
            </div>
            <div class="rounded-xl p-6 bg-white shadow-lg border border-gray-100">
                <div class="flex justify-center mb-4">
                    <div class="h-32 w-32 flex items-center justify-center">
                        <img src="{{ asset('images/segitiga.png') }}" alt="">
                    </div>
                </div>

                <a href="{{ route('savingGoals.calculator') }}"
                    class="text-lg font-semibold text-blue-600 hover:text-blue-800 block text-center mb-2">Kalkulator
                    Target</a>
                <br>
                <p class="text-gray-600 text-center leading-relaxed">
                    Mau liburan? Merencanakan pernikahan?<br>
                    Sedang menabung untuk keadaan <br>
                    darurat? Hitung tabungan Anda dan <br>
                    rencanakan anggaran Anda dengan <br>
                    Kalkulator sparschwein kami.
                </p>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-300 py-8 mt-10">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <p>&copy; 2025 Aplikasi Tabungan. All Rights Reserved.</p>
            <p class="opacity-70">Made with alriza</p>
        </div>
    </footer>

</body>

</html>
