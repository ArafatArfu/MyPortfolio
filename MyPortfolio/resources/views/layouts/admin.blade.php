<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar-link:hover { background: rgba(255,255,255,0.1); }
        .sidebar-link.active { background: rgba(255,255,255,0.2); }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="fixed left-0 top-0 h-full w-64 gradient-bg text-white z-40 flex flex-col">
            <div class="p-6 border-b border-white/20">
                <h2 class="text-2xl font-bold">Portfolio Admin</h2>
                @auth
                <div class="flex items-center mt-4 pt-4 border-t border-white/20">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-circle text-white text-xl"></i>
                    </div>
                    <div class="ml-3 flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/70 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                @endauth
            </div>
            <nav class="flex-1 mt-6 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home mr-3"></i>Dashboard
                </a>
                <a href="{{ route('admin.profile') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                    <i class="fas fa-user mr-3"></i>Profile
                </a>
                <a href="{{ route('admin.skills.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                    <i class="fas fa-code mr-3"></i>Skills
                </a>
                <a href="{{ route('admin.projects.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="fas fa-project-diagram mr-3"></i>Projects
                </a>
                <a href="{{ route('admin.education.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap mr-3"></i>Education
                </a>
                <a href="{{ route('admin.experience.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.experience.*') ? 'active' : '' }}">
                    <i class="fas fa-briefcase mr-3"></i>Experience
                </a>
                <a href="{{ route('admin.training.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.training.*') ? 'active' : '' }}">
                    <i class="fas fa-certificate mr-3"></i>Training
                </a>
                <a href="{{ route('admin.messages') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                    <i class="fas fa-envelope mr-3"></i>Messages
                    @php
                        $unreadCount = \App\Models\ContactMessage::unread()->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-2">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.social-links.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
                    <i class="fas fa-share-alt mr-3"></i>Social Links
                </a>
                <a href="{{ route('admin.users.index') }}" class="sidebar-link block px-6 py-3 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users mr-3"></i>User Management
                </a>
                <a href="{{ route('home') }}" target="_blank" class="sidebar-link block px-6 py-3">
                    <i class="fas fa-external-link-alt mr-3"></i>View Site
                </a>
            </nav>
            
            <!-- Logout Button -->
            @auth
            <div class="p-4 border-t border-white/20">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-white/10 hover:bg-white/20 text-white py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
            @endauth
        </aside>

        <!-- Main Content -->
        <main class="ml-64 flex-1 p-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
