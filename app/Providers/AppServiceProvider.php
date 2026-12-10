<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\TechnologyAuditRequest;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        Paginator::useBootstrapFive();

        View::composer('admin.layout', function ($view) {
            $newContacts = 0;
            $newAudits = 0;

            try {
                if (Schema::hasTable('contacts')) {
                    $newContacts = Contact::where('status', 'New')->count();
                }
                if (Schema::hasTable('technology_audit_requests')) {
                    $newAudits = TechnologyAuditRequest::where('status', 'New')->count();
                }
            } catch (Throwable) {
                // Keep zero counts if DB is not initialized yet
            }

            $view->with([
                'sidebarNewContacts' => $newContacts,
                'sidebarNewAudits' => $newAudits,
            ]);
        });
    }
}
