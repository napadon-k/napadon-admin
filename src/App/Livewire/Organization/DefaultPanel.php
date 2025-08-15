<?php

namespace Napadon\Admin\App\Livewire\Organization;

use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Napadon\Admin\App\Livewire\Organization;
use Napadon\Admin\App\Models\Organization as ModelsOrganization;

class DefaultPanel extends Component
{
    public $selectedOrganization;

    public $organizationName;
    public $organizationDescription;
    public $organizationLogo;

    public function render()
    {
        return view('napadon-admin::livewire.organization.default-panel');
    }

    public function save()
    {
        $this->selectedOrganization->name           = $this->organizationName;
        $this->selectedOrganization->description    = $this->organizationDescription;
        $this->selectedOrganization->save();
    }

    #[On('organization.select-organization')]
    public function OnSelectOrganization($organization_id) {
        $this->selectedOrganization     = ModelsOrganization::find($organization_id);
        $this->organizationName         = $this->selectedOrganization->name;
        $this->organizationDescription  = $this->selectedOrganization->description;
    }
}
