<?php

namespace Napadon\Admin\App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Napadon\Admin\App\Models\Permission;
use Napadon\Admin\App\Models\Role;
use Napadon\Admin\App\Models\User as ModelsUser;
use Napadon\Admin\App\Models\RolePermission;
use Napadon\Admin\App\Models\UserRole;

class User extends Component
{
    public $users           = [];
    public $filterKeyword   = "";

    public $id;
    public $name;
    public $userRoles = [];

    public $roles     = [];

    public function mount() {
        $this->roles = Role::where('is_global_role', 1)->get();
        $this->filtering();
    }

    public function render()
    {
        return view('napadon-admin::livewire.user')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'user',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }

    public function filtering() {
        $users = ModelsUser::query();
        if($this->filterKeyword != '') {
            $users = $users->where('name', 'like', "%{$this->filterKeyword}%");
        }
        $this->users = $users->orderBy('name', 'asc')->take(20)->get();
    }

    // public function addForm() {
    //     $this->name         = "";
    //     $this->isGlobalRole = false;
    //     $this->comment      = "";
    //     $this->dispatch('role-add-form');
    // }

    // public function addFormSave() {
    //     $this->validate([
    //         'name'      => 'required|unique:Napadon\Admin\App\Models\Role,name',
    //         'comment'   => 'required'
    //     ], null, [
    //         'name'      => 'ชื่อ Role',
    //         'comment'   => 'หมายเหตุ'
    //     ]);
    //     $role                   = new ModelsRole();
    //     $role->name             = $this->name;
    //     $role->is_global_role   = $this->isGlobalRole;
    //     $role->comment          = $this->comment;
    //     $role->save();
    //     $this->filtering();
    //     $this->dispatch('role-add-form-saved');
    // }

    public function editForm($userId) {
        $user               = ModelsUser::find($userId);
        $this->id           = $user->id;
        $this->name         = $user->name;

        $this->userRoles = [];
        foreach($user->UserRoles as $userRoles) {
            $this->userRoles[$userRoles->role_id] = true;
        }

        $this->dispatch('user-edit-form');
    }

    public function editFormSave() {
        UserRole::where('user_id', $this->id)->delete();
        foreach($this->userRoles as $roleId => $userRole) {
            if($userRole) {
                $userRole               = new UserRole();
                $userRole->user_id      = $this->id;
                $userRole->role_id      = $roleId;
                $userRole->created_by   = Auth::user()->id;
                $userRole->updated_by   = Auth::user()->id;
                $userRole->save();
            }
        }

        $this->filtering();
        $this->dispatch('user-edit-form-saved');
    }

    // public function delete($roleId) {
    //     $role = ModelsRole::find($roleId);
    //     $this->authorize('delete', $role);
    //     $role->delete();
    //     $this->filtering();
    //     $this->dispatch('role-delete-form-saved');
    // }
}
