# Installation Guide - SmartChatCommerce

Follow these steps to install and configure the SmartChatCommerce module in your Foodigo environment.

## 1. Prerequisites
*   Laravel 10.x or higher.
*   `nwidart/laravel-modules` package installed and configured.
*   Active Foodigo database connection.

## 2. Installation Steps

### Step 1: Upload Module
Copy the `SmartChatCommerce` folder into the `Modules/` directory of your Laravel project.

### Step 2: Enable Module
Ensure the module is enabled in `modules_statuses.json`:
```json
{
    "SmartChatCommerce": true
}
```

### Step 3: Database Migrations
Run the migrations to create the necessary chat tables:
```bash
php artisan module:migrate SmartChatCommerce
```

### Step 4: Asset Setup
If the module uses custom JS/CSS in the resources folder, ensure they are compiled or accessible.
*   Note: The current version uses Vanilla CSS/JS injected directly via the Service Provider for zero-config deployment.

### Step 5: Cache Clearing
Clear the application cache to register new routes and service providers:
```bash
php artisan module:route:cache
php artisan config:clear
php artisan view:clear
```

## 3. Configuration
Add any necessary environment variables to your `.env` file (Required for future AI phases):

```env
SMART_CHAT_AI_PROVIDER=deepseek
SMART_CHAT_AI_KEY=your_api_key_here
SMART_CHAT_REALTIME=false
```

## 4. Verification
1.  Visit the frontend of your website.
2.  Look for the floating chat icon in the bottom right corner.
3.  Click it and type "hello" to verify the system response.

## 5. Troubleshooting
*   **Icon not showing:** Check if `SmartChatCommerceServiceProvider` is registered in `config/app.php` (if not auto-discovered) or if the module is enabled.
*   **404 on API calls:** Run `php artisan route:list | grep smart-chat` to ensure routes are registered.
*   **DB Errors:** Ensure migrations were run successfully.
