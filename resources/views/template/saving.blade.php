<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <title>Let's Build: With Tailwind CSS - Responsive Navbar & Sidebar</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>



    <style>
        #menu-toggle:checked+#menu {
            display: block;
        }

        #sidebar-toggle:checked~#sidebar {
            transform: translateX(0);
        }

        #sidebar-toggle:checked~main {
            margin-left: 16rem;
            /* 64 * 0.25rem */
        }

        #sidebar {
            transition: transform 0.3s ease-in-out;
        }

        .overlay {
            transition: opacity 0.3s ease-in-out;
        }

        main {
            transition: margin-left 0.3s ease-in-out;
        }
    </style>

    <!-- Tailwind CSS via CDN for demo purposes -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="antialiased bg-gray-200">
    <!-- Header -->
    <header class="lg:px-16 px-6 bg-white flex flex-wrap items-center lg:py-0 py-2 shadow-sm">
        <div class="flex-1 flex justify-between items-center">
            <a href="#">
                <img src="{{ asset('images/logo.png') }}" class="w-70 h-20">

            </a>


            <input class="hidden" type="checkbox" id="menu-toggle" />

            <div class="hidden lg:flex lg:items-center lg:w-auto w-full" id="menu">
                <nav>
                    <ul class="lg:flex items-center justify-between text-base text-gray-700 pt-4 lg:pt-0">
                        <li><a class="lg:p-4 py-3 px-0 block border-b-2 border-transparent hover:border-indigo-400"
                                href="{{ route('index') }}">Home</a></li>
                        <li><a class="lg:p-4 py-3 px-0 block border-b-2 border-transparent hover:border-indigo-400"
                                href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a class="lg:p-4 py-3 px-0 block border-b-2 border-transparent hover:border-indigo-400"
                                href="">send feedback</a></li>

                    </ul>
                </nav>

    </header>


    </div>

    <!-- Main Content Area -->
    @yield('savingContent')



    <footer class="mt-[9rem] bg-gray-900 text-gray-300 py-12 ">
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
                    <li><a href="{{ route('blog.index') }}" class="hover:text-white">How It Works</a></li>
                    <li><a href="{{ route('tutorial.index') }}" class="hover:text-white">Panduan</a></li>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>

</html>
