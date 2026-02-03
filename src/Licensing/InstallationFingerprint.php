<?php

namespace Bamilawal\LaravelNotificationSuite\Licensing;

class InstallationFingerprint
{
    public static function generate(): string
    {
        return hash('sha256', implode('|', [
            config('app.name'),
            base_path(),
            php_uname(),
        ]));
    }
}
