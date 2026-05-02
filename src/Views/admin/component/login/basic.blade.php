@extends('login')
@section('content')
<div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner py-4">
        <!-- Login -->
        <a class="nav-link nav-link-website" target="_blank"
            href="{{ request()->getSchemeAndHttpHost() . config('app.site_path') }}">
            <i class="ti ti-world"></i> View website
        </a>
        <div class="card card-login">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand ps-0 justify-content-center mb-1">
                    <a href="{{ url('index') }}" class="app-brand-link gap-2">
                        <span class="app-brand-logo demo">
                            <img src="@asset('assets/admin/img/avatars/login.png')" alt="nasani" />
                        </span>
                    </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-1 pt-2 text-center red bold font-20">{{ __('admin.hthngquntr') }}</h4>
                <p class="mb-4 text-center font-15">{{ __('admin.vuilongdangnhpvaotaikhoancuaban') }}</p>

                <form id="formAuthentication"
                    action="{{ url('loginAdmin', null, ['redirect' => request()->query('redirect')]) }}" method="POST">
                    <div class="mb-3 user-login">
                        <label for="email" class="form-label font-15">{{ __('admin.taikhoan2') }}</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="{{ __('admin.taikhoan2') }}"
                            required autofocus />
                        <i class="ti ti-mail"></i>
                    </div>
                    <div class="mb-3 form-password-toggle">
                        <div class="d-flex justify-content-between">
                            <label class="form-label font-15" for="password">{{ __('admin.mtkhu') }}</label>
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
                            <label for="email" class="form-label font-15">{{ __('admin.mabaomt') }}</label>
                            <div class="flex-login">
                                <input type="text" class="form-control" id="codelogin" name="codelogin"
                                    placeholder="{{ __('admin.mabaomt') }}" required autofocus />
                                <span class="btn btn-primary btn-login ml-2"><i class="ti ti-lock mr-1"></i> {{ __('admin.lyma') }}</span>
                            </div>
                            <p class="note-login"></p>
                        </div>
                    @endif
                    <div class="mb-3">
                        <div class="form-check form-check-primary">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember-me">
                            <label class="form-check-label font-15" for="remember-me"> {{ __('admin.ghinhdangnhp') }} </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-primary w-100">{{ __('admin.dangnhp') }}</button>
                       
                    </div>
                    <div class="mb-3">
                        @if (!empty($mess))
                            <p class="messlogin mb-0 mt-1">{{ $mess }}</p>
                        @endif
                    </div>
                    <div class="hotline-login">
                        <p class="font-15"><a href="https://nasani.vn/" target="_blank"><img
                                    src="@asset('assets/admin/img/avatars/nasani.png')" alt="nasani" /></a> <a
                                href="tel:02837154879" target="_blank" class="red">Hotline: 028.3715.4879</a>
                        <p>

                    </div>
                </form>
            </div>
        </div>

        <!-- /Register -->
    </div>

    <div class="copy-right mt-5 font-15">{{ __('admin.cngtytnhhcngnghphnmmnasani') }}</div>
</div>
@endsection
@pushonce('styles')
<link rel="stylesheet" href="@asset('assets/admin/vendor/css/pages/page-auth.css')" />
@endpushonce
@push('scripts')
    <script src="@asset('assets/admin/vendor/libs/jquery/jquery.js')"></script>
    <script type="text/javascript">
        $('body').on('click', '.btn-login', function () {
            $('.btn-login').html('<i class="ti ti-reload loader"></i>');
            $.ajax({
                url: '../load-code',
                type: 'GET',
                success: function (result) {
                    $('.btn-login').addClass('no-click').html('Nhập mã');
                    $('.note-login').html('Quý khách vui lòng kiểm tra email để nhận mã bảo vệ');
                }
            });
        });
    </script>
@endpush