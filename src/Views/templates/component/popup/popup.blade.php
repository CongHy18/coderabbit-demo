@if (!empty($val))
    <div class="modal fade show" id="popup" tabindex="-1" aria-labelledby="popupLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="modal-header">
                    <div class="modal-title" id="popupLabel">{{ $val['namevi'] }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div> --}}

                <div class="modal-body relative p-0">
                    <button type="button" class="modal-btn--close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-regular fa-xmark"></i>
                    </button>

                    {{-- @if (!empty($val['content' . $lang]))
                        <div class="mb-3">
                            {!! $val['content' . $lang] !!}
                        </div>
                    @endif --}}
                    <a href="{{ $val['link'] }}">
                        <img onerror="this.src=`{{ thumbs('thumbs/' . $val->img->thumb . '/assets/images/noimage.png.webp') }}`" src="{{ assets_photo($val->img->thumb, $val['photo'], 'thumbs') }}" alt="{{ $val['name' . $lang] }}" width="{{ $val->img->width }}" height="{{ $val->img->height }}">
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@if (!empty(strpos($val['status'], 'repeat')))
    @php session()->unset('popup'); @endphp
@else
    @php session()->set('popup', true); @endphp
@endif
