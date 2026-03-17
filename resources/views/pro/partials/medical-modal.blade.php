<div x-show="showMedicalModal" x-cloak class="fixed inset-0 flex items-center justify-center z-50">
    <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm" @click="showMedicalModal = false"></div>
    <div class="glass-card relative max-w-md w-full mx-4 p-8 rounded-2xl shadow-2xl animate-fadeInUp z-10 bg-white/95">
        <div class="flex items-center gap-3 mb-6 justify-center">
            <div class="bg-teal-100 p-3 rounded-xl">
                <i class="bi bi-file-medical text-teal-600 text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-teal-800">Créer un dossier médical</h2>
        </div>
        <p class="text-gray-700 mb-6 text-center">
            Voulez-vous créer un dossier médical pour <strong x-text="medicalPatientName"></strong> (RDV le <span x-text="medicalDate"></span>) ?
        </p>
        <div class="flex justify-center gap-3">
            <button @click="showMedicalModal = false" class="btn-secondary px-6 py-3">Annuler</button>
            <a :href="`/medical-dossier/${medicalPatientId}?fromTournee=1`" class="btn-primary px-6 py-3">Créer</a>
        </div>
    </div>
</div>