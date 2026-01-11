<?php

namespace App\Providers;

use App\Models\LedgerEntry;
use App\Observers\LedgerEntryObserver;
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
        // Register observer to prevent hard deletion of ledger entries
        LedgerEntry::observe(LedgerEntryObserver::class);
    }
}
