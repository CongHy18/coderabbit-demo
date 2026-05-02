@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="title-main">
                <h1>{{ $static['name' . $lang] }}</h1>
            </div>
            @include('component.content', ['content' => $static['content' . $lang]])
            <div class="share">
                <b>{{ __('web.chiase') }}:</b>
                <div class="social-plugin w-clear">
                    @include('component.share')
                </div>
            </div>
        </div>
    </div>
@endsection
