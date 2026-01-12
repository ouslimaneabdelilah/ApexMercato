<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Journalist' ?> | Apex Management</title>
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
        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes fadeInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .animate-slide-in {
            animation: slideInLeft 0.3s ease-out;
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.4s ease-out;
        }
        .backdrop-blur-glass {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.9);
        }
        .nav-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-item:hover {
            transform: translateX(4px);
        }
        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(248,250,252,0.9) 100%);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -10px rgba(79, 70, 229, 0.2);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="h-full bg-slate-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-slate-900 text-white flex-shrink-0 animate-slide-in relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
            </div>
            
            <div class="flex flex-col h-full relative z-10">
                <!-- Logo -->
                <div class="px-6 py-6 border-b border-slate-800">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="zap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold tracking-tight">Apex</h1>
                            <p class="text-xs text-slate-400 font-mono">JOURNALIST HUB</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 overflow-y-auto no-scrollbar">
                    <div class="space-y-1">
                        <a href="/journalist/dashboard" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/journalist/dashboard') !== false ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>
                        
                        <!-- Analysis Section -->
                        <div class="pt-4">
                            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Analysis</p>
                            <a href="/journalist/mercato-advanced" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/journalist/mercato-advanced') !== false ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                                <i data-lucide="trending-up" class="w-5 h-5"></i>
                                <span class="font-medium">Mercato Deep-Dive</span>
                            </a>
                            <a href="/journalist/comparison-tool" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/journalist/comparison-tool') !== false ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                                <i data-lucide="git-compare" class="w-5 h-5"></i>
                                <span class="font-medium">Comparison Tool</span>
                            </a>
                        </div>

                        <!-- Intelligence Section -->
                        <div class="pt-4">
                            <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Intelligence</p>
                            <a href="/journalist/private-news" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/journalist/private-news') !== false ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                                <i data-lucide="newspaper" class="w-5 h-5"></i>
                                <span class="font-medium">Private News</span>
                            </a>
                            <a href="/journalist/export" class="nav-item flex items-center space-x-3 px-4 py-3 rounded-xl <?= strpos($_SERVER['REQUEST_URI'] ?? '', '/journalist/export') !== false ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' ?>">
                                <i data-lucide="download" class="w-5 h-5"></i>
                                <span class="font-medium">Data Export</span>
                            </a>
                        </div>
                    </div>
                </nav>

                <!-- User Profile -->
                <div class="px-4 py-4 border-t border-slate-800">
                    <a href="/logout">
                        <div class="flex items-center space-x-3 px-3 py-2 rounded-xl hover:bg-slate-800 transition-all duration-300 cursor-pointer">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-sm font-bold">
                                JM
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold truncate">Journalist</p>
                                <p class="text-xs text-slate-400">press@apex.com</p>
                            </div>
                            <i data-lucide="log-out" class="w-4 h-4 text-slate-400 hover:text-white transition-colors"></i>
                        </div>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white border-b border-slate-200 backdrop-blur-glass sticky top-0 z-30">
                <div class="px-8 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <button id="sidebarToggle" class="lg:hidden p-2 hover:bg-slate-100 rounded-lg transition-all duration-300">
                                <i data-lucide="menu" class="w-5 h-5 text-slate-600"></i>
                            </button>
                            <div>
                                <h2 class="text-2xl font-bold text-slate-900"><?= $pageTitle ?? 'Dashboard' ?></h2>
                                <p class="text-sm text-slate-500 font-mono"><?= $subtitle ?? 'Real-time eSport data insights' ?></p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <!-- Search -->
                            <div class="relative hidden md:block">
                                <input type="text" placeholder="Search intel database..." class="w-64 pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            </div>

                            <!-- Notifications -->
                            <button class="relative p-2 hover:bg-slate-100 rounded-xl transition-all duration-300 group">
                                <i data-lucide="bell" class="w-5 h-5 text-slate-600 group-hover:text-indigo-600"></i>
                                <span class="absolute top-1 right-1 w-2 h-2 bg-rose-500 rounded-full animate-pulse"></span>
                            </button>

                            <!-- Profile -->
                            <button class="flex items-center space-x-2 p-2 hover:bg-slate-100 rounded-xl transition-all duration-300">
                                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-xs font-bold text-white">
                                    JM
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-8 no-scrollbar bg-slate-50">
                <div class="max-w-7xl mx-auto animate-fade-in-up">
                    <?php include $content; ?>
                </div>
            </main>
        </div>
    </div>

    <script>
        lucide.createIcons();
        
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
    </script>
</body>
</html>