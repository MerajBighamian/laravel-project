<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class UserDevice extends Model
{
    protected $fillable = [
        'user_id',
        'device_id',
        'device_name',
        'ip_address',
        'user_agent',
        'last_activity',
        'is_active',
    ];

    protected $casts = [
        'last_activity' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate unique device ID based on user agent and IP
     */
    public static function generateDeviceId(string $userAgent, string $ip): string
    {
        return hash('sha256', $userAgent . $ip);
    }

    /**
     * Get device name from user agent
     */
    public static function getDeviceName(string $userAgent): string
    {
        $browser = 'Unknown Browser';
        $os = 'Unknown OS';

        // Detect browser
        if (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Edge';
        }

        // Detect OS
        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iOS|iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
        }

        return "{$browser} - {$os}";
    }

    /**
     * Register or update device
     */
    public static function registerDevice(int $userId): self
    {
        $userAgent = request()->userAgent() ?? 'Unknown';
        $ip = request()->ip() ?? '0.0.0.0';
        $deviceId = static::generateDeviceId($userAgent, $ip);

        return static::updateOrCreate(
            [
                'user_id' => $userId,
                'device_id' => $deviceId,
            ],
            [
                'device_name' => static::getDeviceName($userAgent),
                'ip_address' => $ip,
                'user_agent' => $userAgent,
                'last_activity' => now(),
                'is_active' => true,
            ]
        );
    }

    /**
     * Check if user can login from this device
     */
    public static function canLogin(int $userId): bool
    {
        $userAgent = request()->userAgent() ?? 'Unknown';
        $ip = request()->ip() ?? '0.0.0.0';
        $deviceId = static::generateDeviceId($userAgent, $ip);

        // Check if this device is already registered
        $existingDevice = static::where('user_id', $userId)
            ->where('device_id', $deviceId)
            ->first();

        if ($existingDevice) {
            return true; // Same device can login
        }

        // Check if user has any active devices
        $activeDevicesCount = static::where('user_id', $userId)
            ->where('is_active', true)
            ->count();

        return $activeDevicesCount < 4; // Can login if no active devices
    }

    /**
     * Deactivate all other devices for this user
     */
    public static function deactivateOtherDevices(int $userId, string $currentDeviceId): void
    {
        static::where('user_id', $userId)
            ->where('device_id', '!=', $currentDeviceId)
            ->update(['is_active' => false]);
    }
}
