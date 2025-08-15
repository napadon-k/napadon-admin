<?php

namespace Napadon\Admin\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    public function getIsLockedAttribute() {
        if( $this->Roles()->count() > 0 ) return true;
        return false;
    }

    public function Roles() {
        return $this->hasMany(RolePermission::class);
    }
}
