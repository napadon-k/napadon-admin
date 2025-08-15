<?php

namespace Napadon\Admin\App\Livewire\Dashboard;

use Livewire\Component;
use Napadon\Admin\App\Models\User;

class DefaultWidget extends Component
{
    public $userCount;

    public function mount()
    {
        $this->userCount = User::count();
    }

    public function render()
    {
        return view('napadon-admin::livewire.dashboard.default-widget')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'หน้าหลัก',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }
}
