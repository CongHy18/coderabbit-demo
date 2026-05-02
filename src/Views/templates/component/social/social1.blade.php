@if (device() == 'mobile')
    @php
        $bottom = $val['mobile']['bottom'] ?? '';
        $left = !empty($val['mobile']['left']) ? $val['mobile']['left'] . 'px' : '';
        $right = !empty($val['mobile']['right']) ? $val['mobile']['right'] . 'px' : '';
    @endphp
@else
    @php
        $bottom = $val['destop']['bottom'] ?? '';
        $left = !empty($val['destop']['left']) ? $val['destop']['left'] . 'px' : '';
        $right = !empty($val['destop']['right']) ? $val['destop']['right'] . 'px' : '';
    @endphp
@endif

@php
    $background = $val['background'] ?? '';
    $backgroundText = $val['background-text'] ?? '';
    $color = $val['color'] ?? '';
    $location = !empty($left) ? 'left' : 'right';
    $destop = !empty($val['destop']['device']) && device() == 'destop' ? true : false;
    $mobile = !empty($val['mobile']['device']) && device() == 'mobile' ? true : false;
@endphp

@if (!empty($destop) || !empty($mobile))
    <div id="social"
        style="
    --background: #{{ $background }};
    --bottom: {{ $bottom }}px;
    --left: {{ $left }};
    --right: {{ $right }};
">
        @if (env('CART_ENABLED', true))
            <div class="cart-fixed m-auto text-center">
                <a href="{{ url('giohang.' . $lang) }}"
                    class="relative m-auto flex items-center justify-center w-8 h-8 bg-orange-500 rounded-lg shadow hover:bg-orange-600 transition">
                    <i class="fa-solid fa-cart-shopping text-white text-lg"></i>
                    <span
                        class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 flex items-center justify-center text-[11px] font-bold bg-white text-orange-500 rounded-full shadow">
                        {{ Cart::count() }}
                    </span>
                </a>
            </div>
        @endif

        @foreach ($mxh as $mxh)
            <a class="btn-phone btn-frame text-decoration-none" href="{{ $mxh['link'] }}">
                <div class="pulsation"></div>
                <div class="pulsation"></div>
                <i>
                    @include('component.image', [
                        'class' => 'w-100',
                        'w' => $mxh->img->width,
                        'h' => $mxh->img->height,
                        'z' => 2,
                        'is_watermarks' => false,
                        'destination' => 'photo',
                        'image' => $mxh['photo'] ?? '',
                        'alt' => $mxh['name' . $lang] ?? '',
                    ])
                </i>
            </a>
        @endforeach
    </div>
    @push('styles')
        <link href="assets/css/social.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script type="text/javascript">
            $('#social').show(500);
        </script>
    @endpush
@endif
