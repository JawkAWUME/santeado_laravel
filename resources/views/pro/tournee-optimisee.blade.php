@extends('layouts.app')

@section('title', 'Tournée Optimisée')

{{-- FullCalendar CSS dans le head via @yield('styles') --}}
@section('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet'/>
@endsection

@section('content')
<div x-data="tourneeOptimisee()" x-init="init()" class="space-y-6">

    {{-- ── Header ── --}}
    <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 rounded-xl shadow-lg">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Tournée Optimisée</h1>
                <p class="text-teal-100 mt-1">Planifiez vos visites et optimisez vos déplacements</p>
            </div>
            <div class="flex gap-3">
                <button @click="refreshData()"
                        class="bg-white text-teal-600 px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition font-semibold">
                    <i class="bi bi-arrow-clockwise"></i> Actualiser
                </button>
                <button @click="exportTournee()"
                        class="bg-white text-teal-600 px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition font-semibold">
                    <i class="bi bi-download"></i> Exporter
                </button>
            </div>
        </div>
    </div>

    {{-- ── Métriques ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="glass-card p-6 text-center hover:scale-105 transition">
            <div class="metric-icon bg-teal-100 text-teal-600 mx-auto mb-4">
                <i class="bi bi-calendar-check text-2xl"></i>
            </div>
            <div class="metric-value text-2xl font-bold text-gray-800" x-text="metrics.today_appointments ?? 0"></div>
            <div class="metric-label text-gray-600">RDV Aujourd'hui</div>
        </div>
        <div class="glass-card p-6 text-center hover:scale-105 transition">
            <div class="metric-icon bg-blue-100 text-blue-600 mx-auto mb-4">
                <i class="bi bi-geo-alt text-2xl"></i>
            </div>
            <div class="metric-value text-2xl font-bold text-gray-800"
                 x-text="(metrics.total_distance ?? 0).toFixed(1) + ' km'"></div>
            <div class="metric-label text-gray-600">Distance totale</div>
        </div>
        <div class="glass-card p-6 text-center hover:scale-105 transition">
            <div class="metric-icon bg-green-100 text-green-600 mx-auto mb-4">
                <i class="bi bi-clock text-2xl"></i>
            </div>
            <div class="metric-value text-2xl font-bold text-gray-800"
                 x-text="(metrics.time_savings ?? 0).toFixed(0) + ' min'"></div>
            <div class="metric-label text-gray-600">Temps économisé</div>
        </div>
        <div class="glass-card p-6 text-center hover:scale-105 transition">
            <div class="metric-icon bg-orange-100 text-orange-600 mx-auto mb-4">
                <i class="bi bi-graph-up text-2xl"></i>
            </div>
            <div class="metric-value text-2xl font-bold text-gray-800"
                 x-text="(metrics.efficiency ?? 0) + '%'"></div>
            <div class="metric-label text-gray-600">Efficacité</div>
        </div>
    </div>

    {{-- ── Calendrier + Carte ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Calendrier --}}
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="bg-teal-100 p-3 rounded-xl">
                    <i class="bi bi-calendar-week text-teal-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Calendrier des Rendez-vous</h2>
            </div>
            <div id="calendar" class="rounded-xl border border-gray-200"></div>
        </div>

        {{-- Carte --}}
        <div class="glass-card p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="bg-teal-100 p-3 rounded-xl">
                    <i class="bi bi-map text-teal-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Carte de Tournée</h2>
            </div>
            <div id="tournee-map" class="rounded-xl border border-gray-200" style="height:380px;"></div>
            <div class="flex gap-2 mt-4">
                <button @click="recenterMap()" class="btn-icon" title="Recentrer">
                    <i class="bi bi-geo-alt"></i>
                </button>
                <button @click="toggleMapStyle()" class="btn-icon" title="Changer le style">
                    <i class="bi bi-layers"></i>
                </button>
                <button @click="optimizeRoute()" class="btn-icon" title="Optimiser l'itinéraire">
                    <i class="bi bi-lightning"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ── Itinéraire résumé ── --}}
    <div class="glass-card p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="bg-teal-100 p-3 rounded-xl">
                <i class="bi bi-signpost-2 text-teal-600 text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Itinéraire Optimisé</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center mb-4">
            <div>
                <i class="bi bi-geo-alt text-green-500 text-xl block mb-1"></i>
                <p class="text-lg font-semibold"
                   x-text="optimizedRoute ? optimizedRoute.distance.toFixed(1) + ' km' : '—'"></p>
                <p class="text-sm text-gray-500">Distance</p>
            </div>
            <div>
                <i class="bi bi-clock text-blue-500 text-xl block mb-1"></i>
                <p class="text-lg font-semibold"
                   x-text="optimizedRoute ? Math.ceil(optimizedRoute.duration) + ' min' : '—'"></p>
                <p class="text-sm text-gray-500">Durée estimée</p>
            </div>
            <div>
                <i class="bi bi-people text-purple-500 text-xl block mb-1"></i>
                <p class="text-lg font-semibold" x-text="rdvs.length"></p>
                <p class="text-sm text-gray-500">Patients</p>
            </div>
        </div>
        <p class="text-sm text-gray-500 text-center" x-text="routeSummary"></p>
    </div>

    {{-- Modal dossier médical --}}
    @include('pro.partials.medical-modal')

</div>
@endsection

@push('scripts')
{{-- FullCalendar JS — chargé APRÈS Alpine via @stack('scripts') dans le layout --}}
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js'></script>

<script>
function tourneeOptimisee() {
    return {
        rdvs:              [],
        map:               null,
        markers:           [],
        optimizedRoute:    null,
        metrics:           {},
        routeSummary:      '',
        calendar:          null,
        showMedicalModal:  false,
        medicalPatientName:'',
        medicalPatientId:  null,
        medicalDate:       '',
        currentMapStyle:   'streets-v12',

        init() {
            this.loadRendezVous();
            this.initMap();
            this.$nextTick(() => this.initCalendar());
        },

        /* ── Chargement des RDV via l'API interne ── */
        loadRendezVous() {
            fetch('/api/pro/rdv', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    this.rdvs    = data.events   ?? [];
                    this.metrics = data.metrics  ?? {};
                    this.updateCalendar();
                    this.placeMarkers();
                    this.calcRoute();
                }
            })
            .catch(err => console.error('Erreur chargement RDV :', err));
        },

        /* ── FullCalendar ── */
        initCalendar() {
            const el = document.getElementById('calendar');
            if (!el || !window.FullCalendar) return;

            this.calendar = new FullCalendar.Calendar(el, {
                locale: 'fr',
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left:   'prev,next today',
                    center: 'title',
                    right:  'dayGridMonth,timeGridWeek',
                },
                events: [],
                eventClick: (info) => this.onEventClick(info),
            });
            this.calendar.render();
        },

        updateCalendar() {
            if (!this.calendar) return;
            this.calendar.removeAllEvents();
            this.calendar.addEventSource(this.rdvs); // rdvs est déjà au format FullCalendar
        },

        onEventClick(info) {
            const props = info.event.extendedProps;
            this.medicalPatientName = props.patient_name ?? '';
            this.medicalPatientId   = props.patient_id   ?? null;
            this.medicalDate        = new Date(info.event.start).toLocaleDateString('fr-FR');
            this.showMedicalModal   = true;
        },

        /* ── Mapbox ── */
        initMap() {
            if (!window.mapboxgl) return;
            mapboxgl.accessToken = window.MAPBOX_TOKEN;
            this.map = new mapboxgl.Map({
                container: 'tournee-map',
                style:     `mapbox://styles/mapbox/${this.currentMapStyle}`,
                center:    [-17.4441, 14.6928], // Dakar par défaut
                zoom:      11,
            });
            this.map.addControl(new mapboxgl.NavigationControl());
        },

        placeMarkers() {
            if (!this.map) return;
            this.markers.forEach(m => m.remove());
            this.markers = [];

            this.rdvs.forEach((rdv, i) => {
                const lat = rdv.extendedProps?.latitude;
                const lng = rdv.extendedProps?.longitude;
                if (!lat || !lng) return;

                const el = document.createElement('div');
                el.className = 'flex items-center justify-center text-white font-bold text-sm rounded-full shadow-lg';
                el.style.cssText = `
                    width:32px; height:32px;
                    background: linear-gradient(135deg,#10b981,#0d9488);
                    border: 2px solid white;
                `;
                el.textContent = i + 1;

                const marker = new mapboxgl.Marker(el)
                    .setLngLat([lng, lat])
                    .setPopup(new mapboxgl.Popup({ offset: 20 }).setHTML(
                        `<strong>${rdv.title}</strong><br>
                         <small>${rdv.extendedProps?.adresse ?? ''}</small>`
                    ))
                    .addTo(this.map);

                this.markers.push(marker);
            });
        },

        calcRoute() {
            if (!this.map || !window.mapboxgl) return;

            const coords = this.rdvs
                .filter(r => r.extendedProps?.latitude && r.extendedProps?.longitude)
                .map(r => `${r.extendedProps.longitude},${r.extendedProps.latitude}`);

            if (coords.length < 2) return;

            fetch(`https://api.mapbox.com/directions/v5/mapbox/driving/${coords.join(';')}?geometries=geojson&access_token=${mapboxgl.accessToken}`)
                .then(r => r.json())
                .then(data => {
                    const route = data.routes?.[0];
                    if (!route) return;

                    this.optimizedRoute = {
                        distance: route.distance / 1000,
                        duration: route.duration / 60,
                    };
                    this.routeSummary = `${this.optimizedRoute.distance.toFixed(1)} km • ${Math.ceil(this.optimizedRoute.duration)} min • ${this.rdvs.length} patient(s)`;

                    // Dessiner la ligne
                    if (this.map.getLayer('route'))  this.map.removeLayer('route');
                    if (this.map.getSource('route')) this.map.removeSource('route');

                    this.map.addSource('route', {
                        type: 'geojson',
                        data: { type: 'Feature', geometry: route.geometry },
                    });
                    this.map.addLayer({
                        id:   'route',
                        type: 'line',
                        source: 'route',
                        paint: { 'line-color': '#10b981', 'line-width': 4, 'line-opacity': 0.8 },
                    });
                })
                .catch(err => console.warn('Mapbox directions error:', err));
        },

        refreshData()  { this.loadRendezVous(); },

        recenterMap() {
            if (!this.map || !this.markers.length) return;
            const bounds = new mapboxgl.LngLatBounds();
            this.markers.forEach(m => bounds.extend(m.getLngLat()));
            this.map.fitBounds(bounds, { padding: 60 });
        },

        toggleMapStyle() {
            const styles = ['streets-v12', 'light-v11', 'satellite-streets-v12'];
            const idx    = (styles.indexOf(this.currentMapStyle) + 1) % styles.length;
            this.currentMapStyle = styles[idx];
            this.map.setStyle(`mapbox://styles/mapbox/${this.currentMapStyle}`);
            // Redessiner la route après le changement de style
            this.map.once('styledata', () => this.calcRoute());
        },

        optimizeRoute() { this.calcRoute(); },

        exportTournee() {
            fetch('/api/pro/tournee/export?format=pdf', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.download_url) window.open(data.download_url, '_blank');
                else alert(data.message || 'Export en cours de développement');
            });
        },
    };
}
</script>
@endpush