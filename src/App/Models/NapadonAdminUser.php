<?php
namespace Napadon\Admin\App\Models;

trait NapadonAdminUser {

    public function getHtmlBadgeSetAttribute() {
        $userBadge                  = "<span class='badge bg-gray-500 text-black'><i class='fa fa-user'></i> User</span> ";
        $systemAdministratorBadge   = $this->is_system_administrator ? "<span class='badge bg-yellow text-black'><i class='fa fa-crown'></i> System Administrator</span> " : "";
        $developerBadge             = $this->is_developer ? "<span class='badge bg-red text-white'><i class='fa-solid fa-code'></i> Developer</span> " : "";
        return $userBadge.$systemAdministratorBadge.$developerBadge;
    }

    public function getRolesTextAttribute() {
        $msg = [];
        foreach($this->UserRoles as $userRole) {
            $msg[] = $userRole->Role->name;
        }
        return \implode(', ', $msg);
    }

    public function Profile() {
        if( $this->hasOne(Profile::class)->count() == 0 ) {
            $newProfile                     = new Profile();
            $newProfile->user_id            = $this->id;
            $newProfile->avatar_image_path  = 'public/user-avatar/default-avatar.jpg';
            $newProfile->cover_image_path   = 'public/user-cover/default-cover.jpg';
            $newProfile->save();
        }
        return $this->hasOne(Profile::class);
    }

    /**
     * ตรวจสอบว่าผู้ใช้งานมีสิทธิส่วนกลางที่ไม่ขึ้นกับหน่วยงานหรือไม่
     *
     * @param string $permissionName
     * @return boolean
     */
    public function hasPermission($permissionName) {
        $names = [];
        foreach($this->UserRoles as $userRole) {
            foreach($userRole->Role->Permissions as $permission) {
                $names[$permission->Permission->id] = $permission->Permission->name;
            }
        }
        return \in_array($permissionName, $names);
    }

    /**
     * ตรวจสอบว่าผู้ใช้งานมีสิทธิแบบระบุหน่วยงานหรือไม่
     *
     * @param Organization $organization
     * @param string $permissionName
     * @return boolean
     */
    public function hasOrganizationPermission(Organization $organization, $permissionName) {
        $names = [];
        foreach($this->OrganizationUsers()->withOrganization($organization)->get() as $organizationUser) {
            $permission = $organizationUser->Permission;
            $names[$permission->id] = $permission->name;
        }
        return \in_array($permissionName, $names);
    }

    /**
     * Undocumented function
     *
     * @param [type] $permissionName
     * @return boolean
     */
    public function hasAnyOrganizationPermission($permissionName) {
        $names = [];
        foreach($this->OrganizationUsers as $organizationUser) {
            foreach($organizationUser->Role->Permissions as $permission) {
                $permission = $permission->Permission;
                $names[$permission->id] = $permission->name;
            }
        }
        return \in_array($permissionName, $names);
    }

    /**
     * Undocumented function
     *
     * @param [type] $permissionName
     * @return void
     */
    public function getOrganizationPermission($permissionName) {
        // 1. ค้นหา Permission ที่เป็นเป้าหมาย
        // 2. หา Role ที่มี Permission นั้น
        // 3. กรองจาก OrganizationUser
        // 4. ส่งรายชื่อ Organization ที่ผ่าน

        // $names = [];
        // foreach($this->OrganizationUsers as $organizationUser) {
        //     foreach($organizationUser->Role->Permissions as $permission) {
        //         $permission = $permission->Permission;
        //         if( $permission->name == $permissionName ) {
        //             $names[$organizationUser] =
        //         }
        //     }
        // }
        // return \in_array($permissionName, $names);
    }

    public function OrganizationUsers() {
        return $this->hasMany(OrganizationUser::class);
    }

    public function UserRoles() {
        return $this->hasMany(UserRole::class);
    }

}
