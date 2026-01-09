<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Register New Player</h1>
            <p class="text-slate-500 mt-1">
                Create a new player profile. Contract is optional.
            </p>
        </div>
        
        <a href="/admin/joueurs"
        class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
        Back to list
    </a>
</div>

<!-- FORM -->
<form action="/admin/joueur" method="POST" class="space-y-6" id="playerForm">

    <!-- PLAYER INFO -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Player Information</h2>
                    <p class="text-sm text-slate-500">Basic player identity</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Player Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" required
                    value="<?= $old['name'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Pseudo / Gamertag <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="pseudo" required
                    value="<?= $old['pseudo'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                    value="<?= $old['email'] ?? '' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="role" required
                    value="<?= $old['role'] ?? '' ?>"
                    placeholder="e.g., Duelist, IGL, AWPer"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nationality
                    </label>
                    <input type="text" name="nationalite"
                    value="<?= $old['nationalite'] ?? '' ?>"
                    placeholder="e.g., France, USA"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Market Value ($)
                    </label>
                    <input type="number" 
                    name="valeur_marchande" 
                    step="0.01"
                    value="<?= $old['valeur_marchande'] ?? '0' ?>"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-emerald-600 font-bold">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Team (optional)
                    </label>
                    <select name="equipe_id" id="equipe_id"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">Free Agent</option>
                    <?php foreach ($equipes as $equipe): ?>
                        <?php echo "abdelilah" ?>
                        <option value="<?= $equipe->getId() ?>" 
                        <?= ($old['equipe_id'] ?? '') == $equipe->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($equipe->getName()) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-slate-400 mt-2 italic">
                    After creating the player, you can view the team details by clicking the team name.
                </p>
            </div>
        </div>
    </div>
    
        <!-- ERROR DISPLAY -->
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-red-900 mb-2">Validation Errors</h3>
                        <ul class="space-y-1">
                            <?php foreach ($errors as $error): ?>
                                <li class="text-sm text-red-700">• <?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- CONTRACT TOGGLE BUTTON -->
        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl border border-emerald-200 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Add Contract?</h2>
                        <p class="text-sm text-slate-600">Choose if this player has a contract to add</p>
                    </div>
                </div>
                
                <button type="button" 
                        id="toggleContractBtn"
                        class="px-6 py-3 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-all shadow-md flex items-center space-x-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Add Contract</span>
                </button>
            </div>
        </div>

        <!-- CONTRACT SECTION (HIDDEN BY DEFAULT) -->
        <div id="contractSection" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" style="display: none;">
            <div class="flex items-start justify-between mb-6">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i data-lucide="file-text" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Contract Details</h2>
                        <p class="text-sm text-slate-500">Player contract information</p>
                    </div>
                </div>
                
                <button type="button" 
                        id="removeContractBtn"
                        class="px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 rounded-lg transition-all flex items-center space-x-2">
                    <i data-lucide="x" class="w-4 h-4"></i>
                    <span>Remove</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Start Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="contrat[start_date]"
                           id="contract_start_date"
                           value="<?= $old['contrat']['start_date'] ?? '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        End Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="contrat[end_date]"
                           id="contract_end_date"
                           value="<?= $old['contrat']['end_date'] ?? '' ?>"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Annual Amount ($) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="contrat[montant]" 
                           id="contract_montant"
                           step="0.01"
                           value="<?= $old['contrat']['montant'] ?? '' ?>"
                           placeholder="Annual contract amount"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-emerald-600 font-bold">
                </div>
            </div>

            <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <div class="flex items-start space-x-2">
                    <i data-lucide="info" class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"></i>
                    <p class="text-xs text-amber-800">
                        <strong>Note:</strong> All contract fields become required when you choose to add a contract. 
                        Make sure to fill in the start date, end date, and annual amount.
                    </p>
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/joueurs"
               class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Cancel
            </a>

            <button type="submit"
                    class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Create Player</span>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
        
        const toggleContractBtn = document.getElementById('toggleContractBtn');
        const removeContractBtn = document.getElementById('removeContractBtn');
        const contractSection = document.getElementById('contractSection');
        const contractStartDate = document.getElementById('contract_start_date');
        const contractEndDate = document.getElementById('contract_end_date');
        const contractMontant = document.getElementById('contract_montant');
        
        // Show contract section
        toggleContractBtn.addEventListener('click', function() {
            contractSection.style.display = 'block';
            this.closest('.bg-gradient-to-r').style.display = 'none';
            
            // Make contract fields required
            contractStartDate.required = true;
            contractEndDate.required = true;
            contractMontant.required = true;
            
            lucide.createIcons();
        });
        
        // Hide contract section
        removeContractBtn.addEventListener('click', function() {
            contractSection.style.display = 'none';
            toggleContractBtn.closest('.bg-gradient-to-r').style.display = 'block';
            
            // Make contract fields optional
            contractStartDate.required = false;
            contractEndDate.required = false;
            contractMontant.required = false;
            
            // Clear contract values
            contractStartDate.value = '';
            contractEndDate.value = '';
            contractMontant.value = '';
            
            lucide.createIcons();
        });
        
        // Show contract section if there are old values (form resubmission with errors)
        <?php if (!empty($old['contrat']['start_date']) || !empty($old['contrat']['end_date']) || !empty($old['contrat']['montant'])): ?>
        contractSection.style.display = 'block';
        toggleContractBtn.closest('.bg-gradient-to-r').style.display = 'none';
        contractStartDate.required = true;
        contractEndDate.required = true;
        contractMontant.required = true;
        <?php endif; ?>
    });
</script>
