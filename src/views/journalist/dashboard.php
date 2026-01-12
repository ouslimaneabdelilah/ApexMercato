<?php $isDashboard = true; ?>
<div class="space-y-6">
    <!-- Welcome Banner (Admin Style) -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Mercato Intelligence Hub</h1>
                <p class="text-indigo-200 font-mono text-sm">Real-time analytics, polymorphic comparators, and financial deep-dives.</p>
            </div>
            <div class="hidden md:block">
                <div class="w-24 h-24 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <i data-lucide="activity" class="w-12 h-12 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Players -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full">Tracked</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1"><?= $intel['totalPlayers'] ?? 0 ?></h3>
            <p class="text-slate-500 text-sm font-medium">Total Players</p>
        </div>

        <!-- Total Teams -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full">Active</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1"><?= $intel['totalTeams'] ?? 0 ?></h3>
            <p class="text-slate-500 text-sm font-medium">Professional Teams</p>
        </div>

        <!-- Total Coaches -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-6 h-6 text-amber-600"></i>
                </div>
                <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full">Staff</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1"><?= $intel['totalCoaches'] ?? 0 ?></h3>
            <p class="text-slate-500 text-sm font-medium">Registered Coaches</p>
        </div>

        <!-- Market Value -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="banknote" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full">Est.</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1">$<?= number_format(($intel['totalSalaries'] ?? 0) / 1000000, 1) ?>M</h3>
            <p class="text-slate-500 text-sm font-medium">Market Liquidity</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left Column (Feeds & Tables) -->
        <div class="xl:col-span-2 space-y-6">
            
            <!-- Private News Section -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
                <!-- Include Content -->
                <?php include __DIR__ . '/private-news.php'; ?>
            </div>

            <!-- Mercato Advanced Section -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6">
                <?php include __DIR__ . '/mercato-advanced.php'; ?>
            </div>
        </div>

        <!-- Right Column (Tools & Quick Actions) -->
        <div class="space-y-6">
            
            <!-- Export Widget / Quick Actions -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="/journalist/export" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-indigo-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                             <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-600 transition-colors duration-300">
                                <i data-lucide="download-cloud" class="w-5 h-5 text-indigo-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-indigo-600">Full Data Export</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-indigo-600"></i>
                    </a>

                    <a href="/journalist/comparison-tool" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-purple-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                             <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition-colors duration-300">
                                <i data-lucide="arrow-right-left" class="w-5 h-5 text-purple-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-purple-600">Compare Assets</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-purple-600"></i>
                    </a>

                    <form action="/journalist/export/generate" method="POST" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-emerald-50 rounded-xl transition-all duration-300 group cursor-pointer" onclick="this.submit()">
                        <input type="hidden" name="source" value="daily_digest">
                        <div class="flex items-center space-x-3">
                             <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-600 transition-colors duration-300">
                                <i data-lucide="file-text" class="w-5 h-5 text-emerald-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-emerald-600">Download Daily Digest</span>
                        </div>
                        <i data-lucide="download" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600"></i>
                    </form>
                </div>
            </div>

            <!-- Comparison Tool Widget (Simplified view or link) -->
            <!-- Note: Comparison tool is complex, so we just linked to it above. 
                 Or we can include it but hide its "Header". 
                 Let's include it for "Nafs style" meaning rich content. -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                 <?php include __DIR__ . '/comparison-tool.php'; ?>
            </div>
        </div>
    </div>
</div>

