<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Campaign;
use App\Policies\CampaignPolicy;
use App\Models\MessageTemplate;
use App\Policies\MessageTemplatePolicy;
use App\Models\CampaignSegment;
use App\Policies\CampaignSegmentPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Campaign::class => CampaignPolicy::class,
        MessageTemplate::class => MessageTemplatePolicy::class,
        CampaignSegment::class => CampaignSegmentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates if needed
        Gate::define('manage-campaigns', function ($user) {
            return $user->hasPermissionTo('manage campaigns');
        });
    }
}