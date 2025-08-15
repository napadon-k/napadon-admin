<?php
namespace Napadon\Admin\Anatomy\Authentication;

use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

class BasicAuthentication implements Authentication
{
    public function getLoginButtonLivewireComponentName()
    {
        return 'napadon-admin::anatomy.authentication.basic-authentication.login';
    }
}
