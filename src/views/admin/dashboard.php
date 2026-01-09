<!-- Admin Dashboard -->
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Welcome back, Admin</h1>
                <p class="text-indigo-100 font-mono text-sm">Here's what's happening with your agency today</p>
            </div>
            <div class="hidden md:block">
                <div class="w-24 h-24 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <i data-lucide="trophy" class="w-12 h-12 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Players -->
        <div class="stat-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">+12%</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1">247</h3>
            <p class="text-slate-500 text-sm font-medium">Total Players</p>
        </div>

        <!-- Active Contracts -->
        <div class="stat-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-check" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">Active</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1">189</h3>
            <p class="text-slate-500 text-sm font-medium">Active Contracts</p>
        </div>

        <!-- Pending Transfers -->
        <div class="stat-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="arrow-right-left" class="w-6 h-6 text-amber-600"></i>
                </div>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">Pending</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1">23</h3>
            <p class="text-slate-500 text-sm font-medium">Pending Transfers</p>
        </div>

        <!-- Agency Value -->
        <div class="stat-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">+8.5%</span>
            </div>
            <h3 class="text-3xl font-bold text-slate-900 mb-1">$24.7M</h3>
            <p class="text-slate-500 text-sm font-medium">Total Agency Value</p>
        </div>
    </div>

    <!-- Recent Transfers & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Transfers Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Recent Transfers</h2>
                    <p class="text-sm text-slate-500 mt-1">Latest player movements</p>
                </div>
                <a href="/admin/transferts" class="px-4 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all duration-300">
                    View All
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Player</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">From</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">To</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Value</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-sm font-bold text-white">
                                        JD
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-slate-900">John Doe</p>
                                        <p class="text-xs text-slate-500 font-mono">ID: PLY-001</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Alpha</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Omega</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-semibold text-slate-900">$450,000</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Completed</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-full flex items-center justify-center text-sm font-bold text-white">
                                        MS
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-slate-900">Maria Smith</p>
                                        <p class="text-xs text-slate-500 font-mono">ID: PLY-045</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Nexus</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Phoenix</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-semibold text-slate-900">$680,000</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">Pending</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-pink-600 rounded-full flex items-center justify-center text-sm font-bold text-white">
                                        AK
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-semibold text-slate-900">Alex Kim</p>
                                        <p class="text-xs text-slate-500 font-mono">ID: PLY-089</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Zenith</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700">Team Eclipse</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-semibold text-slate-900">$325,000</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Completed</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="/admin/joueurs/create" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-indigo-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-600 transition-colors duration-300">
                                <i data-lucide="user-plus" class="w-5 h-5 text-indigo-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-indigo-600">Add Player</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-indigo-600"></i>
                    </a>

                    <a href="/admin/equipes/create" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-emerald-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-600 transition-colors duration-300">
                                <i data-lucide="shield" class="w-5 h-5 text-emerald-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-emerald-600">Create Team</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600"></i>
                    </a>

                    <a href="/admin/contrats/create" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-purple-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-600 transition-colors duration-300">
                                <i data-lucide="file-text" class="w-5 h-5 text-purple-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-purple-600">New Contract</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-purple-600"></i>
                    </a>

                    <a href="/admin/transferts/create" class="flex items-center justify-between p-4 bg-slate-50 hover:bg-amber-50 rounded-xl transition-all duration-300 group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center group-hover:bg-amber-600 transition-colors duration-300">
                                <i data-lucide="arrow-right-left" class="w-5 h-5 text-amber-600 group-hover:text-white"></i>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 group-hover:text-amber-600">Initiate Transfer</span>
                        </div>
                        <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-amber-600"></i>
                    </a>
                </div>
            </div>

            <!-- System Status -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-4">System Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Database</span>
                        <span class="flex items-center text-sm font-semibold text-green-600">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Operational
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">API Services</span>
                        <span class="flex items-center text-sm font-semibold text-green-600">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Operational
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Backup System</span>
                        <span class="flex items-center text-sm font-semibold text-green-600">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Operational
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>