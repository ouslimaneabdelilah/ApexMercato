<div class="max-w-4xl mx-auto space-y-8">
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Edit Contract</h1>
            <p class="text-slate-500 mt-1">
                Update terms and financial agreements.
            </p>
        </div>
        
        <div class="flex items-center space-x-3">
             <span class="px-4 py-2 bg-slate-100 text-slate-500 text-sm font-mono rounded-xl border border-slate-200">
                CT-<?= str_pad($contrat->getId(), 6, '0', STR_PAD_LEFT) ?>
            </span>
            <a href="/admin/contrats"
            class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
            Back to list
            </a>
        </div>
    </div>

    <form action="/admin/contrat/update/<?= $contrat->getId() ?>" method="POST" class="space-y-6">
        
         <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-check" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Contractor Details</h2>
                    <p class="text-sm text-slate-500">Update the contractor entity if needed</p>
                </div>
            </div>

            <?php 
                $isPlayer = $contrat->getJoueur() !== null;
                $isCoach = $contrat->getCoach() !== null;
                if(!$isPlayer && !$isCoach) $isPlayer = true;
            ?>

            <!-- Type Toggle -->
            <div class="flex space-x-4 mb-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="contractor_type" value="player" <?= $isPlayer ? 'checked' : '' ?> onchange="toggleContractorType('player')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Player</span>
                </label>
                 <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="contractor_type" value="coach" <?= $isCoach ? 'checked' : '' ?> onchange="toggleContractorType('coach')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Coach</span>
                </label>
            </div>

             <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div id="playerSelectDiv" class="<?= $isPlayer ? '' : 'hidden' ?>">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Select Player</label>
                    <select name="joueur_id" id="playerSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Select Player --</option>
                        <?php foreach ($joueurs as $joueur): ?>
                            <option value="<?= $joueur->getId() ?>" <?= ($contrat->getJoueur() && $contrat->getJoueur()->getId() == $joueur->getId()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($joueur->getName()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div id="coachSelectDiv" class="<?= $isCoach ? '' : 'hidden' ?>">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Select Coach</label>
                    <select name="coach_id" id="coachSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Select Coach --</option>
                        <?php foreach ($coaches as $coach): ?>
                            <option value="<?= $coach->getId() ?>" <?= ($contrat->getCoach() && $contrat->getCoach()->getId() == $coach->getId()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($coach->getName()) ?>
                            </option>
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
                    <p class="text-sm text-slate-500">Update salary or duration</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Monthly Base Salary ($)</label>
                    <input type="number" name="montant" step="0.01" 
                           value="<?= $contrat->getMontant() ?>" required 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date</label>
                    <input type="date" name="date_debut" 
                           value="<?= $contrat->getDateDebut() ? date('Y-m-d', strtotime($contrat->getDateDebut())) : '' ?>" required 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">End Date</label>
                    <input type="date" name="date_end" 
                           value="<?= $contrat->getDateEnd() ? date('Y-m-d', strtotime($contrat->getDateEnd())) : '' ?>" 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/contrats" class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Update Contract</span>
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