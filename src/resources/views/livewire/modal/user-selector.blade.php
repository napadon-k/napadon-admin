<div>
    <div class="modal fade" id="{{ $name }}" data-bs-backdrop="static" data-bs-keyboard="false" wire:ignore.self >
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">เลือกผู้ใช้</h4>
                    <button
                        type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-hidden="true" wire:click="$dispatch('{{ $responseWithDispatch }}')"
                    ></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-3" wire:model="keyword" wire:keydown="search" placeholder="พิมพ์ชื่อ-นามสกุลของผู้ใช้ เพื่อค้นหารายชื่อ" />
                    @foreach ($selectableUsers as $user)
                        <div class="row fs-14px m-1 p-1" style="border-bottom: 1px dashed #DDD;">
                            <div class="col-8">
                                <i class="fa fa-user me-1"></i> <span style="color:black;font-weight:400;">{{ $user->name }}</span>
                            </div>
                            <div class="col-4 text-end">
                                @if($responseWithDispatch)
                                    <button
                                        class="btn btn-primary btn-xs"
                                        wire:click="$dispatch('{{ $responseWithDispatch }}', { id: {{ $user->id }} })"
                                        data-bs-dismiss="modal"
                                    >
                                        <i class="fa fa-plus"></i> เลือก
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
