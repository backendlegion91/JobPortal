<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('seo_meta_description')">
    <title>@yield('seo_title')</title>

    <link rel="icon" type="image/png" href="{{ asset('uploads/'.$global_settings_data->favicon) }}"/>

    @include('front.layout.styles')
    @include('front.layout.scripts')

    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    {{-- Top Bar --}}
    <div class="top">
        <div class="container">
            <div class="row">
                <div class="col-md-6 left-side">
                    <ul>
                        <li class="phone-text">{{ $global_settings_data->top_bar_phone }}</li>
                        <li class="email-text">{{ $global_settings_data->top_bar_email }}</li>
                    </ul>
                </div>
                <div class="col-md-6 right-side">
                    <ul class="right">
                        @auth('company')
                            <li class="menu"><a href="{{ route('company_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                        @elseif(auth('candidate')->check())
                            <li class="menu"><a href="{{ route('candidate_dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                        @else
                            <li class="menu"><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                            <li class="menu"><a href="{{ route('signup') }}"><i class="fas fa-user"></i> Sign Up</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Navbar --}}
    @include('front.layout.nav')

    {{-- Main Content --}}
    @yield('main_content')

    {{-- Footer --}}
    <div class="footer">
        <div class="container">
            <div class="row">
                {{-- Candidates --}}
                <div class="col-lg-3 col-md-6">
                    <div class="item">
                        <h2 class="heading">For Candidates</h2>
                        <ul class="useful-links">
                            <li><a href="{{ route('job_listing') }}">Browse Jobs</a></li>
                            <li><a href="{{ route('candidate_dashboard') }}">Candidate Dashboard</a></li>
                            <li><a href="{{ route('candidate_bookmark_view') }}">Bookmarked Jobs</a></li>
                            <li><a href="{{ route('candidate_applications') }}">Applied Jobs</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Companies --}}
                <div class="col-lg-3 col-md-6">
                    <div class="item">
                        <h2 class="heading">For Companies</h2>
                        <ul class="useful-links">
                            <li><a href="{{ route('company_listing') }}">Browse Companies</a></li>
                            <li><a href="{{ route('company_dashboard') }}">Company Dashboard</a></li>
                            <li><a href="{{ route('company_jobs_create') }}">Post New Job</a></li>
                            <li><a href="{{ route('company_candidate_applications') }}">Candidate Applications</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Contact Info --}}
                <div class="col-lg-3 col-md-6">
                    <div class="item">
                        <h2 class="heading">Contact</h2>
                        <div class="list-item"><div class="left"><i class="fas fa-map-marker-alt"></i></div><div class="right">{{ $global_settings_data->footer_address }}</div></div>
                        <div class="list-item"><div class="left"><i class="fas fa-phone"></i></div><div class="right">{{ $global_settings_data->footer_phone }}</div></div>
                        <div class="list-item"><div class="left"><i class="fas fa-envelope"></i></div><div class="right">{{ $global_settings_data->footer_email }}</div></div>

                        <ul class="social">
                            @foreach (['facebook', 'twitter', 'pinterest', 'linkedin', 'instagram'] as $platform)
                                @if(!empty($global_settings_data->$platform))
                                    <li><a href="{{ $global_settings_data->$platform }}" target="_blank"><i class="fab fa-{{ $platform }}{{ $platform == 'pinterest' ? '-p' : ($platform == 'linkedin' ? '-in' : '') }}"></i></a></li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Newsletter --}}
                <div class="col-lg-3 col-md-6">
                    <div class="item">
                        <h2 class="heading">Newsletter</h2>
                        <p>To get the latest news from our website, please subscribe us here:</p>
                        <form action="{{ route('subscriber_send_email') }}" method="post" class="form_subscribe_ajax">
                            @csrf
                            <div class="form-group">
                                <input type="text" name="email" class="form-control">
                                <span class="text-danger error-text email_error"></span>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary" value="Subscribe Now">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-6"><div class="copyright">{{ $global_settings_data->copyright_text }}</div></div>
                <div class="col-md-6 text-md-end">
                    <ul>
                        <li><a href="{{ route('terms') }}">Terms of Use</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll to top --}}
    <div class="scroll-top"><i class="fas fa-angle-up"></i></div>

    {{-- Scripts --}}
    @include('front.layout.scripts_bottom')

    {{-- Flash/Error Messages --}}
    @if($errors->any())
        @foreach($errors->all() as $error)
            <script>
                iziToast.error({ title: '', position: 'topRight', message: '{{ $error }}' });
            </script>
        @endforeach
    @endif

    @if(session('error'))
        <script>
            iziToast.error({ title: '', position: 'topRight', message: '{{ session('error') }}' });
        </script>
    @endif

    @if(session('success'))
        <script>
            iziToast.success({ title: '', position: 'topRight', message: '{{ session('success') }}' });
        </script>
    @endif

    {{-- AJAX Subscribe Form --}}
    <script>
        (function($){
            $(".form_subscribe_ajax").on('submit', function(e){
                e.preventDefault();
                var form = this;
                $.ajax({
                    url: $(form).attr('action'),
                    method: $(form).attr('method'),
                    data: new FormData(form),
                    processData: false,
                    dataType: 'json',
                    contentType: false,
                    beforeSend: function() {
                        $(form).find('span.error-text').text('');
                    },
                    success: function(data) {
                        if(data.code === 0) {
                            $.each(data.error_message, function(prefix, val) {
                                $(form).find('span.' + prefix + '_error').text(val[0]);
                            });
                        } else if(data.code === 2) {
                            $('.email_error').text(data.error_message_2);
                        } else if(data.code === 1) {
                            form.reset();
                            iziToast.success({ title: '', position: 'topRight', message: data.success_message });
                        }
                    }
                });
            });
        })(jQuery);
    </script>

</body>
</html>
