<?php


namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Event; 

// Auth & Profiles
use Modules\Auth\Events\UserRegistered;
use Modules\Membership\Listeners\CreateMembershipRecord;
use Modules\Directory\Listeners\CreateDirectoryProfile;

// Certifications
use Modules\Certification\Events\CertificationApproved;
use Modules\Membership\Listeners\UpdateDirectoryStatus;

// Products & QR Core (Added this to support your unified provider strategy)
use Modules\Products\Events\ProductCreated;
use Modules\Products\Listeners\GenerateProductQrCode;

class ModularServiceProvider extends ServiceProvider
{
    public function boot(): void
    {

        $modules = [
            'Admin',
            'Auth',
            'Directory',
            'Certification',
            'Membership',
            'Products',
            'Support',
            'Events'
        ];

        foreach ($modules as $module) {
        $modulePath = base_path("src/{$module}");

        // 1. AUTOMATICALLY LOAD MIGRATIONS
        $migrationPath = "{$modulePath}/Database/Migrations";
        if (is_dir($migrationPath)) {
            $this->loadMigrationsFrom($migrationPath);
        }

        // 2. LOAD ROUTES
        $routeFile = "{$modulePath}/Routes/api.php";
        if (file_exists($routeFile)) {
            $prefix = 'api/v1/' . strtolower($module); 
            Route::prefix($prefix)
                ->middleware('api')
                ->group($routeFile);
            }
        }

        // ==========================================
        // EVENT-DRIVEN ARCHITECTURE (EDA) REGISTRY
        // ==========================================

        // When certification is approved, update membership record

        Event::listen(
            UserRegistered::class,
            CreateMembershipRecord::class
        );

        Event::listen(
            UserRegistered::class,
            CreateDirectoryProfile::class
        );

        // 2. When a PGS Certification is approved -> Update Directory Status
        Event::listen(
            CertificationApproved::class,
            UpdateDirectoryStatus::class
        );

        // 3. When a Product is added -> Ping the QR Core API
        Event::listen(
            ProductCreated::class,
            GenerateProductQrCode::class
        );
    }
}