<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MotivAI – Landing</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<section class="min-h-screen flex items-center justify-center">
    <div class="text-center space-y-4">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900">
            Bienvenue sur <span class="text-blue-600">MotivAI</span>
        </h1>
        <p class="text-gray-600 max-w-xl mx-auto">
            Générateur intelligent de lettres de motivation, propulsé par l’IA.
        </p>
        <a href="{{ route('dashboard') }}"
           class="inline-block px-6 py-3 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
            Accéder au tableau de bord
        </a>
    </div>
</section>

</body>
</html>
