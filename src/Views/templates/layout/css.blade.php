{!! cssminify()->set('css/animate.min.css');
cssminify()->set('swiper/swiper-bundle.min.css');
cssminify()->set('fontawesome640/all.css');
cssminify()->set('bootstrap/bootstrap.css');
cssminify()->set('css/cart.css');
cssminify()->set('sweetalert2/sweetalert2.min.css');
cssminify()->set('fancybox5/fancybox.min.css');
cssminify()->set('aos/aos.min.css');
cssminify()->set('holdon/HoldOn.min.css');
cssminify()->set('holdon/HoldOn-style.min.css');
cssminify()->set('simplenotify/simple-notify.min.css');
cssminify()->set('splide/splide.min.css');

if (env('FLIPSTER_ENABLED', true)) {
    cssminify()->set('flipster/jquery.flipster.nav.css');
    cssminify()->set('flipster/jquery.flipster.min.css');
}
if (env('AOS_ENABLED', true)) {
    cssminify()->set('aos/aos.css');
}
if (env('CART_ENABLED', true)) {
    cssminify()->set('css/cart.css');
}
if (env('SLICK_ENABLED', true)) {
    cssminify()->set('slick/slick.css');
    cssminify()->set('slick/slick-theme.css');
    cssminify()->set('slick/slick-style.css');
}
cssminify()->set('css/fonts.css');
cssminify()->set('css/style.css');
cssminify()->set('css/effect.css');
cssminify()->set('css/css-shorten.css');
cssminify()->set('css/index.css');
cssminify()->set('css/style-tailwind.css');
if (env('RESPONSIVE_ENABLED', true)) {
    cssminify()->set('css/media.css');
}
echo cssminify()->get() !!}
@stack('styles')
<link rel="preload" href="assets/css/fonts.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="assets/css/fonts.css">
</noscript>
