@extends("layout")
@section("content")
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
                            <h2 class="login__wrap-title">{{ __("web.doimatkhau") }}</h2>
                        </div>
                        <div class="login__wrap-body">
                            <div class="login__wrap-content">
                                <form class="form-user validation-member" novalidate method="post" action="{{ url("member.resetpass") }}" enctype="multipart/form-data">
                                    @if (isset($thongbao) && !empty($thongbao))
                                        <div class="thongbao-form text-danger">{!! $thongbao !!}</div>
                                    @else
                                        <div class="login__input">
                                            <label for="new-password">{{ __("web.matkhaumoi") }}</label>
                                            <div class="input-group form-password-toggle">
                                                <input type="password" autocomplete="off" class="form-control text-sm" id="new-password" name="new-password" placeholder="{{ __("web.matkhaumoi") }}" required>
                                                <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                                <div class="invalid-feedback">{{ __("web.vuilongnhapmatkhau") }}</div>
                                                @error("new-password")
                                                    <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="login__input">
                                            <label for="new-password-confirm">{{ __("web.nhaplaimatkhaumoi") }}</label>
                                            <div class="input-group form-password-toggle">
                                                <input type="password" autocomplete="off" class="form-control text-sm" id="new-password-confirm" name="new-password-confirm" placeholder="{{ __("web.nhaplaimatkhaumoi") }}" required>
                                                <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                                <div class="invalid-feedback">{{ __("web.vuilongnhaplaimatkhaumoi") }}</div>
                                                @error("new-password-confirm")
                                                    <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="button-user">
                                            <input type="hidden" name="email" value="{{ request()->email }}">
                                            <input type="hidden" name="code" value="{{ request()->code }}">
                                            <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                            <input type="submit" class="btn btn-primary btn-login" name="info-user" value="{{ __("web.capnhat") }}">
                                        </div>
                                    @endif

                                    <input class="login__submit-btn" type="submit" name="login-user" value="{{ __("web.capnhat") }}">

                                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="email" value="{{ request()->email }}">
                                    <input type="hidden" name="code" value="{{ request()->code }}">
                                </form>
                            </div>
                            <p class="login__wrap-agree">{{ __('web.agree_terms_prefix') }} <a href="chinh-sach">{{ __('web.dieukhoansudung') }}</a> {{ __('web.agree_terms_suffix') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<section>
    <div class="container-custom">
        <div class="max-width py-3">
            <div class="wrap-user">
                <div class="container_load_info load1 mo">
                    <form class="form-user form-user-info validation-member" novalidate method="post" action="{{ url("member.resetpass") }}" enctype="multipart/form-data">
                        <div class="title-user-info pt-2">
                            <span>{{ __("web.doimatkhau") }}</span>
                        </div>
                        @if (isset($thongbao) && !empty($thongbao))
                            <div class="thongbao-form text-danger">{!! $thongbao !!}</div>
                        @else
                            <label>{{ __("web.matkhaumoi") }}</label>
                            <div class="input-group input-user border-radius-5rem">
                                <input type="password" class="form-control text-sm" id="new-password" name="new-password" placeholder="{{ __("web.nhapmatkhaumoi") }}">
                                <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                @error("new-password")
                                    <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}</div>
                                @enderror
                            </div>
                            <label>{{ __("web.nhaplaimatkhaumoi") }}</label>
                            <div class="input-group input-user border-radius-5rem">
                                <input type="password" class="form-control text-sm" id="new-password-confirm" name="new-password-confirm" placeholder="{{ __("web.nhaplaimatkhaumoi") }}">
                                <span class="show-pass cursor-pointer"><i class="fa-light fa-eye-slash"></i></span>
                                @error("new-password-confirm")
                                    <div class="text-danger w-100 mt-1 text-sm">{!! $message !!}</div>
                                @enderror
                            </div>

                            <div class="button-user">
                                <input type="hidden" name="email" value="{{ request()->email }}">
                                <input type="hidden" name="code" value="{{ request()->code }}">
                                <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                <input type="submit" class="btn btn-primary btn-login" name="info-user" value="{{ __("web.capnhat") }}">
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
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
