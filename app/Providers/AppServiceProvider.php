<?php

namespace App\Providers;

use App\Models\ContactSubmission;
use App\Models\InternInterest;
use Illuminate\Database\Eloquent\Relations\Relation;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        // Short, stable names for the form records a conversation points to.
        Relation::enforceMorphMap([
            'contact_submission' => ContactSubmission::class,
            'intern_interest' => InternInterest::class,
        ]);
    }
}
