<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Test Basique</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { background: #f0f0f0; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>✅ Laravel fonctionne!</h1>
    
    <div class="box">
        <h3>Test des chemins de fichiers:</h3>
        <ul>
            <li>Manifest existe: 
                @if(file_exists(public_path('build/manifest.json')))
                    <span class="success">OUI ✓</span>
                @else
                    <span class="error">NON ✗</span>
                @endif
            </li>
            <li>CSS existe: 
                @if(file_exists(public_path('build/assets/app-BKipaI2n.css')))
                    <span class="success">OUI ✓</span>
                @else
                    <span class="error">NON ✗</span>
                @endif
            </li>
            <li>JS existe: 
                @if(file_exists(public_path('build/assets/app-C1UtSb6J.js')))
                    <span class="success">OUI ✓</span>
                @else
                    <span class="error">NON ✗</span>
                @endif
            </li>
        </ul>
    </div>

    <div class="box">
        <h3>URLs générées:</h3>
        <p>CSS URL: <code>{{ asset('build/assets/app-BKipaI2n.css') }}</code></p>
        <p>JS URL: <code>{{ asset('build/assets/app-C1UtSb6J.js') }}</code></p>
    </div>

    <div class="box">
        <h3>Test de chargement manuel des assets:</h3>
        <link rel="stylesheet" href="{{ asset('build/assets/app-BKipaI2n.css') }}" onerror="console.error('CSS failed to load')">
        <script src="{{ asset('build/assets/app-C1UtSb6J.js') }}" onerror="console.error('JS failed to load')"></script>
        <div id="app"></div>
        <p id="react-status">En attente de React...</p>
    </div>

    <script>
        console.log('Page chargée');
        console.log('CSS URL:', '{{ asset('build/assets/app-BKipaI2n.css') }}');
        console.log('JS URL:', '{{ asset('build/assets/app-C1UtSb6J.js') }}');
        
        setTimeout(() => {
            const app = document.getElementById('app');
            const status = document.getElementById('react-status');
            if (app && app.children.length > 0) {
                status.innerHTML = '<span class="success">✓ React a monté!</span>';
            } else {
                status.innerHTML = '<span class="error">✗ React ne s\'est pas monté</span>';
            }
        }, 2000);
    </script>
</body>
</html>
