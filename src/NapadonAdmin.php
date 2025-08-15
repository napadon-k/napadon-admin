<?php
namespace Napadon\Admin;

class NapadonAdmin
{
    public static function apiRoutes() {
        require(__DIR__.'/routes/api.php');
    }

    public static function webRoutes() {
        require(__DIR__.'/routes/web.php');
    }
}
