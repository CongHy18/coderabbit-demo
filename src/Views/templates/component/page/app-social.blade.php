<div class="app-fixed">
    @foreach ($social as $v)
        <a class="btn-app shadow-custom text-decoration-none" href="{{ $v['link'] }}" target="_blank">
            <i><img class="transition" src="{{ assets_photo('photo', '', $v['photo'], '') }}"
                    alt="{{ $setting['name' . $lang] }}"></a></i>
        </a>
    @endforeach
</div>
