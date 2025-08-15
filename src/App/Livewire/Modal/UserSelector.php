<?php

namespace Napadon\Admin\App\Livewire\Modal;

use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Modelable;

class UserSelector extends Component
{
    // Config
    public $takeLimit = 10;

    // นำเข้า
    public $name;
    public $domain;

    public $keyword = "";
    public $selectableUsers = [];

    // ส่งออก
    public $responseWithDispatch;

    public function mount() {
        $this->search();
    }

    public function render() {
        return view('napadon-admin::livewire.modal.user-selector');
    }

    /**
     * การค้นหาผู้ใช้งาน
     *
     * @return void
     */
    public function search() {
        $users = User::query();
        if($this->keyword) {
            $like = '%' . $this->keyword . '%';
            $users = $users->where('name', 'like', $like);
        }
        if($this->domain) {
            $users = $users->where('email', 'like', '%@'.$this->domain);
        }
        $this->selectableUsers = $users->take($this->takeLimit)->get();
    }

}
