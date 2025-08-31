<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="max-w-4xl mx-auto py-8 px-4">
        <nav class="mb-8">
            <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800">← Retour au blog</a> |
            <a href="/" class="text-blue-600 hover:text-blue-800">Accueil</a> |
            <a href="/admin" class="text-blue-600 hover:text-blue-800">Administration</a>
        </nav>

        <article class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($post->image)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-64 object-cover">
            @endif

            <div class="p-8">
                <header class="mb-6">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>

                    <div class="text-gray-600 text-sm">
                        Publié le {{ $post->published_at ? $post->published_at->format('d/m/Y à H:i') : $post->created_at->format('d/m/Y à H:i') }}
                    </div>
                </header>

                <div class="prose prose-lg max-w-none">
                    {!! $post->content !!}
                </div>
            </div>
        </article>

        <div class="mt-8 text-center">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Retour au blog
            </a>
        </div>
    </div>
</body>
</html>
