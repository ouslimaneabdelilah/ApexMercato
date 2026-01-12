<div class="max-w-4xl mx-auto space-y-8 pb-20">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Execute Player Transfer</h1>
            <p class="text-slate-500 mt-1">
                Movement of player rights between professional organizations.
            </p>
        </div>

        <a href="/admin/transferts"
            class="px-5 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 transition-all font-semibold">
            Back to list
        </a>
    </div>

    <form action="/admin/transfert/store" method="POST" class="space-y-6">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Subject of Transfer</h2>
                    <p class="text-sm text-slate-500">Select the entity to be transferred</p>
                </div>
            </div>

            <div class="flex space-x-4 mb-6">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="transfer_type" value="player" checked onchange="toggleTransferType('player')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Player</span>
                </label>
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="radio" name="transfer_type" value="coach" onchange="toggleTransferType('coach')" class="form-radio text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-bold text-slate-700">Coach</span>
                </label>
            </div>

            <div id="playerSelectDiv">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Select Player <span class="text-red-500">*</span></label>
                <select name="joueur_id" id="playerSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Player --</option>
                    <?php foreach ($joueurs as $joueur): ?>
                        <option value="<?= $joueur->getId() ?>" data-team-id="<?= $joueur->getEquipe() ? $joueur->getEquipe()->getId() : '' ?>">
                            <?= htmlspecialchars($joueur->getName()) ?> (<?= $joueur->getEquipe() ? 'Current: ' . htmlspecialchars($joueur->getEquipe()->getName()) : 'Free Agent' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="coachSelectDiv" class="hidden">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Select Coach <span class="text-red-500">*</span></label>
                <select name="coach_id" id="coachSelect" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Coach --</option>
                    <?php foreach ($coaches as $coach): ?>
                        <option value="<?= $coach->getId() ?>" data-team-id="<?= $coach->getEquipe() ? $coach->getEquipe()->getId() : '' ?>">
                            <?= htmlspecialchars($coach->getName()) ?> (<?= $coach->getEquipe() ? 'Current: ' . htmlspecialchars($coach->getEquipe()->getName()) : 'Free Agent' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="arrow-right-left" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Transfer Route</h2>
                    <p class="text-sm text-slate-500">From source to destination</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Source Team (Departing) <span class="text-red-500">*</span></label>
                    <select name="equipe_depart_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- From Team --</option>
                        <?php foreach ($equipes as $equipe): ?>
                            <option value="<?= $equipe->getId() ?>"><?= htmlspecialchars($equipe->getName()) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Destination Team (Arriving) <span class="text-red-500">*</span></label>
                    <select name="equipe_arrivee_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- To Team --</option>
                        <?php foreach ($equipes as $equipe): ?>
                            <option value="<?= $equipe->getId() ?>"><?= htmlspecialchars($equipe->getName()) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-emerald-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Financial Details</h2>
                    <p class="text-sm text-slate-500">Amount and date of transaction</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Transfer Amount ($) <span class="text-red-500">*</span></label>
                    <input type="number" name="montant" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Transfer Date <span class="text-red-500">*</span></label>
                    <input type="date" name="date_transfert" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-start space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i data-lucide="file-signature" class="w-5 h-5 text-indigo-600"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">New Contract Terms</h2>
                    <p class="text-sm text-slate-500">Define the new contract with the destination team</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">New Annual Salary ($) <span class="text-red-500">*</span></label>
                    <input type="number" name="new_contract_montant" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-bold text-slate-800" placeholder="0.00">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Start Date <span class="text-red-500">*</span></label>
                    <input type="date" name="new_contract_start" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">End Date <span class="text-red-500">*</span></label>
                    <input type="date" name="new_contract_end" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-end space-x-3 pt-4">
            <a href="/admin/transferts" class="px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-all">Cancel</a>
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-lg flex items-center space-x-2 transition-all group">
                <i data-lucide="zap" class="w-4 h-4 text-amber-300 group-hover:animate-pulse"></i>
                <span>Confirm & Sign Transfer</span>
            </button>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();

    function toggleTransferType(type) {
        const playerDiv = document.getElementById('playerSelectDiv');
        const coachDiv = document.getElementById('coachSelectDiv');
        const playerSelect = document.getElementById('playerSelect');
        const coachSelect = document.getElementById('coachSelect');

        if (type === 'player') {
            playerDiv.classList.remove('hidden');
            coachDiv.classList.add('hidden');
            coachSelect.value = "";
        } else {
            playerDiv.classList.add('hidden');
            coachDiv.classList.remove('hidden');
            playerSelect.value = "";
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const playerSelect = document.getElementById('playerSelect');
        const coachSelect = document.getElementById('coachSelect');
        const equipeDepartSelect = document.querySelector('select[name="equipe_depart_id"]');

        function updateSourceTeam(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const teamId = selectedOption.getAttribute('data-team-id');

            if (teamId) {
                equipeDepartSelect.value = teamId;
            } else {
                equipeDepartSelect.value = "";
            }
        }

        playerSelect.addEventListener('change', function() {
            updateSourceTeam(this);
        });
        coachSelect.addEventListener('change', function() {
            updateSourceTeam(this);
        });
    });
</script>