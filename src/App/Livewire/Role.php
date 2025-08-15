<?php

namespace Napadon\Admin\App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Napadon\Admin\App\Models\Permission;
use Napadon\Admin\App\Models\Role as ModelsRole;
use Napadon\Admin\App\Models\RolePermission;

class Role extends Component
{
    public $roles           = [];
    public $filterKeyword   = "";

    public $id              = "";
    public $name            = "";
    public $isGlobalRole    = false;
    public $comment         = "";
    public $rolePermissions = [];

    public $permissions     = [];

    public function mount() {
        $this->permissions = Permission::all();
        $this->filtering();
    }

    public function render()
    {
        return view('napadon-admin::livewire.role')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'role',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }

    public function filtering() {
        $roles = ModelsRole::query();
        if($this->filterKeyword != '') {
            $roles = $roles->where('name', 'like', "%{$this->filterKeyword}%");
        }
        $this->roles = $roles->orderBy('name', 'asc')->get();
    }

    public function addForm() {
        $this->name         = "";
        $this->isGlobalRole = false;
        $this->comment      = "";
        $this->dispatch('role-add-form');
    }

    public function addFormSave() {
        $this->validate([
            'name'      => 'required|unique:Napadon\Admin\App\Models\Role,name', 
            'comment'   => 'required'
        ], null, [
            'name'      => 'ชื่อ Role',
            'comment'   => 'หมายเหตุ'
        ]);
        $role                   = new ModelsRole();
        $role->name             = $this->name;
        $role->is_global_role   = $this->isGlobalRole;
        $role->comment          = $this->comment;
        $role->save();
        $this->filtering();
        $this->dispatch('role-add-form-saved');
    }

    public function editForm($roleId) {
        $role               = ModelsRole::find($roleId);
        $this->id           = $role->id;
        $this->name         = $role->name;
        $this->isGlobalRole = $role->is_global_role ? true : false;
        $this->comment      = $role->comment;

        $this->rolePermissions = [];
        foreach($role->Permissions as $rolePermission) {
            $this->rolePermissions[$rolePermission->permission_id] = true;
        }

        $this->dispatch('role-edit-form');
    }

    public function editFormSave() {
        $this->validate([
            'comment'   => 'required'
        ], null, [
            'comment'   => 'หมายเหตุ'
        ]);
        $role = ModelsRole::find($this->id);
        $this->authorize('update', $role);
        $role->is_global_role   = $this->isGlobalRole;
        $role->comment          = $this->comment;
        $role->save();

        RolePermission::where('role_id', $this->id)->delete();
        foreach($this->rolePermissions as $permissionId => $rolePermission) {
            if($rolePermission) {
                $rolePermission                 = new RolePermission();
                $rolePermission->role_id        = $this->id;
                $rolePermission->permission_id  = $permissionId;
                $rolePermission->created_by     = Auth::user()->id;
                $rolePermission->updated_by     = Auth::user()->id;
                $rolePermission->save();
            }
        }

        $this->filtering();
        $this->dispatch('role-edit-form-saved');
    }

    public function delete() {
        $role = ModelsRole::find($this->id);
        $this->authorize('delete', $role);
        $role->delete();
        $this->filtering();
        $this->dispatch('role-delete-form-saved');
    }
}
