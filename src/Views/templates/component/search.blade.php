@php
    $type = $type ?? 'default';
@endphp

@if ($type === 'voice' && config('app.voiceSearch_enabled'))
    <div class="output-voice">
        <div class="voice-input-group">
            <input type="text" id="keyword" class="search-auto flex-1" placeholder="{!! __('web.nhaptukhoatimkiem') !!}"
                onkeypress="doEnter(event,'keyword');">
            <button onclick="startRecognition()" class="volume">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                    <path
                        d="M192 0C139 0 96 43 96 96l0 160c0 53 43 96 96 96s96-43 96-96l0-160c0-53-43-96-96-96zM64 216c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40c0 89.1 66.2 162.7 152 174.4l0 33.6-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l72 0 72 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-48 0 0-33.6c85.8-11.7 152-85.3 152-174.4l0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40c0 70.7-57.3 128-128 128s-128-57.3-128-128l0-40z" />
                </svg>
            </button>
        </div>
    </div>
@elseif ($type === 'res')
    <div class="search-res">
        <p class="icon-search transition"><i class="fa-solid fa-magnifying-glass"></i></p>
        <div class="search-grid w-clear">
            <input type="text" name="keyword-res" id="keyword-res" placeholder="{!! __('web.nhaptukhoatimkiem') !!}"
                onkeypress="doEnter(event,'keyword-res');" />
            <p onclick="onSearch('keyword-res');"><i class="fa-solid fa-magnifying-glass"></i></p>
        </div>
    </div>
@elseif ($type === 'res-v2')
    <div class="search-res">
        <p class="icon-search transition"><i class="fa-solid fa-magnifying-glass"></i></p>
        <div class="search-grid w-clear">
            <input type="text" name="keyword-res-v2" id="keyword-res-v2" placeholder="{!! __('web.nhaptukhoatimkiem') !!}"
                onkeypress="doEnter(event,'keyword-res-v2');" />
            <p onclick="onSearch('keyword-res-v2');"><i class="fa-solid fa-magnifying-glass"></i></p>
        </div>
    </div>
@elseif ($type === 'w100')
    <div class="search search-res-w100 d-flex justify-content-between align-items-center">
        <input type="text" id="keyword" class="search-auto" placeholder="Nhập từ khóa cần tìm..."
            onkeypress="doEnter(event,'keyword');">
        <p class="mb-0" onclick="onSearch('keyword');"><i class="fa-solid fa-magnifying-glass"></i></p>
    </div>
@elseif ($type === 'advance')
    <div class="position-relative search-advance">
        <div class="search search-default d-flex justify-content-between align-items-center">
            <input type="text" id="keyword-suggest" class="keyword-suggest" name="keyword" placeholder="Tìm kiếm"
                onkeypress="doEnterSuggest(event, 'keyword-suggest');" autocomplete="off">
            <label onclick="onSearchSuggest('keyword-suggest')">
                <i class="far fa-search"></i>
            </label>
        </div>
        <div class="show-search"></div>
    </div>
@else
    <div class="search search-default">
        <input type="text" id="keyword" placeholder="Tìm kiếm..." onkeypress="doEnter(event,'keyword');">
        <button onclick="onSearch('keyword')"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>
@endif
