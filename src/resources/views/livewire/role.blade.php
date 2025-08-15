<div>
    <h1 class="page-header">
        <i class="fa-solid fa-user-secret"></i> <b>ROLES</b> <small>บทบาท</small>
    </h1>

    <!-- inverse theme -->
    <div class="panel panel-with-tabs">
        <div class="panel-heading p-0" style="background-color: #DDD;">
            {{-- <livewire:send-external.nav wire:model.live="organizationId" :$organizations /> --}}
            <div class="tab-overflow" wire:ignore>
                <ul class="nav nav-tabs">
                    <li class="nav-item prev-button">
                        <a href="javascript:;" data-click="prev-tab" class="nav-link text-primary">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#default-tab" data-bs-toggle="tab" class="nav-link active">
                            ทั้งหมด
                        </a>
                    </li>
                    <li class="nav-item next-button">
                        <a href="javascript:;" data-click="next-tab" class="nav-link text-primary"><i
                                class="fa fa-arrow-right"></i></a>
                    </li>
                </ul>
            </div>
            <div class="panel-heading-btn me-2 ms-2 d-flex">
                <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-secondary" data-toggle="panel-expand">
                    <i class="fa fa-expand"></i>
                </a>
            </div>
        </div>
        <div class="panel-body tab-content">
            <div class="tab-pane fade active show" id="default-tab">
                <div class="row">
                    <div class="col-10">
                        <div>
                            <div class="input-group input-group-lg mb-2">
                                <span class="input-group-text text-white"
                                    style="background-color:rgb(10, 68, 154);border: 3px solid rgb(10, 68, 154)">
                                    <i class="fa-solid fa-search"></i>&nbsp; ค้นหา
                                </span>
                                <input type="text" class="form-control" style="border: 3px solid rgb(10, 68, 154)"
                                    wire:model="filterKeyword" wire:keydown="filtering" />
                            </div>
                        </div>
                        <table class="table table-bordered">
                            <tr class="table-primary">
                                <th class="text-center" style="width:30%;">ชื่อ Role</th>
                                <th class="text-center" style="width:10%;">Global ?</th>
                                <th class="text-center">หมายเหตุ</th>
                            </tr>
                            @foreach ($roles as $role)
                                <tr key="{{ $role->id }}">
                                    <td class="text-left">
                                        <a href="javascript:;" wire:click="editForm({{ $role->id }})"
                                            style="text-decoration: none;"
                                        >
                                            {{ $role->name }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $role->is_global_role }}</td>
                                    <td class="text-left">{{ $role->comment }}</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div class="col-2">
                        <a href="#" class="btn btn-lg btn-primary w-100 mb-1" wire:click="addForm()">
                            <span class="d-flex align-items-center text-left">
                                <i class="fa-solid fa-plus fa-3x me-3 text-black"></i>
                                <span class="w-100">
                                    <span class="d-block fs-16px"><b>เพิ่ม</b></span>
                                    <span class="d-block fs-12px opacity-7">Add</span>
                                </span>
                            </span>
                        </a>
                        {{-- <a href="#" class="btn btn-lg btn-gray w-100 mb-1">
                            <span class="d-flex align-items-center text-left">
                                <i class="fa-solid fa-seedling fa-3x me-3 text-black"></i>
                                <span class="w-100">
                                    <span class="d-block fs-16px"><b>ประวัติ</b></span>
                                    <span class="d-block fs-12px opacity-7">(Draft)</span>
                                </span>
                            </span>
                        </a> --}}
                        {{-- <a href="#" class="btn btn-lg btn-gray w-100 mb-1">
                            <span class="d-flex align-items-center text-left">
                                <i class="fa-solid fa-seedling fa-3x me-3 text-black"></i>
                                <span class="w-100">
                                    <span class="d-block fs-16px"><b>พิมพ์รายงาน</b></span>
                                    <span class="d-block fs-12px opacity-7">(Draft)</span>
                                </span>
                            </span>
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add -->
    <div class="modal fade" id="add_form" tabindex="-1" aria-labelledby="InsertModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="InsertModalLabel">แบบฟอร์มเพิ่ม Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group row fs-14px mb-2">
                        <label class="form-label col-form-label col-lg-4">ชื่อ Role</label>
                        <div class="col-lg-8">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row fs-14px mb-2">
                        <label class="form-label col-form-label col-lg-4"></label>
                        <div class="col-lg-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkbox1" wire:model="isGlobalRole" />
                                <label class="form-check-label" for="checkbox1">กำหนดให้เป็น Role ส่วนกลางไม่ใช่ประจำหน่วยงาน</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row fs-14px mb-2">
                        <label class="form-label col-form-label col-lg-4">หมายเหตุ</label>
                        <div class="col-lg-8">
                            <textarea class="form-control @error('comment') is-invalid @enderror" wire:model="comment" rows="4"></textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button wire:click="addFormSave" class="btn btn-success">บันทึก</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit -->
    <div class="modal fade" id="edit_form" tabindex="-1" aria-labelledby="InsertModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit="editFormSave">
                    <div class="modal-header">
                        <h5 class="modal-title" id="InsertModalLabel">แบบฟอร์มแก้ไข Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row fs-14px mb-2">
                            <label class="form-label col-form-label col-lg-4">ชื่อ Role</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control" wire:model="name" disabled>
                            </div>
                        </div>
                        <div class="form-group row fs-14px mb-2">
                            <label class="form-label col-form-label col-lg-4"></label>
                            <div class="col-lg-8">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="checkbox2" wire:model="isGlobalRole" />
                                    <label class="form-check-label" for="checkbox2">กำหนดให้เป็น Role ส่วนกลางไม่ใช่ประจำหน่วยงาน</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row fs-14px mb-2">
                            <label class="form-label col-form-label col-lg-4">หมายเหตุ</label>
                            <div class="col-lg-8">
                                <textarea class="form-control @error('comment') is-invalid @enderror" wire:model="comment" rows="4"></textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <table class="table table-bordered">
                            @foreach ($permissions as $permission)
                                <tr>
                                    <td class="text-center" style="width: 20px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="cb-permission-{{ $permission->id }}" wire:model="rolePermissions.{{ $permission->id }}" />
                                            <label class="form-check-label" for="cb-permission-{{ $permission->id }}"></label>
                                        </div>
                                    </td>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->comment }}</td>
                                </tr>
                            @endforeach
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" wire:click="delete()">ลบ</button>
                        <button type="submit" class="btn btn-success">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@script
    <script>

        const addForm   = new bootstrap.Modal('#add_form')
        const editForm  = new bootstrap.Modal('#edit_form')

        $wire.on('role-add-form', (event) => {
            addForm.show()
        });

        $wire.on('role-add-form-saved', (event) => {
            addForm.hide()
        });

        $wire.on('role-edit-form', (event) => {
            editForm.show()
        });

        $wire.on('role-edit-form-saved', (event) => {
            editForm.hide()
        });

        $wire.on('role-delete-form-saved', (event) => {
            editForm.hide()
        });

    </script>
@endscript
