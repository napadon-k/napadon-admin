<?php

namespace Napadon\Admin\App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $loginButtonLivewireComponentNames = [];

    public function mount()
    {
        foreach(\config('napadon-admin.authentications') as $authen) {
            $objAuthen = new $authen();
            $this->loginButtonLivewireComponentNames[] = $objAuthen->getLoginButtonLivewireComponentName();
        }
    }

    public function render()
    {
        return view('napadon-admin::livewire.login')
            ->layout('napadon-admin::components.layouts.backend-app', [
                'title' => \config('napadon-admin.app_name')
            ])
        ;
    }
}
