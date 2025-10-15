<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blog Simples</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #1e40af; }
        .post { border-bottom: 1px solid #eee; padding: 15px 0; }
        .post:last-child { border-bottom: none; }
        .post h2 { margin-top: 0; color: #059669; }
        .post p { color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Últimos Posts do Blog</h1>

        @foreach ($posts as $post)
            <div class="post">
                <h2>{{ $post->title }}</h2>
                {{-- Exibe uma prévia do conteúdo (limite de 150 caracteres) --}}
                <p>{{ Str::limit($post->content, 150) }}</p>
            </div>
        @endforeach

        @if ($posts->isEmpty())
            <p>Nenhum post encontrado.</p>
        @endif
    </div>
</body>
</html>