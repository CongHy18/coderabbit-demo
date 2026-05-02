@if (!empty($rowDetail))
    <div id="codePrice">
        <label class="attr-label-pro-detail">{!! __('web.masp') !!}:</label>
        <div class="attr-content-pro-detail mb-0">{{ $rowDetail['code'] }}</div>
    </div>
    <div id="showPrice">
        @if ($rowDetail['sale_price'])
            <span class="price-new-pro-detail">{{ Func::formatMoney($rowDetail['sale_price']) }}</span>
            <span class="price-old-pro-detail">{{ Func::formatMoney($rowDetail['regular_price']) }}</span>
        @else
            <span class="price-new-pro-detail">{{ $rowDetail['regular_price'] ? Func::formatMoney($rowDetail['regular_price']) : __('web.lienhe') }}</span>
        @endif
    </div>
@endif
