<div>
    <ul class="tree">
        @foreach ($rootOrganizations as $organization)
            {!! $organization->TreeRender($selectedOrganizationId) !!}
        @endforeach
        <li class="add" wire:click="addForm(0)">
            <i class="fa fa-plus"></i>&nbsp; เพิ่มหน่วยงานหลัก
        </li>
    </ul>
</div>