<?php

namespace Napadon\Admin\App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('napadon-admin::livewire.dashboard')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'หน้าหลัก',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }
}
