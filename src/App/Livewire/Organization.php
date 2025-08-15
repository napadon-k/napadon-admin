<?php

namespace Napadon\Admin\App\Livewire;

use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Napadon\Admin\App\Models\Organization as ModelsOrganization;

class Organization extends Component
{
    public $rootOrganizations;

    public $selectedOrganizationId;
    public $selectedOrganizationName;
    public $selectedOrganizationBreadcrumbs;

    public $addOrganizationParentId;
    public $addOrganizationName;

    public function mount() {
        $this->rootOrganizations = ModelsOrganization::whereNull('organization_id')->get();

        if( $selectedOrganization = ModelsOrganization::whereNull('organization_id')->first() ) {
            $this->dispatch('organization.select-organization', organization_id: $selectedOrganization->id);
        }
    }

    public function render()
    {
        return view('napadon-admin::livewire.organization')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'organization',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }

    #[On('organization.select-organization')]
    public function OnOrganizationSelectOrganization($organization_id = null)
    {
        if( $organization_id ) {
            if( $selectedOrganization = ModelsOrganization::find( $organization_id ) ) {
                $this->selectedOrganizationId   = $selectedOrganization->id;
                $this->selectedOrganizationName = $selectedOrganization->name;
                $this->selectedOrganizationBreadcrumbs = $selectedOrganization->BreadcrumbRender();
            }
        } else {
            $selectedOrganization = ModelsOrganization::whereNull('organization_id')->first();
            $this->selectedOrganizationId   = $selectedOrganization->id;
            $this->selectedOrganizationName = $selectedOrganization->name;
            $this->selectedOrganizationBreadcrumbs = $selectedOrganization->BreadcrumbRender();
        }
    }

    #[On('add-organization-form')]
    public function OnOrganizationAddForm($organization_id) {
        $this->addOrganizationParentId = $organization_id;
    }

    public function addOrganizationSave() {
        $newOrganization = new ModelsOrganization();
        $newOrganization->name = $this->addOrganizationName;
        $newOrganization->logo_image_path = "...";
        if($this->addOrganizationParentId != 0) {
            $newOrganization->organization_id = $this->addOrganizationParentId;
        }
        if( $newOrganization->save() ) {
            $this->addOrganizationName      = '';
            $this->dispatch('organization.select-organization', organization_id: $newOrganization->id);
            $this->dispatch('add-organization-saved');
        }
    }

}
