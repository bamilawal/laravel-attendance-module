<?php

namespace Bamilawal\AttendanceModule\Providers;

use Bamilawal\AttendanceModule\Models\Attendance;
use Bamilawal\AttendanceModule\Policies\AttendancePolicy;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

use Bamilawal\AttendanceModule\Console\Commands\MarkAttendance;
use Bamilawal\AttendanceModule\Console\Commands\BulkMarkAttendance;
use Bamilawal\AttendanceModule\Console\Commands\AttendanceSummary;
use Bamilawal\AttendanceModule\Console\Commands\ExportAttendanceExcel;
use Bamilawal\AttendanceModule\Console\Commands\ExportAttendancePdf;
use Bamilawal\AttendanceModule\Console\Commands\DeleteAttendance;

class AttendanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merge package config
        $this->mergeConfigFrom(
            __DIR__ . '/../config/attendance-module.php',
            'attendance-module'
        );
    }

    public function boot(): void
    {
        // Policies
        Gate::policy(Attendance::class, AttendancePolicy::class);

        // Publish config
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/attendance-module.php' => config_path('attendance-module.php'),
            ], 'attendance-module');

            // Publish PDF views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/attendance-module'),
            ], 'attendance-module');

            // Register Artisan commands
            $this->commands([
                MarkAttendance::class,
                BulkMarkAttendance::class,
                AttendanceSummary::class,
                ExportAttendanceExcel::class,
                ExportAttendancePdf::class,
                DeleteAttendance::class,
            ]);
        }

        // Load views for PDF exports
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'attendance-module');

        // Optional: load routes if you have API endpoints
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');

        // Optional: load migrations if using package migrations
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
