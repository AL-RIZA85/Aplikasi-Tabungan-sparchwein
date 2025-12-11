<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>SmartyPig - Tabungan Digital</title>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <!-- NAVIGATION -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">

                <!-- Logo -->
                <!-- Logo -->
                <div class="flex items-center gap-3">

                    <img src="{{ asset('images/logo.png') }}" alt="" class="w-70 h-20">
                </div>


                <!-- Menu  -->
                <div class="flex items-center space-x-8">

                    {{-- @if (Auth::check() && Auth::user()->role == 'admin')
                    utk ngechek kalo admin dia bakal nampilin navbar utk admin kalo ngga dia hanya utk user --}}
                     @if (Auth::check() && Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Pengguna</a>

                        <a href="{{ route('admin.event.index') }}"
                            class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded">
                            Kelola Event
                        </a>
                    @else
                        <a href="{{ route('tutorial.index') }}" class="nav-link">Cara Kerjanya</a>
                        <a href="{{ route('blog.index') }}" class="nav-link">Blog</a>

                        <a href="{{ route('savingGoals.index') }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Mulai Menabung
                        </a>
                    @endif

                    {{-- @if (Auth::check())
                    utk mengechek jika user sudah login dia akan menampilkan tombol logout jika belum login dia menampilkan tombol singup dan login --}}
                     @if (Auth::check())
                        <a href="{{ route('logout') }}" class="nav-link">Logout</a>
                    @else
                        <a href="{{ route('auth') }}" class="nav-link">Login</a>
                        <a href="{{ route('signup') }}" class="nav-link">Sign Up</a>
                    @endif

                </div>
            </div>
        </div>
    </nav>

    <style>
        .nav-link {
            @apply text-gray-700 hover:text-blue-600 transition font-medium;
        }
    </style>


    <!-- Main Content -->
    <main class="pt-20">
        @yield('content')
    </main>

    <footer class="mt-80 bg-gray-900 text-gray-300 py-12 ">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">

            <!-- BRAND -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-3">Sparschwein</h2>
                <p class="text-gray-400 leading-relaxed">
                    Platform simulasi menabung yang membantu kamu
                    membuat rencana keuangan tanpa risiko.
                </p>
            </div>

            <!-- NAVIGASI -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Navigasi</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route('index') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('savingGoals.index') }}" class="hover:text-white">Mulai Menabung</a></li>
                    <li><a href="{{ route('savingGoals.calculator') }}" class="hover:text-white">Kalkulator</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a></li>
                </ul>
            </div>

            <!-- RESOURCE -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Resource</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-white">How It Works</a></li>
                    <li><a href="#" class="hover:text-white">Panduan</a></li>
                    <li><a href="#" class="hover:text-white">Bantuan</a></li>
                </ul>
            </div>

            <!-- SOCIAL -->
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-white text-xl">🌐</a>
                    <a href="#" class="hover:text-white text-xl">📘</a>
                    <a href="#" class="hover:text-white text-xl">📸</a>
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-gray-700 pt-6 text-center text-gray-400">
            <p>© {{ date('Y') }} Sparschwein. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>

</html>
