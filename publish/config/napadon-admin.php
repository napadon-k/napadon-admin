<?php

return [

    'app_name'          => 'Napadon Admin',         // ชื่อของ App แบบปกติ
    'app_name_format_a' => '<b>Napadon</b> Admin',   // ชื่อของ App แบบที่สอง ใช้ในหน้าล๊อกอินและด้านบนของแต่ละหน้า

    'authentications' => [
        Napadon\Admin\Anatomy\Authentication\BasicAuthentication::class,
        App\Anatomy\Authentication\NsruAccountAuthentication::class
    ],

    'sidebar_menu_components' => [
        'napadon-admin::sidebar-menu.main-menu'
    ],

    'components' => [
        'user-sidebar-profile'  => 'napadon-admin::user.sidebar-profile',
        'user-navbar-profile'   => 'napadon-admin::user.navbar-profile'
    ],

    'login_page' => [
        'display_app_name'  => '<b>Napadon</b> Admin',
        'icon'              => '/vendor/napadon/admin/img/login-bg/login-bg-18.jpg'
    ]

];
