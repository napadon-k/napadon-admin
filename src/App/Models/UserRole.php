<?php

namespace Napadon\Admin\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    public function Role() {
        return $this->belongsTo(Role::class);
    }
}
