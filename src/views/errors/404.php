<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Apex Management</title>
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
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body class="h-full bg-slate-50">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="max-w-2xl w-full text-center animate-fade-in">
            <!-- Animated 404 -->
            <div class="mb-12 animate-float">
                <div class="inline-flex items-center justify-center space-x-4">
                    <div class="w-32 h-32 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl flex items-center justify-center">
                        <span class="text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-br from-indigo-600 to-purple-600">4</span>
                    </div>
                    <div class="w-32 h-32 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center">
                        <i data-lucide="search-x" class="w-16 h-16 text-purple-600"></i>
                    </div>
                    <div class="w-32 h-32 bg-gradient-to-br from-pink-100 to-rose-100 rounded-3xl flex items-center justify-center">
                        <span class="text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-br from-pink-600 to-rose-600">4</span>
                    </div>
                </div>
            </div>

            <!-- Error Message -->
            <div class="mb-8">
                <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4">
                    Oops! Page Not Found
                </h1>
                <p class="text-xl text-slate-600 mb-2">
                    The page you're looking for doesn't exist or has been moved.
                </p>
                <p class="text-sm text-slate-500 font-mono">
                    Error Code: 404 | NOT_FOUND
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="/" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
                    <i data-lucide="home" class="w-5 h-5"></i>
                    <span>Go Home</span>
                </a>
                <button onclick="history.back()" class="px-8 py-4 bg-white text-slate-700 border-2 border-slate-200 rounded-xl font-bold hover:bg-slate-50 transition-all duration-300 flex items-center justify-center space-x-2">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                    <span>Go Back</span>
                </button>
            </div>

            <!-- Helpful Links -->
            <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900 mb-6">Maybe you were looking for:</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="/admin/joueurs" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-indigo-50 rounded-xl transition-all duration-300 group">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-600 transition-colors">
                            <i data-lucide="users" class="w-5 h-5 text-indigo-600 group-hover:text-white"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Players</p>
                            <p class="text-xs text-slate-500">Browse all players</p>
                        </div>
                    </a>

                    <a href="/equipes" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-emerald-50 rounded-xl transition-all duration-300 group">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-600 transition-colors">
                            <i data-lucide="shield" class="w-5 h-5 text-emerald-600 group-hover:text-white"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Teams</p>
                            <p class="text-xs text-slate-500">Explore teams</p>
                        </div>
                    </a>

                    <a href="/search" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-purple-50 rounded-xl transition-all duration-300 group">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition-colors">
                            <i data-lucide="search" class="w-5 h-5 text-purple-600 group-hover:text-white"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Search</p>
                            <p class="text-xs text-slate-500">Find anything</p>
                        </div>
                    </a>

                    <a href="/auth/login" class="flex items-center space-x-3 p-4 bg-slate-50 hover:bg-amber-50 rounded-xl transition-all duration-300 group">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center group-hover:bg-amber-600 transition-colors">
                            <i data-lucide="log-in" class="w-5 h-5 text-amber-600 group-hover:text-white"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Login</p>
                            <p class="text-xs text-slate-500">Access your account</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Support -->
            <div class="mt-8">
                <p class="text-sm text-slate-600">
                    Still need help? 
                    <a href="/support" class="font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                        Contact Support
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>