<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel - Algebra IIBS')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .sidebar-item {
            transition: all 0.3s ease;
        }
        
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #60a5fa;
        }
        
        .table-row-hover:hover {
            background: #f0f9ff;
            cursor: pointer;
        }
        
        .table-row-hover.selected {
            background: #dbeafe;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.1);
        }
        
        .pagination-btn {
            transition: all 0.2s ease;
        }
        
        .pagination-btn:hover:not(.active) {
            background: #f3f4f6;
            transform: translateY(-2px);
        }
        
        .pagination-btn.active {
            background: #3b82f6;
            color: white;
        }
    </style>
</head>

<body class="bg-gray-50 h-screen overflow-hidden">
    <div class="flex h-full">
        <!-- Sidebar -->
        <div class="w-64 bg-gradient-to-b from-blue-700 to-blue-900 text-white flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b border-blue-600">
                <div class="flex items-center gap-3">
                    <i class="fas fa-graduation-cap text-3xl text-blue-300"></i>
                    <div>
                        <h2 class="text-xl font-bold">Algebra</h2>
                        <p class="text-xs text-blue-300">IIBS Admin</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.registrations.index') }}" 
                           class="sidebar-item {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }} 
                                  flex items-center gap-3 p-3 rounded-lg text-white">
                            <i class="fas fa-users w-5"></i>
                            <span>Pendaftaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-lg text-white">
                            <i class="fas fa-chart-bar w-5"></i>
                            <span>Statistik</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-lg text-white">
                            <i class="fas fa-user-graduate w-5"></i>
                            <span>Santri</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-lg text-white">
                            <i class="fas fa-users-cog w-5"></i>
                            <span>Pengguna</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-lg text-white">
                            <i class="fas fa-cog w-5"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Bottom Section -->
            <div class="p-4 border-t border-blue-600">
                <div class="flex justify-around text-blue-300">
                    <a href="#" class="hover:text-white transition-colors">
                        <i class="fab fa-facebook text-lg"></i>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <i class="fab fa-google text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                        <span class="text-sm text-gray-500">@yield('page-subtitle')</span>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <!-- Search -->
                        <div class="relative">
                            <input type="text" placeholder="Search..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <!-- Date Range (if needed) -->
                        @if(request()->routeIs('admin.registrations.index'))
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-calendar"></i>
                            <span>{{ now()->format('d M Y') }}</span>
                        </div>
                        @endif
                        
                        <!-- User Profile -->
                        <div class="relative">
                            <button class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 overflow-auto bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
