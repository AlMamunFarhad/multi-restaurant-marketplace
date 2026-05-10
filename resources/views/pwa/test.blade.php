<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWA Test - Foodigo</title>
    
    @laravelPWA
    
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .info { background-color: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <div class="container">
        <h1>PWA Test Page - Foodigo</h1>
        
        <div id="pwa-status">
            <h2>PWA Status</h2>
            <div id="manifest-status" class="status info">Checking manifest...</div>
            <div id="sw-status" class="status info">Checking service worker...</div>
            <div id="install-status" class="status info">Checking install prompt...</div>
        </div>
        
        <h2>Test Links</h2>
        <ul>
            <li><a href="/manifest.json" target="_blank">View Manifest</a></li>
            <li><a href="/service-worker.js" target="_blank">View Service Worker</a></li>
            <li><a href="/images/icons/icon-512x512.png" target="_blank">View Icon</a></li>
        </ul>
        
        <h2>Install Instructions</h2>
        <p>To test the PWA:</p>
        <ol>
            <li>Open Chrome DevTools (F12)</li>
            <li>Go to Application tab</li>
            <li>Check Manifest and Service Workers sections</li>
            <li>Look for "Install" button in the address bar</li>
        </ol>
    </div>

    <script>
        // Check manifest
        fetch('/manifest.json')
            .then(response => response.json())
            .then(data => {
                document.getElementById('manifest-status').innerHTML = 
                    '<strong>✅ Manifest:</strong> Loaded successfully';
                document.getElementById('manifest-status').className = 'status success';
            })
            .catch(error => {
                document.getElementById('manifest-status').innerHTML = 
                    '<strong>❌ Manifest:</strong> Failed to load';
                document.getElementById('manifest-status').className = 'status error';
            });

        // Check service worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations()
                .then(registrations => {
                    if (registrations.length > 0) {
                        document.getElementById('sw-status').innerHTML = 
                            '<strong>✅ Service Worker:</strong> Registered (' + registrations.length + ')';
                        document.getElementById('sw-status').className = 'status success';
                    } else {
                        document.getElementById('sw-status').innerHTML = 
                            '<strong>⚠️ Service Worker:</strong> Not registered';
                        document.getElementById('sw-status').className = 'status error';
                    }
                });
        } else {
            document.getElementById('sw-status').innerHTML = 
                '<strong>❌ Service Worker:</strong> Not supported';
            document.getElementById('sw-status').className = 'status error';
        }

        // Check install prompt
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            document.getElementById('install-status').innerHTML = 
                '<strong>✅ Install Prompt:</strong> Available';
            document.getElementById('install-status').className = 'status success';
        });

        window.addEventListener('appinstalled', (evt) => {
            document.getElementById('install-status').innerHTML = 
                '<strong>✅ App Installed:</strong> Successfully';
            document.getElementById('install-status').className = 'status success';
        });
    </script>
</body>
</html> 