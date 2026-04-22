@extends('layouts.app')

@section('content')
    <!-- Section Héro -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
        <div class="container mx-auto px-4 py-16 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Bienvenue sur LearnFlex</h1>
            <p class="text-xl mb-8">Maîtrisez Flexbox et Tailwind CSS en toute simplicité</p>
            <a href="#" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Commencer gratuitement
            </a>
        </div>
    </div>

    <!-- Section Fonctionnalités -->
    <div class="container mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold text-center mb-8">Pourquoi choisir LearnFlex ?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-book-open text-4xl mb-3 text-blue-500"></i>
                <h3 class="text-xl font-semibold mb-2">Cours interactifs</h3>
                <p class="text-gray-600">Apprenez à votre rythme avec des leçons structurées et pratiques.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-laptop-code text-4xl mb-3 text-blue-500"></i>
                <h3 class="text-xl font-semibold mb-2">Exercices pratiques</h3>
                <p class="text-gray-600">Mettez en pratique vos connaissances avec des défis concrets.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <i class="fas fa-trophy text-4xl mb-3 text-blue-500"></i>
                <h3 class="text-xl font-semibold mb-2">Certification</h3>
                <p class="text-gray-600">Obtenez un certificat à la fin de votre parcours.</p>
            </div>
        </div>
    </div>

    <!-- Section Cours populaires -->
    <div class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">Cours populaires</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-blue-500 h-32 flex items-center justify-center text-white text-3xl">🎨</div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Flexbox Mastery</h3>
                        <p class="text-gray-600 text-sm mb-2">Apprenez tous les secrets de Flexbox</p>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-600 font-bold">Gratuit</span>
                            <a href="#" class="text-blue-500 hover:underline">Voir le cours →</a>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-green-500 h-32 flex items-center justify-center text-white text-3xl">🎯</div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Tailwind CSS</h3>
                        <p class="text-gray-600 text-sm mb-2">Créez des designs modernes rapidement</p>
                        <div class="flex justify-between items-center">
                            <span class="text-green-600 font-bold">Gratuit</span>
                            <a href="#" class="text-blue-500 hover:underline">Voir le cours →</a>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-purple-500 h-32 flex items-center justify-center text-white text-3xl">📱</div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg mb-1">Responsive Design</h3>
                        <p class="text-gray-600 text-sm mb-2">Sites adaptés à tous les écrans</p>
                        <div class="flex justify-between items-center">
                            <span class="text-purple-600 font-bold">Gratuit</span>
                            <a href="#" class="text-blue-500 hover:underline">Voir le cours →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Témoignages -->
    <div class="container mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold text-center mb-8">Ce que nos étudiants disent</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <p class="text-gray-600 italic mb-3">"LearnFlex m'a permis de maîtriser Flexbox en seulement une semaine !"</p>
                <div class="font-semibold">— Marie D.</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-md">
                <p class="text-gray-600 italic mb-3">"Les exercices sont très pratiques et bien expliqués."</p>
                <div class="font-semibold">— Thomas L.</div>
            </div>
        </div>
    </div>

    <!-- Section Appel à l'action -->
    <div class="bg-blue-600 text-white py-12">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Prêt à apprendre ?</h2>
            <p class="text-lg mb-6">Rejoignez des milliers d'étudiants et commencez dès aujourd'hui</p>
            <a href="{{ route('register') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                S'inscrire maintenant
            </a>
        </div>
    </div>
@endsection