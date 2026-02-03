<?php

namespace Bamilawal\LaravelNotificationSuite\Licensing;

use Illuminate\Support\Facades\Http;

class LicenseValidator
{
    public static function validate(string $purchaseCode): array
    {
        $response = Http::post('https://your-domain.com/api/license/validate', [
            'purchase_code' => $purchaseCode,
            'fingerprint' => InstallationFingerprint::generate(),
            'environment' => app()->environment(),
            'package' => 'laravel-notification-suite',
        ]);

        if (! $response->successful()) {
            throw new \Exception('Unable to validate license.');
        }

        return $response->json();
    }
}
