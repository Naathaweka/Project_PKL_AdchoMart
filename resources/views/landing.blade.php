<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdchoMart</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <div class="flex items-center space-x-2">
                <img src="{{ asset('images/adchomartlogos.png') }}" 
                     alt="Logo AdchoMart" 
                     class="h-10 w-auto">
                <span class="text-xl font-bold">AdchoMart</span>
            </div>

            <div class="space-x-6">
                @auth
                    <a href="{{ route('dashboard') }}" 
                       class="text-blue-600 font-medium hover:underline">
                        Dashboard
                    </a>

                    <form action="{{ route('logout') }}" 
                          method="POST" 
                          class="inline">
                        @csrf
                        <button class="text-red-600 hover:underline">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-600 hover:text-blue-600">
                        Login
                    </a>

                    <a href="{{ route('register') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- Hero Section -->
    <section class="text-center py-24 px-6">

        <div class="flex justify-center mb-8">
            <img src="{{ asset('images/adchomartlogos.png') }}" 
                 alt="Logo AdchoMart" 
                 class="h-28 w-auto">
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">
            Selamat Datang di AdchoMart
        </h1>

        <p class="text-lg text-gray-600 mb-8">
            Belanja produk cair & bubuk dengan mudah, cepat, dan terpercaya.
        </p>

        @auth
            <a href="{{ route('dashboard') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg shadow transition">
                Lihat Produk
            </a>
        @else
            <a href="{{ route('register') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg shadow transition">
                Mulai Belanja
            </a>
        @endauth

    </section>

    <!-- Footer -->
    <footer class="text-center py-6 text-gray-500 text-sm">
        © {{ date('Y') }} AdchoMart. All rights reserved.
    </footer>

</body>
</html>