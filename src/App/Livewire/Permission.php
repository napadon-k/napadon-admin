<?php

namespace Napadon\Admin\App\Livewire;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Napadon\Admin\App\Models\Permission as ModelsPermission;

class Permission extends Component
{
    public $permissions     = [];
    public $filterKeyword   = "";

    public $id          = "";
    public $name        = "";
    public $comment     = "";
    public $isLocked   = true;

    public function mount() {
        $this->authorize('viewAny', ModelsPermission::class);
        $this->filtering();
    }

    public function render()
    {
        return view('napadon-admin::livewire.permission')
            ->layout('napadon-admin::components.layouts.backend-page', [
                'pageName'  => 'permission',
                'title'     => config('napadon-admin.app_name')
            ])
        ;
    }

    public function filtering() {
        $this->authorize('viewAny', ModelsPermission::class);
        $permissions = ModelsPermission::query();
        if($this->filterKeyword != '') {
            $permissions = $permissions->where('name', 'like', "%{$this->filterKeyword}%");
        }
        $this->permissions = $permissions->orderBy('name', 'asc')->get();
    }

    public function addForm() {
        $this->authorize('create', ModelsPermission::class);
        $this->name     = "";
        $this->comment  = "";
        $this->dispatch('permission-add-form');
    }

    public function addFormSave() {
        $this->authorize('create', ModelsPermission::class);
        $this->validate([
            'name'      => 'required|unique:Napadon\Admin\App\Models\Permission,name', 
            'comment'   => 'required'
        ], null, [
            'name'      => 'ชื่อ Permission',
            'comment'   => 'หมายเหตุ'
        ]);
        $permission             = new ModelsPermission();
        $permission->name       = $this->name;
        $permission->comment    = $this->comment;
        $permission->save();
        $this->filtering();
        $this->dispatch('permission-add-form-saved');
    }

    public function editForm($permissionId) {
        $permission         = ModelsPermission::find($permissionId);
        $this->authorize('update', $permission);
        $this->id           = $permission->id;
        $this->name         = $permission->name;
        $this->comment      = $permission->comment;
        $this->isLocked    = $permission->is_locked ? true : false;
        $this->dispatch('permission-edit-form');
    }

    public function editFormSave() {
        $this->validate([
            'comment'   => 'required'
        ], null, [
            'comment'   => 'หมายเหตุ'
        ]);
        $permission = ModelsPermission::find($this->id);
        $this->authorize('update', $permission);
        $permission->comment    = $this->comment;
        $permission->save();
        $this->filtering();
        $this->dispatch('permission-edit-form-saved');
    }

    public function delete() {
        $permission = ModelsPermission::find($this->id);
        $this->authorize('delete', $permission);
        $permission->delete();
        $this->filtering();
        $this->dispatch('permission-delete-form-saved');
    }
}
