<?php

namespace Napadon\Admin\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationUser extends Model
{
    use HasFactory;

    public function scopeWithOrganizationId($query, Organization $organization) {
        return $query->where('organization_id', $organization->id);
    }

    public function Organization() {
        return $this->belongsTo(Organization::class);
    }

    public function User() {
        return $this->belongsTo(User::class);
    }

    public function Role() {
        return $this->belongsTo(Role::class);
    }


}
