<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWA Debug - Foodigo</title>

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
        .debug-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PWA Debug Page - Foodigo</h1>

        <div id="pwa-status">
            <h2>PWA Status</h2>
            <div id="manifest-status" class="status info">Checking manifest...</div>
            <div id="sw-status" class="status info">Checking service worker...</div>
            <div id="install-status" class="status info">Checking install prompt...</div>
            <div id="logo-status" class="status info">Checking logo...</div>
            <div id="favicon-status" class="status info">Checking favicon...</div>
        </div>

        <div id="debug-info">
            <h2>Debug Information</h2>
            <div id="settings-debug" class="debug-info">Loading settings...</div>
        </div>

        <h2>Test Links</h2>
        <ul>
            <li><a href="/manifest.json" target="_blank">View Manifest</a></li>
            <li><a href="/service-worker.js" target="_blank">View Service Worker</a></li>
            <li><a href="/images/icons/icon-512x512.png" target="_blank">View Default Icon</a></li>
        </ul>

        <h2>Console Instructions</h2>
        <p>Open Chrome DevTools (F12) and check the Console tab for detailed logs.</p>
    </div>

    <script>
        // Debug settings
        @php
            $settings = Modules\GlobalSetting\App\Models\GlobalSetting::get()->keyBy('key');
            $logoPath = $settings->get('logo')->value ?? null;
            $faviconPath = $settings->get('favicon')->value ?? null;
            $isSvg = $logoPath && pathinfo($logoPath, PATHINFO_EXTENSION) === 'svg';
        @endphp

        const settings = @json($settings);
        const logoPath = '{{ $logoPath }}';
        const faviconPath = '{{ $faviconPath }}';
        const isSvg = {{ $isSvg ? 'true' : 'false' }};

        console.log('Settings from database:', settings);
        console.log('Logo path:', logoPath);
        console.log('Favicon path:', faviconPath);
        console.log('Is SVG:', isSvg);

        document.getElementById('settings-debug').innerHTML = `
            <strong>Database Settings:</strong><br>
            App Name: ${settings['app_name']?.value || 'Not set'}<br>
            Logo: ${settings['logo']?.value || 'Not set'}<br>
            Logo Type: ${isSvg ? 'SVG (using PNG fallback)' : 'PNG/Other'}<br>
            Favicon: ${settings['favicon']?.value || 'Not set'}<br>
        `;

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
                    '<strong>✅ Manifest:</strong> Loaded successfully<br>Name: ' + data.name;
                document.getElementById('manifest-status').className = 'status success';
            })
            .catch(error => {
                console.error('Manifest error:', error);
                document.getElementById('manifest-status').innerHTML =
                    '<strong>❌ Manifest:</strong> Failed to load<br>Error: ' + error.message;
                document.getElementById('manifest-status').className = 'status error';
            });

        // Check logo
        @if($settings->get('logo'))
            const logoUrl = '{{ asset($settings->get("logo")->value) }}';
            const logoImg = new Image();
            logoImg.onload = function() {
                document.getElementById('logo-status').innerHTML =
                    '<strong>✅ Logo:</strong> Loaded successfully<br>URL: ' + logoUrl;
                document.getElementById('logo-status').className = 'status success';
            };
            logoImg.onerror = function() {
                document.getElementById('logo-status').innerHTML =
                    '<strong>❌ Logo:</strong> Failed to load<br>URL: ' + logoUrl;
                document.getElementById('logo-status').className = 'status error';
            };
            logoImg.src = logoUrl;
        @else
            document.getElementById('logo-status').innerHTML =
                '<strong>⚠️ Logo:</strong> Not set in database';
            document.getElementById('logo-status').className = 'status warning';
        @endif

        // Check favicon
        @if($settings->get('favicon'))
            const faviconUrl = '{{ asset($settings->get("favicon")->value) }}';
            const faviconImg = new Image();
            faviconImg.onload = function() {
                document.getElementById('favicon-status').innerHTML =
                    '<strong>✅ Favicon:</strong> Loaded successfully<br>URL: ' + faviconUrl;
                document.getElementById('favicon-status').className = 'status success';
            };
            faviconImg.onerror = function() {
                document.getElementById('favicon-status').innerHTML =
                    '<strong>❌ Favicon:</strong> Failed to load<br>URL: ' + faviconUrl;
                document.getElementById('favicon-status').className = 'status error';
            };
            faviconImg.src = faviconUrl;
        @else
            document.getElementById('favicon-status').innerHTML =
                '<strong>⚠️ Favicon:</strong> Not set in database';
            document.getElementById('favicon-status').className = 'status warning';
        @endif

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
