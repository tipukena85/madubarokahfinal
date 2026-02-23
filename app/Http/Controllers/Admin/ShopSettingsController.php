<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ShopSettingsController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $settings = $this->getShopSettings();
        
        // Add notification settings
        $notificationSettings = [
            'driver' => config('services.notification.driver', 'log'),
            'enabled' => config('services.notification.enabled', true),
            'telegram_bot_token' => config('services.telegram.bot_token', ''),
            'telegram_chat_id' => config('services.telegram.chat_id', ''),
            'fonnte_api_token' => config('services.fonnte.api_token', ''),
        ];
        
        // Get notification service status
        $notificationStatus = $this->notificationService->getStatus();
        
        return view('admin.settings.shop', compact('settings', 'notificationSettings', 'notificationStatus'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'tagline' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:100',
            'facebook' => 'nullable|string|max:100',
            'warehouse_city_id' => 'required|integer',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $settings = $request->only([
            'name',
            'tagline',
            'address',
            'phone',
            'email',
            'whatsapp',
            'instagram',
            'facebook',
            'warehouse_city_id'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('shop', 'public');
            $settings['logo'] = $logoPath;
        }

        // Save to cache
        Cache::put('shop_settings', $settings, now()->addDays(30));

        // Update shop.php config file
        $configUpdated = $this->updateShopConfigFile($settings);

        if ($configUpdated) {
            return redirect()->route('admin.settings.shop')
                ->with('success', 'Pengaturan toko berhasil disimpan!');
        } else {
            // Config update failed, but cache was updated
            return redirect()->route('admin.settings.shop')
                ->with('warning', 'Pengaturan disimpan ke cache, tetapi gagal memperbarui file konfigurasi. Perubahan mungkin tidak permanen.');
        }
    }

    private function getShopSettings()
    {
        // Get from cache, fallback to config
        return Cache::get('shop_settings', config('shop'));
    }

    public static function getSetting($key, $default = null)
    {
        $settings = Cache::get('shop_settings', config('shop'));
        return data_get($settings, $key, $default);
    }

    /**
     * Update notification settings
     */
    public function updateNotification(Request $request)
    {
        $request->validate([
            'notification_driver' => 'required|in:log,telegram,fonnte',
            'notification_enabled' => 'nullable|boolean',
            'telegram_bot_token' => 'nullable|string|max:255',
            'telegram_chat_id' => 'nullable|string|max:50',
            'fonnte_api_token' => 'nullable|string|max:255',
        ]);

        try {
            $envPath = base_path('.env');
            $envContent = File::get($envPath);

            // Update notification driver
            $envContent = $this->updateEnvValue($envContent, 'NOTIFICATION_DRIVER', $request->notification_driver);
            $envContent = $this->updateEnvValue($envContent, 'NOTIFICATION_ENABLED', $request->has('notification_enabled') ? 'true' : 'false');

            // Update Telegram settings
            if ($request->telegram_bot_token) {
                $envContent = $this->updateEnvValue($envContent, 'TELEGRAM_BOT_TOKEN', $request->telegram_bot_token);
            }
            if ($request->telegram_chat_id) {
                $envContent = $this->updateEnvValue($envContent, 'TELEGRAM_CHAT_ID', $request->telegram_chat_id);
            }

            // Update Fonnte settings
            if ($request->fonnte_api_token) {
                $envContent = $this->updateEnvValue($envContent, 'FONNTE_API_TOKEN', $request->fonnte_api_token);
            }

            File::put($envPath, $envContent);

            // Clear config cache
            \Artisan::call('config:clear');

            return redirect()->route('admin.settings.shop')
                ->with('success', 'Pengaturan notifikasi berhasil disimpan!');

        } catch (\Exception $e) {
            \Log::error('Failed to update notification settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal menyimpan pengaturan: ' . $e->getMessage());
        }
    }

    /**
     * Test notification
     */
    public function testNotification(Request $request)
    {
        try {
            $result = $this->notificationService->sendMessage(
                $request->test_phone ?? '085141205814',
                "🔔 *Test Notifikasi*\n\nIni adalah pesan test dari *" . config('shop.name', 'Toko') . "*.\n\nJika Anda menerima pesan ini, notifikasi berfungsi dengan baik! ✅\n\nWaktu: " . now()->format('d/m/Y H:i:s')
            );

            // Always return JSON for this endpoint
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json($result);
            }

            // Fallback: still return JSON (endpoint is primarily for AJAX)
            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Helper to update .env value
     */
    private function updateEnvValue($envContent, $key, $value)
    {
        $pattern = "/^{$key}=.*/m";
        $replacement = "{$key}={$value}";

        if (preg_match($pattern, $envContent)) {
            return preg_replace($pattern, $replacement, $envContent);
        } else {
            return $envContent . "\n{$replacement}";
        }
    }

    private function updateShopConfigFile($settings)
    {
        try {
            $configPath = config_path('shop.php');
            
            // Get current config to preserve non-editable values
            $currentConfig = config('shop');
            
            // Update only the editable fields
            $updatedConfig = array_merge($currentConfig, [
                'name' => $settings['name'] ?? $currentConfig['name'],
                'tagline' => $settings['tagline'] ?? $currentConfig['tagline'],
                'address' => $settings['address'] ?? $currentConfig['address'],
                'phone' => $settings['phone'] ?? $currentConfig['phone'],
                'email' => $settings['email'] ?? $currentConfig['email'],
                'whatsapp' => $settings['whatsapp'] ?? $currentConfig['whatsapp'],
                'instagram' => $settings['instagram'] ?? $currentConfig['instagram'],
                'facebook' => $settings['facebook'] ?? $currentConfig['facebook'],
                'warehouse_city_id' => (int)($settings['warehouse_city_id'] ?? $currentConfig['warehouse_city_id']),
            ]);
            
            // Handle logo separately if provided
            if (isset($settings['logo']) && !empty($settings['logo'])) {
                $updatedConfig['logo'] = $settings['logo'];
            }
            
            // Generate the complete config file content
            $configContent = $this->generateConfigContent($updatedConfig);
            
            // Write the updated content back to the file
            File::put($configPath, $configContent);

            // Clear config cache to apply changes
            \Illuminate\Support\Facades\Artisan::call('config:clear');

            return true;
        } catch (\Exception $e) {
            // Log error but don't interrupt the process
            \Log::error('Failed to update shop config file: ' . $e->getMessage());
            return false;
        }
    }
    
    private function generateConfigContent($config)
    {
        $content = "<?php\n\nreturn [\n";
        $content .= "    // Informasi Toko\n";
        $content .= "    'name' => '" . addslashes($config['name']) . "',\n";
        $content .= "    'tagline' => '" . addslashes($config['tagline']) . "',\n";
        $content .= "    'address' => '" . addslashes($config['address']) . "',\n";
        $content .= "    'phone' => '" . addslashes($config['phone']) . "',\n";
        $content .= "    'email' => '" . addslashes($config['email']) . "',\n";
        $content .= "    'logo' => '" . addslashes($config['logo']) . "',\n\n";
        
        $content .= "    // Social Media\n";
        $content .= "    'whatsapp' => '" . addslashes($config['whatsapp'] ?? '') . "',\n";
        $content .= "    'instagram' => '" . addslashes($config['instagram'] ?? '') . "',\n";
        $content .= "    'facebook' => '" . addslashes($config['facebook'] ?? '') . "',\n\n";
        
        $content .= "    // Warehouse Location (Kudus)\n";
        $content .= "    'warehouse_city_id' => " . ($config['warehouse_city_id'] ?? 209) . ",\n";
        $content .= "    'warehouse_province_id' => " . ($config['warehouse_province_id'] ?? 10) . ",\n\n";
        
        // Preserve business hours and specialties if they exist
        if (isset($config['business_hours'])) {
            $content .= "    // Business Hours\n";
            $content .= "    'business_hours' => [\n";
            foreach ($config['business_hours'] as $key => $value) {
                $content .= "        '" . addslashes($key) . "' => '" . addslashes($value) . "',\n";
            }
            $content .= "    ],\n\n";
        }
        
        if (isset($config['specialties'])) {
            $content .= "    // Product Specialties\n";
            $content .= "    'specialties' => [\n";
            foreach ($config['specialties'] as $specialty) {
                $content .= "        '" . addslashes($specialty) . "',\n";
            }
            $content .= "    ]\n";
        }
        
        $content .= "];\n";
        
        return $content;
    }
}
