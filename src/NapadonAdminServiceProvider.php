<?php
namespace Napadon\Admin;

use Illuminate\Foundation\Console\AboutCommand;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Napadon\Admin\App\Console\Commands\Install as InstallCommand;
use Napadon\Admin\App\Models\Permission;
use Napadon\Admin\App\Models\Role;
use Napadon\Admin\App\Policies\PermissionPolicy;
use Napadon\Admin\App\Policies\RolePolicy;

class NapadonAdminServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Permission::class   => PermissionPolicy::class,
        Role::class         => RolePolicy::class
    ];

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $router = $this->app['router'];

        // โหลดไฟล์ Migration
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        // โหลดไฟล์ภาษา
        $this->loadTranslationsFrom(__DIR__.'/lang', 'napadon-admin');

        // ลงทะเบียน Middleware
        $router->aliasMiddleware('auth.napadon-admin', \Napadon\Admin\App\Http\Middleware\Authenticate::class);

        // ลงทะเบียน Component
        Blade::componentNamespace('Napadon\Admin\App\View\Components', 'napadon-admin');

        // ลงทะเบียน Livewire
        // Livewire::namespace('napadon-admin', 'Napadon\Admin\App\Livewire');
        Livewire::component('napadon-admin::anatomy.authentication.basic-authentication.login', \Napadon\Admin\App\Livewire\Anatomy\Authentication\BasicAuthentication\Login::class);
        Livewire::component('napadon-admin::dashboard.default-widget',                          \Napadon\Admin\App\Livewire\Dashboard\DefaultWidget::class);
        Livewire::component('napadon-admin::modal.user-selector',                               \Napadon\Admin\App\Livewire\Modal\UserSelector::class);
        Livewire::component('napadon-admin::user.navbar-profile',                               \Napadon\Admin\App\Livewire\User\NavbarProfile::class);
        Livewire::component('napadon-admin::user.sidebar-profile',                              \Napadon\Admin\App\Livewire\User\SidebarProfile::class);
        Livewire::component('napadon-admin::organization',                                      \Napadon\Admin\App\Livewire\Organization::class);
        Livewire::component('napadon-admin::organization.tree',                                 \Napadon\Admin\App\Livewire\Organization\Tree::class);
        Livewire::component('napadon-admin::organization.default-panel',                        \Napadon\Admin\App\Livewire\Organization\DefaultPanel::class);
        Livewire::component('napadon-admin::organization.user-panel',                           \Napadon\Admin\App\Livewire\Organization\UserPanel::class);
        Livewire::component('napadon-admin::permission',                                        \Napadon\Admin\App\Livewire\Permission::class);
        Livewire::component('napadon-admin::role',                                              \Napadon\Admin\App\Livewire\Role::class);
        Livewire::component('napadon-admin::user',                                              \Napadon\Admin\App\Livewire\User::class);

        // ลงทะเบียน View
        $this->loadViewsFrom(__DIR__.'/resources/views', 'napadon-admin');

        // ไฟล์ที่ต้อง Copy ไปยัง Project ที่ใช้งาน แบบครั้งเดียว ไม่เขียนทับ
        $this->publishes([
            __DIR__.'/../publish/config/napadon-admin.php'  => \config_path('napadon-admin.php'),   // ไฟล์ตั้งค่า
            __DIR__.'/../publish/lang'                      => \base_path('lang')                   // ไฟล์ภาษา
        ], 'napadon-admin-once');

        // ไฟล์ที่ต้อง Copy ไปยัง Project ที่ใช้งาน
        $this->publishes([
            __DIR__.'/../publish/public/vendor/napadon/admin'   => \public_path('vendor/napadon/admin'),
            __DIR__.'/../publish/.gitignore.origin'             => \base_path('.gitignore')
        ], 'napadon-admin');

        // ลงทะเบียน Console Command
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallCommand::class,
        //         BuildFaviconCommand::class,
        //         UserCommand::class
            ]);
        }

        // เพิ่ม Info สำหรับการตรวจสอบด้วย php artisan about
        AboutCommand::add('Napadon Admin', fn () => [
            // 'Route name prefix' => config('napadon-admin.route_name_prefix'),
            // 'Theme'             => config('napadon-admin.theme'),
        ]);


    }
}
