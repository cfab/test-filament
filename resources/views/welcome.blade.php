<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mon Site avec Filament</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full text-center">
            <div class="bg-white rounded-lg shadow-md p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    🚀 Laravel + Filament
                </h1>

                <p class="text-gray-600 mb-8">
                    Votre site est maintenant configuré avec Filament 4 et un système de blog fonctionnel !
                </p>

                <div class="space-y-4">
                    <a href="/blog" class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                        📝 Voir le Blog
                    </a>

                    <a href="/admin" class="block w-full bg-amber-600 text-white py-3 px-4 rounded-lg hover:bg-amber-700 transition-colors">
                        ⚡ Administration Filament
                    </a>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-500">
                        Laravel {{ app()->version() }} + Filament 4.0
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
