<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz App - Plateforme de Tests en Ligne</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100">

<!-- ================= NAVBAR ================= -->
<nav class="fixed top-0 w-full z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="text-2xl font-black">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">Quiz</span><span class="text-white">App</span>
        </div>
        <a href="{{ route('login') }}" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-semibold hover:shadow-lg transition">
            Admin
        </a>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="min-h-screen flex items-center justify-center pt-20 pb-20 px-6">
    <div class="max-w-5xl mx-auto text-center">
        <div class="mb-8 animate-bounce">
            <span class="text-7xl">📝</span>
        </div>
        
        <h1 class="text-5xl md:text-7xl font-black mb-6 leading-tight">
            Plateforme de<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">Gestion de Tests</span>
        </h1>

        <p class="text-xl text-gray-400 mb-12 max-w-2xl mx-auto">
            Une solution complète pour créer, gérer et suivre des tests en ligne. Administrez vos évaluations professionnelles.
        </p>

        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="{{ route('login') }}"
               class="px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-bold text-lg hover:shadow-2xl transition">
                🔐 Accéder à l'Administration
            </a>
        </div>

        <!-- Stats -->
        <div class="mt-20 grid md:grid-cols-3 gap-6">
            <div class="bg-gray-800/50 backdrop-blur-md p-6 rounded-xl border border-gray-700">
                <div class="text-3xl font-bold text-blue-400">∞</div>
                <div class="text-gray-400">Tests illimités</div>
            </div>
            <div class="bg-gray-800/50 backdrop-blur-md p-6 rounded-xl border border-gray-700">
                <div class="text-3xl font-bold text-purple-400">∞</div>
                <div class="text-gray-400">Candidats illimités</div>
            </div>
            <div class="bg-gray-800/50 backdrop-blur-md p-6 rounded-xl border border-gray-700">
                <div class="text-3xl font-bold text-pink-400">100%</div>
                <div class="text-gray-400">Sécurisé</div>
            </div>
        </div>
    </div>
</section>

<!-- ================= FEATURES ================= -->
<section class="py-24 px-6 relative overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-black text-center mb-16">
            Fonctionnalités Principales
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-blue-900/40 to-blue-800/20 backdrop-blur-md p-8 rounded-2xl border border-blue-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">📋</div>
                <h3 class="text-2xl font-bold text-white mb-3">Gestion des Tests</h3>
                <p class="text-gray-400">
                    Créez et gérez vos tests avec une interface intuitive. Personnalisez les questions, catégories et durées.
                </p>
            </div>

            <div class="bg-gradient-to-br from-purple-900/40 to-purple-800/20 backdrop-blur-md p-8 rounded-2xl border border-purple-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">👥</div>
                <h3 class="text-2xl font-bold text-white mb-3">Gestion des Candidats</h3>
                <p class="text-gray-400">
                    Assignez les tests aux candidats, suivez leurs progrès et consultez les résultats en temps réel.
                </p>
            </div>

            <div class="bg-gradient-to-br from-pink-900/40 to-pink-800/20 backdrop-blur-md p-8 rounded-2xl border border-pink-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">📊</div>
                <h3 class="text-2xl font-bold text-white mb-3">Analytics & Résultats</h3>
                <p class="text-gray-400">
                    Visualisez les statistiques détaillées, scores et performances de chaque candidat.
                </p>
            </div>

            <div class="bg-gradient-to-br from-cyan-900/40 to-cyan-800/20 backdrop-blur-md p-8 rounded-2xl border border-cyan-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">❓</div>
                <h3 class="text-2xl font-bold text-white mb-3">Questions Personnalisées</h3>
                <p class="text-gray-400">
                    Créez des questions à réponses multiples organisées par catégories et niveaux.
                </p>
            </div>

            <div class="bg-gradient-to-br from-green-900/40 to-green-800/20 backdrop-blur-md p-8 rounded-2xl border border-green-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">⏱️</div>
                <h3 class="text-2xl font-bold text-white mb-3">Chronométrage Automatique</h3>
                <p class="text-gray-400">
                    Chaque test dispose d'un chronomètre précis avec alertes et auto-soumission à l'expiration.
                </p>
            </div>

            <div class="bg-gradient-to-br from-yellow-900/40 to-yellow-800/20 backdrop-blur-md p-8 rounded-2xl border border-yellow-500/30 hover:shadow-lg transition">
                <div class="text-5xl mb-4">🔒</div>
                <h3 class="text-2xl font-bold text-white mb-3">Sécurité Garantie</h3>
                <p class="text-gray-400">
                    Tokens uniques, accès sécurisé et logs complets de toutes les activités de test.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOR ADMINS ================= -->
<section class="py-24 px-6 bg-gradient-to-r from-blue-950/30 to-purple-950/30 border-y border-gray-700">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-black text-center mb-16">
            Votre Plateforme d'Administration
        </h2>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="text-6xl text-center">🎛️</div>
            <div>
                <h3 class="text-3xl font-bold text-white mb-6">Gérez vos tests et candidats</h3>
                <ul class="space-y-4 text-lg text-gray-300">
                    <li class="flex items-center gap-3">
                        <span class="text-purple-400 font-bold">✓</span>
                        Créer et personnaliser des tests complets
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-purple-400 font-bold">✓</span>
                        Organiser les questions par catégories
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-purple-400 font-bold">✓</span>
                        Assigner les tests aux candidats
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-purple-400 font-bold">✓</span>
                        Suivre les résultats en temps réel
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-purple-400 font-bold">✓</span>
                        Analyser les performances détaillées
                    </li>
                </ul>
                <a href="{{ route('login') }}" class="inline-block mt-8 px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-lg font-bold hover:shadow-2xl transition">
                    Accès Administrateur
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ================= HOW IT WORKS ================= -->
<section class="py-24 px-6 bg-gradient-to-r from-blue-950/30 to-purple-950/30 border-y border-gray-700">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-black text-center mb-16">
            Comment ça marche
        </h2>

        <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                    1
                </div>
                <h4 class="text-xl font-bold text-white mb-2">Créer un Test</h4>
                <p class="text-gray-400 text-sm">
                    L'administrateur crée et configure le test avec ses questions.
                </p>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent"></div>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-purple-500 to-pink-600 flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                    2
                </div>
                <h4 class="text-xl font-bold text-white mb-2">Assigner Candidats</h4>
                <p class="text-gray-400 text-sm">
                    Le test est assigné aux candidats avec un lien unique.
                </p>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent"></div>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-pink-500 to-cyan-600 flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                    3
                </div>
                <h4 class="text-xl font-bold text-white mb-2">Passer le Test</h4>
                <p class="text-gray-400 text-sm">
                    Le candidat répond aux questions avec chronomètre.
                </p>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full h-1 bg-gradient-to-r from-transparent via-purple-500 to-transparent"></div>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-cyan-500 to-green-600 flex items-center justify-center text-2xl font-bold mb-4 mx-auto">
                    4
                </div>
                <h4 class="text-xl font-bold text-white mb-2">Consulter Résultats</h4>
                <p class="text-gray-400 text-sm">
                    Admin et candidat voient les résultats instantanément.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-24 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl p-12 backdrop-blur-md border border-purple-500/30">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6 text-center">
                Prêt à Administrer ?
            </h2>
            <p class="text-lg text-blue-100 mb-8 text-center">
                Accédez à votre tableau de bord pour créer et gérer vos tests.
            </p>
            <div class="text-center">
                <a href="{{ route('login') }}"
                   class="inline-block px-10 py-4 bg-white text-purple-600 rounded-lg font-bold text-lg hover:shadow-2xl transition">
                    🔐 Se Connecter
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="border-t border-gray-700 py-12 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <h4 class="font-bold text-white mb-4 text-lg">Quiz App</h4>
                <p class="text-gray-400 text-sm">Plateforme de gestion de tests professionnelle.</p>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4">Accès</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-blue-400">Administration</a></li>
                    <li><a href="#" class="hover:text-blue-400">Documentation</a></li>
                    <li><a href="#" class="hover:text-blue-400">Support</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4">Fonctionnalités</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-blue-400">Gestion des Tests</a></li>
                    <li><a href="#" class="hover:text-blue-400">Analytics</a></li>
                    <li><a href="#" class="hover:text-blue-400">Sécurité</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white mb-4">Légal</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="#" class="hover:text-blue-400">Confidentialité</a></li>
                    <li><a href="#" class="hover:text-blue-400">Conditions</a></li>
                    <li><a href="#" class="hover:text-blue-400">Cookies</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-700 pt-8 text-center text-gray-500 text-sm">
            © {{ date('Y') }} Quiz App — Tous droits réservés
        </div>
    </div>
</footer>

</body>
</html>
