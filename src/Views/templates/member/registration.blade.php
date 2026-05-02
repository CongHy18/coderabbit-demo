@extends("layout")
@section("content")
    <div class="member-wrap">
        <div class="wrap-content">
            <div class="login-wrap">
                <div class="login__wrap-bg"></div>
                <div class="login__wrap-box">
                    <div class="login__wrap-inner">
                        <div class="login__wrap-body">
                            <div class="login__wrap-content">
                                <form class="form-user validation-member" novalidate method="post" action="{{ url("member.registration") }}" enctype="multipart/form-data">
                                    <div class="login__input">
                                        <label for="fullname">{{ __("web.tencuaban") }}?</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-sm" id="fullname" name="fullname" value="{{ oldvalue("fullname") }}" placeholder="{{ __("web.hovaten") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhaphoten") }}</div>
                                            @error("fullname")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <label for="email">{{ __("web.emailcuaban") }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-sm" id="email" name="email" value="{{ oldvalue("email") }}" placeholder="{{ __("web.email") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapemail") }}</div>
                                            @error("email")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <label for="username">{{ __("web.tendangnhap") }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-sm" id="username" name="username" value="{{ oldvalue("username") }}" placeholder="{{ __("web.tendangnhap") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhaptendangnhap") }}</div>
                                            @error("username")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <div class="input-group form-password-toggle">
                                            <input type="password" autocomplete="off" class="form-control text-sm" id="password" name="password" placeholder="{{ __("web.matkhau") }}" required>
                                            <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapmatkhau") }}</div>
                                            @error("password")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <input class="login__submit-btn" type="submit" name="login-user" value="{{ __("web.dangky") }}">

                                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                </form>
                            </div>
                            <p class="login__wrap-register">{{ __("web.bandacotaikhoan") }}? <a href="{{ url("member.login") }}">{{ __("web.dangnhap") }}</a></p>
                            <a class="login__wrap-forget" href="{{ url("member.forgotpass") }}">{{ __("web.quenmatkhau") }}?</a>
                            <p class="login__wrap-agree">{{ __('web.agree_terms_prefix') }} <a href="chinh-sach">{{ __('web.dieukhoansudung') }}</a> {{ __('web.agree_terms_suffix') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push("scripts")
    <script>
        $(document).ready(function() {
            $('.show-pass').click(function() {
                $(this).find('i').eq(0).toggleClass('fa-eye fa-eye-slash');
                var passwordField = $(this).siblings('input').eq(0);
                var fieldType = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', fieldType);
            });
        });
    </script>
@endpush
