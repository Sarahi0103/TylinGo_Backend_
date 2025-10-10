<!DOCTYPE html>
<html lang="es-MX" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TylingoShop Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#00BFFF',
                        secondary: '#0080FF',
                        dark: '#0a192f',
                        darker: '#020617',
                        unsc: '#00BFFF',
                        'unsc-dark': '#003366',
                        'glass-bg': 'rgba(10, 25, 47, 0.5)'
                    },
                    fontFamily: {
                        'orbitron': ['"Orbitron"', 'monospace'],
                        'sans': ['"Orbitron"', 'sans-serif']
                    },
                    boxShadow: {
                        'unsc': '0 0 20px rgba(0, 191, 255, 0.5)',
                        'unsc-strong': '0 0 30px rgba(0, 191, 255, 0.8)'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            background-color: #000;
            color: #fff;
        }

        /* Fondo estelar */
        #starfield {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s linear infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(0.9); }
            50% { opacity: 1; transform: scale(1.1); }
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(10, 25, 47, 0.6);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3), 0 0 20px rgba(0, 191, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 191, 255, 0.3);
        }

        .glass-sidebar {
            background: rgba(0, 25, 47, 0.8);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-right: 1px solid rgba(0, 191, 255, 0.3);
        }

        /* Efectos hover */
        .unsc-hover:hover {
            box-shadow: 0 0 25px rgba(0, 191, 255, 0.8);
            border-color: #00BFFF;
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        /* Botones */
        .btn-unsc {
            background: linear-gradient(45deg, #00BFFF, #0080FF);
            border: 1px solid #00BFFF;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-unsc:hover {
            background: linear-gradient(45deg, #0080FF, #0066CC);
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.8);
            transform: translateY(-1px);
        }

        /* Headers */
        .unsc-title {
            background: linear-gradient(45deg, #00BFFF, #0080FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 25, 47, 0.3);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, #00BFFF, #0080FF);
            border-radius: 4px;
        }

        /* Badges rareza */
        .badge-comun { background-color: #6c757d; }
        .badge-raro { background-color: #0dcaf0; }
        .badge-epico { background-color: #6f42c1; }
        .badge-legendario { background-color: #ffc107; color: #000; }
    </style>
    @stack('styles')
</head>
<body class="bg-black text-gray-200 font-orbitron min-h-screen">
    <!-- Fondo estelar -->
    <div id="starfield"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 glass-sidebar fixed h-screen overflow-y-auto">
            <div class="p-6 border-b border-unsc/30">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 glass-card flex items-center justify-center">
                        <i data-feather="zap" class="text-unsc w-6 h-6"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold unsc-title">GAME SHOP</h1>
                        <p class="text-xs text-blue-300 uppercase tracking-wider">Panel Admin</p>
                    </div>
                </div>
            </div>

            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-200 hover:bg-unsc/20 hover:text-unsc transition {{ request()->routeIs('admin.dashboard') ? 'bg-unsc/20 text-unsc' : '' }}">
                            <i data-feather="activity" class="w-5 h-5"></i>
                            <span class="font-bold uppercase text-sm">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.personajes.index') }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-200 hover:bg-unsc/20 hover:text-unsc transition {{ request()->routeIs('admin.personajes.*') ? 'bg-unsc/20 text-unsc' : '' }}">
                            <i data-feather="user" class="w-5 h-5"></i>
                            <span class="font-bold uppercase text-sm">Personajes</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.monedas.index') }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-200 hover:bg-unsc/20 hover:text-unsc transition {{ request()->routeIs('admin.monedas.*') ? 'bg-unsc/20 text-unsc' : '' }}">
                            <i data-feather="dollar-sign" class="w-5 h-5"></i>
                            <span class="font-bold uppercase text-sm">Monedas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.skins.index') }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-200 hover:bg-unsc/20 hover:text-unsc transition {{ request()->routeIs('admin.skins.*') ? 'bg-unsc/20 text-unsc' : '' }}">
                            <i data-feather="star" class="w-5 h-5"></i>
                            <span class="font-bold uppercase text-sm">Skins</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.avatares.index') }}" 
                           class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-200 hover:bg-unsc/20 hover:text-unsc transition {{ request()->routeIs('admin.avatares.*') ? 'bg-unsc/20 text-unsc' : '' }}">
                            <i data-feather="smile" class="w-5 h-5"></i>
                            <span class="font-bold uppercase text-sm">Avatares</span>
                        </a>
                    </li>
                </ul>

                <!-- User Info & Logout -->
                <div class="p-4 border-t border-unsc/30 mt-auto">
                    <div class="glass-card p-4 rounded-lg">
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-unsc to-secondary flex items-center justify-center">
                                <i data-feather="shield" class="w-5 h-5 text-white"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-blue-100 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-blue-400 uppercase">Administrador</p>
                            </div>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-2 bg-red-600/20 hover:bg-red-600/30 border border-red-500/50 rounded-lg text-red-300 hover:text-red-200 transition">
                                <i data-feather="log-out" class="w-4 h-4"></i>
                                <span class="font-bold uppercase text-xs">Cerrar Sesión</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            @if(session('success'))
                <div class="glass-card border-l-4 border-green-500 p-4 mb-6">
                    <div class="flex items-center">
                        <i data-feather="check-circle" class="text-green-500 w-5 h-5 mr-3"></i>
                        <p class="text-green-300">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="glass-card border-l-4 border-red-500 p-4 mb-6">
                    <div class="flex items-center">
                        <i data-feather="alert-circle" class="text-red-500 w-5 h-5 mr-3"></i>
                        <p class="text-red-300">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Fondo estelar
        function createStarfield() {
            const starfield = document.getElementById('starfield');
            const starCount = 80;
            
            for (let i = 0; i < starCount; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.width = Math.random() * 3 + 'px';
                star.style.height = star.style.width;
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                starfield.appendChild(star);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            createStarfield();
            feather.replace();
        });
    </script>
    @stack('scripts')
</body>
</html>
