<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Simple React</title>
    @vite(['resources/views/css/app.css', 'resources/views/js/app.jsx'])
    <style>
        body { 
            margin: 0;
            font-family: Arial, sans-serif; 
        }
        #loading {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div id="loading">
        <p>🔄 Chargement de React...</p>
        <p id="status" style="font-size: 14px; color: #666;"></p>
    </div>
    <div id="app"></div>
    
    <script>
        console.log('=== DÉBUT DU TEST ===');
        
        let loadingEl = document.getElementById('loading');
        let statusEl = document.getElementById('status');
        
        function updateStatus(msg, isError = false) {
            console.log(msg);
            statusEl.textContent = msg;
            statusEl.style.color = isError ? '#ef4444' : '#10b981';
        }
        
        // Vérifier si le DOM est chargé
        if (document.readyState === 'loading') {
            updateStatus('DOM en cours de chargement...');
            document.addEventListener('DOMContentLoaded', function() {
                updateStatus('✓ DOM chargé');
            });
        } else {
            updateStatus('✓ DOM déjà chargé');
        }
        
        // Vérifier l'élément #app
        setTimeout(function() {
            const appEl = document.getElementById('app');
            console.log('Element #app:', appEl);
            console.log('Enfants de #app:', appEl?.children.length);
            
            if (appEl) {
                updateStatus('✓ Élément #app trouvé');
                
                // Vérifier si React a monté quelque chose
                setTimeout(function() {
                    if (appEl.children.length > 0) {
                        updateStatus('✓ React a monté l\'application!');
                        loadingEl.style.display = 'none';
                    } else {
                        updateStatus('✗ React ne s\'est pas monté (div #app vide)', true);
                        
                        // Afficher plus d'infos
                        console.log('window.React:', typeof window.React);
                        console.log('window.ReactDOM:', typeof window.ReactDOM);
                    }
                }, 2000);
            } else {
                updateStatus('✗ Élément #app non trouvé!', true);
            }
        }, 100);
        
        // Capturer les erreurs
        window.addEventListener('error', function(e) {
            console.error('ERREUR GLOBALE:', e.error);
            updateStatus('✗ Erreur: ' + (e.message || 'Erreur inconnue'), true);
        });
        
        window.addEventListener('unhandledrejection', function(e) {
            console.error('PROMESSE REJETÉE:', e.reason);
            updateStatus('✗ Promise rejetée: ' + e.reason, true);
        });
    </script>
</body>
</html>
