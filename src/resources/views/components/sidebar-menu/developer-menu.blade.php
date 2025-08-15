<div class="menu-header text-red">Developer</div>
<div class="menu-item @if($pageName == 'application_logs') active @endif">
    <a href="{{ route('dashboard') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-address-card"></i>
        </div>
        <div class="menu-text fs-12px">About</div>
    </a>
</div>
<div class="menu-item @if($pageName == 'application_logs') active @endif">
    <a href="{{ route('dashboard') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-bars-staggered"></i>
        </div>
        <div class="menu-text fs-12px">App Logs</div>
    </a>
</div>
<div class="menu-item @if($pageName == 'application_logs') active @endif">
    <a href="{{ route('dashboard') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-terminal"></i>
        </div>
        <div class="menu-text fs-12px">Commands</div>
    </a>
</div>
<div class="menu-item @if($pageName == 'permission') active @endif">
    <a href="{{ route('permission') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-person-rifle"></i>
        </div>
        <div class="menu-text fs-12px">Permissions</div>
    </a>
</div>
<div class="menu-item @if($pageName == 'role') active @endif">
    <a href="{{ route('role') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-user-secret"></i>
        </div>
        <div class="menu-text fs-12px">Roles</div>
    </a>
</div>
<div class="menu-item @if($pageName == 'user') active @endif">
    <a href="{{ route('user') }}" class="menu-link pb-1 pt-1">
        <div class="menu-icon">
            <i class="fa-solid fa-user"></i>
        </div>
        <div class="menu-text fs-12px">Users</div>
    </a>
</div>
