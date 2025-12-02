<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MotivAI — Test Tailwind</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <section class="min-h-screen flex items-center justify-center">
        <div class="text-center space-y-6 px-6">

            <h1 class="text-4xl md:text-6xl font-bold text-gray-900">
                Bienvenue sur <span class="text-blue-600">MotivAI</span>
            </h1>

            <p class="text-gray-600 text-lg max-w-xl mx-auto">
                Ceci est une page de test pour vérifier le bon fonctionnement de
                <span class="font-semibold text-gray-800">Tailwind CSS</span> dans votre projet Laravel.
            </p>

            <a
                href="#"
                class="inline-block px-6 py-3 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Commencer
            </a>

        </div>
    </section>

</body>
</html>
