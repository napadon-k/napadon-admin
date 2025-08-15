<?php

namespace Napadon\Admin\App\Livewire\Anatomy\Authentication\BasicAuthentication;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Login extends Component
{
    #[Validate('required')]
    public $username;

    #[Validate('required')]
    public $password;

    public function render()
    {
        return \view('napadon-admin::livewire.anatomy.authentication.basic-authentication.login');
    }

    public function login() {
        $this->validate();
        $credentials = [
            'email'     => $this->username . '@local',
            'password'  => $this->password,
        ];
        if( Auth::attempt($credentials) ) {
            $this->dispatch('basic-login-success');
        } else {
            $this->dispatch('basic-login-error', message: 'Username หรือ Password ไม่ถูกต้อง');
        }
    }
}
