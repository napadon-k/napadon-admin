<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <title>{{ $title ?? 'Page Title' }}</title>
        <meta name="viewport"       content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta name="description"    content="" />
        <meta name="author"         content="" />

        <!-- ================== BEGIN core-css ================== -->
        <link rel="stylesheet" href="{{ asset('vendor/napadon/admin/css/vendor.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('vendor/napadon/admin/css/default/app.min.css') }}" />
        <!-- ================== END core-css ================== -->

        @vite('vendor/napadon/admin/src/resources/css/app.sass')
        @stack('css')

    </head>
    <body class='pace-top'>

        <!-- BEGIN #loader -->
        <div id="loader" class="app-loader">
            <span class="spinner"></span>
        </div>
        <!-- END #loader -->

        <div id="app" class="app">
            {{ $slot }}
        </div>

        @stack('modal')

        <!-- ================== BEGIN core-js ================== -->
        <script src="{{ asset('vendor/napadon/admin/js/vendor.min.js') }}"></script>
        <script src="{{ asset('vendor/napadon/admin/js/app.min.js') }}"></script>
        <!-- ================== END core-js ================== -->

        <script src="{{ asset('vendor/napadon/admin/plugins/sweetalert/dist/sweetalert.min.js') }}"></script>

        @vite('vendor/napadon/admin/src/resources/js/app.js')
        @stack('js')

    </body>
</html>
