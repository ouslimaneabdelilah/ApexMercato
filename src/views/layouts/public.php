<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Apex Management' ?> | eSport Management Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            font-family: 'Outfit', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        @keyframes fadeInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        @keyframes scaleIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
        .animate-fade-in-down {
            animation: fadeInDown 0.5s ease-out;
        }
        .animate-scale-in {
            animation: scaleIn 0.4s ease-out;
        }
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            transition: transform 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after {
            transform: translateX(-50%) scaleX(1);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.5);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(99, 102, 241, 0.2);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="h-full bg-slate-50">
    <!-- Navigation -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 animate-fade-in-down">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300">
                        <i data-lucide="zap" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">Apex Management</h1>
                        <p class="text-xs text-slate-500 font-mono">eSport Excellence</p>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="nav-link active text-sm font-semibold text-indigo-600 py-2">Home</a>
                    <a href="/joueurs" class="nav-link text-sm font-semibold text-slate-600 hover:text-indigo-600 py-2">Players</a>
                    <a href="/equipes" class="nav-link text-sm font-semibold text-slate-600 hover:text-indigo-600 py-2">Teams</a>
                    <a href="/transferts/history" class="nav-link text-sm font-semibold text-slate-600 hover:text-indigo-600 py-2">Transfers</a>
                    <a href="/search" class="nav-link text-sm font-semibold text-slate-600 hover:text-indigo-600 py-2">Search</a>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Search Icon (Mobile) -->
                    <button class="md:hidden p-2 hover:bg-slate-100 rounded-xl transition-all duration-300">
                        <i data-lucide="search" class="w-5 h-5 text-slate-600"></i>
                    </button>

                    <!-- Login Button -->
                    <a href="/auth/login" class="hidden sm:flex items-center space-x-2 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 rounded-xl transition-all duration-300">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Login</span>
                    </a>

                    <!-- Sign Up Button -->
                    <a href="/auth/register" class="hidden sm:flex items-center space-x-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 transition-all duration-300 shadow-sm hover:shadow-lg">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Sign Up</span>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button id="mobileMenuToggle" class="md:hidden p-2 hover:bg-slate-100 rounded-xl transition-all duration-300">
                        <i data-lucide="menu" class="w-5 h-5 text-slate-600"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white">
            <div class="px-6 py-4 space-y-3">
                <a href="/" class="block py-2 text-sm font-semibold text-indigo-600">Home</a>
                <a href="/joueurs" class="block py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600">Players</a>
                <a href="/equipes" class="block py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600">Teams</a>
                <a href="/transferts/history" class="block py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600">Transfers</a>
                <a href="/search" class="block py-2 text-sm font-semibold text-slate-600 hover:text-indigo-600">Search</a>
                <div class="pt-3 border-t border-slate-200 space-y-2">
                    <a href="/auth/login" class="block py-2 text-sm font-medium text-slate-700">Login</a>
                    <a href="/auth/register" class="block py-2 px-4 bg-indigo-600 text-white text-sm font-medium rounded-xl text-center">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="animate-scale-in">
        <?php include $content; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <h2 class="text-xl font-bold">Apex Management</h2>
                    </div>
                    <p class="text-slate-400 mb-4 max-w-md">The premier eSport management platform connecting players, teams, and agencies worldwide.</p>
                    <div class="flex space-x-3">
                        <button class="w-10 h-10 bg-slate-800 hover:bg-indigo-600 rounded-xl flex items-center justify-center transition-all duration-300">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </button>
                        <button class="w-10 h-10 bg-slate-800 hover:bg-indigo-600 rounded-xl flex items-center justify-center transition-all duration-300">
                            <i data-lucide="linkedin" class="w-5 h-5"></i>
                        </button>
                        <button class="w-10 h-10 bg-slate-800 hover:bg-indigo-600 rounded-xl flex items-center justify-center transition-all duration-300">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider mb-4">Platform</h3>
                    <ul class="space-y-2">
                        <li><a href="/joueurs" class="text-slate-400 hover:text-white transition-colors">Players</a></li>
                        <li><a href="/equipes" class="text-slate-400 hover:text-white transition-colors">Teams</a></li>
                        <li><a href="/transferts/history" class="text-slate-400 hover:text-white transition-colors">Transfers</a></li>
                        <li><a href="/search" class="text-slate-400 hover:text-white transition-colors">Search</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 mt-8 pt-8 text-center">
                <p class="text-slate-400 text-sm font-mono">&copy; 2026 Apex Management. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuToggle?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>