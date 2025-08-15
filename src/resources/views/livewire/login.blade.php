<div>
    <!-- BEGIN login -->
    <div class="login login-with-news-feed">
        <!-- BEGIN news-feed -->
        <div class="news-feed">
            <div class="news-image" style="background-image: url({{ '/vendor/napadon/admin/img/login-bg/login-bg-18.jpg' }})"></div>
            <div class="news-caption">
                <h4 class="caption-title">{!! config('napadon-admin.app_name_format_a') !!}</h4>
                <p>
                    VERSION {!! config('napadon-admin.app_version') !!}
                </p>
            </div>
        </div>
        <!-- END news-feed -->

        <!-- BEGIN login-container -->
        <div class="login-container">
            <!-- BEGIN login-header -->
            <div class="login-header mb-30px">
                <div class="brand">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('vendor/napadon/admin/img-admin/default-logo.png') }}" style="width:40px;" />
                        {!! config('napadon-admin.app_name_format_a') !!}
                    </div>
                    <small>{!! config('napadon-admin.app_short_description') !!}</small>
                </div>
                <div class="icon">
                    <i class="fa fa-sign-in-alt"></i>
                </div>
            </div>
            <!-- END login-header -->

            <!-- BEGIN login-content -->
            <div class="login-content">
                @foreach ($loginButtonLivewireComponentNames as $index => $name)
                    @livewire($name, [], key($index))
                @endforeach
            </div>
            <!-- END login-content -->

        </div>
        <!-- END login-container -->
    </div>
    <!-- END login -->
</div>
