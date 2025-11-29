<?php

namespace App\Providers;

use App\Models\Acta;
use App\Models\Documento;
use App\Models\Reunion;
use App\Policies\ActaPolicy;
use App\Policies\DocumentoPolicy;
use App\Policies\ReunionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Reunion::class => ReunionPolicy::class,
        Acta::class => ActaPolicy::class,
        Documento::class => DocumentoPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar las políticas
        $this->registerPolicies();
    }

    /**
     * Register the application's policies.
     */
    protected function registerPolicies(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
