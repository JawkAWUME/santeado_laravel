@extends('layouts.app')

@section('title', 'Tableau de bord Patient')

@section('content')
<div x-data="patientDashboard()" x-init="init()" class="space-y-6">

    {{-- ── Header ── --}}
    <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 rounded-xl shadow-lg">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">
                    Bonjour, <span x-text="user?.prenom ?? ''"></span> 👋
                </h1>
                <p class="text-teal-100 mt-1">Prenez rendez-vous avec un professionnel de santé</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('rdv') }}"
                   class="bg-white text-teal-600 px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition font-semibold">
                    <i class="bi bi-calendar-check"></i> Mes Rendez-vous
                </a>
            </div>
        </div>
    </div>

    {{-- ── Contenu principal ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ── Formulaire de prise de RDV ── --}}
        <div class="glass-card p-6 space-y-4">
            <div class="flex items-center gap-3">
                <div class="bg-teal-100 p-3 rounded-xl">
                    <i class="bi bi-calendar2-check text-teal-600 text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Prise de Rendez-vous</h2>
            </div>

            {{-- Localisation --}}
            <div class="input-group">
                <label class="input-label">
                    <i class="bi bi-geo-alt text-teal-500"></i> Localisation
                </label>
                <div class="input-wrapper">
                    <i class="bi bi-geo-alt"></i>
                    <input type="text"
                           x-model="searchQuery"
                           @keyup.enter="search()"
                           placeholder="Votre adresse ou ville">
                </div>
            </div>

            {{-- Spécialité + Tarif --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="input-group">
                    <label class="input-label">Spécialité</label>
                    <div class="input-wrapper">
                        <i class="bi bi-heart-pulse"></i>
                        <select x-model="selectedSpecialite" @change="search()">
                            <option value="Généraliste">Généraliste</option>
                            <option value="Pédiatre">Pédiatre</option>
                            <option value="Cardiologue">Cardiologue</option>
                            <option value="Gynécologue">Gynécologue</option>
                            <option value="Dentiste">Dentiste</option>
                        </select>
                    </div>
                </div>
                <div class="input-group">
                    <label class="input-label">Tarif max (XOF)</label>
                    <div class="input-wrapper">
                        <i class="bi bi-cash-coin"></i>
                        <input type="number" x-model="tarifMax" @change="search()" min="0">
                    </div>
                </div>
            </div>

            {{-- Rayon --}}
            <div class="input-group">
                <label class="input-label">Rayon (km)</label>
                <div class="input-wrapper">
                    <i class="bi bi-broadcast-pin"></i>
                    <input type="number" x-model="rayonKm" @change="search()" min="1" max="100">
                </div>
            </div>

            {{-- Sélection professionnel --}}
            <div class="input-group">
                <label class="input-label">Professionnel de santé</label>
                <div class="input-wrapper">
                    <i class="bi bi-person-badge"></i>
                    <select x-model="selectedPro">
                        <option :value="null">— Choisir un professionnel —</option>
                        <template x-for="pro in filteredPros" :key="pro.id">
                            <option :value="pro"
                                    x-text="`Dr. ${pro.prenom} ${pro.nom} — ${pro.specialite}`">
                            </option>
                        </template>
                    </select>
                </div>
            </div>

            {{-- Date + Créneau --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="input-group">
                    <label class="input-label">Date</label>
                    <div class="input-wrapper">
                        <i class="bi bi-calendar3"></i>
                        <input type="date"
                               x-model="rendezVousDate"
                               :min="today"
                               @change="onDateChange()">
                    </div>
                </div>
                <div class="input-group" x-show="creneauxDisponibles.length > 0">
                    <label class="input-label">Créneau</label>
                    <div class="input-wrapper">
                        <i class="bi bi-clock"></i>
                        <select x-model="selectedCreneau">
                            <option value="">— Choisir —</option>
                            <template x-for="c in creneauxDisponibles" :key="c">
                                <option :value="c" x-text="c"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Bouton confirm --}}
            <button @click="prendreRendezVous()" class="btn-primary w-full" :disabled="isLoading">
                <template x-if="!isLoading">
                    <span><i class="bi bi-check2-circle"></i> Confirmer le RDV</span>
                </template>
                <template x-if="isLoading">
                    <span><i class="bi bi-arrow-repeat animate-spin"></i> En cours…</span>
                </template>
            </button>

            {{-- Résultat recherche --}}
            <div x-show="filteredPros.length > 0"
                 class="bg-teal-50 border border-teal-200 rounded-xl p-3 text-teal-800 font-medium text-sm">
                <i class="bi bi-check-circle text-teal-500"></i>
                <span x-text="filteredPros.length + ' professionnel(s) trouvé(s) dans votre secteur'"></span>
            </div>
            <div x-show="filteredPros.length === 0 && searchDone"
                 class="bg-gray-50 border border-gray-200 rounded-xl p-3 text-gray-500 text-sm">
                <i class="bi bi-info-circle"></i> Aucun professionnel trouvé pour ces critères.
            </div>
        </div>

        {{-- ── Carte + liste pros ── --}}
        <div class="space-y-6">

            {{-- Carte Mapbox --}}
            <div class="glass-card p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-teal-100 p-3 rounded-xl">
                        <i class="bi bi-map text-teal-600 text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Carte Interactive</h2>
                </div>
                <div id="map" class="rounded-xl border border-gray-200" style="height:380px;"></div>
            </div>

            {{-- Liste des pros --}}
            <div x-show="filteredPros.length > 0" class="glass-card p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">
                    <i class="bi bi-people text-teal-500"></i> Professionnels disponibles
                </h3>
                <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                    <template x-for="pro in filteredPros" :key="pro.id">
                        <div @click="selectedPro = pro"
                             class="border rounded-xl p-4 cursor-pointer transition"
                             :class="selectedPro?.id === pro.id
                                     ? 'border-teal-400 bg-teal-50'
                                     : 'border-gray-200 hover:border-teal-300'">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="bi bi-person-badge text-teal-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 truncate"
                                        x-text="`Dr. ${pro.prenom} ${pro.nom}`"></h4>
                                    <p class="text-teal-600 text-sm" x-text="pro.specialite"></p>
                                    <p class="text-sm text-gray-500 mt-0.5"
                                       x-text="`À ${pro.distance} km`"></p>
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="text-green-600 font-semibold text-sm"
                                              x-text="pro.tarif + ' XOF'"></span>
                                        <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                                              :class="pro.disponible
                                                      ? 'bg-green-100 text-green-700'
                                                      : 'bg-red-100 text-red-700'"
                                              x-text="pro.disponible ? 'Disponible' : 'Indisponible'">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>

    {{-- Modals --}}
    @include('patient.partials.modals')

</div>
@endsection

@push('scripts')
<script>
function patientDashboard() {
    return {
        // AUTH_USER est injecté par le layout app.blade.php
        user:               window.AUTH_USER ?? null,
        map:                null,
        userMarker:         null,
        proMarkers:         [],
        latitude:           14.6928, // Dakar par défaut
        longitude:          -17.4441,
        rayonKm:            10,
        searchQuery:        '',
        selectedSpecialite: 'Généraliste',
        tarifMax:           50000,
        pros:               [],
        filteredPros:       [],
        selectedPro:        null,
        rendezVousDate:     '',
        creneauxDisponibles:[],
        selectedCreneau:    '',
        isLoading:          false,
        searchDone:         false,
        showErrorModal:     false,
        showSuccessModal:   false,
        errorFields:        [],
        today:              new Date().toISOString().split('T')[0],

        init() {
            this.detectLocation();
        },

        /* ── Géolocalisation ── */
        detectLocation() {
            if (!navigator.geolocation) {
                this.initMap();
                this.search();
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.latitude  = pos.coords.latitude;
                    this.longitude = pos.coords.longitude;
                    this.initMap();
                    this.reverseGeocode();
                    this.search();
                },
                () => {
                    this.initMap();
                    this.search();
                }
            );
        },

        /* ── Carte Mapbox ── */
        initMap() {
            if (!window.mapboxgl) return;
            mapboxgl.accessToken = window.MAPBOX_TOKEN; // injecté par app.blade.php
            this.map = new mapboxgl.Map({
                container: 'map',
                style:     'mapbox://styles/mapbox/streets-v12',
                center:    [this.longitude, this.latitude],
                zoom:      12,
            });
            this.userMarker = new mapboxgl.Marker({ color: '#0d9488', draggable: true })
                .setLngLat([this.longitude, this.latitude])
                .addTo(this.map);
            this.userMarker.on('dragend', () => {
                const ll         = this.userMarker.getLngLat();
                this.longitude   = ll.lng;
                this.latitude    = ll.lat;
                this.reverseGeocode();
                this.search();
            });
            this.map.addControl(new mapboxgl.NavigationControl());
        },

        /* ── Reverse geocoding ── */
        reverseGeocode() {
            fetch(`https://api.mapbox.com/geocoding/v5/mapbox.places/${this.longitude},${this.latitude}.json?access_token=${mapboxgl.accessToken}`)
                .then(r => r.json())
                .then(data => {
                    if (data.features?.[0]) this.searchQuery = data.features[0].place_name;
                });
        },

        /* ── Recherche de pros ── */
        search() {
            const params = new URLSearchParams({
                specialite: this.selectedSpecialite,
                tarifMax:   this.tarifMax,
                latitude:   this.latitude,
                longitude:  this.longitude,
                rayonKm:    this.rayonKm,
            });
            fetch(`/api/pros/recherche?${params}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                this.searchDone = true;
                if (data.success) {
                    this.pros = data.data ?? [];
                    this.filteredPros = this.pros.map(p => ({
                        ...p,
                        distance: this.calcDistance(p.latitude, p.longitude),
                    }));
                    this.placeProsOnMap();
                }
            })
            .catch(err => console.error('Erreur recherche :', err));
        },

        /* ── Placer les marqueurs pros sur la carte ── */
        placeProsOnMap() {
            if (!this.map) return;
            this.proMarkers.forEach(m => m.remove());
            this.proMarkers = [];
            this.filteredPros.forEach(pro => {
                if (!pro.latitude || !pro.longitude) return;
                const marker = new mapboxgl.Marker({ color: '#6366f1' })
                    .setLngLat([pro.longitude, pro.latitude])
                    .setPopup(new mapboxgl.Popup({ offset: 20 }).setHTML(
                        `<strong>Dr. ${pro.prenom} ${pro.nom}</strong><br>
                         ${pro.specialite} — ${pro.tarif} XOF`
                    ))
                    .addTo(this.map);
                this.proMarkers.push(marker);
            });
        },

        /* ── Distance Haversine (JS) ── */
        calcDistance(lat2, lon2) {
            const R    = 6371;
            const dLat = (lat2 - this.latitude) * Math.PI / 180;
            const dLon = (lon2 - this.longitude) * Math.PI / 180;
            const a    = Math.sin(dLat/2)**2
                       + Math.cos(this.latitude * Math.PI/180)
                       * Math.cos(lat2 * Math.PI/180)
                       * Math.sin(dLon/2)**2;
            return (R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a))).toFixed(1);
        },

        /* ── Créneaux disponibles ── */
        onDateChange() {
            if (!this.selectedPro || !this.rendezVousDate) return;
            fetch(`/api/pros/${this.selectedPro.id}/creneaux?date=${this.rendezVousDate}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => { this.creneauxDisponibles = data.data ?? []; });
        },

        /* ── Prise de RDV ── */
        prendreRendezVous() {
            this.errorFields = [];
            if (!this.selectedPro)     this.errorFields.push('Professionnel');
            if (!this.rendezVousDate)  this.errorFields.push('Date');
            if (!this.selectedCreneau) this.errorFields.push('Créneau');
            if (this.errorFields.length) { this.showErrorModal = true; return; }

            this.isLoading = true;
            fetch('/api/rdv', {
                method: 'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    pro_id:    this.selectedPro.id,
                    dateHeure: `${this.rendezVousDate}T${this.selectedCreneau}:00`,
                }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    this.showSuccessModal = true;
                    this.resetForm();
                } else {
                    alert(data.message || 'Une erreur est survenue.');
                }
                this.isLoading = false;
            })
            .catch(() => { this.isLoading = false; });
        },

        resetForm() {
            this.selectedPro        = null;
            this.rendezVousDate     = '';
            this.selectedCreneau    = '';
            this.creneauxDisponibles = [];
        },
    };
}
</script>
@endpush