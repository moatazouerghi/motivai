<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MotivAI – Dashboard</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex flex-col">
    <header class="border-b bg-white">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="font-bold text-xl text-gray-900">
                MotivAI
            </div>
            <nav class="text-sm text-gray-600 space-x-4">
                <a href="{{ route('landing') }}" class="hover:text-blue-600">Accueil</a>
                <span class="text-gray-400">|</span>
                <span class="text-gray-500">Dashboard (stub)</span>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        <div class="max-w-5xl mx-auto px-4 py-10">
            <h1 class="text-2xl font-semibold text-gray-900 mb-4">
                Tableau de bord (Sprint 0)
            </h1>
            <p class="text-gray-600">
                Ici, tu ajouteras plus tard : l’historique de lettres, les statistiques, les raccourcis de génération, etc.
            </p>
        </div>
    </main>
</div>

</body>
</html>
