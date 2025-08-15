<div>
    @if($selectedOrganization)
        <div class="panel text-white">
            <div class="panel-heading bg-teal-700 " style="font-weight: bold;">
                ผู้ใช้งาน {{ $selectedOrganization->name }}
            </div>
            <div class="panel-body bg-gray-200 text-black">
                <div class="row">
                    @foreach ($selectedOrganization->OrganizationUsers()->orderBy('user_id', 'asc')->get() as $organizationUsers)
                        <div class="col-4">
                            <a wire:click="editForm({{ $organizationUsers->id }})" href="javascript:;" style="text-decoration: none;">
                                <i class="fa fa-user me-1"></i> {{ $organizationUsers->User->name }}
                            </a>( {{ $organizationUsers->Role->name }} )
                        </div>
                    @endforeach
                </div>
                <button class="btn btn-primary w-100 font-size mt-3" data-bs-toggle="modal" data-bs-target="#reserverUserId">+ เพิ่มผู้ใช้งาน</button>
            </div>
        </div>
    @endif

    <livewire:napadon-admin::modal.user-selector
        name="reserverUserId" domain="nsru.local"
        responseWithDispatch="reserver-user-id-selected"
        isPresearchAtMount="true"
        isResetUiAfterClose="false"
    />

    <!-- Edit -->
    <div class="modal fade" id="edit_form" tabindex="-1" aria-labelledby="InsertModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <form wire:submit="editFormSave">
                    <div class="modal-header">
                        <h5 class="modal-title" id="InsertModalLabel">แก้ไข Role ประจำหน่วยงาน</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row fs-14px mb-2">
                            <label class="form-label col-form-label col-lg-4">ชื่อ</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control" value="{{ $editOrganizationUser->User->name ?? '' }}" disabled />
                            </div>
                        </div>
                        <div class="form-group row fs-14px mb-2">
                            <label class="form-label col-form-label col-lg-4">Role</label>
                            <div class="col-lg-8">
                                <select class="form-control" wire:model="editOrganizationUserRoleId">
                                    @foreach ($organizationRoles as $organizationRole)
                                        <option value="{{ $organizationRole->id }}">{{ $organizationRole->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" wire:click="deleteOrganizationUser()">ลบ</button>
                        <button type="submit" class="btn btn-success">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@script
    <script>

        const editForm  = new bootstrap.Modal('#edit_form')

        $wire.on('organization.user-panel.edit-form', (event) => {
            editForm.show()
        });

        $wire.on('organization.user-panel.edit-form-saved', (event) => {
            editForm.hide()
        });


    </script>
@endscript
