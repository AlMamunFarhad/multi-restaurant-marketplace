<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWA Install Test - Foodigo</title>
    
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
        .warning { background-color: #fff3cd; color: #856404; }
        .install-btn {
            background: #ff6b35;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin: 10px 0;
        }
        .install-btn:hover {
            background: #e55a2b;
        }
        .install-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PWA Install Test - Foodigo</h1>
        
        <div id="pwa-status">
            <h2>PWA Requirements Check</h2>
            <div id="https-status" class="status info">Checking HTTPS...</div>
            <div id="manifest-status" class="status info">Checking manifest...</div>
            <div id="sw-status" class="status info">Checking service worker...</div>
            <div id="icons-status" class="status info">Checking icons...</div>
            <div id="install-status" class="status info">Checking install prompt...</div>
        </div>
        
        <div id="install-section" style="display: none;">
            <h2>Install PWA</h2>
            <button id="install-btn" class="install-btn" disabled>Install Foodigo PWA</button>
            <p id="install-note">Click the button above to install the PWA</p>
        </div>
        
        <div id="manual-install">
            <h2>Manual Installation</h2>
            <p>If the install button doesn't work, try these steps:</p>
            <ul>
                <li><strong>Chrome/Edge:</strong> Click the install icon in the address bar</li>
                <li><strong>Safari:</strong> Click Share → Add to Home Screen</li>
                <li><strong>Firefox:</strong> Click the install icon in the address bar</li>
            </ul>
        </div>
        
        <h2>Debug Information</h2>
        <div id="debug-info" style="background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px;">
            Loading debug information...
        </div>
    </div>

    <script>
        let deferredPrompt;
        const installBtn = document.getElementById('install-btn');
        const installSection = document.getElementById('install-section');
        
        // Check HTTPS
        if (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1') {
            document.getElementById('https-status').innerHTML = '<strong>✅ HTTPS:</strong> Secure connection (localhost/HTTPS)';
            document.getElementById('https-status').className = 'status success';
        } else {
            document.getElementById('https-status').innerHTML = '<strong>❌ HTTPS:</strong> Required for PWA installation';
            document.getElementById('https-status').className = 'status error';
        }
        
        // Check manifest
        fetch('/manifest.json')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Manifest data:', data);
                document.getElementById('manifest-status').innerHTML = 
                    '<strong>✅ Manifest:</strong> Valid JSON<br>Name: ' + data.name + '<br>Display: ' + data.display;
                document.getElementById('manifest-status').className = 'status success';
                
                // Check if manifest has required fields
                const required = ['name', 'short_name', 'start_url', 'display', 'icons'];
                const missing = required.filter(field => !data[field]);
                if (missing.length > 0) {
                    document.getElementById('manifest-status').innerHTML += '<br><strong>Missing:</strong> ' + missing.join(', ');
                    document.getElementById('manifest-status').className = 'status warning';
                }
            })
            .catch(error => {
                console.error('Manifest error:', error);
                document.getElementById('manifest-status').innerHTML = 
                    '<strong>❌ Manifest:</strong> Failed to load<br>Error: ' + error.message;
                document.getElementById('manifest-status').className = 'status error';
            });

        // Check service worker
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations()
                .then(registrations => {
                    console.log('Service Worker registrations:', registrations);
                    if (registrations.length > 0) {
                        document.getElementById('sw-status').innerHTML = 
                            '<strong>✅ Service Worker:</strong> Registered (' + registrations.length + ')<br>Scope: ' + registrations[0].scope;
                        document.getElementById('sw-status').className = 'status success';
                    } else {
                        document.getElementById('sw-status').innerHTML = 
                            '<strong>⚠️ Service Worker:</strong> Not registered';
                        document.getElementById('sw-status').className = 'status warning';
                    }
                })
                .catch(error => {
                    console.error('Service Worker check error:', error);
                    document.getElementById('sw-status').innerHTML = 
                        '<strong>❌ Service Worker:</strong> Error checking<br>Error: ' + error.message;
                    document.getElementById('sw-status').className = 'status error';
                });
        } else {
            document.getElementById('sw-status').innerHTML = 
                '<strong>❌ Service Worker:</strong> Not supported';
            document.getElementById('sw-status').className = 'status error';
        }

        // Check icons
        fetch('/manifest.json')
            .then(response => response.json())
            .then(data => {
                if (data.icons && data.icons.length > 0) {
                    const icon = data.icons[0];
                    const img = new Image();
                    img.onload = function() {
                        document.getElementById('icons-status').innerHTML = 
                            '<strong>✅ Icons:</strong> Loaded successfully<br>First icon: ' + icon.src;
                        document.getElementById('icons-status').className = 'status success';
                    };
                    img.onerror = function() {
                        document.getElementById('icons-status').innerHTML = 
                            '<strong>❌ Icons:</strong> Failed to load<br>First icon: ' + icon.src;
                        document.getElementById('icons-status').className = 'status error';
                    };
                    img.src = icon.src;
                } else {
                    document.getElementById('icons-status').innerHTML = 
                        '<strong>❌ Icons:</strong> No icons found in manifest';
                    document.getElementById('icons-status').className = 'status error';
                }
            })
            .catch(error => {
                document.getElementById('icons-status').innerHTML = 
                    '<strong>❌ Icons:</strong> Could not check icons';
                document.getElementById('icons-status').className = 'status error';
            });

        // Check install prompt
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            document.getElementById('install-status').innerHTML = 
                '<strong>✅ Install Prompt:</strong> Available - PWA can be installed!';
            document.getElementById('install-status').className = 'status success';
            
            // Show install button
            installSection.style.display = 'block';
            installBtn.disabled = false;
            
            installBtn.addEventListener('click', () => {
                installBtn.disabled = true;
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the install prompt');
                        document.getElementById('install-note').innerHTML = '✅ PWA installed successfully!';
                    } else {
                        console.log('User dismissed the install prompt');
                        document.getElementById('install-note').innerHTML = '❌ Installation was dismissed';
                    }
                    deferredPrompt = null;
                });
            });
        });

        window.addEventListener('appinstalled', (evt) => {
            document.getElementById('install-status').innerHTML = 
                '<strong>✅ App Installed:</strong> Successfully installed!';
            document.getElementById('install-status').className = 'status success';
            document.getElementById('install-note').innerHTML = '🎉 PWA has been installed!';
        });

        // Update debug info
        setTimeout(() => {
            const debugInfo = `
                <strong>PWA Install Requirements:</strong><br>
                • HTTPS: ${location.protocol === 'https:' || location.hostname === 'localhost' ? '✅' : '❌'}<br>
                • Manifest: ${document.getElementById('manifest-status').className.includes('success') ? '✅' : '❌'}<br>
                • Service Worker: ${document.getElementById('sw-status').className.includes('success') ? '✅' : '❌'}<br>
                • Icons: ${document.getElementById('icons-status').className.includes('success') ? '✅' : '❌'}<br>
                • Install Prompt: ${document.getElementById('install-status').className.includes('success') ? '✅' : '❌'}<br><br>
                <strong>Browser Info:</strong><br>
                • User Agent: ${navigator.userAgent}<br>
                • Platform: ${navigator.platform}<br>
                • Service Worker Support: ${'serviceWorker' in navigator ? 'Yes' : 'No'}<br>
                • PWA Install Support: ${'beforeinstallprompt' in window ? 'Yes' : 'No'}
            `;
            document.getElementById('debug-info').innerHTML = debugInfo;
        }, 2000);
    </script>
</body>
</html> 