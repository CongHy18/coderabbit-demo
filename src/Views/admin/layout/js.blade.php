<!-- Js Config -->
<script type="text/javascript">
    var PHP_VERSION = {{ PHP_VERSION_ID }};
    var CONFIG_BASE = "{{ config('app.admin') }}";
    var ADMIN = '{{ config('app.admin') }}';
    var ASSET = '{{ config('app.asset') }}';
    var TOKEN = '{{ config('app.token') }}';
    var SLUG_LANG = @json(implode(',', array_keys(config('app.slugs'))));
    var SLUG_DEFAULT = '{{config('app.slug_default')}}';
    var CSRF_TOKEN = '{{ csrf_token() }}';
    var LINK_FILTER = '{{ url('admin', ['com' => $com, 'act' => 'man', 'type' => $type]) }}';
    var ID = {{ !empty($id) ? $id : 0 }};
    var COM = '{{ !empty($com) ? $com : '' }}';
    var ACT = '{{ !empty($act) ? $act : '' }}';
    var TYPE = '{{ !empty($type) ? $type : '' }}';
    var HASH = '{{ Func::generateHash() }}';
    var TYPE_IMG = "{{ str_replace(',', '|', config('type.type_img')) }}";
    var TYPE_FILE = "{{ str_replace(',', '|', config('type.type_file')) }}";
    var TYPE_VIDEO = "{{ str_replace(',', '|', config('type.type_video')) }}";
    var ACTIVE_GALLERY = {{ !empty($gallery) ? 'true' : 'false' }};
    var ACTIVE_PROPERTIES_CATEGORIES = {{ !empty($configType->categoriesProperties) ? 'true' : 'false' }};
    var BASE64_QUERY_STRING = '{{ base64_encode($_SERVER['QUERY_STRING']) }}';
    var LOGIN_PAGE = {{ empty($_SESSION['admin_login']['active']) ? 'true' : 'false' }};
    var MAX_DATE = '{{ date('Y/m/d', time()) }}';
    var CHARTS = {!! !empty($charts) ? json_encode($charts) : '{}' !!};
    var ADD_OR_EDIT_PERMISSIONS = {{ !empty($com) && $com == 'user' && !empty($act) && in_array($act, ['add_permission_group', 'edit_permission_group']) ? 'true' : 'false' }};
    var IMPORT_IMAGE_EXCELL = {{ !empty($com) && $com == 'import' && !empty($config['import']['images']) ? 'true' : 'false' }};
    var ORDER_ADVANCED_SEARCH = {{ !empty($com) && $com == 'order' && !empty($configMan->search) ? 'true' : 'false' }};
    var ORDER_MIN_TOTAL = {{ !empty($minTotal) ? $minTotal : 1 }};
    var ORDER_MAX_TOTAL = {{ !empty($maxTotal) ? $maxTotal : 1 }};
    var ORDER_PRICE_FROM = {{ !empty($price_from) ? $price_from : 1 }};
    var ORDER_PRICE_TO = {{ !empty($price_to) ? $price_to : (!empty($maxTotal) ? $maxTotal : 1) }};
    var LANG = {
        'thongketruycap': '{{ __("admin.thongketruycap") }}',
        'banchuachondichvunao': '{{ __("admin.banchuachondichvunao") }}',
        'thongbao': '{{ __("admin.thongbao") }}',
        'banmuonxoasanphamnay': '{{ __("admin.banmuonxoasanphamnay") }}',
        'capnhattinhtrangthanhcong': '{{ __("admin.capnhattinhtrangthanhcong") }}',
        'banchuachontinhtrang': '{{ __("admin.banchuachontinhtrang") }}',
        'duongdankhonghople': '{{ __("admin.duongdankhonghople") }}',
        'banphaichonitnhat1mucdexoa': '{{ __("admin.banphaichonitnhat1mucdexoa") }}',
        'chondanhmuc': '{{ __("admin.chondanhmuc") }}',
        'vuilongnhapdaydunoidung': '{{ __("admin.vuilongnhapdaydunoidung") }}',
        'banmuondaytinnay': '{{ __("admin.banmuondaytinnay") }}',
        'banmuonxoamucnay': '{{ __("admin.banmuonxoamucnay") }}',
        'banmuonxoanhungmucnay': '{{ __("admin.banmuonxoanhungmucnay") }}',
        'banphaichonitnhat1mucdeguimail': '{{ __("admin.banphaichonitnhat1mucdeguimail") }}',
        'banmuonxoahinhanhnay': '{{ __("admin.banmuonxoahinhanhnay") }}',
        'dongy': '{{ __("admin.dongy") }}',
        'huybo': '{{ __("admin.huybo") }}',
        'khongchophedananhbase64vuilongtaianhlenbangnutupload': '{{ __("admin.khongchophedananhbase64vuilongtaianhlenbangnutupload") }}',
        'thongketruycap': '{{ __("admin.thongketruycap") }}',
        'keothahinhvaoday': '{{ __("admin.keothahinhvaoday") }}',
        'hoac': '{{ __("admin.hoac") }}',
        'chonhinh': '{{ __("admin.chonhinh") }}',
        'themhinh': '{{ __("admin.themhinh") }}',
        'vuilongchonhinhanh': '{{ __("admin.vuilongchonhinhanh") }}',
        'nhunghinhdaduocchon': '{{ __("admin.nhunghinhdaduocchon") }}',
        'keohinhvaodaydeupload': '{{ __("admin.keohinhvaodaydeupload") }}',
        'banmuonloaibohinhnay': '{{ __("admin.banmuonloaibohinhnay") }}',
        'hinhanh': '{{ __("admin.hinhanh") }}',
        'chiduocuploadmoilan': '{{ __("admin.chiduocuploadmoilan") }}',
        'chihotrotaptinhinhanhcodinhdang': '{{ __("admin.chihotrotaptinhinhanhcodinhdang") }}',
        'vuilongchonhinhanhcokichthuoctoida': '{{ __("admin.vuilongchonhinhanhcokichthuoctoida") }}',
        'vuilonguploadhinhanhcokichthuoctoida': '{{ __("admin.vuilonguploadhinhanhcokichthuoctoida") }}',
        'banmuonxoacachinhanhdachon': '{{ __("admin.banmuonxoacachinhanhdachon") }}',
        'seo_keyword_in_title_error': '{{__("admin.seo_keyword_in_title_error")}}',
        'seo_keyword_in_title_success': '{{__("admin.seo_keyword_in_title_success")}}',
        'seo_length_title_success': '{{__("admin.seo_length_title_success")}}',
        'seo_length_meta_description_success': '{{__("admin.seo_length_meta_description_success")}}',
        'seo_title_too_long': '{{__("admin.seo_title_too_long")}}',               
        'seo_title_too_short': '{{__("admin.seo_title_too_short")}}',             
        'seo_meta_too_long': '{{__("admin.seo_meta_too_long")}}',                 
        'seo_meta_too_short': '{{__("admin.seo_meta_too_short")}}',               
        'seo_url_too_long': '{{__("admin.seo_url_too_long")}}',                   
        'seo_url_too_short': '{{__("admin.seo_url_too_short")}}',                 
        'seo_url_success': '{{__("admin.seo_url_success")}}',                     
        'seo_keyword_density_high': '{{__("admin.seo_keyword_density_high")}}', 
        'seo_keyword_density_low': '{{__("admin.seo_keyword_density_low")}}',   
        'seo_keyword_density_ok': '{{__("admin.seo_keyword_density_ok")}}',
        'tieude': '{{__("admin.tieude")}}',
        'albumhintai': '{{__("admin.albumhintai")}}',
        'chontatca': '{{__("admin.chontatca")}}',
        'sapxep': '{{__("admin.sapxep")}}',
        'xoatatca': '{{__("admin.xoatatca")}}',
        'cothechonnhieuhinhdedichuyen': '{{__("admin.cothechonnhieuhinhdedichuyen")}}',
        'banmuontaolainoidungseo': '{{__("admin.banmuontaolainoidungseo")}}'
    };
</script>


@if (env('AI_ENABLED', true))
    <script>
        window.APIKEY = '{{ $optSetting['keyai'] }}';
        window.APISV = '3';
        window.APIAI = 'gm';
        @if (env('AI_LANG_ENABLED', true))
            window.AI_LANGS = {!! json_encode(config('app.langs')) !!};
        @endif
    </script>
    <script defer crossorigin="anonymous" src="https://static.nasani.com.vn/ai_content/app.js?v={{ time() }}">
    </script>
@endif

<!-- build -->
<script src="@asset('assets/admin/vendor/libs/jquery/jquery.js')"></script>
{{--
__PROTECTED_2__ --}}
<script src="@asset('assets/admin/vendor/js/bootstrap.js')"></script>
{{--
__PROTECTED_4__ --}}
<script src="@asset('assets/admin/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')"></script>
{{--
__PROTECTED_6__ --}}

<script src="@asset('assets/admin/vendor/libs/typeahead-js/typeahead.js')"></script>
<script src="@asset('assets/admin/vendor/js/menu.js')"></script>
<script src="@asset('assets/admin/vendor/libs/select2/select2.js')" defer></script>
<!-- Main JS -->
<script src="@asset('assets/admin/js/moment.min.js')"></script>
<script src="@asset('assets/admin/confirm/confirm.js')"></script>
<script src="@asset('assets/admin/js/priceFormat.js')" defer></script>
<script src="@asset('assets/holdon/HoldOn.js')"></script>
<script src="@asset('assets/admin/simplenotify/simple-notify.js')"></script>
<script src="@asset('assets/admin/fancybox5/fancybox.umd.js')"></script>
<script src="@asset('assets/admin/jscolor/jscolor.js')"></script>
<script src="@asset('assets/admin/js/cropper.js')"></script>

@if (!empty($com) && $com == 'newsletters')
    <script src="@asset('assets/admin/js/app-email.js')"></script>
@endif
<script src="@asset('assets/admin/toastify/toastify.js')" defer></script>
<script src="@asset('assets/admin/js/apps.js')" defer></script>
<script src="@asset('assets/js/alpinejs.js')" defer></script>
<script src="@asset('assets/admin/js/main.js')"></script>
<script src="@asset('assets/admin/js/main_crop.js')"></script>
<!-- Script -->

@stack('scripts')
