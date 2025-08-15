<?php

namespace Napadon\Admin\App\Livewire\Organization;

use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Napadon\Admin\App\Livewire\Organization;
use Napadon\Admin\App\Models\Organization as ModelsOrganization;

class Tree extends Component
{   
    public $rootOrganizations;

    public $selectedOrganizationId;
    public $selectedOrganization;

    public function mount() {
        $this->rootOrganizations = ModelsOrganization::whereNull('organization_id')->get();
    }

    public function render()
    {
        return view('napadon-admin::livewire.organization.tree');
    }

    public function addForm($organizationId) {
        $this->dispatch('add-organization-form', organization_id: $organizationId);
    }

    public function selectOrganization($organizationId) {
        $this->selectedOrganizationId   = $organizationId;
        $this->dispatch('organization.select-organization', organization_id: $organizationId);
    }
    
    #[On('organization.select-organization')]
    public function OnOrganizationSelectOrganization($organization_id = null)
    {
        if( $organization_id ) {
            $this->selectedOrganizationId   = $organization_id;
            $this->selectedOrganization     = ModelsOrganization::find($organization_id);
        } else {
            $this->selectedOrganization     = ModelsOrganization::whereNull('organization_id')->first();
            $this->selectedOrganizationId   = $this->selectedOrganization->id;
        }
    }

    #[On('add-organization-saved')]
    public function OnAddOrganizationSaved()
    {
        $this->rootOrganizations = ModelsOrganization::whereNull('organization_id')->get();
    }
}
