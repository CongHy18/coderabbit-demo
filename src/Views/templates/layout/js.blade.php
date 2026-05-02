<script>
    var NN_FRAMEWORK = NN_FRAMEWORK || {};
    var ASSET = '{{ assets('assets/') }}';
    var BASE = '{{ assets() }}';
    var CSRF_TOKEN = '{{ csrf_token() }}';
    var WEBSITE_NAME = '{{ !empty($setting['name' . $lang]) ? addslashes($setting['name' . $lang]) : '' }}';
    var RECAPTCHA_ACTIVE = {{ !empty(config('app.recaptcha.active')) ? 'true' : 'false' }};
    var RECAPTCHA_SITEKEY = '{{ config('app.recaptcha.sitekey') }}';
    var GOTOP = ASSET + 'images/top.png';
    var CART_URL = {
        'ADD_CART': '{{ url('cart', ['action' => 'add-to-cart']) }}',
        'SHOW_PRICE': '{{ url('cart', ['action' => 'show-price']) }}',
        'UPDATE_CART': '{{ url('cart', ['action' => 'update-cart']) }}',
        'DELETE_CART': '{{ url('cart', ['action' => 'delete-cart']) }}',
        'DELETE_ALL_CART': '{{ url('cart', ['action' => 'delete-all-cart']) }}',
        'PAGE_CART': '{{ url(count((array) config('app.slugs')) > 1 && !empty($lang) ? 'giohang.' . $lang : 'giohang') }}',
        'PAGE_PRODUCT': '{{ url(count((array) config('app.slugs')) > 1 && !empty($lang) ? 'product.' . $lang : 'product') }}',
        'PAGE_SEARCH': '{{ url('search.' . (!empty($lang) ? $lang : 'vi')) }}'
    };
    var LANG = {
        'themgiohangthanhcong': '{{ __('web.themgiohangthanhcong') }}',
        'thongbao': '{{ __('web.thongbao') }}',
        'banmuonxoasanphamnay': '{{ __('web.banmuonxoasanphamnay') }}',
        'xoasanphamthanhcong': '{{ __('web.xoasanphamthanhcong') }}',
        'banchuachonsanphamnao': "{{ __('web.banchuachonsanphamnao') }}",
        'tieptucmuasam': '{{ __('web.tieptucmuasam') }}',
        'dongy': '{{ __('web.dongy') }}',
        'huy': '{{ __('web.huy') }}',
        'capnhatthatbai': '{{ __('web.capnhatthatbai') }}',
    };
</script>

@php
    jsminify()->set('js/jquery.min.js');
    jsminify()->set('bootstrap/bootstrap.js');
    jsminify()->set('holdon/HoldOn.js');
    jsminify()->set('simplenotify/simple-notify.js');
    jsminify()->set('fancybox5/fancybox.js');
    jsminify()->set('swiper/swiper-bundle.min.js');
    jsminify()->set('js/placeholderTypewriter.js');
    jsminify()->set('js/jquery.ba-throttle-debounce.min.js');
    jsminify()->set('sweetalert2/sweetalert2.min.js');
    jsminify()->set('splide/splide.min.js');
    jsminify()->set('js/shiner.js');
    jsminify()->set('js/functions.js');

    if (env('TRANSLATE_ENABLED', true)) {
        jsminify()->set('js/flags.js');
    }
    if (env('FLIPSTER_ENABLED', true)) {
        jsminify()->set('flipster/jquery.flipster.min.js');
        jsminify()->set('flipster/jquery.flipster.js');
    }
    if (env('AOS_ENABLED', true)) {
        jsminify()->set('aos/aos.js');
    }

    if (env('TEXTILLATE_ENABLED', true)) {
        jsminify()->set('js/lettering.js');
        jsminify()->set('js/textillate.js');
    }

    if (env('SLICK_ENABLED', true)) {
        jsminify()->set('slick/slick.js');
    }

    if (config('app.cart_enabled')) {
        jsminify()->set('js/cart.js');
    }
    jsminify()->set('js/apps.js');
    echo jsminify()->get();
@endphp
@stack('scripts')

@if (!Func::isGoogleSpeed())
    <script src="@asset('assets/js/alpinejs.js')" defer></script>
    <div id="fb-root"></div>
    <script>
        window.addEventListener('load', function() {
            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.async = true;
                js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v15.0";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        });
    </script>
@endif

@if (!Func::isGoogleSpeed())
    @if (env('AOS_ENABLED', true))
        @if (device() !== 'mobile')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const aosMap = {
                        '.fade-up': {
                            effect: 'fade-up',
                            offset: 500
                        },
                        '.zoom-in': {
                            effect: 'zoom-in',
                            offset: 500
                        },
                        '.zoom-out': {
                            effect: 'zoom-out',
                            offset: 500
                        },
                        '.fade-left': {
                            effect: 'fade-left',
                            offset: 500
                        },
                        '.fade-right': {
                            effect: 'fade-right',
                            offset: 500
                        },
                        '.fade-down': {
                            effect: 'fade-down',
                            offset: 500
                        },
                        '.fade-up-right': {
                            effect: 'fade-up-right',
                            offset: 500
                        },
                        '.fade-up-left': {
                            effect: 'fade-up-left',
                            offset: 500
                        },
                        '.fade-down-right': {
                            effect: 'fade-down-right',
                            offset: 500
                        },
                        '.fade-down-left': {
                            effect: 'fade-down-left',
                            offset: 500
                        },
                    };
                    Object.keys(aosMap).forEach(selector => {
                        document.querySelectorAll('.content-hub section ' + selector).forEach(el => {
                            el.setAttribute('data-aos', aosMap[selector].effect);
                            el.setAttribute('data-aos-offset', aosMap[selector].offset);
                            el.setAttribute('data-aos-easing', 'linear');
                        });
                    });
                });
            </script>
        @endif
    @endif

    @if (!empty(config('app.recaptcha.active')))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    @if (env('VOICESEARCH_ENABLED', true))
        <script src="https://static.nasani.com.vn/voice/js_voice.js?v={{ time() }} "></script>
    @endif

    @if (env('TEXTILLATE_ENABLED', true))
        <script type="text/javascript">
            $(document).ready(function() {
                $('.text-effect').textillate({
                    in: {
                        effect: 'animate__bounceIn'
                    },
                    out: {
                        effect: 'animate__bounceOut'
                    },
                    loop: true
                });
            });
        </script>
    @endif

@endif

@if (!Func::isGoogleSpeed())
    <script src="@asset('assets/admin/vendor/libs/select2/select2.js')" defer></script>
    <div id="fb-root"></div>
    <script>
        window.addEventListener('load', function() {
            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.async = true;
                js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v15.0";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        });
    </script>
    <script type="text/javascript">
        var placeholderText = ["{!! __('web.timkiem') !!}..."];
        $('#keyword,#keyword-res,#keyword-mobile').placeholderTypewriter({
            text: placeholderText
        });
    </script>
@endif

{!! Func::decodeHtmlChars($setting['bodyjs']) !!}
