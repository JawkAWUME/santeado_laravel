@extends('layouts.app')

@section('title', 'Bienvenue sur Santeado')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-teal-50 via-white to-teal-50"
     x-data="onboarding()"
     x-init="init()"
     @keydown.left.window="prevSlide()"
     @keydown.right.window="nextSlide()">

    {{-- Header fixe avec flou --}}
    <header class="fixed top-0 w-full bg-white/80 backdrop-blur-md shadow-sm z-50 border-b border-teal-100">
        <div class="container mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-santeado.png') }}" alt="Santé À Do" class="h-14 w-auto">
                </div>
                <a href="{{ route('login') }}" class="bg-gradient-to-r from-teal-500 to-teal-600 text-white px-5 py-2 rounded-full shadow-md hover:shadow-lg hover:scale-105 transition-all duration-200 font-medium text-sm flex items-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i> Se Connecter
                </a>
            </div>
        </div>
    </header>

    <main class="pt-24 pb-16">
        {{-- Hero Section --}}
        <section class="py-12 md:py-20">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2 text-center lg:text-left">
                        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-800 mb-6 leading-tight">
                            Santé À Do
                            <span class="text-teal-600 block text-3xl md:text-4xl mt-2 font-light">Votre bien‑être, notre priorité</span>
                        </h1>
                        <p class="text-xl text-gray-600 mb-8 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Cabinet médical innovant spécialisé dans les soins à domicile. Des services complets de consultation, traitement et hospitalisation dans le confort de votre environnement.
                        </p>
                        <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                            <a href="#services" @click.prevent="scrollToSection('services')" class="bg-gradient-to-r from-teal-500 to-teal-600 text-white px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200 font-semibold">
                                Découvrir nos services
                            </a>
                            <a href="{{ route('register') }}" class="bg-white text-teal-600 px-8 py-4 rounded-full shadow-lg hover:shadow-xl border-2 border-teal-200 hover:border-teal-300 transition-all font-semibold">
                                Créer un compte
                            </a>
                        </div>
                    </div>
                    <div class="lg:w-1/2 flex justify-center">
                        <div class="relative">
                            <img src="{{ asset('images/hero-medical.jpg') }}" alt="Soins à domicile" class="rounded-3xl shadow-2xl max-w-full h-auto object-cover hero-image animate-fadeIn">
                            <div class="absolute -bottom-5 -right-5 bg-gradient-to-r from-teal-500 to-teal-600 text-white px-5 py-3 rounded-xl shadow-xl">
                                <p class="text-sm font-semibold flex items-center gap-2"><i class="bi bi-heart-pulse"></i> Soins personnalisés</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Carousel Mission --}}
        <section class="py-16 bg-white">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">Notre Mission</h2>
                <p class="text-center text-gray-500 mb-12 max-w-2xl mx-auto">Des valeurs fortes pour une santé accessible à tous</p>

                <div class="carousel-container max-w-6xl mx-auto relative">
                    <div class="overflow-hidden rounded-3xl shadow-2xl">
                        <div class="flex transition-transform duration-700 ease-out"
                             :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                            {{-- Slide 1 --}}
                            <div class="flex-shrink-0 w-full">
                                <div class="bg-gradient-to-r from-teal-500 to-teal-600 p-12 text-white text-center">
                                    <i class="bi bi-bullseye text-6xl mb-6 opacity-90"></i>
                                    <h3 class="text-3xl font-bold mb-4">Accès Facilité aux Soins</h3>
                                    <p class="text-xl leading-relaxed max-w-3xl mx-auto opacity-90">
                                        Offrir un accès simplifié à des soins de qualité, en améliorant le bien-être et la qualité de vie des patients grâce à des soins médicaux personnalisés adaptés à leur domicile.
                                    </p>
                                </div>
                            </div>
                            {{-- Slide 2 --}}
                            <div class="flex-shrink-0 w-full">
                                <div class="bg-gradient-to-r from-teal-600 to-cyan-600 p-12 text-white text-center">
                                    <i class="bi bi-heart text-6xl mb-6 opacity-90"></i>
                                    <h3 class="text-3xl font-bold mb-4">L'Humain au Cœur</h3>
                                    <p class="text-xl leading-relaxed max-w-3xl mx-auto opacity-90">
                                        Nous mettons l'humain au cœur de nos actions pour offrir une prise en charge médicale de proximité, en toute sécurité et avec une grande réactivité.
                                    </p>
                                </div>
                            </div>
                            {{-- Slide 3 --}}
                            <div class="flex-shrink-0 w-full">
                                <div class="bg-gradient-to-r from-cyan-500 to-teal-700 p-12 text-white text-center">
                                    <i class="bi bi-shield-check text-6xl mb-6 opacity-90"></i>
                                    <h3 class="text-3xl font-bold mb-4">Innovation et Qualité</h3>
                                    <p class="text-xl leading-relaxed max-w-3xl mx-auto opacity-90">
                                        Combiner innovation médicale et qualité des soins pour révolutionner l'expérience de santé à domicile avec des technologies de monitoring à distance.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Flèches --}}
                    <button @click="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-teal-600 p-3 rounded-full shadow-xl backdrop-blur-sm transition-all hover:scale-110">
                        <i class="bi bi-chevron-left text-2xl"></i>
                    </button>
                    <button @click="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-teal-600 p-3 rounded-full shadow-xl backdrop-blur-sm transition-all hover:scale-110">
                        <i class="bi bi-chevron-right text-2xl"></i>
                    </button>

                    {{-- Indicateurs --}}
                    <div class="flex justify-center mt-6 space-x-3">
                        <template x-for="(i, idx) in [0,1,2]" :key="idx">
                            <button @click="goToSlide(idx)" class="h-3 rounded-full transition-all duration-300"
                                    :class="currentSlide === idx ? 'w-8 bg-teal-600' : 'w-3 bg-gray-300 hover:bg-teal-400'"></button>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- Services Cards --}}
        <section id="services" class="py-16 bg-gray-50">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">Nos Services</h2>
                <p class="text-center text-gray-500 mb-12 max-w-2xl mx-auto">Des soins complets adaptés à vos besoins, disponibles directement à votre domicile</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach([
                        ['bi-house-check', 'Consultations à Domicile', 'Nos professionnels de santé se déplacent pour diagnostiquer et suivre l’évolution de votre état de santé dans votre environnement familier.'],
                        ['bi-capsule', 'Traitements Médicaux', 'Mise en place et gestion de vos traitements à domicile (perfusions, suivi médical, soins infirmiers) par notre équipe qualifiée.'],
                        ['bi-hospital', 'Hospitalisation à Domicile', 'Prise en charge de soins complexes nécessitant une surveillance continue sans que vous ayez à quitter votre domicile.'],
                        ['bi-bandaid', 'Matériel Médical', 'Location et vente de matelas anti-escarre et autres équipements médicaux pour votre confort et bien-être.'],
                        ['bi-activity', 'Échographie à Domicile', 'Examens échographiques réalisés à votre domicile pour un diagnostic rapide et précis dans votre environnement.'],
                        ['bi-phone', 'Monitoring à Distance', 'Surveillance médicale à distance 24h/24 pour un suivi continu de votre état de santé et une intervention rapide si nécessaire.']
                    ] as $service)
                    <div class="bg-white/70 backdrop-blur-sm rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-teal-100 hover:border-teal-300 group">
                        <div class="text-teal-500 text-center mb-5 group-hover:scale-110 transition-transform">
                            <i class="bi {{ $service[0] }} text-5xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 text-center mb-3">{{ $service[1] }}</h3>
                        <p class="text-gray-600 text-center leading-relaxed">{{ $service[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Équipe --}}
        <section class="py-16 bg-white">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row items-center gap-12">
                    <div class="lg:w-1/2">
                        <img src="{{ asset('images/team-medical.jpg') }}" alt="Notre équipe médicale" class="rounded-3xl shadow-2xl w-full h-auto object-cover team-image">
                    </div>
                    <div class="lg:w-1/2">
                        <h2 class="text-4xl font-bold text-gray-800 mb-6">Notre Équipe Médicale</h2>
                        <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                            Une équipe de professionnels de santé dévoués et expérimentés, mobilisée pour votre bien-être. Nos médecins, infirmiers et spécialistes partagent une même vision : des soins de qualité accessibles à domicile.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                            <div class="flex items-center gap-3 p-3 bg-teal-50 rounded-xl">
                                <div class="bg-teal-100 p-3 rounded-lg">
                                    <i class="bi bi-person-badge text-teal-600 text-xl"></i>
                                </div>
                                <span class="text-gray-700 font-medium">Médecins généralistes</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-teal-50 rounded-xl">
                                <div class="bg-teal-100 p-3 rounded-lg">
                                    <i class="bi bi-heart-pulse text-teal-600 text-xl"></i>
                                </div>
                                <span class="text-gray-700 font-medium">Infirmiers diplômés</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-teal-50 rounded-xl">
                                <div class="bg-teal-100 p-3 rounded-lg">
                                    <i class="bi bi-stethoscope text-teal-600 text-xl"></i>
                                </div>
                                <span class="text-gray-700 font-medium">Spécialistes</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 bg-teal-50 rounded-xl">
                                <div class="bg-teal-100 p-3 rounded-lg">
                                    <i class="bi bi-headset text-teal-600 text-xl"></i>
                                </div>
                                <span class="text-gray-700 font-medium">Assistance 24h/24</span>
                            </div>
                        </div>

                        <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-teal-500 to-teal-600 text-white px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all font-semibold">
                            Rejoindre notre communauté
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Accordéon Avantages --}}
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">Pourquoi choisir Santé À Do ?</h2>
                <p class="text-center text-gray-500 mb-12 max-w-2xl mx-auto">Découvrez les avantages de nos services de santé à domicile</p>

                <div class="max-w-4xl mx-auto space-y-4">
                    @foreach([
                        ['bi-house-door', 'Confort à Domicile', 'Recevez des soins de qualité professionnelle sans les contraintes d’un déplacement en milieu hospitalier. Profitez du confort de votre environnement familier pour votre rétablissement.'],
                        ['bi-geo-alt', 'Proximité et Réactivité', 'Nous intervenons rapidement à votre domicile, assurant un suivi de qualité et une prise en charge immédiate lorsque vous en avez besoin.'],
                        ['bi-person-check', 'Service Personnalisé', 'Nos soins sont entièrement adaptés à chaque patient selon ses besoins spécifiques, son environnement et ses préférences.'],
                        ['bi-watch', 'Monitoring 24h/24', 'Surveillance médicale continue grâce à nos technologies de monitoring à distance pour une intervention rapide si nécessaire.']
                    ] as $index => $item)
                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-md border border-teal-100 overflow-hidden">
                        <button @click="toggleAccordion({{ $index }})" class="w-full flex justify-between items-center p-6 text-left hover:bg-teal-50 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="bg-teal-100 p-3 rounded-xl text-teal-600">
                                    <i class="bi {{ $item[0] }} text-2xl"></i>
                                </div>
                                <span class="text-lg font-semibold text-gray-800">{{ $item[1] }}</span>
                            </div>
                            <i class="bi bi-chevron-down text-gray-500 transition-transform duration-300"
                               :class="{'rotate-180': accordionOpen[{{ $index }}]}"></i>
                        </button>
                        <div class="transition-all duration-300 overflow-hidden"
                             :class="accordionOpen[{{ $index }}] ? 'max-h-96' : 'max-h-0'">
                            <div class="p-6 pt-0 border-t border-gray-200">
                                <p class="text-gray-600 leading-relaxed">{{ $item[2] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Call to Action --}}
        <section class="py-16">
            <div class="container mx-auto px-6">
                <div class="max-w-6xl mx-auto bg-gradient-to-r from-teal-500 to-teal-600 rounded-3xl p-12 text-white text-center shadow-2xl">
                    <h2 class="text-4xl font-bold mb-4">Prêt à prendre soin de votre santé ?</h2>
                    <p class="text-teal-100 text-xl mb-10 max-w-2xl mx-auto">Rejoignez Santé À Do dès aujourd'hui pour bénéficier de nos services</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 hover:bg-white/20 transition">
                            <i class="bi bi-person-plus text-4xl mb-4"></i>
                            <h3 class="text-2xl font-semibold mb-2">Nouveau patient</h3>
                            <p class="text-teal-100 mb-6">Créez votre compte pour accéder à tous nos services</p>
                            <a href="{{ route('register') }}" class="inline-block bg-white text-teal-600 px-8 py-3 rounded-full font-semibold hover:bg-teal-50 transition shadow-lg">
                                S'inscrire
                            </a>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 hover:bg-white/20 transition">
                            <i class="bi bi-box-arrow-in-right text-4xl mb-4"></i>
                            <h3 class="text-2xl font-semibold mb-2">Déjà membre</h3>
                            <p class="text-teal-100 mb-6">Connectez-vous pour gérer vos rendez-vous et soins</p>
                            <a href="{{ route('login') }}" class="inline-block bg-teal-700 text-white px-8 py-3 rounded-full font-semibold hover:bg-teal-800 transition shadow-lg border border-teal-400">
                                Se connecter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-teal-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <i class="bi bi-heart-pulse text-3xl text-teal-300"></i>
                        <span class="text-2xl font-bold">Santé À Do</span>
                    </div>
                    <p class="text-teal-200 mb-6 max-w-md">
                        Votre partenaire santé à domicile - Soins de qualité dans le confort de votre maison
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="text-teal-200 hover:text-white transition text-2xl"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-teal-200 hover:text-white transition text-2xl"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-teal-200 hover:text-white transition text-2xl"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-4">Liens rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('login') }}" class="text-teal-200 hover:text-white transition flex items-center gap-2"><i class="bi bi-chevron-right text-sm"></i> Connexion</a></li>
                        <li><a href="{{ route('register') }}" class="text-teal-200 hover:text-white transition flex items-center gap-2"><i class="bi bi-chevron-right text-sm"></i> Inscription</a></li>
                        <li><a href="#services" @click.prevent="scrollToSection('services')" class="text-teal-200 hover:text-white transition flex items-center gap-2"><i class="bi bi-chevron-right text-sm"></i> Services</a></li>
                        <li><a href="#" class="text-teal-200 hover:text-white transition flex items-center gap-2"><i class="bi bi-chevron-right text-sm"></i> Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold text-lg mb-4">Contact</h4>
                    <ul class="space-y-3 text-teal-200">
                        <li class="flex items-center gap-3">
                            <i class="bi bi-telephone text-teal-300"></i> +221 77 415 26 24
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="bi bi-envelope text-teal-300"></i> contact@santeado.com
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="bi bi-geo-alt text-teal-300"></i> Dakar - Sénégal
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-teal-700 mt-10 pt-6 text-center">
                <p class="text-teal-400 text-sm">
                    © 2026 Santé À Do - MÉDART. Tous droits réservés.
                </p>
            </div>
        </div>
    </footer>
</div>

<script>
    function onboarding() {
        return {
            currentSlide: 0,
            totalSlides: 3,
            accordionOpen: [false, false, false, false],
            autoSlideInterval: null,

            init() {
                this.startAutoSlide();
            },

            startAutoSlide() {
                this.autoSlideInterval = setInterval(() => {
                    this.nextSlide();
                }, 6000);
            },

            stopAutoSlide() {
                clearInterval(this.autoSlideInterval);
            },

            nextSlide() {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            },

            prevSlide() {
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            },

            goToSlide(index) {
                this.currentSlide = index;
            },

            toggleAccordion(index) {
                this.accordionOpen[index] = !this.accordionOpen[index];
            },

            scrollToSection(sectionId) {
                document.getElementById(sectionId)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            },
        };
    }
</script>

<style>
    /* Petits ajustements complémentaires si nécessaire */
    .hero-image {
        max-height: 500px;
        width: auto;
    }
    .team-image {
        max-height: 500px;
        width: 100%;
        object-fit: cover;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
        animation: fadeIn 1s ease-out;
    }
</style>
@endsection