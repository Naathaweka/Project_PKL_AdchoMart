<nav x-data="{ open: false, kategoriOpen: false }" class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/adchomartlogos.png') }}" 
                         alt="AdchoMart Logo" 
                         class="h-10 w-auto">
                    <span class="text-xl font-extrabold text-gray-800 tracking-wide">
                        AdchoMart
                    </span>
                </a>
            </div>

            <!-- Search -->
            <div class="hidden md:flex flex-1 mx-10">
                <form action="{{ route('dashboard') }}" method="GET" class="w-full">
                    <div class="relative">
                        <input type="text" 
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari produk..."
                               class="w-full border border-gray-300 rounded-full py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit"
                                class="absolute right-1 top-1 bottom-1 bg-blue-600 text-white px-4 rounded-full">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Menu -->
            <div class="hidden sm:flex items-center space-x-6">

                <!-- Dropdown Kategori -->
                <div class="relative">
                    <button @click="kategoriOpen = !kategoriOpen"
                            class="text-gray-600 hover:text-blue-600 font-medium">
                        Kategori
                    </button>

                    <div x-show="kategoriOpen"
                         x-transition
                         @click.away="kategoriOpen = false"
                         class="absolute mt-2 w-40 bg-white border rounded-md shadow-lg z-50">

                        <a href="{{ route('category', 'cair') }}"
                           class="block px-4 py-2 hover:bg-gray-100">
                            Cair
                        </a>

                        <a href="{{ route('category', 'bubuk') }}"
                           class="block px-4 py-2 hover:bg-gray-100">
                            Bubuk
                        </a>
                    </div>
                </div>

                <!-- Cart -->
                <a href="{{ route('cart.index') }}" 
                   class="relative text-gray-600 hover:text-blue-600">

                    <svg xmlns="http://www.w3.org/2000/svg" 
                         class="h-6 w-6" 
                         fill="none" 
                         viewBox="0 0 24 24" 
                         stroke="currentColor">
                        <path stroke-linecap="round" 
                              stroke-linejoin="round" 
                              stroke-width="2" 
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 7h13M7 13L5.4 5M16 21a1 1 0 110-2 1 1 0 010 2zM9 21a1 1 0 110-2 1 1 0 010 2z" />
                    </svg>

                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1.5 rounded-full">
                        {{ count(session('cart') ?? []) }}
                    </span>
                </a>

                <!-- Auth Section -->
                @auth
                    <span class="text-gray-600 font-medium">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:underline">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-blue-600 hover:underline">
                        Login
                    </a>

                    <a href="{{ route('register') }}" 
                       class="text-gray-600 hover:underline">
                        Register
                    </a>
                @endauth

            </div>

        </div>
    </div>
</nav>