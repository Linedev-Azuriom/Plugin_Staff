<?php

namespace Azuriom\Plugin\Staff\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\Permission;
use Azuriom\Plugin\Staff\Models\Staff;
use Azuriom\Plugin\Staff\Models\Tag;
use Azuriom\Plugin\Staff\Support\StyleComposer;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\View;

class StaffServiceProvider extends BasePluginServiceProvider
{
    /**
     * Register any plugin services.
     *
     * @return void
     */
    public function register()
    {
        $this->registerMiddlewares();

        //
    }

    /**
     * Bootstrap any plugin services.
     *
     * @return void
     */
    public function boot()
    {
        // $this->registerPolicies();

        $this->loadViews();

        $this->loadTranslations();

        $this->loadMigrations();

        $this->registerRouteDescriptions();

        $this->registerAdminNavigation();

        View::composer('staff::styles.*', StyleComposer::class);

        Relation::morphMap([
            'staff' => Staff::class,
            'tag'   => Tag::class,
        ]);

        Permission::registerPermissions([
            'staff.admin' => 'staff::admin.permission',
        ]);
    }

    /**
     * Returns the routes that should be able to be added to the navbar.
     *
     * @return array
     */
    protected function routeDescriptions()
    {
        return [
            'staff.index' => trans('staff::messages.title'),
        ];
    }

    /**
     * Return the admin navigations routes to register in the dashboard.
     *
     * @return array
     */
    protected function adminNavigation()
    {
        return [
            'staff' => [
                'name'       => trans('staff::admin.title'),
                'type'       => 'link',
                'icon'       => 'bi bi-person-lines-fill',
                'route'      => 'staff.admin.index',
                'permission' => 'staff.admin',
            ],
        ];
    }
}
