<div class="menu-profile">
    <a href="javascript:;" class="menu-profile-link" data-toggle="app-sidebar-profile" data-target="#appSidebarProfileMenu">
        <div class="menu-profile-cover with-shadow"></div>
        <div class="menu-profile-image">
            <img src="{{ asset('vendor/napadon/admin/img-admin/default-avatar.jpg') }}" alt="" />
        </div>
        <div class="menu-profile-info">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    {{ $userName }}
                </div>
                <div class="menu-caret ms-auto"></div>
            </div>
            <small>{{ $userEmail }}</small>
        </div>
    </a>
</div>
