<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Social</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f4f4; }
        .card { background: white; padding: 2rem; border-radius: 10px; shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .btn { display: block; padding: 10px 20px; margin: 10px; border-radius: 5px; text-decoration: none; color: white; font-weight: bold; }
        .spotify { background: #1DB954; }
        .discord { background: #5865F2; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Iniciar Sesión</h2>
        <!-- @if (session('error'))
            <div style="color: red; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        @auth
            <div style="color: green; margin-bottom: 20px;">
                Ya estás logueado como: {{ auth()->user()->name }}
                <br>
                <a href="/dashboard">Ir al Dashboard</a>
            </div>
        @endauth -->
        <a href="/auth/spotify/redirect" class="btn spotify">Entrar con Spotify</a>
        <a href="/auth/discord/redirect" class="btn discord">Entrar con Discord</a>
    </div>
</body>
</html>