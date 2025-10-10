<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TylingoShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #00BFFF;
            --secondary: #0080FF;
            --accent: #00FFF5;
            --dark: #0a192f;
            --darker: #020c1b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Orbitron', sans-serif;
            background: var(--darker);
            color: #E6F1FF;
            overflow: hidden;
            min-height: 100vh;
        }

        /* Starfield Background */
        #starfield {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }

        .glass-card {
            background: rgba(10, 25, 47, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 191, 255, 0.3);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 191, 255, 0.1);
        }

        .tech-title {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--primary);
            text-shadow: 0 0 20px rgba(0, 191, 255, 0.5);
        }

        .btn-primary-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.3);
        }

        .btn-primary-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 191, 255, 0.6);
        }
    </style>
</head>
<body>
    <!-- Starfield Background -->
    <div id="starfield"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="glass-card">
                <!-- Logo/Header -->
                <div class="text-center mb-8">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <i data-feather="shield" class="w-10 h-10 text-white"></i>
                    </div>
                    <h1 class="text-3xl font-bold tech-title mb-2">TYLINGO ADMIN</h1>
                    <p class="text-blue-400 uppercase text-xs tracking-wider">Panel de Administración</p>
                </div>

                <!-- Errores -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-900/30 border border-red-500 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <i data-feather="alert-circle" class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p class="text-red-300 text-sm">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Success Message -->
                @if (session('success'))
                    <div class="mb-6 bg-green-900/30 border border-green-500 rounded-lg p-4">
                        <div class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5"></i>
                            <p class="text-green-300 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                            <div class="flex items-center space-x-2">
                                <i data-feather="user" class="w-4 h-4"></i>
                                <span>Correo Electrónico</span>
                            </div>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('email') border-red-500 @enderror" 
                               placeholder="admin@tylingo.com"
                               required
                               autofocus>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-blue-300 uppercase text-xs font-bold tracking-wider mb-2">
                            <div class="flex items-center space-x-2">
                                <i data-feather="lock" class="w-4 h-4"></i>
                                <span>Contraseña</span>
                            </div>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="w-full bg-gray-900/50 border-2 border-cyan-500/30 rounded-lg px-4 py-3 text-blue-100 placeholder-gray-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400/20 transition @error('password') border-red-500 @enderror" 
                               placeholder="••••••••"
                               required>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" 
                                   name="remember" 
                                   class="w-4 h-4 text-cyan-500 bg-gray-900 border-cyan-500/30 rounded focus:ring-cyan-400">
                            <span class="text-blue-300 text-sm">Recordarme</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full btn-primary-theme px-6 py-4 rounded-lg flex items-center justify-center space-x-3">
                        <i data-feather="log-in" class="w-5 h-5"></i>
                        <span class="font-bold">ACCEDER AL SISTEMA</span>
                    </button>
                </form>

                <!-- Footer -->
                <div class="mt-8 pt-6 border-t border-cyan-500/30 text-center">
                    <p class="text-gray-500 text-xs uppercase tracking-wider">
                        Sistema protegido • Sanctum Auth
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Generate starfield
        const starfield = document.getElementById('starfield');
        for (let i = 0; i < 200; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.animationDelay = Math.random() * 3 + 's';
            starfield.appendChild(star);
        }

        // Initialize Feather Icons
        feather.replace();
    </script>
</body>
</html>
