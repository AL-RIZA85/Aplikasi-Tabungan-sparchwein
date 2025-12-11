@extends('template.app')

@section('content')



   @if (Session::get('success')) {{--  Session::get('success') digunakan untuk mengambil pesan sukses sementara yang dikirim dari controller --}}
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-10" >
            <span class="block sm:inline">{{ Session::get('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">close</button>
        </div>
    @endif

    @if (Session::get('failed')) {{--  Session::get('failed') digunakan untuk mengambil pesan failed sementara yang dikirim dari controller --}}
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 mt-10">
            <span class="block sm:inline">{{ Session::get('failed') }}</span>
           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">close</button>
        </div>
    @endif

    @if (session('alert')){{--  Session::get('alert') digunakan untuk mengambil pesan alert sementara yang dikirim dari controller --}}
        <div class="alert alert-{{ session('alert')['type'] }} alert-dismissible fade show" role="alert">
            {{ session('alert')['message'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">close</button>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-6 grid-rows-auto gap-4 md:gap-6 m-30 ">
        <div class="col-span-6 row-span-1 relative w-full mb-4 md:mb-10 rounded-xl overflow-hidden shadow-lg">
            <img src="{{ asset('images/img-home.png') }}" alt="Hero Image" class="w-full h-64 md:h-[523px] object-cover">
            <div class="absolute inset-0  from-black/70 to-transparent flex items-end">
                <div class="p-6 md:p-8 w-full">

                    {{-- @if (Auth::check() && Auth::user()->role == 'user')
                     utk mengecek apakah user udah login dan mengecek apakah user yang login rolenya user
                     kalo ngga atau else dia di lempar ke auth atau form login --}}
                    @if (Auth::check() && Auth::user()->role == 'user')
                        <button
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-lg transition-all duration-300 w-full md:w-auto text-center font-semibold">
                            <a href="{{ route('savingGoals.index') }}">MULAI MENABUNG</a>

                        </button>
                    @else
                        <button
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-lg transition-all duration-300 w-full md:w-auto text-center font-semibold">
                            <a href="{{ route('auth') }}">MULAI MENABUNG</a>
                        </button>
                    @endif
                </div>
            </div>
        </div>




    </div>
<section class="max-w-7xl mx-auto px-6 py-24 mb-10">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-20">


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/mo.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Kalkulator Tabungan Pintar
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Sistem ini membantu kamu menghitung target tabungan,
                tanpa perlu setor uang sungguhan. Semuanya simulasi.
            </p>
        </div>


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/tag.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Tanpa Transaksi Asli
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Tidak ada deposit, tidak ada penarikan, dan tidak terhubung
                dengan rekening bank. Murni untuk simulasi menabung.
            </p>
        </div>


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/restore.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Menabung Otomatis (Simulasi)
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Kamu bisa mengatur jadwal menabung otomatis secara virtual.
                Sistem hanya menghitung progres kamu—aman dan tanpa risiko.
            </p>
        </div>


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/protect.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Lebih Aman
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Karena tidak menyimpan uang asli, tidak ada risiko kehilangan.
                Kamu hanya fokus pada perencanaan keuangan.
            </p>
        </div>


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/target.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Target Jadi Lebih Jelas
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Buat target apa pun, lalu lihat simulasi perkembangan tabunganmu
                tanpa tekanan finansial.
            </p>
        </div>


        <div class="text-center">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/rancang.png') }}" class="w-28 h-28 object-contain" alt="">
            </div>

            <h3 class="text-2xl font-semibold mb-4">
                Cocok untuk Perencanaan
            </h3>

            <p class="text-gray-600 leading-relaxed text-lg">
                Sangat ideal buat pelajar, mahasiswa, dan siapa pun
                yang ingin merencanakan tabungan tanpa uang sungguhan.
            </p>
        </div>

    </div>

</section>



    <div class="flex justify-center mb-6">
        <div class="w-96 h-48 flex items-center justify-center">
            <img src="{{ asset('images/resources.png') }}" alt="">
        </div>
    </div>

    <div class="w-full flex justify-center mt-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 w-300 h-80">


            <div class="rounded-xl p-6 bg-white shadow-lg border border-gray-100">
                <div class="flex justify-center mb-4">
                    <div class="h-32 w-32 flex items-center justify-center">
                        <img src="{{ asset('images/segisiku.png') }}" alt="">
                    </div>
                </div>

                <a href="{{ route('blog.index') }}"
                    class="text-lg font-semibold text-blue-600 hover:text-blue-800 block text-center mb-2">Blog</a>
                <br>
                <p class="text-gray-600 text-center leading-relaxed">
                    Kunjungi Blog segisiku terbaru <br>
                    untuk memperoleh semua tips & trik terkini <br>
                    tentang cara menjadi Penabung Cerdas
                </p>
            </div>

            <!-- Card 2 -->
            <div class="rounded-xl p-6 bg-white shadow-lg border border-gray-100">
                <div class="flex justify-center mb-4">
                    <div class="h-32 w-32 flex items-center justify-center">
                        <img src="{{ asset('images/segitiga.png') }}" alt="">
                    </div>
                </div>

               <a href="{{ route('savingGoals.calculator') }}" {{--  route untuk menuju ke halaman calculator --}}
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


            <div class="rounded-xl p-6 bg-white shadow-lg border border-gray-100">
                <div class="flex justify-center mb-4">
                    <div class="h-32 w-32 flex items-center justify-center">
                        <img src="{{ asset('images/ovalmid.png') }}" alt="">
                    </div>
                </div>

              <a href="{{ route('tutorial.index') }}"  {{-- route utk ke halaman tutorial --}}
                    class="text-lg font-semibold text-blue-600 hover:text-blue-800 block text-center mb-2">How Its
                    Work?</a>

                <p class="text-gray-600 text-center leading-relaxed">
                    Kunjungi informasi kami <br>
                    klikk bagaimana kerjanya <br>
                    tentang cara menjadi Penabung Cerdas
                </p>
            </div>

        </div>
    </div>

    </div>



@endsection
