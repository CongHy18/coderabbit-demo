@extends("layout")
@section("content")
    <div class="member-wrap">
        <div class="wrap-content">
            <div class="login-wrap">
                <div class="login__wrap-bg"></div>
                <div class="login__wrap-box">
                    <div class="login__wrap-inner">
                        <div class="login__wrap-header">
                            <a href="" class="login__wrap-logo">
                                @include("component.image", [
                                    "class" => "w-100",
                                    "w" => 102,
                                    "h" => 102,
                                    "z" => 2,
                                    "is_watermarks" => false,
                                    "destination" => "photo",
                                    "image" => $logoPhoto["photo"] ?? "",
                                    "alt" => $logoPhoto["name" . $lang] ?? "",
                                ])
                            </a>
                            <h2 class="login__wrap-title">{{ __("web.dangnhap") }}</h2>
                        </div>
                        <div class="login__wrap-body">
                            <div class="login__wrap-content">
                                <form class="form-user validation-member" novalidate method="post" action="{{ url("member.login") }}" enctype="multipart/form-data">
                                    @if ($mess != "")
                                        <div class="thongbao-form">{!! $mess !!}</div>
                                    @endif

                                    <div class="login__input">
                                        <div class="input-group">
                                            <input type="text" class="form-control text-sm" id="username" name="username" value="{{ oldvalue("username") }}" placeholder="{{ __("web.tendangnhap") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhaptendangnhap") }}</div>
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <div class="input-group form-password-toggle">
                                            <input type="password" autocomplete="off" class="form-control text-sm" id="password" name="password" placeholder="{{ __("web.matkhau") }}" required>
                                            <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapmatkhau") }}</div>
                                        </div>
                                    </div>

                                    <div class="login__checkbox custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="remember" id="remember" value="1">
                                        <label class="custom-control-label" for="remember">{{ __("web.nhomatkhau") }}</label>
                                    </div>

                                    <input class="login__submit-btn" type="submit" name="login-user" value="{{ __("web.dangnhap") }}">

                                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                </form>
                            </div>
                            <p class="login__wrap-register">{{ __("web.banchuacotaikhoan") }}? <a href="{{ url("member.registration") }}">{{ __("web.dangky") }}</a></p>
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
