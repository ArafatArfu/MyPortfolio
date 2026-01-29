<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="#" class="text-2xl font-bold gradient-text">
                @if(isset($profile) && $profile)
                    {{ $profile->name }}
                @else
                    Arafatul
                @endif
            </a>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="nav-link text-gray-700 hover:text-purple-600">Home</a>
                <a href="#about" class="nav-link text-gray-700 hover:text-purple-600">About</a>
                <a href="#skills" class="nav-link text-gray-700 hover:text-purple-600">Skills</a>
                <a href="#projects" class="nav-link text-gray-700 hover:text-purple-600">Projects</a>
                <a href="#education" class="nav-link text-gray-700 hover:text-purple-600">Education</a>
                <a href="#training" class="nav-link text-gray-700 hover:text-purple-600">Training</a>
                <a href="#contact" class="nav-link text-gray-700 hover:text-purple-600">Contact</a>
            </div>
            <div class="flex items-center space-x-4">
                @auth
                    <div class="relative group">
                        <button class="gradient-bg text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition flex items-center">
                            <i class="fas fa-user mr-2"></i>
                            <span class="truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform scale-95 group-hover:scale-100 z-50">
                            <div class="p-3 border-b border-gray-100">
                                <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 rounded-lg">
                                    <i class="fas fa-tachometer-alt mr-2 text-purple-600"></i>Dashboard
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <button onclick="window.location.href='{{ route('login') }}'" class="gradient-bg text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </button>
                @endauth
                <button class="md:hidden text-gray-700" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
        <div class="px-4 py-3 space-y-2">
            <a href="#home" class="block py-2 text-gray-700">Home</a>
            <a href="#about" class="block py-2 text-gray-700">About</a>
            <a href="#skills" class="block py-2 text-gray-700">Skills</a>
            <a href="#projects" class="block py-2 text-gray-700">Projects</a>
            <a href="#education" class="block py-2 text-gray-700">Education</a>
            <a href="#training" class="block py-2 text-gray-700">Training</a>
            <a href="#contact" class="block py-2 text-gray-700">Contact</a>
            @auth
                <div class="border-t pt-3 mt-3">
                    <p class="text-sm font-medium text-gray-800 mb-2">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 mb-2">{{ auth()->user()->email }}</p>
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-purple-600">
                        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block py-2 text-red-600 w-full text-left">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-purple-600">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            @endauth
        </div>
    </div>
</nav>
