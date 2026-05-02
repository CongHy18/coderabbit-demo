@extends('master')
@section('contentmaster')
    <section class="container-wrapper">
        @include('layout.seo')
        @include('layout.header')
        @include('layout.menu')
        @include('layout.mmenu')
        @includeWhen(!empty($slideshow), 'layout.slider')
        @includeWhen(\NASANICORE\Core\Support\Str::isNotEmpty(BreadCrumbs::get()), 'layout.breadcrumbs')
        @yield('content')
        @include('layout.footer')
        @include('layout.extensions')
        @if (env('APPSOCIAL_ENABLED', true))
            @include('component.page.app-social')
        @endif
        @if (env('LOADING_ENABLED', true))
            @include('component.page.loading')
        @endif
        @if (env('ANTICOPY_ENABLED', true))
            @include('component.page.anticopy')
        @endif
    </section>
@endsection
