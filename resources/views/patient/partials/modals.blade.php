<!-- Modal d'erreur -->
<div x-show="showErrorModal" x-cloak class="fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm" @click="showErrorModal = false"></div>
    <div class="glass-card relative max-w-md w-full mx-4 p-8 rounded-2xl shadow-2xl animate-fadeInUp z-10 bg-white/95">
        <div class="text-center mb-6">
            <i class="bi bi-exclamation-triangle-fill text-amber-500 text-5xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-center text-gray-800 mb-4">Informations manquantes</h3>
        <p class="text-gray-600 text-center mb-6">Veuillez renseigner :</p>
        <ul class="list-disc list-inside mb-6 text-amber-700">
            <template x-for="field in errorFields" :key="field">
                <li x-text="field"></li>
            </template>
        </ul>
        <div class="flex justify-center">
            <button @click="showErrorModal = false" class="btn-primary px-6 py-3">Compris</button>
        </div>
    </div>
</div>

<!-- Modal de succès -->
<div x-show="showSuccessModal" x-cloak class="fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm" @click="showSuccessModal = false"></div>
    <div class="glass-card relative max-w-md w-full mx-4 p-8 rounded-2xl shadow-2xl animate-fadeInUp z-10 bg-white/95">
        <div class="text-center mb-6">
            <i class="bi bi-check-circle-fill text-green-500 text-5xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-center text-gray-800 mb-4">Rendez-vous confirmé !</h3>
        <p class="text-gray-600 text-center mb-6">Votre rendez-vous a été enregistré avec succès.</p>
        <div class="flex justify-center gap-3">
            <a href="{{ route('rdv') }}" class="btn-primary px-6 py-3">Voir mes RDV</a>
            <button @click="showSuccessModal = false" class="btn-secondary px-6 py-3">Fermer</button>
        </div>
    </div>
</div>