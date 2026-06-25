<!-- 
    EXEMPLE DE LAYOUT AVEC TAILWIND + ANIMATIONS
    Démontre tous les composants stylisés disponibles
-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduLib - Beautiful Design</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-gray-900 via-blue-900 to-black text-gray-100">

    <!-- NAVBAR AVEC ANIMATIONS -->
    <nav class="bg-gray-900 bg-opacity-90 backdrop-blur-md shadow-lg sticky top-0 z-40 animate-fade-in">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-2 hover-scale">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center font-bold text-white">
                    📚
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                    EduLib
                </span>
            </div>

            <!-- Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="#accueil" class="smooth-colors hover:text-blue-400">Accueil</a>
                <a href="#cours" class="smooth-colors hover:text-blue-400">Cours</a>
                <a href="#livres" class="smooth-colors hover:text-blue-400">Livres</a>
                <a href="#contact" class="smooth-colors hover:text-blue-400">Contact</a>
            </div>

            <!-- Boutons -->
            <div class="flex space-x-3">
                <button class="btn btn-secondary text-sm">Connexion</button>
                <button class="btn btn-primary text-sm" data-hover>S'inscrire</button>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="accueil" class="min-h-screen bg-gradient-to-b from-blue-900 to-gray-900 flex items-center justify-center relative overflow-hidden">
        <!-- Background animation -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-bounce-soft"></div>
            <div class="absolute right-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse-custom"></div>
        </div>

        <!-- Contenu -->
        <div class="relative z-10 text-center px-4 max-w-3xl animate-slide-in-left">
            <h1 class="text-6xl font-black mb-6 bg-gradient-to-r from-blue-400 via-cyan-400 to-blue-600 bg-clip-text text-transparent">
                Bienvenue sur EduLib
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                La plateforme d'apprentissage moderne qui transforme l'éducation avec style et technologie
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="btn btn-primary text-lg px-8 py-4 shadow-xl hover-scale" data-ripple>
                    ✨ Découvrir
                </button>
                <button class="btn btn-secondary text-lg px-8 py-4" data-ripple>
                    📖 En Savoir Plus
                </button>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce-soft">
            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- SECTION COURS -->
    <section id="cours" class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold mb-12 text-center bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                Nos Cours Populaires
            </h2>

            <!-- Cards Grid -->
            <div class="grid md:grid-cols-3 gap-8">
                @for ($i = 1; $i <= 3; $i++)
                    <div class="card scroll-animate">
                        <!-- Badge -->
                        <div class="mb-4">
                            <span class="badge badge-primary">Nouveau</span>
                        </div>

                        <!-- Image placeholder -->
                        <div class="w-full h-40 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg mb-4 animate-shimmer"></div>

                        <!-- Contenu -->
                        <h3 class="text-xl font-bold mb-2">Cours {{ $i }}</h3>
                        <p class="text-gray-400 mb-4">
                            Apprenez les concepts fondamentaux et avancés avec des experts
                        </p>

                        <!-- Progress bar -->
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Progression</span>
                                <span>{{ $i * 30 }}%</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2 overflow-hidden">
                                <div class="bg-gradient-to-r from-blue-500 to-cyan-500 h-full rounded-full transition-all duration-500" 
                                     style="width: {{ $i * 30 }}%"></div>
                            </div>
                        </div>

                        <!-- Bouton -->
                        <button class="w-full btn btn-primary mt-4" data-ripple>
                            Voir Plus →
                        </button>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- SECTION LIVRES -->
    <section id="livres" class="py-20 bg-gradient-to-b from-gray-900 to-blue-900">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold mb-12 text-center bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                Bibliothèque Digitale
            </h2>

            <!-- Filtres -->
            <div class="mb-12 flex flex-wrap gap-3 justify-center">
                <button class="px-6 py-2 rounded-full bg-blue-600 text-white hover:bg-blue-700 transition-all" data-ripple>
                    📚 Tous les Livres
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-700 hover:bg-gray-600 transition-all smooth-colors" data-ripple>
                    ✨ Populaires
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-700 hover:bg-gray-600 transition-all smooth-colors" data-ripple>
                    🆕 Récents
                </button>
                <button class="px-6 py-2 rounded-full bg-gray-700 hover:bg-gray-600 transition-all smooth-colors" data-ripple>
                    ⭐ Recommandés
                </button>
            </div>

            <!-- Books Grid -->
            <div class="grid md:grid-cols-4 gap-6">
                @for ($i = 1; $i <= 8; $i++)
                    <div class="group relative scroll-animate cursor-pointer">
                        <!-- Book Card -->
                        <div class="bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg p-4 mb-3 h-48 flex items-end justify-end relative overflow-hidden transform group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity"></div>
                            <span class="text-6xl relative z-10">📖</span>
                        </div>

                        <!-- Info -->
                        <h3 class="font-bold text-white group-hover:text-blue-400 transition-colors">Livre {{ $i }}</h3>
                        <p class="text-gray-400 text-sm mb-2">Auteur Illustre</p>

                        <!-- Rating -->
                        <div class="flex items-center space-x-1">
                            <span class="text-yellow-400">⭐</span>
                            <span class="text-sm">4.5/5</span>
                        </div>

                        <!-- Overlay on hover -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-80 transition-all duration-300 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <button class="btn btn-primary" data-ripple>
                                Emprunter 📖
                            </button>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- SECTION STATISTIQUES -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                @php $stats = [
                    ['number' => 15000, 'label' => 'Utilisateurs', 'icon' => '👥'],
                    ['number' => 5000, 'label' => 'Livres', 'icon' => '📚'],
                    ['number' => 200, 'label' => 'Cours', 'icon' => '🎓'],
                    ['number' => 98, 'label' => 'Satisfaction %', 'icon' => '😊'],
                ]; @endphp

                @foreach ($stats as $stat)
                    <div class="card text-center scroll-animate">
                        <div class="text-5xl mb-4">{{ $stat['icon'] }}</div>
                        <div class="text-4xl font-bold text-blue-400 mb-2">
                            {{ $stat['number'] }}<span class="text-2xl">+</span>
                        </div>
                        <p class="text-gray-400">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- MODAL EXAMPLE -->
    <div id="modalExample" class="modal" data-modal>
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Titre Modal</h2>
                <button data-modal-close class="text-gray-600 hover:text-gray-900 text-2xl">&times;</button>
            </div>
            <p class="text-gray-600 mb-6">Contenu du modal avec animation fluide</p>
            <div class="flex gap-3">
                <button class="flex-1 btn btn-secondary" data-modal-close>Annuler</button>
                <button class="flex-1 btn btn-primary" data-modal-close>Confirmer</button>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-black border-t border-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold mb-4">Produit</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Fonctionnalités</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Tarifs</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Sécurité</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Entreprise</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">À propos</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Carrières</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Ressources</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Documentation</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Support</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Légal</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Conditions</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Confidentialité</a></li>
                        <li><a href="#" class="hover:text-blue-400 smooth-colors">Cookies</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2026 EduLib. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Test Button -->
    <button onclick="window.showToast('🎉 Notification Test!', 'success')" 
            class="fixed bottom-4 left-4 btn btn-primary z-40 shadow-xl hover-scale">
        Test Toast
    </button>

</body>
</html>
