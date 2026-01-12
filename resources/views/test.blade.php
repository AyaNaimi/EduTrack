<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test EduTrack</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .test-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .success { color: #10b981; }
        .error { color: #ef4444; }
        pre {
            background: #f3f4f6;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="test-box">
        <h1>🔍 Test de Diagnostic EduTrack</h1>
        
        <h2>✅ Laravel fonctionne!</h2>
        
        <h3>Vérification des fichiers Vite:</h3>
        <ul>
            <li>Manifest: 
                @if(file_exists(public_path('build/manifest.json')))
                    <span class="success">✓ Existe</span>
                @else
                    <span class="error">✗ Manquant</span>
                @endif
            </li>
            <li>CSS: 
                @if(file_exists(public_path('build/assets/app-BKipaI2n.css')))
                    <span class="success">✓ Existe</span>
                @else
                    <span class="error">✗ Manquant</span>
                @endif
            </li>
            <li>JS: 
                @if(file_exists(public_path('build/assets/app-C1UtSb6J.js')))
                    <span class="success">✓ Existe</span>
                @else
                    <span class="error">✗ Manquant</span>
                @endif
            </li>
        </ul>

        <h3>Contenu du Manifest:</h3>
        <pre>{{ file_exists(public_path('build/manifest.json')) ? file_get_contents(public_path('build/manifest.json')) : 'Fichier non trouvé' }}</pre>

        <h3>Directive @vite génère:</h3>
        <div>
            @vite(['resources/views/css/app.css', 'resources/views/js/app.jsx'])
        </div>

        <hr style="margin: 20px 0;">
        
        <a href="/" style="color: #4f46e5; text-decoration: none;">← Retour à l'application</a>
    </div>
</body>
</html>
