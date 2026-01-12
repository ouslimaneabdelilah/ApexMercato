<!-- Public Home Page -->
<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 py-20">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-white">
                <div class="inline-flex items-center space-x-2 px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full mb-6">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-semibold">Live eSport Management Platform</span>
                </div>
                
                <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Elevate Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 to-yellow-200">eSport Career</span>
                </h1>
                
                <p class="text-xl text-indigo-100 mb-8 leading-relaxed">
                    Connect with top-tier teams, discover talented players, and manage your eSport journey with Apex Management - the industry's leading platform trusted by professionals worldwide.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/auth/register" class="px-8 py-4 bg-white text-indigo-600 rounded-xl font-bold text-lg hover:bg-indigo-50 transition-all duration-300 shadow-2xl hover:shadow-3xl text-center">
                        Get Started Free
                    </a>
                    <a href="/joueurs" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white border-2 border-white/20 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300 text-center">
                        Browse Players
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12 pt-12 border-t border-white/20">
                    <div>
                        <p class="text-3xl font-bold mb-1">500+</p>
                        <p class="text-indigo-100 text-sm">Pro Players</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold mb-1">120+</p>
                        <p class="text-indigo-100 text-sm">Elite Teams</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold mb-1">$50M+</p>
                        <p class="text-indigo-100 text-sm">Total Value</p>
                    </div>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="relative">
                    <!-- Floating Cards -->
                    <div class="absolute top-0 right-0 glass-card rounded-2xl p-4 shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold">
                                JD
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">John Doe</p>
                                <p class="text-xs text-slate-500">Pro Player</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 glass-card rounded-2xl p-4 shadow-2xl transform -rotate-3 hover:-rotate-6 transition-transform duration-300">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center">
                                <i data-lucide="trophy" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-900">VCT Winner</p>
                                <p class="text-xs text-slate-500">2025 Champion</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full h-96 bg-white/10 backdrop-blur-sm rounded-3xl border border-white/20 flex items-center justify-center">
                        <i data-lucide="zap" class="w-32 h-32 text-white/50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Players Section -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Featured Players</h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">Discover the most talented eSport professionals on our platform</p>
        </div>

        <!-- Search Bar -->
        <div class="max-w-3xl mx-auto mb-12">
            <div class="relative">
                <input type="text" placeholder="Search players by name, game, or position..." class="w-full px-6 py-5 bg-white border-2 border-slate-200 rounded-2xl text-lg focus:outline-none focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 shadow-sm">
                <button class="absolute right-2 top-1/2 -translate-y-1/2 px-6 py-3 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-all duration-300 flex items-center space-x-2 shadow-lg">
                    <i data-lucide="search" class="w-5 h-5"></i>
                    <span>Search</span>
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap gap-3 mb-8 justify-center">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700 transition-all duration-300 shadow-sm">
                All Games
            </button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all duration-300 border border-slate-200">
                Valorant
            </button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all duration-300 border border-slate-200">
                League of Legends
            </button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all duration-300 border border-slate-200">
                CS2
            </button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-all duration-300 border border-slate-200">
                Dota 2
            </button>
        </div>

        <!-- Player Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Player Card 1 -->
            <a href="/joueurs/1" class="glass-card rounded-2xl overflow-hidden group">
                <div class="relative h-48 bg-gradient-to-br from-indigo-600 to-purple-600 p-6 flex items-end">
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-bold rounded-full">PRO</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-white mb-1">John "ProGamer" Doe</h3>
                        <p class="text-indigo-100 text-sm font-mono">PLY-A4F8E3B2</p>
                    </div>
                    <div class="absolute top-1/2 right-6 -translate-y-1/2 w-24 h-24 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-3xl font-bold text-white group-hover:scale-110 transition-transform duration-300">
                        JD
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="gamepad-2" class="w-4 h-4"></i>
                            <span class="font-semibold">Valorant</span>
                        </span>
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="target" class="w-4 h-4"></i>
                            <span class="font-semibold">Duelist</span>
                        </span>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Win Rate</span>
                            <span class="font-bold text-slate-900">67.5%</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">KDA</span>
                            <span class="font-bold text-slate-900">3.45</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Market Value</span>
                            <span class="font-bold text-emerald-600">$450,000</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                        <span class="flex items-center space-x-2 text-sm text-slate-500">
                            <i data-lucide="flag" class="w-4 h-4"></i>
                            <span>USA</span>
                        </span>
                        <span class="text-sm font-semibold text-indigo-600 group-hover:translate-x-1 transition-transform duration-300">
                            View Profile →
                        </span>
                    </div>
                </div>
            </a>

            <!-- Player Card 2 -->
            <a href="/joueurs/2" class="glass-card rounded-2xl overflow-hidden group">
                <div class="relative h-48 bg-gradient-to-br from-emerald-600 to-teal-600 p-6 flex items-end">
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-bold rounded-full">PRO</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-white mb-1">Maria "StarPlayer" Smith</h3>
                        <p class="text-emerald-100 text-sm font-mono">PLY-B7D9F1E4</p>
                    </div>
                    <div class="absolute top-1/2 right-6 -translate-y-1/2 w-24 h-24 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-3xl font-bold text-white group-hover:scale-110 transition-transform duration-300">
                        MS
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="gamepad-2" class="w-4 h-4"></i>
                            <span class="font-semibold">Valorant</span>
                        </span>
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="target" class="w-4 h-4"></i>
                            <span class="font-semibold">Controller</span>
                        </span>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Win Rate</span>
                            <span class="font-bold text-slate-900">72.3%</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">KDA</span>
                            <span class="font-bold text-slate-900">2.89</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Market Value</span>
                            <span class="font-bold text-emerald-600">$680,000</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                        <span class="flex items-center space-x-2 text-sm text-slate-500">
                            <i data-lucide="flag" class="w-4 h-4"></i>
                            <span>UK</span>
                        </span>
                        <span class="text-sm font-semibold text-emerald-600 group-hover:translate-x-1 transition-transform duration-300">
                            View Profile →
                        </span>
                    </div>
                </div>
            </a>

            <!-- Player Card 3 -->
            <a href="/joueurs/3" class="glass-card rounded-2xl overflow-hidden group">
                <div class="relative h-48 bg-gradient-to-br from-rose-600 to-pink-600 p-6 flex items-end">
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-bold rounded-full">RISING</span>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-white mb-1">Alex "SharpShooter" Kim</h3>
                        <p class="text-rose-100 text-sm font-mono">PLY-C2E5A8F3</p>
                    </div>
                    <div class="absolute top-1/2 right-6 -translate-y-1/2 w-24 h-24 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-3xl font-bold text-white group-hover:scale-110 transition-transform duration-300">
                        AK
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="gamepad-2" class="w-4 h-4"></i>
                            <span class="font-semibold">CS2</span>
                        </span>
                        <span class="flex items-center space-x-2 text-sm text-slate-600">
                            <i data-lucide="target" class="w-4 h-4"></i>
                            <span class="font-semibold">AWPer</span>
                        </span>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Win Rate</span>
                            <span class="font-bold text-slate-900">64.2%</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">KDA</span>
                            <span class="font-bold text-slate-900">1.52</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Market Value</span>
                            <span class="font-bold text-emerald-600">$325,000</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                        <span class="flex items-center space-x-2 text-sm text-slate-500">
                            <i data-lucide="flag" class="w-4 h-4"></i>
                            <span>KOR</span>
                        </span>
                        <span class="text-sm font-semibold text-rose-600 group-hover:translate-x-1 transition-transform duration-300">
                            View Profile →
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="/joueurs" class="inline-flex items-center space-x-2 px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                <span>View All Players</span>
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-slate-900 text-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Join Apex Management?</h2>
        <p class="text-xl text-slate-300 mb-8 leading-relaxed">
            Whether you're a pro player, team manager, or journalist, our platform has everything you need to succeed in the eSport industry.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/auth/register" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition-all duration-300 shadow-xl">
                Create Free Account
            </a>
            <a href="/search" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white border-2 border-white/20 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300">
                Explore Platform
            </a>
        </div>
    </div>
</section>

<script>
    lucide.createIcons();
</script>