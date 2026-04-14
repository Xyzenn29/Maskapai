<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SkyWings') }} - @yield('title', 'Maskapai Modern')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ mobileMenuOpen: false }">
    
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                        <svg class="w-8 h-8 text-slate-600 group-hover:text-slate-800 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                        </svg>
                        <span class="text-xl font-bold text-slate-800">SkyWings</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <!-- Admin Navbar -->
                            <a href="{{ route('admin.dashboard') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Home</a>
                            <a href="{{ route('admin.flights') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Penerbangan</a>
                            <a href="{{ route('admin.airports') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Bandara</a>
                            <a href="{{ route('admin.users') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Daftar Akun</a>
                            <a href="{{ route('admin.bookings') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Confirmation</a>
                            <a href="{{ route('admin.history') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">History</a>
                        @elseif(auth()->user()->isMaskapai())
                            <!-- Maskapai Navbar -->
                            <a href="{{ route('maskapai.dashboard') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Home</a>
                            <a href="{{ route('maskapai.flights') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Penerbangan</a>
                            <a href="{{ route('maskapai.airports') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Bandara</a>
                            <a href="{{ route('maskapai.users') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Daftar Akun</a>
                            <a href="{{ route('maskapai.history') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">History</a>
                        @else
                            <!-- User Navbar -->
                            <a href="{{ route('user.dashboard') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Home</a>
                            <a href="{{ route('user.search') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Search</a>
                            <a href="{{ route('user.checkout.list') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">Checkout</a>
                            <a href="{{ route('user.history') }}" class="text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition font-medium">History</a>
                        @endif
                        
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center space-x-2 text-slate-600 hover:text-slate-900 px-3 py-2 rounded-lg hover:bg-slate-100 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ auth()->user()->name }}</span>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-slate-600 hover:bg-slate-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900 px-4 py-2 rounded-lg hover:bg-slate-100 transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-slate-700 text-white px-4 py-2 rounded-lg hover:bg-slate-800 transition btn-3d">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-2">
                @auth
                    @if(auth()->user()->isAdmin())
                        <!-- Admin Mobile Menu -->
                        <a href="{{ route('admin.dashboard') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Home</a>
                        <a href="{{ route('admin.flights') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Penerbangan</a>
                        <a href="{{ route('admin.airports') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Bandara</a>
                        <a href="{{ route('admin.users') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Daftar Akun</a>
                        <a href="{{ route('admin.bookings') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Confirmation</a>
                        <a href="{{ route('admin.history') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">History</a>
                    @elseif(auth()->user()->isMaskapai())
                        <!-- Maskapai Mobile Menu -->
                        <a href="{{ route('maskapai.dashboard') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Home</a>
                        <a href="{{ route('maskapai.flights') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Penerbangan</a>
                        <a href="{{ route('maskapai.airports') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Bandara</a>
                        <a href="{{ route('maskapai.users') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Daftar Akun</a>
                        <a href="{{ route('maskapai.history') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">History</a>
                    @else
                        <!-- User Mobile Menu -->
                        <a href="{{ route('user.dashboard') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Home</a>
                        <a href="{{ route('user.search') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Transaksi</a>
                        <a href="{{ route('user.checkout.list') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">Checkout</a>
                        <a href="{{ route('user.history') }}" class="block text-slate-600 hover:text-slate-900 py-2 font-medium">History</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left text-slate-600 hover:text-slate-900 py-2">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-slate-600 hover:text-slate-900 py-2">Login</a>
                    <a href="{{ route('register') }}" class="block bg-slate-700 text-white px-4 py-2 rounded-lg text-center">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16 min-h-screen">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg fade-in-up" role="alert">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg fade-in-up" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-800 text-slate-300 py-8 mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p>&copy; {{ date('Y') }} SkyWings. All rights reserved.</p>
                <p class="text-sm text-slate-400 mt-2">Terbang dengan nyaman dan aman bersama kami</p>
            </div>
        </div>
    </footer>
</body>
</html>
