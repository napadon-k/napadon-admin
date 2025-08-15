<div class="menu-header text-yellow">System Admintrator</div>
<div class="menu-item @if($pageName == 'organization') active @endif">
    <a href="{{ route('organization') }}" class="menu-link">
        <div class="menu-icon">
            <i class="fa fa-sitemap"></i>
        </div>
        <div class="menu-text">แผนผังองค์กร</div>
    </a>
</div>

<div class="menu-item @if($pageName == 'แผนผังองค์กร') active @endif">
    <a href="{{ route('dashboard') }}" class="menu-link">
        <div class="menu-icon">
            <i class="fa-solid fa-asterisk"></i>
        </div>
        <div class="menu-text">ข้อมูลอ้างอิง</div>
    </a>
</div>