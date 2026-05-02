@extends("layout")
@section("content")
    <div class="member-wrap">
        <div class="wrap-content">
            <div class="login-wrap">
                <div class="login__wrap-bg"></div>
                <div class="login__wrap-box">
                    <div class="login__wrap-inner">
                        <div class="login__wrap-header">
                            <h2 class="login__wrap-title">{{ __("web.dangky") }}</h2>
                        </div>
                        <div class="login__wrap-body">
                            <div class="login__wrap-content">
                                <form class="form-user validation-member" novalidate method="post" action="{{ url("member.registration") }}" enctype="multipart/form-data">
                                    <div class="login__input">
                                        <label for="fullname">{{ __("web.tencuaban") }}?</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-light fa-user"></i></span>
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
                                            <span class="input-group-text"><i class="fa-light fa-envelope"></i></span>
                                            <input type="email" class="form-control text-sm" id="email" name="email" value="{{ oldvalue("email") }}" placeholder="{{ __("web.email") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapemail") }}</div>
                                            @error("email")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <label for="username">{{ __("web.tendangnhap") }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-light fa-at"></i></span>
                                            <input type="text" class="form-control text-sm" id="username" name="username" value="{{ oldvalue("username") }}" placeholder="{{ __("web.tendangnhap") }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhaptendangnhap") }}</div>
                                            @error("username")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="login__input">
                                        <label for="password">{{ __("web.matkhau") }}</label>
                                        <div class="input-group form-password-toggle">
                                            <span class="input-group-text"><i class="fa-light fa-lock"></i></span>
                                            <input type="password" autocomplete="off" class="form-control text-sm" id="password" name="password" placeholder="{{ __("web.matkhau") }}" required>
                                            <span class="show-pass cursor-pointer input-group-text"><i class="fa-light fa-eye-slash"></i></span>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapmatkhau") }}</div>
                                            @error("password")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <button type="submit" class="login__submit-btn btn btn-primary w-100" name="login-user">{{ __("web.dangky") }}</button>

                                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                </form>
                            </div>
                            <div class="login__footer">
                                <p class="login__wrap-register mb-2">{{ __("web.bandacotaikhoan") }}? <a href="{{ url("member.login") }}" class="link-primary fw-semibold">{{ __("web.dangnhap") }}</a></p>
                                <p class="login__wrap-forget mb-3"><a href="{{ url("member.forgotpass") }}" class="link-danger">{{ __("web.quenmatkhau") }}?</a></p>
                                <p class="login__wrap-agree small text-muted">{{ __('web.agree_terms_prefix') }} <a href="chinh-sach" class="link-secondary">{{ __('web.dieukhoansudung') }}</a> {{ __('web.agree_terms_suffix') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push("scripts")
    <style>
        .member-wrap {
            background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 50%, #80deea 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .wrap-content {
            width: 100%;
            max-width: 450px;
        }
        .login-wrap {
            position: relative;
        }
        .login__wrap-bg {
            display: none;
        }
        .login__wrap-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 137, 167, 0.2);
            border: 1px solid rgba(0, 172, 193, 0.15);
            overflow: hidden;
        }
        .login__wrap-inner {
            padding: 0;
        }
        .login__wrap-header {
            background: linear-gradient(135deg, #00acc1 0%, #0097a7 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .login__wrap-title {
            color: white;
            font-weight: 700;
            font-size: 28px;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .login__wrap-body {
            padding: 40px 30px;
        }
        .login__input {
            margin-bottom: 20px;
        }
        .login__input label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #00838f;
            font-size: 14px;
        }
        .login__input .input-group {
            position: relative;
        }
        .login__input input {
            padding: 12px 14px;
            border: 1.5px solid #b2dfdb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #e0f7fa;
        }
        .login__input input:focus {
            background: white;
            border-color: #00acc1;
            box-shadow: 0 0 0 3px rgba(0, 172, 193, 0.1);
            outline: none;
        }
        .login__input .input-group-text {
            background: transparent;
            border: 1.5px solid #b2dfdb;
            color: #0097a7;
            border-left: none;
            border-right: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .login__input .input-group:focus-within .input-group-text {
            border-color: #00acc1;
        }
        .login__checkbox {
            margin-bottom: 25px;
        }
        .login__checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #0097a7;
        }
        .login__checkbox label {
            margin-bottom: 0;
            font-weight: 500;
            color: #555;
            font-size: 14px;
            margin-left: 6px;
            cursor: pointer;
        }
        .login__submit-btn {
            background: linear-gradient(135deg, #00acc1 0%, #0097a7 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: 700;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 137, 167, 0.3);
        }
        .login__submit-btn:hover {
            background: linear-gradient(135deg, #0097a7 0%, #00838f 100%);
            box-shadow: 0 6px 20px rgba(0, 137, 167, 0.4);
            transform: translateY(-2px);
        }
        .login__footer {
            padding: 0 30px 30px 30px;
            text-align: center;
        }
        .login__wrap-register {
            margin-bottom: 12px;
            font-size: 14px;
            color: #555;
        }
        .login__wrap-register a {
            color: #0097a7;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .login__wrap-register a:hover {
            color: #00838f;
        }
        .login__wrap-forget {
            color: #d32f2f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .login__wrap-forget:hover {
            color: #b71c1c;
        }
        .login__wrap-agree {
            font-size: 12px;
            color: #999;
            line-height: 1.5;
        }
        .login__wrap-agree a {
            color: #0097a7;
            text-decoration: none;
        }
        .login__wrap-agree a:hover {
            text-decoration: underline;
        }
        .thongbao-form {
            margin-bottom: 20px;
            padding: 12px 16px;
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            color: #856404;
            font-size: 14px;
        }
    </style>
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
