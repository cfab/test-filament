<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Mon Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-4xl mx-auto py-8 px-4">
        <header class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Blog</h1>
            <p class="text-gray-600">Découvrez nos derniers articles</p>
            <div class="mt-4">
                <a href="/" class="text-blue-600 hover:text-blue-800">← Retour à l'accueil</a> |
                <a href="/admin" class="text-blue-600 hover:text-blue-800">Administration</a>
            </div>
        </header>

        @if($posts->count() > 0)
            <div class="space-y-8">
                @foreach($posts as $post)
                    <article class="bg-white rounded-lg shadow-md overflow-hidden">
                        @if($post->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @endif

                        <div class="p-6">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-blue-600">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <div class="text-gray-600 text-sm mb-4">
                                Publié le {{ $post->published_at ? $post->published_at->format('d/m/Y à H:i') : $post->created_at->format('d/m/Y à H:i') }}
                            </div>

                            <div class="text-gray-700 mb-4">
                                {!! Str::limit(strip_tags($post->content), 200) !!}
                            </div>

                            <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                Lire la suite
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 text-6xl mb-4">📝</div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Aucun article publié</h2>
                <p class="text-gray-600 mb-4">Il n'y a pas encore d'articles publiés sur ce blog.</p>
                <a href="/admin" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Créer le premier article
                </a>
            </div>
        @endif
    </div>
</body>
</html>
