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
                            <h2 class="login__wrap-title">{{ __('web.quenmatkhau') }}?</h2>
                            <p class="login__wrap-sub">{{ __('web.forgotpass_notice') }}</p>
                        </div>
                        <div class="login__wrap-body">
                            <div class="login__wrap-content">
                                <form class="form-user validation-member" novalidate method="post" action="{{ url("member.forgotpass") }}" enctype="multipart/form-data">
                                    <div class="login__input">
                                        <label for="email">{{ __('web.email') }}</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-sm" id="email" name="email" value="{{ oldvalue("email") }}" placeholder="{{ __('web.email') }}" autocomplete="off" required>
                                            <div class="invalid-feedback">{{ __("web.vuilongnhapemail") }}</div>
                                            @error("email")
                                                <div class="text-danger error-feedback text-sm">{!! $message !!}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <input class="login__submit-btn" type="submit" name="login-user" value="{{ __('web.datlaimatkhau') }}">

                                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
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
