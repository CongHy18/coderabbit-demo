@extends('login')
@section('content')
<div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">
        <!-- Login -->
        <a class="nav-link nav-link-website" target="_blank"
            href="{{ request()->getSchemeAndHttpHost() . config('app.site_path') }}">
            <i class="ti ti-world"></i> {{ __('admin.xemtrang') }}
        </a>
        <div class="card card-login">
            <div class="card-body">
                <h4 class="mb-1 pt-2 text-center fw-bold text-dark">{{ __('admin.hthngquntr') }}</h4>
                <p class="mb-4 text-center text-muted">{{ __('admin.vuilongdangnhpvaotaikhoancuaban') }}</p>

                <form id="formAuthentication"
                    action="{{ url('loginAdmin', null, ['redirect' => request()->query('redirect')]) }}" method="POST" novalidate>
                    @if (!empty($mess))
                        <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                            {{ $mess }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <div class="mb-3 user-login">
                        <label for="username" class="form-label">{{ __('admin.taikhoan2') }}</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="{{ __('admin.taikhoan2') }}"
                            required autofocus />
                    </div>
                    
                    <div class="mb-3 form-password-toggle">
                        <div class="d-flex justify-content-between">
                            <label class="form-label" for="password">{{ __('admin.mtkhu') }}</label>
                        </div>
                        <div class="input-group input-group-merge" x-data="{ open: false }">
                            <input x-bind:type="(!open) ? 'password' : 'text'" id="password" class="form-control"
                                required name="password"
                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                aria-describedby="password" />
                            <span @click="open=!open" class="input-group-text cursor-pointer"><i class="ti"
                                    :class="(!open) ? 'ti-eye-off' : 'ti-eye'"></i></span>
                        </div>
                    </div>
                    
                    @if($setting['security'] == 1 && config('app.environment') != 'dev')
                        <div class="mb-3 user-login">
                            <label for="codelogin" class="form-label">{{ __('admin.mabaomt') }}</label>
                            <div class="flex-login">
                                <input type="text" class="form-control" id="codelogin" name="codelogin"
                                    placeholder="{{ __('admin.mabaomt') }}" required />
                                <button type="button" class="btn btn-outline-primary btn-login ms-2"><i class="ti ti-lock me-1"></i> {{ __('admin.lyma') }}</button>
                            </div>
                            <p class="note-login small text-muted mt-2"></p>
                        </div>
                    @endif
                    
                    <div class="mb-3">
                        <div class="form-check form-check-primary">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember-me">
                            <label class="form-check-label" for="remember-me"> {{ __('admin.ghinhdangnhp') }} </label>
                        </div>
                    </div>
                    
                    <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                    <button type="submit" class="btn btn-primary w-100">{{ __('admin.dangnhp') }}</button>
                    
                    <div class="hotline-login mt-4 pt-3 border-top">
                        <p class="mb-0 text-muted small">© Administrator System</p>
                    </div>
                </form>
            </div>
        </div>

        <!-- /Register -->
    </div>

    <div class="copy-right mt-5 text-center text-muted small">© Administrator System</div>
</div>
@endsection
@pushonce('styles')
<link rel="stylesheet" href="@asset('assets/admin/vendor/css/pages/page-auth.css')" />
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 30%, #90caf9 60%, #64b5f6 100%);
        min-height: 100vh;
    }
    .authentication-wrapper {
        background: transparent;
    }
    .card-login {
        border-radius: 12px;
        box-shadow: 0 12px 40px rgba(25, 118, 210, 0.25);
        border: 1px solid rgba(66, 165, 245, 0.1);
        background: white;
    }
    .card-body {
        padding: 40px 35px;
    }
    h4 {
        color: #1565c0;
        font-weight: 700;
        font-size: 26px;
        letter-spacing: -0.5px;
        margin-bottom: 15px;
    }
    p {
        color: #757575;
        font-size: 14px;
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
    .btn-outline-primary {
        color: #1976d2;
        border-color: #1976d2;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
        background: #e3f2fd;
        border-color: #1976d2;
    }
    .nav-link-website {
        color: #1565c0 !important;
        font-weight: 600;
        font-size: 14px;
    }
    .nav-link-website:hover {
        color: #1976d2 !important;
    }
    .flex-login {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .flex-login input {
        flex: 1;
        background: #f8fbff;
        border: 1.5px solid #e3f2fd;
        border-radius: 8px;
        padding: 10px 12px;
    }
    .flex-login input:focus {
        background: white;
        border-color: #42a5f5;
    }
    .flex-login button {
        white-space: nowrap;
        padding: 10px 16px;
    }
    .note-login {
        font-size: 12px;
        margin-top: 8px;
    }
    .hotline-login {
        text-align: center;
        border-top: 1px solid #e3f2fd;
        padding-top: 16px;
        margin-top: 20px;
    }
    .alert-warning {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 8px;
        color: #856404;
    }
    .copy-right {
        color: #999;
        font-size: 13px;
    }
</style>
@endpushonce
@push('scripts')
    <script src="@asset('assets/admin/vendor/libs/jquery/jquery.js')"></script>
    <script type="text/javascript">
        $('body').on('click', '.btn-login', function () {
            var btn = $(this);
            btn.prop('disabled', true).html('<i class="ti ti-reload spinner-border spinner-border-sm"></i> {{ __("admin.dangtai") }}...');
            $.ajax({
                url: '../load-code',
                type: 'GET',
                success: function (result) {
                    btn.prop('disabled', false).html('<i class="ti ti-lock me-1"></i> {{ __("admin.lyma") }}');
                    $('.note-login').html('✓ Quý khách vui lòng kiểm tra email để nhận mã bảo vệ').addClass('text-success');
                },
                error: function() {
                    btn.prop('disabled', false).html('<i class="ti ti-lock me-1"></i> {{ __("admin.lyma") }}');
                    $('.note-login').html('✕ Có lỗi xảy ra, vui lòng thử lại').addClass('text-danger');
                }
            });
        });
    </script>
@endpush