<?php

namespace Bamilawal\LaravelNotificationSuite\Licensing;

use Illuminate\Support\Facades\File;

class LicenseManager
{
    protected static string $path = 'storage/app/notification-suite.license.json';

    public static function store(array $data): void
    {
        File::put(
            base_path(self::$path),
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }

    public static function get(): ?array
    {
        if (!File::exists(base_path(self::$path))) {
            return null;
        }

        return json_decode(
            File::get(base_path(self::$path)),
            true
        );
    }

    public static function isActivated(): bool
    {
        return self::get() !== null;
    }
}
