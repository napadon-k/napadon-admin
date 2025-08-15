<div class="p-3">
    <!-- BEGIN breadcrumb -->
    <ol class="breadcrumb float-xl-end">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <!-- END breadcrumb -->
    <!-- BEGIN page-header -->
    <h1 class="page-header"><b>แผนผังองค์กร</b> <small></small></h1>
    <!-- END page-header -->

    <div class="card border-0">
        <ul class="nav nav-tabs nav-tabs-v2 px-3">
            <li class="nav-item me-2">
                <a href="#organizations" class="nav-link px-2 active" data-bs-toggle="tab">หน่วยงานทั้งหมด</a>
            </li>
        </ul>
        <div class="tab-content p-3">
            <div class="tab-pane fade show active" id="organizations">
                <div class="row">
                    <div class="col-3">
                        <livewire:napadon-admin::organization.tree />
                    </div>
                    <div class="col-9">
                        <div class="row">
                            @foreach (config('napadon-admin.organizations_livewire_components.setting-panels') as $index => $componentName)
                                <div class="col-12">
                                    <livewire:is component="{{ $componentName }}" key="{{ $index }}" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="add-organization-modal" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">เพิ่มหน่วยงาน</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" wire:model="addOrganizationParentId" />
                    <div class="form-group row fs-14px mb-2">
                        <label class="form-label col-form-label col-lg-4">ชื่อหน่วยงาน</label>
                        <div class="col-lg-8">
                            <input type="text" class="form-control" wire:model="addOrganizationName" />
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click="addOrganizationSave" class="btn btn-success">บันทึก</button>
                </div>
            </div>
        </div>
    </div>

</div>

@script
    <script>
        const addOrganizationModal = new bootstrap.Modal('#add-organization-modal')

        $wire.on('add-organization-form', (event) => {
            addOrganizationModal.show()
        });

        $wire.on('add-organization-saved', (event) => {
            addOrganizationModal.hide()
        });
    </script>
@endscript
