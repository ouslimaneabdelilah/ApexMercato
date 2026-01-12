<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Register New Contract</h1>
            <p class="text-slate-500 mt-1">
                Establish professional terms between players/coaches and the organization.
            </p>
        </div>
        
        <a href="/admin/contrats"
        class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
        Back to list
        </a>
    </div>

    <!-- FORM -->
    <form action="/admin/contrat" method="POST" class="space-y-6">
        
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-check" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Contractor Details</h2>
                    <p class="text-sm text-slate-500">Select the entity receiving the contract</p>
                </div>
            </div>

            <!-- Type Toggle -->
            <div class="flex space-x-4 mb-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="contractor_type" value="player" checked onchange="toggleContractorType('player')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Player</span>
                </label>
                 <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="contractor_type" value="coach" onchange="toggleContractorType('coach')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Coach</span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div id="playerSelectDiv">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Select Player <span class="text-red-500">*</span></label>
                    <select name="joueur_id" id="playerSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Choose Player --</option>
                        <?php foreach ($joueurs as $joueur): ?>
                            <option value="<?= $joueur->getId() ?>"><?= htmlspecialchars($joueur->getName()) ?> (<?= htmlspecialchars($joueur->getRole()) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="coachSelectDiv" class="hidden">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Select Coach <span class="text-red-500">*</span></label>
                    <select name="coach_id" id="coachSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Choose Coach --</option>
                        <?php foreach ($coaches as $coach): ?>
                            <option value="<?= $coach->getId() ?>"><?= htmlspecialchars($coach->getName()) ?> (<?= htmlspecialchars($coach->getStyleCoach()) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
             <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="banknote" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Financial Terms</h2>
                    <p class="text-sm text-slate-500">Salary and duration settings</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Monthly Base Salary ($) <span class="text-red-500">*</span></label>
                    <input type="number" name="montant" step="0.01" required 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500" 
                           placeholder="e.g. 5000">
                </div>
            </div>
             <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date_debut" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">End Date</label>
                    <input type="date" name="date_end" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/contrats"
               class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>

            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Create Contract</span>
            </button>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();
    
    function toggleContractorType(type) {
        const playerDiv = document.getElementById('playerSelectDiv');
        const coachDiv = document.getElementById('coachSelectDiv');
        const playerSelect = document.getElementById('playerSelect');
        const coachSelect = document.getElementById('coachSelect');

        if(type === 'player') {
            playerDiv.classList.remove('hidden');
            coachDiv.classList.add('hidden');
            coachSelect.value = ""; 
        } else {
            playerDiv.classList.add('hidden');
            coachDiv.classList.remove('hidden');
            playerSelect.value = ""; 
        }
    }
</script>