<!-- Journalist Comparison Tool -->
<div class="space-y-6">
    <!-- Header -->
    <?php if(!isset($isDashboard)): ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Cost & Performance Comparator</h1>
            <p class="text-slate-500 mt-2 font-medium">Polymorphic analysis of Players and Coaches cost-efficiency.</p>
        </div>
        <button class="px-6 py-3 bg-indigo-600 text-white rounded-2xl text-sm font-bold hover:bg-indigo-700 transition-all duration-300 flex items-center space-x-2 shadow-lg shadow-indigo-200">
            <i data-lucide="download" class="w-4 h-4"></i>
            <span>Export Report</span>
        </button>
    </div>
    <?php else: ?>
    <div class="mb-4">
        <p class="text-xs text-slate-500 font-medium">Select two entities to compare dynamically.</p>
    </div>
    <?php endif; ?>

    <!-- Selectors -->
    <div class="grid grid-cols-1 <?= isset($isDashboard) && $isDashboard ? '' : 'lg:grid-cols-2' ?> gap-6">
        <!-- Entity 1 -->
        <div class="data-card rounded-2xl p-6 bg-white border border-slate-200 shadow-sm">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Entity A</h3>
            </div>
            <select id="entityA" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all" onchange="updateComparison()">
                <option value="">Select Person...</option>
                <?php foreach($comparisonList as $p): ?>
                    <?php 
                        $type = (new \ReflectionClass($p))->getShortName();
                        $teamName = method_exists($p, 'getEquipe') && $p->getEquipe() ? $p->getEquipe()->getName() : 'Free Agent';
                        $val = method_exists($p, 'getValeurMarchande') ? $p->getValeurMarchande() : 0;
                        $role = method_exists($p, 'getRole') ? $p->getRole() : ($method_exists($p, 'getStyleCoach') ? $p->getStyleCoach() : 'Staff');
                    ?>
                    <option value="<?= $p->getId() ?>"
                            data-name="<?= htmlspecialchars($p->getName()) ?>"
                            data-type="<?= $type ?>"
                            data-cost="<?= $p->getAnnualCost() ?>"
                            data-team="<?= htmlspecialchars($teamName) ?>"
                            data-val="<?= $val ?>"
                            data-role="<?= htmlspecialchars($role) ?>"
                            data-nat="<?= htmlspecialchars($p->getNationalite()) ?>">
                        <?= htmlspecialchars($p->getName()) ?> (<?= $type ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Entity 2 -->
        <div class="data-card rounded-2xl p-6 bg-white border border-slate-200 shadow-sm">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user" class="w-5 h-5 text-purple-600"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Entity B</h3>
            </div>
            <select id="entityB" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all" onchange="updateComparison()">
                <option value="">Select Person...</option>
                <?php foreach($comparisonList as $p): ?>
                    <?php 
                        $type = (new \ReflectionClass($p))->getShortName();
                        $teamName = method_exists($p, 'getEquipe') && $p->getEquipe() ? $p->getEquipe()->getName() : 'Free Agent';
                        $val = method_exists($p, 'getValeurMarchande') ? $p->getValeurMarchande() : 0;
                        $role = method_exists($p, 'getRole') ? $p->getRole() : ($method_exists($p, 'getStyleCoach') ? $p->getStyleCoach() : 'Staff');
                    ?>
                    <option value="<?= $p->getId() ?>"
                            data-name="<?= htmlspecialchars($p->getName()) ?>"
                            data-type="<?= $type ?>"
                            data-cost="<?= $p->getAnnualCost() ?>"
                            data-team="<?= htmlspecialchars($teamName) ?>"
                            data-val="<?= $val ?>"
                            data-role="<?= htmlspecialchars($role) ?>"
                            data-nat="<?= htmlspecialchars($p->getNationalite()) ?>">
                        <?= htmlspecialchars($p->getName()) ?> (<?= $type ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Dynamic Result View -->
    <div id="comparisonResult" class="hidden grid grid-cols-1 <?= isset($isDashboard) && $isDashboard ? '' : 'lg:grid-cols-2' ?> gap-6 animate-fade-in">
        <!-- Card A -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
            <div class="bg-gradient-to-br from-indigo-600 to-purple-600 p-6 text-white">
                <h2 id="nameA" class="text-2xl font-bold">Name A</h2>
                <p id="typeA" class="text-indigo-100 text-sm font-mono uppercase">Type</p>
                <div class="flex items-center space-x-4 mt-4 text-sm font-medium">
                    <span id="natA">USA</span>
                    <span>•</span>
                    <span id="roleA">Role</span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Annual Cost (Calc)</span>
                    <span id="costA" class="text-lg font-black text-slate-900">$0</span>
                </div>
                 <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Team</span>
                    <span id="teamA" class="text-sm font-bold text-slate-700">Team</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Market Val</span>
                    <span id="valA" class="text-sm font-bold text-emerald-600">$0</span>
                </div>
            </div>
        </div>

        <!-- Card B -->
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
            <div class="bg-gradient-to-br from-purple-600 to-pink-600 p-6 text-white">
                <h2 id="nameB" class="text-2xl font-bold">Name B</h2>
                <p id="typeB" class="text-purple-100 text-sm font-mono uppercase">Type</p>
                <div class="flex items-center space-x-4 mt-4 text-sm font-medium">
                    <span id="natB">UK</span>
                    <span>•</span>
                    <span id="roleB">Role</span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Annual Cost (Calc)</span>
                    <span id="costB" class="text-lg font-black text-slate-900">$0</span>
                </div>
                 <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Team</span>
                    <span id="teamB" class="text-sm font-bold text-slate-700">Team</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-xs uppercase tracking-wider font-bold">Market Val</span>
                    <span id="valB" class="text-sm font-bold text-emerald-600">$0</span>
                </div>
            </div>
        </div>
        
        <!-- Difference Badge -->
        <div class="lg:col-span-2 bg-indigo-50 rounded-xl p-4 text-center border border-indigo-100">
             <span class="text-slate-500 text-xs uppercase font-bold mr-2">Cost Difference:</span>
             <span id="diffValue" class="text-xl font-black text-indigo-700">$0</span>
             <p id="diffDesc" class="text-xs text-indigo-500 mt-1">Entity A is more expensive</p>
        </div>
    </div>
</div>

<script>
    function updateComparison() {
        const selA = document.getElementById('entityA');
        const selB = document.getElementById('entityB');
        
        const d = document.getElementById('comparisonResult');
        
        if (!selA.value || !selB.value) {
            d.classList.add('hidden');
            return;
        }
        
        d.classList.remove('hidden');
        
        const dataA = selA.selectedOptions[0].dataset;
        const dataB = selB.selectedOptions[0].dataset;
        
        document.getElementById('nameA').textContent = dataA.name;
        document.getElementById('typeA').textContent = dataA.type;
        document.getElementById('natA').textContent = dataA.nat;
        document.getElementById('roleA').textContent = dataA.role;
        document.getElementById('costA').textContent = formatMoney(dataA.cost);
        document.getElementById('teamA').textContent = dataA.team;
        document.getElementById('valA').textContent = formatMoney(dataA.val);

        document.getElementById('nameB').textContent = dataB.name;
        document.getElementById('typeB').textContent = dataB.type;
        document.getElementById('natB').textContent = dataB.nat;
        document.getElementById('roleB').textContent = dataB.role;
        document.getElementById('costB').textContent = formatMoney(dataB.cost);
        document.getElementById('teamB').textContent = dataB.team;
        document.getElementById('valB').textContent = formatMoney(dataB.val);
        
        const diff = parseFloat(dataA.cost) - parseFloat(dataB.cost);
        document.getElementById('diffValue').textContent = formatMoney(Math.abs(diff));
        
        if (diff > 0) document.getElementById('diffDesc').textContent = 'Entity A is ' + formatMoney(Math.abs(diff)) + ' more expensive/year';
        else if (diff < 0) document.getElementById('diffDesc').textContent = 'Entity B is ' + formatMoney(Math.abs(diff)) + ' more expensive/year';
        else document.getElementById('diffDesc').textContent = 'Equal Annual Cost';
    }
    
    function formatMoney(n) {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 }).format(n);
    }
</script>