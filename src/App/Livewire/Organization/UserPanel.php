<?php

namespace Napadon\Admin\App\Livewire\Organization;

use Livewire\Attributes\Lazy;
use Livewire\Attributes\On;
use Livewire\Component;
use Napadon\Admin\App\Livewire\Organization;
use Napadon\Admin\App\Models\Organization as ModelsOrganization;
use Napadon\Admin\App\Models\OrganizationUser;
use Napadon\Admin\App\Models\Role;

class UserPanel extends Component
{
    public $organizationRoles;

    public $selectedOrganization;

    public $organizationName;
    public $organizationDescription;

    public $editOrganizationUser;
    public $editOrganizationUserRoleId;

    public function mount()
    {
        $this->organizationRoles = Role::where('is_global_role', 0)->get();
    }

    public function render()
    {
        return view('napadon-admin::livewire.organization.user-panel');
    }

    public function editForm($id) {
        $this->editOrganizationUser = OrganizationUser::find($id);
        $this->editOrganizationUserRoleId = $this->editOrganizationUser->role_id;
        $this->dispatch('organization.user-panel.edit-form');
    }

    public function editFormSave() {
        $this->editOrganizationUser->role_id = $this->editOrganizationUserRoleId;
        $this->editOrganizationUser->save();
        $this->dispatch('organization.user-panel.edit-form-saved');
    }

    public function deleteOrganizationUser() {
        $this->editOrganizationUser->delete();
        $this->dispatch('organization.user-panel.edit-form-saved');
    }

    #[On('organization.select-organization')]
    public function OnSelectOrganization($organization_id) {
        $this->selectedOrganization     = ModelsOrganization::find($organization_id);
        $this->organizationName         = $this->selectedOrganization->name;
        $this->organizationDescription  = $this->selectedOrganization->description;
    }

    #[On('reserver-user-id-selected')]
    public function OnAddUser($id = null) {
        if( $id ) {
            $role = Role::where('is_global_role', 0)->first();
            $newOrganizationUser = new OrganizationUser();
            $newOrganizationUser->organization_id = $this->selectedOrganization->id;
            $newOrganizationUser->user_id = $id;
            $newOrganizationUser->role_id = $role->id;
            $newOrganizationUser->save();
        }
    }
}
