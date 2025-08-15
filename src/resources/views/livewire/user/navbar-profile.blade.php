<div>
    <a 
        href="#" class="navbar-link dropdown-toggle d-flex align-items-center" 
        data-bs-toggle="dropdown"
    >
        <img src="{{ asset('vendor/napadon/admin/img-admin/default-avatar.jpg') }}" alt="" />
        <span>
            <span class="d-none d-md-inline">{{ $userName }}</span>
            <b class="caret"></b>
        </span>
    </a>
    <div class="dropdown-menu dropdown-menu-end me-1">
        <a href="{{ route('profile') }}" class="dropdown-item">แก้ไขโปรไฟล์</a>
        <a href="extra_settings_page.html" class="dropdown-item">การตั้งค่า</a>
        <div class="dropdown-divider"></div>
        <a href="login.html" class="dropdown-item">ออกจากระบบ</a>
    </div>
</div>