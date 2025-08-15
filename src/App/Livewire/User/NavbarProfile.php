<?php

namespace Napadon\Admin\App\Livewire\User;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NavbarProfile extends Component
{
    public $userName;
    public $userEmail;

    public function mount() {
        $user = Auth::user();
        $this->userName     = $user->name;
        $this->userEmail    = $user->email;
    }

    public function render()
    {
        return view('napadon-admin::livewire.user.navbar-profile')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'หน้าหลัก',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }
}
