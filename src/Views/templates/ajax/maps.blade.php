@if (!empty($mapsAjax))
    <div class="maps-iframe">
        {!!Func::decodeHtmlChars($mapsAjax['coords_iframe'])!!}
    </div>
@endif