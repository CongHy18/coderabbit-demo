@extends('login')
@section('content')

    <div class="authentication-wrapper authentication-cover authentication-bg">
        <div class="authentication-inner row">
            <div class="d-none d-lg-flex col-lg-7 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                    <img src="@asset('assets/admin/img/illustrations/auth-login-illustration-light.png')" alt="auth-login-cover"
                         class="img-fluid my-5 auth-illustration"
                         data-app-light-img="illustrations/auth-login-illustration-light.png"
                         data-app-dark-img="illustrations/auth-login-illustration-dark.png" />
                    <img src="@asset('assets/admin/img/illustrations/bg-shape-image-light.png')" alt="auth-login-cover"
                         class="platform-bg" data-app-light-img="illustrations/bg-shape-image-light.png"
                         data-app-dark-img="illustrations/bg-shape-image-dark.png" />
                </div>
            </div>
            <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
                <div class="w-px-400 mx-auto">
                    <h3 class="mb-1 fw-bold">{{ __('admin.chao_mung_administrator') ?? 'Administrator' }}</h3>
                    <p class="mb-4 text-muted">{{ __('admin.vuilongdangnhpvaotaikhoancuaban') }}</p>
                    <form id="loginadmin" method="post" action="{{ url('loginAdmin',null,['redirect'=>request()->query('redirect')]) }}" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="username" class="form-label">{{ __('admin.taikhoan2') }}</label>
                            <input type="text" class="form-control" id="username" name="username"
                                   placeholder="{{ __('admin.taikhoan2') }}" autofocus required />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">{{ __('admin.mtkhu') }}</label>
                            </div>
                            <div class="input-group input-group-merge" x-data="{ open: false }">
                                <input x-bind:type="(!open)?'password':'text'" id="password" class="form-control" name="password"
                                       placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                       aria-describedby="password" required />
                                <span @click="open=!open" class="input-group-text cursor-pointer"><i class="ti" :class="(!open)?'ti-eye-off':'ti-eye'"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-check-primary">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember-me">
                                <label class="form-check-label" for="remember-me"> {{ __('admin.ghinhdangnhp') }} </label>
                            </div>
                        </div>
                        <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                        @if (!empty($mess))
                            <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                                {{ $mess }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary w-100">{{ __('admin.dangnhp') }}</button>
                    </form>
                </div>
            </div>
            <!-- /Login -->
        </div>
    </div>
@endsection
@pushonce('styles')
    <link rel="stylesheet" href="@asset('assets/admin/vendor/css/pages/page-auth.css')" />
    <style>
        .authentication-wrapper {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 30%, #90caf9 60%, #64b5f6 100%);
            min-height: 100vh;
        }
        .auth-cover-bg-color {
            background: transparent;
        }
        .w-px-400 {
            background: white;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(25, 118, 210, 0.25);
            border: 1px solid rgba(66, 165, 245, 0.1);
            padding: 40px 35px;
        }
        .app-brand-link {
            justify-content: center;
        }
        .app-brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        h3 {
            color: #1565c0;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }
        .mb-4 {
            margin-bottom: 20px !important;
        }
        p {
            color: #757575;
            font-size: 15px;
            line-height: 1.6;
        }
        .form-label {
            color: #1565c0;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .form-control {
            background: #f8fbff;
            border: 1.5px solid #e3f2fd;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background: white;
            border-color: #42a5f5;
            box-shadow: 0 0 0 3px rgba(66, 165, 245, 0.1);
            color: #333;
        }
        .input-group-text {
            background: transparent;
            border: 1.5px solid #e3f2fd;
            color: #1976d2;
            border-left: none;
            border-right: none;
            cursor: pointer;
        }
        .input-group-merge:focus-within .input-group-text {
            border-color: #42a5f5;
        }
        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #1976d2;
            border: 1.5px solid #e0e0e0;
        }
        .form-check-label {
            cursor: pointer;
            font-weight: 500;
            color: #555;
            font-size: 14px;
            margin-left: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #42a5f5 0%, #1976d2 100%);
            border: none;
            padding: 12px 20px;
            font-weight: 700;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.4);
            transform: translateY(-2px);
        }
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            color: #856404;
        }
    </style>
@endpushonce
