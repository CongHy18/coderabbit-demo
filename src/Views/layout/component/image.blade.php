@php
    // Inputs (giữ y nguyên ý nghĩa ban đầu)
    $image        = $image ?? '';
    $class        = $class ?? '';
    $destination  = $destination ?? 'product';
    $alt          = $alt ?? '';

    $w            = (int) ($w ?? 10);
    $h            = (int) ($h ?? 10);
    $z            = (int) ($z ?? 0);

    $breakpoints  = $breakpoints ?? [];
    $is_watermarks = $is_watermarks ?? false;

    // Bổ sung nhưng không phá chức năng cũ
    // - priority: true cho ảnh LCP (slide đầu), false cho các ảnh thường
    $priority     = $priority ?? false;

    // sizes: tùy chọn (nếu không truyền thì bỏ qua)
    $sizes        = $sizes ?? '';

    // Lazy theo đúng logic ban đầu: class có 'lazy' thì lazy, không có thì eager/auto theo priority
    $is_lazy      = strpos($class, 'lazy') !== false;

    // Type/thumb giữ đúng cách bạn đang dùng
    $type         = $type ?? ($is_watermarks ? 'watermarks' : 'thumbs');
    $thumb        = ($z != 0) ? $type : '';

    // Loading + fetchpriority
    // - Giữ lazy theo class như cũ
    // - Nếu priority=true thì eager + high để cải thiện LCP
    $loading      = $priority ? 'eager' : ($is_lazy ? 'lazy' : 'lazy');
    $fetchpriority = $priority ? 'high' : 'auto';

    // Normalize breakpoints: luôn có size gốc $w và sắp xếp tăng dần
    if (!empty($breakpoints)) {
        $breakpoints[$w] = $w;
        ksort($breakpoints, SORT_NUMERIC);
    }

    // Base src (tính 1 lần)
    $base_src = (!empty($image))
        ? assets_photo($w . 'x' . $h . 'x' . $z, $image, $thumb)
        : '';
@endphp

@if (!empty($breakpoints) && !empty($image))
    <picture class="w-100">
        @foreach ($breakpoints as $bp => $brk_w)
            @php
                $brk_w = (int) $brk_w;
                $brk_h = (int) ceil(($brk_w * $h) / max(1, $w));
                $bp    = (int) $bp;

                $src = assets_photo($brk_w . 'x' . $brk_h . 'x' . $z, $image, $thumb);
            @endphp

            <source
                media="(max-width: {{ $bp }}px)"
                srcset="{{ $src }}"
                type="image/webp">
        @endforeach

        <img
            class="{{ $class }}"
            src="{{ $base_src }}"
            @if(!empty($sizes)) sizes="{{ $sizes }}" @endif
            loading="{{ $loading }}"
            fetchpriority="{{ $fetchpriority }}"
            decoding="async"
            alt="{{ $alt }}"
            width="{{ $w }}"
            height="{{ $h }}">
    </picture>
@else
    <img
        class="{{ $class }}"
        src="{{ $base_src }}"
        loading="{{ $loading }}"
        fetchpriority="{{ $fetchpriority }}"
        decoding="async"
        alt="{{ $alt }}"
        width="{{ $w }}"
        height="{{ $h }}">
@endif
