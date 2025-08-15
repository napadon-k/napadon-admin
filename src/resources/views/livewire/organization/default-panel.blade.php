<div>
    @if($selectedOrganization)
    <div class="panel text-white">
        <div class="panel-heading bg-teal-700 " style="font-weight: bold;">
            การจัดการข้อมูลของ {{ $selectedOrganization->name }}
        </div>
        <div class="panel-body bg-gray-200 text-black pt-1">
            <nav aria-label="breadcrumb">
                {!! $selectedOrganization->BreadcrumbRender() !!}
            </nav>
            <hr style="margin:0 0 15px 0;">

            <div class="row mb-3">
                <label class="form-label col-form-label col-md-3">ชื่อหน่วยงาน</label>
                <div class="col-md-9">
                    <input type="text" class="form-control" wire:model="organizationName" />
                </div>
            </div>

            <div class="row mb-3">
                <label class="form-label col-form-label col-md-3">รายละเอียด</label>
                <div class="col-md-9">
                    <textarea class="form-control" rows="5" wire:model="organizationDescription"></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <label class="form-label col-form-label col-md-3">โลโก้</label>
                <div class="col-md-9">
                    <input type="file" class="form-control" />
                    {{-- <div class="valid-feedback">Looks good!</div> --}}
                </div>
            </div>

            <div class="row mb-3">
                <label class="form-label col-form-label col-md-3"></label>
                <div class="col-md-9">
                    <button class="btn btn-primary w-100 font-size" wire:click="save">บันทึก</button>
                </div>
            </div>

        </div>
    </div>
    @endif
</div>