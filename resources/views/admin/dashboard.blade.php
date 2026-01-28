<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - EduPlan</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #4F46E5;
            --primary-dark: #4338CA;
            --primary-light: #EEF2FF;
            --secondary: #10B981;
            --dark: #1F2937;
            --light: #F9FAFB;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            max-width: 100vw;
        }

        .card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: #6b7280;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nav-link:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .nav-link.active {
            background-color: #eef2ff;
            color: var(--primary);
        }

        .main-content {
            position: fixed;
            top: 4rem;
            left: 0;
            right: 0;
            bottom: 0;
            padding-top: 1rem;
            padding-bottom: 2rem;
            padding-left: 1rem;
            padding-right: 1rem;
            width: 100%;
            margin-left: 0;
            max-width: 100vw;
            overflow-x: hidden;
            overflow-y: auto;
            height: calc(100vh - 4rem);
        }

        @media (min-width: 1024px) {
            .main-content {
                left: 16rem;
                top: 4rem;
                padding-top: 2rem;
                padding-left: 2rem;
                padding-right: 2rem;
                width: calc(100vw - 16rem);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        .animate-fade-out {
            animation: fadeOut 0.3s ease-out;
        }
    </style>
</head>
<body>
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="fixed top-4 right-4 z-50 max-w-md animate-fade-in" id="flash-message">
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 flex items-start gap-3 shadow-lg">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 z-50 max-w-md animate-fade-in" id="flash-message">
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 flex items-start gap-3 shadow-lg">
                <svg class="w-6 h-6 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 flex flex-col z-50 transform transition-transform duration-300 ease-in-out lg:translate-x-0 -translate-x-full" id="sidebar">
        <!-- Logo -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/kemdiktisaintek-logo.svg') }}" alt="Logo Kemdikbudristek" class="h-10 w-auto">
                <div>
                    <h1 class="font-bold text-gray-900">EduPlan</h1>
                    <p class="text-xs text-gray-500">Admin Panel</p>
                </div>
            </div>
            <button id="closeSidebar" class="lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                <i class="fas fa-home w-5 text-center"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Kelola Pengguna</span>
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-cog w-5 text-center"></i>
                <span>Pengaturan</span>
            </a>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-gray-100 mt-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-semibold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin logout?')" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile header -->
    <header class="fixed top-0 right-0 left-0 bg-white border-b border-gray-200 z-40 lg:left-64 transition-all duration-300">
        <div class="flex items-center justify-between h-16 px-4 lg:px-6">
            <div class="flex items-center gap-4">
                <button id="openSidebar" class="text-gray-600 hover:text-gray-900 focus:outline-none lg:hidden">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h1 class="text-lg font-bold text-gray-900 hidden lg:block">Dashboard Admin</h1>
            </div>

            <div class="flex-1 flex justify-end items-center gap-4">
                <div class="flex items-center gap-2">
                    <button class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition-colors focus:outline-none">
                        <i class="fas fa-bell"></i>
                    </button>

                    <div class="hidden lg:block h-8 w-px bg-gray-200 mx-1"></div>

                    <div class="lg:hidden">
                        <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center font-semibold text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="max-w-7xl mx-auto">
            <!-- Welcome Section -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">
                            Halo, {{ Auth::user()->name }} 👋
                        </h1>
                        <p class="text-sm text-gray-500">
                            Kelola sistem EduPlan dengan mudah dari panel admin
                        </p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-red-50 rounded-lg">
                        <i class="fas fa-shield-alt text-red-600 text-xs"></i>
                        <span class="text-xs font-medium text-red-700">Admin</span>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Total Users Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-blue-300 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500 mb-0.5">Total Pengguna</p>
                            <p class="text-xl font-bold text-gray-900">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>

                <!-- Admin Users Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-red-300 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-shield text-red-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500 mb-0.5">Administrator</p>
                            <p class="text-xl font-bold text-gray-900">{{ $adminUsers }}</p>
                        </div>
                    </div>
                </div>

                <!-- Regular Users Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 hover:border-green-300 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-graduate text-green-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500 mb-0.5">Pengguna Biasa</p>
                            <p class="text-xl font-bold text-gray-900">{{ $regularUsers }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
                <a href="#" class="group bg-white border border-gray-200 rounded-lg p-4 hover:border-purple-300 hover:bg-purple-50/30 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-purple-50 rounded-lg flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                            <i class="fas fa-user-cog text-purple-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900 mb-0.5">Profil Admin</h3>
                            <p class="text-xs text-gray-500">Edit profil Anda</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-400 text-xs group-hover:text-purple-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>

                <a href="#" class="group bg-white border border-gray-200 rounded-lg p-4 hover:border-green-300 hover:bg-green-50/30 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-green-50 rounded-lg flex items-center justify-center group-hover:bg-green-100 transition-colors">
                            <i class="fas fa-cogs text-green-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900 mb-0.5">Pengaturan Sistem</h3>
                            <p class="text-xs text-gray-500">Konfigurasi sistem</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-400 text-xs group-hover:text-green-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>

                <a href="#" class="group bg-white border border-gray-200 rounded-lg p-4 hover:border-orange-300 hover:bg-orange-50/30 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center group-hover:bg-orange-100 transition-colors">
                            <i class="fas fa-chart-line text-orange-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900 mb-0.5">Laporan & Analisis</h3>
                            <p class="text-xs text-gray-500">Lihat statistik</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-400 text-xs group-hover:text-orange-600 group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>
            </div>

            <!-- User Management Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Manajemen Pengguna</h2>
                                <p class="text-xs text-gray-500 mt-0.5">Daftar pengguna terdaftar di sistem</p>
                            </div>
                        </div>
                        <a href="{{ route('admin.users') }}" class="text-sm text-primary hover:text-primary-dark font-medium">
                            Lihat Semua <i class="fas fa-arrow-right ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($users->take(5) as $index => $user)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 flex-shrink-0 bg-{{ $user->role == 'admin' ? 'red' : 'blue' }}-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user text-{{ $user->role == 'admin' ? 'red' : 'blue' }}-600 text-sm"></i>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($user->role == 'admin')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-red-50 text-red-700">
                                                <i class="fas fa-shield-alt text-xs"></i> Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-green-50 text-green-700">
                                                <i class="fas fa-user text-xs"></i> User
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                                        <p class="text-sm text-gray-500">Belum ada pengguna terdaftar</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss flash messages after 3 seconds
            const flashMessage = document.getElementById('flash-message');
            if (flashMessage) {
                setTimeout(function() {
                    flashMessage.classList.remove('animate-fade-in');
                    flashMessage.classList.add('animate-fade-out');
                    setTimeout(function() {
                        flashMessage.remove();
                    }, 300);
                }, 3000);
            }

            // Mobile Sidebar Toggle
            const sidebar = document.getElementById('sidebar');
            const openBtn = document.getElementById('openSidebar');
            const closeBtn = document.getElementById('closeSidebar');

            if (openBtn) {
                openBtn.addEventListener('click', () => {
                    sidebar.classList.remove('-translate-x-full');
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth < 1024) {
                    if (!sidebar.contains(e.target) && !openBtn.contains(e.target)) {
                        sidebar.classList.add('-translate-x-full');
                    }
                }
            });
        });
    </script>
</body>
</html>
