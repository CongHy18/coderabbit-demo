<div class="flex-propertiescard">
    <div class="form-group">
        <div class="input-group">
            <input type="text" class="form-control" name="propertiescard[name_properties][{{$key}}]" placeholder="{{ __('admin.ten') }}"
                value="{{ $value['name'.$langadmin] }}" readonly>
        </div>
    </div>
    <div class="form-group">
        <div class="input-group">
            <input type="text" class="form-control format-price price-origin-attr"
                id="regular_price_{{ $code }}" name="propertiescard[regular_price][{{$key}}]" placeholder="{{ __('admin.giaban') }}"
                value="{{ $value['regular_price'] }}">
            <div class="input-group-text"><strong>{{ __('admin.vnd') }}</strong></div>
        </div>
    </div>
    <div class="form-group">
        <div class="input-group">
            <input type="text" class="form-control format-price price-origin-attr" id="sale_price_{{ $code }}"
                name="propertiescard[sale_price][{{$key}}]" placeholder="{{ __('admin.giakhuyenmai') }}" value="{{ $value['sale_price'] }}">
            <div class="input-group-text"><strong>{{ __('admin.vnd') }}</strong></div>
        </div>
    </div>
   
    <input type="hidden" class="form-control" name="propertiescard[id_properties][{{$key}}]"
        value='{{ $value['id_properties'] }}'>
</div>
