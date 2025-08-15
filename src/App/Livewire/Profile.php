<?php

namespace Napadon\Admin\App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Napadon\Admin\App\Models\User;

class Profile extends Component
{
    public $userName;
    public $userEmail;
    public $userAvatarUrl;
    public $userCoverUrl;
    public $userHtmlBadge;

    public function mount()
    {
        $user = User::find(Auth::user()->id);
        $this->userName         = $user->name;
        $this->userEmail        = $user->email;
        $this->userAvatarUrl    = $user->Profile->avatar_url;
        $this->userCoverUrl     = $user->Profile->cover_url;
        $this->userHtmlBadge    = $user->html_badge_set;
    }

    public function render()
    {
        return view('napadon-admin::livewire.profile')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'หน้าหลัก',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }
}
