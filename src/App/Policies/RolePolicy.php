<?php

namespace Napadon\Admin\App\Policies;

use App\Models\User;
use Napadon\Admin\App\Models\Role;

class RolePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_developer;
    }

    /**
     * ตรวจสอบให้แน่ใจว่าผู้ใช้สามารถดู Model ได้
     */
    public function view(User $user, Role $role): bool
    {
        return $user->is_developer;
    }

    /**
     * ตรวจสอบให้แน่ใจว่าผู้ใช้สามารถสร้าง Model ได้
     */
    public function create(User $user): bool
    {
        return $user->is_developer;
    }

    /**
     * ตรวจสอบให้แน่ใจว่าผู้ใช้สามารถแก้ไข Model ได้
     */
    public function update(User $user, Role $role): bool
    {
        return $user->is_developer;
    }

    /**
     * ตรวจสอบให้แน่ใจว่าผู้ใช้สามารถลบ Model ได้
     */
    public function delete(User $user, Role $role): bool
    {
        return $user->is_developer;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Role $role): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Role $role): bool
    {
        return false;
    }
}
