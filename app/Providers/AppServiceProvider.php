<?php

namespace App\Providers;

use App\Mail\Transport\GraphTransport;
use App\Models\ContactSubmission;
use App\Models\InternInterest;
use App\Services\Microsoft\Graph;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Mail;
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
        Mail::extend('graph', fn () => new GraphTransport($this->app->make(Graph::class)));

        // Short, stable names for the form records a conversation points to.
        Relation::enforceMorphMap([
            'contact_submission' => ContactSubmission::class,
            'intern_interest' => InternInterest::class,
        ]);
    }
}
