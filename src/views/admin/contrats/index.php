<div class="space-y-6 no-scrollbar">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Contracts Registry</h1>
            <p class="text-slate-500 mt-1 font-medium">
                Manage all legal agreements for players and staff.
            </p>
        </div>
        <div class="flex items-center space-x-3">
             <button class="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <i data-lucide="download-cloud" class="w-5 h-5"></i>
            </button>
            <a href="/admin/contrat/create"
               class="flex items-center space-x-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 font-bold">
                <i data-lucide="file-plus" class="w-5 h-5"></i>
                <span>Register Contract</span>
            </a>
        </div>
    </div>

     <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
        <div class="relative flex-1 max-w-lg">
            <i data-lucide="search"
               class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
            <input type="text"
                   placeholder="Search by ID or Contractor Name..."
                   class="w-full pl-12 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
        </div>
        <div class="flex items-center space-x-3">
            <select
                class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 focus:outline-none no-scrollbar">
                <option value="">All Types</option>
                <option value="player">Player</option>
                <option value="coach">Coach</option>
            </select>
        </div>
    </div>

    <!-- Contracts Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-0">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                        <th class="px-8 py-5">Contractor Profile</th>
                        <th class="px-6 py-5">Type</th>
                        <th class="px-6 py-5">Financial Terms</th>
                        <th class="px-6 py-5">Duration</th>
                         <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($contrats)): ?>
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-slate-500 font-medium">
                                No active contracts found in the registry.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contrats as $contrat): ?>
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black text-xs shadow-md shadow-indigo-100">
                                        <?php 
                                            $name = $contrat->getJoueur() ? $contrat->getJoueur()->getName() : ($contrat->getCoach() ? $contrat->getCoach()->getName() : '?');
                                            echo strtoupper(substr($name, 0, 2)); 
                                        ?>
                                    </div>
                                    <div>
                                        <div class="font-black text-slate-900 text-base italic">
                                            <?= htmlspecialchars($name) ?>
                                        </div>
                                         <div class="text-[11px] text-slate-400 font-mono">
                                            CT-<?= str_pad($contrat->getId(), 4, '0', STR_PAD_LEFT) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <?php if ($contrat->getJoueur()): ?>
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-[10px] font-black uppercase border border-blue-100 tracking-wider">
                                        Player
                                    </span>
                                <?php elseif ($contrat->getCoach()): ?>
                                    <span class="px-3 py-1 bg-amber-50 text-amber-700 rounded-lg text-[10px] font-black uppercase border border-amber-100 tracking-wider">
                                        Coach
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-gray-50 text-gray-700 rounded-lg text-[10px] font-black uppercase border border-gray-100 tracking-wider">
                                        Unknown
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-sm font-black text-emerald-600">
                                    $<?= number_format($contrat->getMontant(), 2) ?>
                                </div>
                                <div class="text-[9px] text-slate-400 uppercase font-bold italic">
                                    Monthly Salary
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-2 text-xs font-bold text-slate-600">
                                    <i data-lucide="calendar" class="w-3 h-3 text-indigo-400"></i>
                                    <span><?= date('M Y', strtotime($contrat->getDateDebut())) ?></span>
                                    <i data-lucide="arrow-right" class="w-3 h-3 text-slate-300"></i>
                                    <span><?= $contrat->getDateEnd() ? date('M Y', strtotime($contrat->getDateEnd())) : 'Unknown' ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                 <div class="inline-flex items-center space-x-1 px-2 py-1 bg-emerald-100/50 text-emerald-700 rounded-md text-[10px] font-bold uppercase tracking-wider">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                    <span>Active</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                 <div class="flex items-center justify-end space-x-1">
                                    <a href="/admin/contrat/edit/<?= $contrat->getId() ?>" 
                                       class="p-2.5 text-slate-400 hover:text-slate-900 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </a>
                                    <form action="/admin/contrat/delete/<?= $contrat->getId() ?>" method="POST" class="inline"
                                          onsubmit="return confirm('Terminate this contract?');">
                                        <button type="submit" 
                                                class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-white rounded-xl border border-transparent hover:border-slate-200 transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>lucide.createIcons();</script>
