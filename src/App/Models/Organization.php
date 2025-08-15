<?php

namespace Napadon\Admin\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    public function TreeRender($selectedOrganizationId)
    {
        $selectedOrganization = Organization::find($selectedOrganizationId);
        
        $open = "";
        $style = "";
        if($selectedOrganization) {
            if(\in_array($this->id, $selectedOrganization->up_line)) {
                $open = 'open';
                $style = 'font-weight:bold;';
            }
        }
        
        $rendered = "<li><details {$open} ><summary class='org' style='{$style}' wire:click='selectOrganization({$this->id})'>{$this->name}</summary><ul>";
        foreach($this->Childs as $child) {
            $rendered .= $child->TreeRender($selectedOrganizationId);
        }
        $rendered .= <<<HTML
            <li class='add' wire:click='addForm({$this->id})' style='font-size:11px;'>
                <i class='fa fa-plus'></i>&nbsp; เพิ่มหน่วยงานย่อย {$this->name}
            </li>
        HTML;
        $rendered .= "</ul></details></li>";
        return $rendered;
    }

    public function BreadcrumbRender() {
        $html = "<li class='breadcrumb-item active'>{$this->name}</li>";
        $x = clone $this;
        while($x->Parent) {
            $html = "<li class='breadcrumb-item'><a href='javascript:;' wire:click='selectOrganization({$x->Parent->id})'>{$x->Parent->name}</a></li>" . $html;
            $x = $x->Parent;
        }
        $html = "<ol class='breadcrumb'>" . $html . "<ol>";
        return $html;
    }

    public function getUpLineAttribute() {
        $upLine     = [ $this->id ];
        $current    = $this;
        while($current->Parent) {
            $upLine[]   = $current->Parent->id;
            $current    = $current->Parent;
        }
        return $upLine;
    }

    public function Parent() {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function Childs() {
        return $this->hasMany(Organization::class);
    }

    public function OrganizationUsers() {
        return $this->hasMany(OrganizationUser::class);
    }
}
