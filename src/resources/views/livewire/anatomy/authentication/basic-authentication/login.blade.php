<div>
    <button class="btn btn-default btn-lg w-100"
        data-bs-toggle="modal"
        data-bs-target="#modal-dialog"
        style="font-size: 1em;border:1px solid #888;"
    >
        ลงชื่อเข้าใช้งาน
    </button>
    <!-- #modal-dialog -->
    <div class="modal fade" id="modal-dialog" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content"  style="
                border-radius: 15px 15px 15px 15px
            ">
                <div class="modal-header bg-primary text-white" style="border-radius: 15px 15px 0 0;border-bottom: 5px solid #999;">
                    <h4 class="modal-title">
                        <i class="fa fa-lock me-1"></i> ลงชื่อเข้าใช้งาน
                    </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">

                    <div class="row mb-3">
                        <label class="form-label col-form-label col-md-3">ชื่อเข้าใช้งาน</label>
                        <div class="col-md-9">
                            <input type="text"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="Username"
                                wire:model="username"
                            />
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="form-label col-form-label col-md-3">รหัสผ่าน</label>
                        <div class="col-md-9">
                            <input type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Password"
                                wire:model="password"
                            />
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="modal-footer" style="background-color: #EEE;border-radius: 0 0 15px 15px">
                    <button class="btn btn-white" data-bs-dismiss="modal"
                        style="font-size: 0.9em;border-radius: 10px;"
                    >
                        ปิด
                    </button>
                    <button class="btn btn-success" wire:click="login()"
                        style="font-size: 0.9em;border-radius: 10px;"
                    >
                        ลงชื่อเข้าใช้งาน
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@script
    <script>
        $wire.on('basic-login-success', async () => {
            const response = await swal({
                title: 'ยินดีต้อนรับ',
                text: event.message,
                icon: 'success',
                buttons: {
                    ok: {
                        text: 'รับทราบ',
                        value: true,
                        visible: true,
                        className: 'btn btn-success',
                        closeModal: true
                    }
                }
            });
            if(response) {
                window.location = "{{ url('/') }}";
            }
        });

        $wire.on('basic-login-error', (event) => {
            swal({
                title: 'ลงชื่อเข้าใช้งานไม่สำเร็จ',
                text: event.message,
                icon: 'error',
                buttons: {
                    ok: {
                        text: 'รับทราบ',
                        value: true,
                        visible: true,
                        className: 'btn btn-danger',
                        closeModal: true
                    }
                }
            });
        });
    </script>
@endscript
