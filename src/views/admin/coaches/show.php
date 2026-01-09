<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
        <div class="flex items-center space-x-2 text-sm text-slate-500 font-mono">
            <a href="/admin/dashboard" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <a href="/admin/coaches" class="hover:text-indigo-600 transition-colors">Coaches</a>
            <i data-lucide="chevron-right" class="w-4 h-4"></i>
            <span class="text-slate-900">Coach Profile</span>
        </div>
        <div class="flex items-center space-x-3">
            <a href="/admin/coaches/edit/<?= $coach->getId() ?>" class="flex items-center space-x-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 transition-all font-semibold shadow-sm">
                <i data-lucide="edit-3" class="w-4 h-4 text-indigo-600"></i>
                <span>Edit Profile</span>
            </a>
            <form action="/admin/coach/delete/<?= $coach->getId() ?>" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this coach? This action cannot be undone.');">
                <button type="submit" class="flex items-center space-x-2 px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all font-semibold shadow-md shadow-red-100">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    <span>Delete</span>
                </button>
            </form>
        </div>
    </div>

    <!-- PROFILE HEADER -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-indigo-600 to-purple-700"></div>
        <div class="px-8 pb-8">
            <div class="relative flex flex-col md:flex-row md:items-end -mt-12 md:space-x-6">
                <div class="w-32 h-32 bg-white p-2 rounded-3xl shadow-lg">
                    <div class="w-full h-full bg-slate-100 rounded-2xl flex items-center justify-center text-4xl font-bold text-indigo-600 border border-slate-100">
                        <?php 
                            $names = explode(' ', $coach->getName());
                            echo strtoupper(substr($names[0], 0, 1) . (isset($names[1]) ? substr($names[1], 0, 1) : ''));
                        ?>
                    </div>
                </div>
                <div class="mt-6 md:mt-0 flex-1 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900 leading-none"><?= htmlspecialchars($coach->getName()) ?></h1>
                        <p class="text-slate-500 mt-2 flex items-center">
                            <i data-lucide="mail" class="w-4 h-4 mr-2"></i>
                            <?= htmlspecialchars($coach->getEmail()) ?>
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-center px-4 py-2 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="block text-xl font-bold text-slate-900"><?= $coach->getAnneeExperience() ?></span>
                            <span class="text-xs text-slate-500 uppercase font-bold tracking-wider">Years Exp.</span>
                        </div>
                        <?php 
                        $contracts = $coach->getContrats();
                        if (!empty($contracts)):
                        ?>
                        <div class="text-center px-4 py-2 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <span class="block text-xl font-bold text-indigo-600">
                                <?= number_format($coach->getAnnualCost(), 0, ',', ' ') ?>€
                            </span>
                            <span class="text-xs text-indigo-500 uppercase font-bold tracking-wider">Annual Cost</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- LEFT SIDEBAR -->
        <div class="md:col-span-1 space-y-6">
            <!-- IDENTITY -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Identity</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 text-sm">UUID</span>
                        <span class="text-slate-900 font-mono text-xs bg-slate-100 px-2 py-1 rounded">
                            COA-<?= str_pad($coach->getId(), 6, '0', STR_PAD_LEFT) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 text-sm">Nationality</span>
                        <span class="text-slate-900 text-sm font-semibold flex items-center">
                            <i data-lucide="map-pin" class="w-3 h-3 mr-1 text-slate-400"></i>
                            <?= htmlspecialchars($coach->getNationalite()) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 text-sm">Status</span>
                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg">Active Staff</span>
                    </div>
                </div>
            </div>

            <!-- EXPERTISE -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Coaching Style</h3>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-purple-50 text-purple-700 rounded-xl text-xs font-bold border border-purple-100">
                        <?= htmlspecialchars($coach->getStyleCoach()) ?>
                    </span>
                </div>
            </div>

            <!-- CONTRACT INFO -->
            <?php
$contracts = $coach->getContrats();
?>

<?php if(!empty($contracts)): ?>
    <?php foreach($contracts as $contrat): ?>
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Contract Details</h3>
            <div class="space-y-4">
                <div>
                    <span class="text-slate-500 text-xs">Start Date</span>
                    <div class="text-slate-900 text-sm font-semibold mt-1">
                        <?= date('d M Y', strtotime($contrat->getDateDebut())) ?>
                    </div>
                </div>
                <div>
                    <span class="text-slate-500 text-xs">End Date</span>
                    <div class="text-slate-900 text-sm font-semibold mt-1">
                        <?= date('d M Y', strtotime($contrat->getDateEnd())) ?>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <span class="text-slate-500 text-xs">Monthly Salary</span>
                    <div class="text-indigo-600 text-lg font-bold mt-1">
                        <?= number_format($contrat->getMontant(), 0, ',', ' ') ?>€
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Contract Details</h3>
        <div class="text-center py-6">
            <i data-lucide="file-x" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
            <p class="text-slate-400 text-sm">No contract assigned</p>
        </div>
    </div>
<?php endif; ?>
</div>

        <!-- MAIN CONTENT -->
        <div class="md:col-span-2 space-y-6">
            <!-- COACHING PHILOSOPHY -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="p-2 bg-indigo-50 rounded-xl">
                        <i data-lucide="book-open" class="w-5 h-5 text-indigo-600"></i>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Coaching Philosophy</h2>
                </div>
                <p class="text-slate-600 leading-relaxed italic">
                    "My approach centers on <?= strtolower($coach->getStyleCoach()) ?> methodologies combined with a deep understanding of player psychology. 
                    With <?= $coach->getAnneeExperience() ?> years of experience, I've developed a comprehensive system for team development and strategic execution."
                </p>
                
                <div class="mt-8 pt-8 border-t border-slate-100 grid grid-cols-2 gap-4">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 mb-2">Experience</h4>
                        <div class="flex items-center space-x-2 text-slate-600">
                            <i data-lucide="award" class="w-4 h-4 text-indigo-500"></i>
                            <span><?= $coach->getAnneeExperience() ?> Years Professional</span>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 mb-2">Coaching Style</h4>
                        <div class="flex items-center space-x-2 text-slate-600">
                            <i data-lucide="target" class="w-4 h-4 text-purple-500"></i>
                            <span><?= htmlspecialchars($coach->getStyleCoach()) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTICS & PERFORMANCE -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 mr-3 text-emerald-500"></i>
                    Career Overview
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="text-2xl font-bold text-slate-900"><?= $coach->getAnneeExperience() ?></div>
                        <div class="text-xs text-slate-500 mt-1 uppercase tracking-wider">Years</div>
                    </div>
                    <div class="text-center p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                        <div class="text-2xl font-bold text-indigo-600">
                            <?= htmlspecialchars(substr($coach->getStyleCoach(), 0, 3)) ?>
                        </div>
                        <div class="text-xs text-indigo-600 mt-1 uppercase tracking-wider">Style</div>
                    </div>
                    <?php if (!empty($contracts)): ?>
                    <div class="text-center p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                        <div class="text-2xl font-bold text-emerald-600">
                            <i data-lucide="check-circle" class="w-6 h-6 mx-auto"></i>
                        </div>
                        <div class="text-xs text-emerald-600 mt-1 uppercase tracking-wider">Contracted</div>
                    </div>
                    <div class="text-center p-4 bg-purple-50 rounded-2xl border border-purple-100">
                        <div class="text-2xl font-bold text-purple-600">
                            <?= number_format($coach->getAnnualCost() / 1000, 0) ?>K
                        </div>
                        <div class="text-xs text-purple-600 mt-1 uppercase tracking-wider">Annual</div>
                    </div>
                    <?php else: ?>
                    <div class="text-center p-4 bg-slate-50 rounded-2xl border border-slate-100 col-span-2">
                        <div class="text-2xl font-bold text-slate-400">
                            <i data-lucide="file-x" class="w-6 h-6 mx-auto"></i>
                        </div>
                        <div class="text-xs text-slate-400 mt-1 uppercase tracking-wider">No Contract</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TEAMS ASSIGNMENT (Placeholder) -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
                <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                    <i data-lucide="users" class="w-5 h-5 mr-3 text-blue-500"></i>
                    Current Assignments
                </h2>
                <div class="text-center py-8 text-slate-400">
                    <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 text-slate-300"></i>
                    <p class="text-sm">No team assignments yet</p>
                    <p class="text-xs mt-1">This coach is available for assignment</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>