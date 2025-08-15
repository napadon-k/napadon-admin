<?php

namespace Napadon\Admin\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    public function getAvatarUrlAttribute() {
        $avatarImagePath = \str_replace('public/', 'storage/', $this->avatar_image_path);
        return asset($avatarImagePath);
    }

    public function getCoverUrlAttribute() {
        $coverImagePath = \str_replace('public/', 'storage/', $this->cover_image_path);
        return asset($coverImagePath);
    }

}
