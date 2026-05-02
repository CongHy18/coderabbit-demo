@extends('layout')
@section('content')
    <div class="wrap-cart" x-data="myCart">
        <div class="wrap-content">
            <form class="validation-cart form-cart" method="post" action="cart/send-to-cart" enctype="multipart/form-data" novalidate>
                <div class="wrap-cart__load">
                    @if (Cart::count() > 0)
                        <div class="checkout-cart">
                            <div class="checkout-cart__left">
                                <div class="checkout-section">
                                    <div class="space-y-[15px]">
                                        @foreach (Cart::content() as $k => $v)
                                            @php
                                                $properties = $v->options->properties ?? collect([]);
                                                $code = $v->options->code ?? '';
                                                $proInfo = $v->options->itemProduct ?? collect([]);

                                                $pro_price = $proInfo->regular_price;
                                                $pro_price_new = $proInfo->sale_price;
                                                $pro_price_qty = $pro_price * $v->qty;
                                                $pro_price_new_qty = $pro_price_new * $v->qty;
                                            @endphp

                                            <div class="procart-{{ $v->rowId }} not-first:pt-[15px] not-first:border-t-[1px] not-first:border-[#e4e8ed] flex justify-between">
                                                <div class="pic-procart text-center">
                                                    <a class="inline-block rounded-[6px] border-[1px] border-[#d7d7d7]" href="{{ url('slugweb', ['slug' => $proInfo['slug'.$lang]]) }}" target="_blank" title="{{ $proInfo['name' . $lang] }}">
                                                        <img src="{{ assets_photo('100x100x1', $proInfo->photo, 'thumbs') }}" alt="{{ $proInfo['name' . $lang] }}" />
                                                    </a>

                                                    <a class="del-procart !inline-block lg:!hidden" data-rowId="{{ $v->rowId }}">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]">
                                                            <path d="M2.91602 7.03125L4.16144 22.0657C4.25069 23.1499 5.17422 24 6.26256 24H17.7378C18.8261 24 19.7497 23.1499 19.8389 22.0657L21.0843 7.03125H2.91602ZM8.48387 21.1875C8.11581 21.1875 7.80616 20.9012 7.78281 20.5283L7.07969 9.18455C7.05564 8.79661 7.3502 8.46291 7.73748 8.43886C8.13916 8.41069 8.45847 8.70872 8.48317 9.09666L9.1863 20.4404C9.21119 20.8421 8.89333 21.1875 8.48387 21.1875ZM12.7033 20.4844C12.7033 20.873 12.3888 21.1875 12.0002 21.1875C11.6115 21.1875 11.297 20.873 11.297 20.4844V9.14062C11.297 8.75198 11.6115 8.4375 12.0002 8.4375C12.3888 8.4375 12.7033 8.75198 12.7033 9.14062V20.4844ZM16.9206 9.18459L16.2175 20.5283C16.1944 20.8974 15.8867 21.205 15.4718 21.1861C15.0845 21.1621 14.79 20.8284 14.814 20.4405L15.5171 9.0967C15.5412 8.70877 15.8811 8.42653 16.2628 8.43891C16.6501 8.46295 16.9447 8.79666 16.9206 9.18459Z" fill="currentColor"></path>
                                                            <path d="M21.1406 2.8125H16.9219V2.10938C16.9219 0.946219 15.9757 0 14.8125 0H9.1875C8.02434 0 7.07812 0.946219 7.07812 2.10938V2.8125H2.85938C2.0827 2.8125 1.45312 3.44208 1.45312 4.21875C1.45312 4.99533 2.0827 5.625 2.85938 5.625C9.32653 5.625 14.6737 5.625 21.1406 5.625C21.9173 5.625 22.5469 4.99533 22.5469 4.21875C22.5469 3.44208 21.9173 2.8125 21.1406 2.8125ZM15.5156 2.8125H8.48438V2.10938C8.48438 1.72144 8.79956 1.40625 9.1875 1.40625H14.8125C15.2004 1.40625 15.5156 1.72144 15.5156 2.10938V2.8125Z" fill="currentColor"></path>
                                                        </svg>
                                                    </a>
                                                </div>
                                                <div class="m-[0_auto_0_10px] flex-1">
                                                    <h3 class="!mb-0 !text-[15px] !font-semibold"><a class="!text-inherit" href="{{ url('slugweb', ['slug' => $proInfo['slug'.$lang]]) }}" target="_blank" title="{{ $proInfo['name' . $lang] }}">{{ $proInfo['name' . $lang] }}</a></h3>
                                                    @if (@$properties?->isNotEmpty())
                                                        <div class="product__description__property">{{ $properties->pluck('name' . $lang)->join(' / ') }}</div>
                                                    @endif
                                                    @if (!empty($proInfo['desc' . $lang]))
                                                        <div class="my-[5px]" x-data="{ expandDesc: false }">
                                                            <div class="text-[13px]">
                                                                <span class="mr-[3px]">{{ __('web.onlinegiarequa') }}</span>
                                                                <span @click="expandDesc = ! expandDesc" class="cursor-pointer text-[#288ad6]">({{ __('web.xemchitiet_nho') }})
                                                                    <svg x-cloak x-show="!expandDesc" class="ml-[3px] inline-block" height="10px" width="10px" fill="currentColor" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 30.021 30.021" xml:space="preserve">
                                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                                                        <g id="SVGRepo_iconCarrier">
                                                                            <g>
                                                                                <path d="M28.611,13.385l-11.011,9.352c-0.745,0.633-1.667,0.949-2.589,0.949c-0.921,0-1.842-0.316-2.589-0.949L1.411,13.385 c-1.684-1.43-1.89-3.954-0.46-5.638c1.431-1.684,3.955-1.89,5.639-0.459l8.421,7.151l8.42-7.151 c1.686-1.43,4.209-1.224,5.639,0.459C30.5,9.431,30.294,11.955,28.611,13.385z"></path>
                                                                            </g>
                                                                        </g>
                                                                    </svg>

                                                                    <svg x-cloak x-show="expandDesc" class="ml-[3px] inline-block" height="10px" width="10px" fill="currentColor" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 30.021 30.021" xml:space="preserve">
                                                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                                                        <g id="SVGRepo_iconCarrier">
                                                                            <g>
                                                                                <path d="M29.069,22.276c-0.791,0.932-1.917,1.409-3.052,1.409c-0.913,0-1.834-0.312-2.587-0.949l-8.42-7.152l-8.42,7.151 c-1.683,1.43-4.208,1.225-5.639-0.459c-1.43-1.686-1.224-4.208,0.46-5.64l11.01-9.351c1.493-1.269,3.686-1.269,5.178,0 l11.011,9.351C30.294,18.068,30.499,20.591,29.069,22.276z"></path>
                                                                            </g>
                                                                        </g>
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                            <div x-cloak x-show="expandDesc" x-collapse class="mt-[10px] px-[5px] pb-[5px] text-[13px] text-[#666] *:!mb-0">{!! Func::decodeHtmlChars($proInfo['desc' . $lang]) !!}</div>
                                                        </div>
                                                    @endif
                                                    <div class="flex items-center justify-between lg:hidden">
                                                        <div class="flex items-center gap-[7px]">
                                                            @if (!empty($proInfo->sale_price))
                                                                <p class="price-new-cart load-price-new-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_new_qty) !!}</p>
                                                                <p class="price-old-cart load-price-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_qty) !!}</p>
                                                            @else
                                                                <p class="price-new-cart load-price-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_qty) !!}</p>
                                                            @endif
                                                        </div>
                                                        <div class="quantity-counter-procart quantity-counter-procart-{{ $v->rowId }}">
                                                            <div class="counter-procart">
                                                                <span class="counter-procart-minus">
                                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M3.75 12H20.25" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                            <input type="text" readonly class="quantity-procat" min="1" value="{{ $v->qty }}" data-pid="{{ $v->id }}" data-rowId="{{ $v->rowId }}" />
                                                            <div class="counter-procart">
                                                                <span class="counter-procart-plus">
                                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M11.8834 3.00673L12 3C12.5128 3 12.9355 3.38604 12.9933 3.88338L13 4V11H20C20.5128 11 20.9355 11.386 20.9933 11.8834L21 12C21 12.5128 20.614 12.9355 20.1166 12.9933L20 13H13V20C13 20.5128 12.614 20.9355 12.1166 20.9933L12 21C11.4872 21 11.0645 20.614 11.0067 20.1166L11 20V13H4C3.48716 13 3.06449 12.614 3.00673 12.1166L3 12C3 11.4872 3.38604 11.0645 3.88338 11.0067L4 11H11V4C11 3.48716 11.386 3.06449 11.8834 3.00673L12 3L11.8834 3.00673Z" fill="currentColor"></path>
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="quantity-procart !hidden lg:!inline-block">
                                                    <div class="quantity-counter-procart quantity-counter-procart-{{ $v->rowId }}">
                                                        <div class="counter-procart">
                                                            <span class="counter-procart-minus">
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3.75 12H20.25" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                        <input type="text" readonly class="quantity-procat" min="1" value="{{ $v->qty }}" data-pid="{{ $v->id }}" data-rowId="{{ $v->rowId }}" />
                                                        <div class="counter-procart">
                                                            <span class="counter-procart-plus">
                                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M11.8834 3.00673L12 3C12.5128 3 12.9355 3.38604 12.9933 3.88338L13 4V11H20C20.5128 11 20.9355 11.386 20.9933 11.8834L21 12C21 12.5128 20.614 12.9355 20.1166 12.9933L20 13H13V20C13 20.5128 12.614 20.9355 12.1166 20.9933L12 21C11.4872 21 11.0645 20.614 11.0067 20.1166L11 20V13H4C3.48716 13 3.06449 12.614 3.00673 12.1166L3 12C3 11.4872 3.38604 11.0645 3.88338 11.0067L4 11H11V4C11 3.48716 11.386 3.06449 11.8834 3.00673L12 3L11.8834 3.00673Z" fill="currentColor"></path>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="price-procart !hidden lg:!inline-block">
                                                    @if (!empty($proInfo->sale_price))
                                                        <p class="price-new-cart load-price-new-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_new_qty) !!}</p>
                                                        <p class="price-old-cart load-price-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_qty) !!}</p>
                                                    @else
                                                        <p class="price-new-cart load-price-{{ $v->rowId }}">{!! Func::formatMoney((float) $pro_price_qty) !!}</p>
                                                    @endif
                                                </div>
                                                <div class="action-procart !hidden lg:!inline-block">
                                                    <a class="del-procart inline-block" data-rowId="{{ $v->rowId }}">
                                                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]">
                                                            <path d="M2.91602 7.03125L4.16144 22.0657C4.25069 23.1499 5.17422 24 6.26256 24H17.7378C18.8261 24 19.7497 23.1499 19.8389 22.0657L21.0843 7.03125H2.91602ZM8.48387 21.1875C8.11581 21.1875 7.80616 20.9012 7.78281 20.5283L7.07969 9.18455C7.05564 8.79661 7.3502 8.46291 7.73748 8.43886C8.13916 8.41069 8.45847 8.70872 8.48317 9.09666L9.1863 20.4404C9.21119 20.8421 8.89333 21.1875 8.48387 21.1875ZM12.7033 20.4844C12.7033 20.873 12.3888 21.1875 12.0002 21.1875C11.6115 21.1875 11.297 20.873 11.297 20.4844V9.14062C11.297 8.75198 11.6115 8.4375 12.0002 8.4375C12.3888 8.4375 12.7033 8.75198 12.7033 9.14062V20.4844ZM16.9206 9.18459L16.2175 20.5283C16.1944 20.8974 15.8867 21.205 15.4718 21.1861C15.0845 21.1621 14.79 20.8284 14.814 20.4405L15.5171 9.0967C15.5412 8.70877 15.8811 8.42653 16.2628 8.43891C16.6501 8.46295 16.9447 8.79666 16.9206 9.18459Z" fill="currentColor"></path>
                                                            <path d="M21.1406 2.8125H16.9219V2.10938C16.9219 0.946219 15.9757 0 14.8125 0H9.1875C8.02434 0 7.07812 0.946219 7.07812 2.10938V2.8125H2.85938C2.0827 2.8125 1.45312 3.44208 1.45312 4.21875C1.45312 4.99533 2.0827 5.625 2.85938 5.625C9.32653 5.625 14.6737 5.625 21.1406 5.625C21.9173 5.625 22.5469 4.99533 22.5469 4.21875C22.5469 3.44208 21.9173 2.8125 21.1406 2.8125ZM15.5156 2.8125H8.48438V2.10938C8.48438 1.72144 8.79956 1.40625 9.1875 1.40625H14.8125C15.2004 1.40625 15.5156 1.72144 15.5156 2.10938V2.8125Z" fill="currentColor"></path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="section-procart">
                                    <p class="title-cart flex-1">{{ __('web.thongtingiohang') }}</p>
                                    <div class="checkout-section">
                                        <div class="mb-[15px] grid grid-cols-1 gap-[15px] lg:grid-cols-2">
                                            <div class="form-group !mb-0">
                                                <input type="text" class="form-control" name="dataOrder[fullname]" id="fullname" placeholder=" " value="{{ !empty($currentUser) ? $currentUser['fullname'] : '' }}" autocomplete="off" required>
                                                <label>{{ __('web.hoten') }} <span class="text-danger">*</span></label>
                                                <div class="invalid-feedback">
                                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z" fill="currentColor"></path>
                                                    </svg>
                                                    {{ __('web.thongtinbatbuoc') }}
                                                </div>
                                            </div>

                                            <div class="form-group !mb-0">
                                                <input type="text" class="form-control" name="dataOrder[phone]" id="phone" placeholder=" " value="{{ !empty($currentUser) ? $currentUser['phone'] : '' }}" autocomplete="off" required>
                                                <label>{{ __('web.sodienthoai') }} <span class="text-danger">*</span></label>
                                                <div class="invalid-feedback">
                                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z" fill="currentColor"></path>
                                                    </svg>
                                                    {{ __('web.thongtinbatbuoc') }}
                                                </div>
                                            </div>

                                            <div class="form-group !mb-0 lg:col-span-2">
                                                <input type="email" class="form-control" name="dataOrder[email]" id="email" placeholder=" " value="{{ !empty($currentUser) ? $currentUser['email'] : '' }}" autocomplete="off">
                                                <label>{{ __('web.email') }} <span class="text-secondary">{{ __('web.khongbatbuoc') }}</span></label>
                                            </div>

                                            <div class="form-group-select !mb-0" x-cloak>
                                                @include('component.sumoSelect', [
                                                    'rows' => $province,
                                                    'id' => '',
                                                    'datakind' => 'dataOrder',
                                                    'element' => 'province',
                                                    'placeholder' => __('web.chon_tinhthanh'),
                                                ])
                                                <label>{{ __('web.tinhthanh') }} <span class="text-danger">*</span></label>
                                                <div class="invalid-feedback">
                                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z" fill="currentColor"></path>
                                                    </svg>
                                                    {{ __('web.vuilongchontinhthanh') }}
                                                </div>
                                            </div>

                                            <div class="form-group-select !mb-0" x-cloak>
                                                <div class="load-ward-select">
                                                    @include('component.sumoSelect', [
                                                        'rows' => $ward,
                                                        'id' => '',
                                                        'datakind' => 'dataOrder',
                                                        'element' => 'ward',
                                                        'placeholder' => __('web.chon_phuongxa'),
                                                    ])
                                                </div>
                                                <label>{{ __('web.phuongxa') }} <span class="text-danger">*</span></label>
                                                <div class="invalid-feedback">
                                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z" fill="currentColor"></path>
                                                    </svg>
                                                    {{ __('web.vuilongchonphuongxa') }}
                                                </div>
                                            </div>

                                            <div class="form-group !mb-0 lg:col-span-2">
                                                <input type="text" class="form-control" name="dataOrder[address]" id="address" placeholder=" " value="{{ !empty($currentUser) ? $currentUser['address'] : '' }}" autocomplete="off" required>
                                                <label>{{ __('web.diachicuthe') }} <span class="text-danger">*</span></label>
                                                <div class="invalid-feedback">
                                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z" fill="currentColor"></path>
                                                    </svg>
                                                    {{ __('web.thongtinbatbuoc') }}
                                                </div>
                                            </div>

                                            <div class="form-group !mb-0 lg:col-span-2">
                                                <textarea rows="4" type="text" name="dataOrder[requirements]" id="requirements" class="form-control" placeholder=" "></textarea>
                                                <label>{{ __('web.ghichu') }} <span class="text-secondary">{{ __('web.khongbatbuoc') }}</span></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="section-procart">
                                <p class="title-cart">{{ __('web.donvivanchuyen') }}:</p>
                                <div class="information-cart p-0">
                                    <div class="shipunit-cart form-check">
                                        <input x-model="shipunit" value="viettelpost" type="radio" class="form-check-input" name="dataOrder[ship_unit]" id="viettelpost" required>
                                        <label class="shipunit-label form-check-label" for="viettelpost">
                                            <span class="logo">
                                                <img src="{{ thumbs('assets/images/custom/viettelpost.png') }}" alt="{{ $setting['name' . $lang] }}">
                                            </span>
                                            <p>Viettel Post</p>
                                        </label>
                                    </div>
                                    <div class="shipunit-cart form-check">
                                        <input x-model="shipunit" value="ghtk" type="radio" class="form-check-input" name="dataOrder[ship_unit]" id="ghtk" required>
                                        <label class="shipunit-label form-check-label" for="ghtk">
                                            <span class="logo">
                                                <img src="{{ thumbs('assets/images/custom/ghtk.png') }}" alt="{{ $setting['name' . $lang] }}">
                                            </span>
                                            <p>{{ __('web.giaohangtietkiem') }}</p>
                                        </label>
                                    </div>
                                </div>
                            </div> --}}
                                <div class="section-procart">
                                    <p class="title-cart">{{ __('web.hinhthucthanhtoan') }}:</p>
                                    <div class="checkout-section">
                                        <div class="space-y-[10px]">
                                            @foreach ($httt as $k => $v)
                                                <div class="payments-cart not-first:pt-[10px] not-first:border-t-[1px] not-first:border-[#e4e8ed]">
                                                    <div class="top">
                                                        <input x-model="payment" type="radio" class="form-check-input" id="payments-{{ $v->id }}" name="dataOrder[payments]" value="{{ $v->id }}" required>
                                                        <label class="payments-label form-check-label" for="payments-{{ $v->id }}" data-payments="{{ $v->id }}">
                                                            <span class="logo">
                                                                <img onerror="this.src=`{{ thumbs('thumbs/' . $v->img->photo->thumb . '/assets/images/noimage.png.webp') }}`" src="{{ assets_photo($v->img->photo->thumb, $v['photo'], 'thumbs') }}" alt="{{ $v['name' . $lang] }}" width="{{ $v->img->photo->width }}" height="{{ $v->img->photo->height }}">
                                                            </span>
                                                            <p>{{ $v['name' . $lang] }}</p>
                                                        </label>
                                                    </div>
                                                    @if (!empty($v['content' . $lang]))
                                                        <div class="payments-info payments-info-{{ $v->id }} transition">{!! Func::decodeHtmlChars($v['content' . $lang]) !!}</div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="checkout-cart__right">
                                <div class="money-procart sticky top-[70px]">
                                    <div class="money-procart__inner">
                                        {{-- <div class="voucher-input">
                                        <input type="text" class="form-control code_coupon" placeholder="{{ __('web.nhapmauudai') }}" />
                                        <input type="button" class="btn_coupon apply_coupon" value="{{ __('web.apdung') }}">
                                    </div> --}}
                                        <div class="total-procart">
                                            <div class="total-procart__item">
                                                <span>{{ __('web.tongtien') }}</span>
                                                <p class="subtotal-price load-price-subtotal">{!! Func::formatMoney(Cart::priceTotalFloat()) !!}</p>
                                            </div>
                                            {{-- <div class="total-procart__item">
                                            <span>{{ __('web.giamgiavoucher') }}</span>
                                            <p class="voucher-price load-price-voucher">- {!! Func::formatMoney(Cart::discountFloat()) !!}</p>
                                        </div> --}}
                                            {{-- <div class="total-procart__item">
                                            <span>{{ __('web.phivanchuyen') }}</span>
                                            <p class="ship-price load-price-ship">{{ __('web.dangtinhphi') }}</p>
                                            <input type="text" class="d-none" id="ship_price" name="dataOrder[ship_price]" value="0">
                                            <input type="text" class="d-none" id="ship_service" name="dataOrder[ship_service]" value="">
                                        </div> --}}
                                            {{-- <div class="total-procart__item">
                                            <span>VAT (10%)</span>
                                            <p class="vat-price load-price-vat">{{ __('web.dangtinhphi') }}</p>
                                            <input type="text" class="d-none" id="vat_price" name="dataOrder[vat_price]" value="0">
                                        </div> --}}
                                        </div>
                                        <div class="money-procart__line"></div>
                                        <div class="money-procart__final">
                                            <span>{{ __('web.thanhtien') }}</span>
                                            <p class="total-price load-price-total">{!! Func::formatMoney(Cart::totalFloat()) !!}</p>
                                        </div>
                                        <input type="submit" class="thanhtoan_btn uppercase" name="thanhtoan" value="{{ __('web.hoantat') }}" disabled />
                                        <div class="procart_tos">
                                            <div>{{ __('web.dongydathang_prefix') }} <a target="_blank" href="{{ url('chinh-sach') }}">{{ __('web.dieukhoandich_vachinhsach') }}</a> {{ __('web.cua') }} {{ $setting['name' . $lang] }}</div>
                                        </div>
                                    </div>
                                    <div style="height: 24px;background: white;mask: radial-gradient(11.52px at 50% calc(100% - 15.45px), rgb(0, 0, 0) 99%, rgba(0, 0, 0, 0) 101%) calc(50% - 20.6px) 0px / 41.2px 100%, radial-gradient(11.52px at 50% calc(100% + 5.15px), rgba(0, 0, 0, 0) 99%, rgb(0, 0, 0) 101%) 50% calc(100% - 10.3px) / 41.2px 100% repeat-x;"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="cart__empty-wrap">
                            <h1 class="cart__empty-text">{{ __('web.giohangtrong') }}</h1>
                            <a href="san-pham" class="cart__empty-button">{{ __('web.tieptucmuasam') }}</a>
                            {{-- <h2 class="cart__login-title">{{ __('web.bandacotaikhoan') }}?</h2> --}}
                            {{-- <p class="cart__login-paragraph"><a href="dang-nhap" class="link underlined-link">{{ __('web.dangnhap') }}</a> {{ __('web.dethanhtoannhanhhon') }}</p> --}}
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>
    @push('styles')
        <link rel="stylesheet" href="{{ assets('assets/css/cart.css') }}">
        <link rel="stylesheet" href="{{ assets('assets/sumoselect/sumoselect.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ assets('assets/sumoselect/sumoselect.js') }}"></script>
        <script>
            function myCart() {
                return {
                    shipunit: '',
                    payment: '',
                    province: 0,
                    ward: 0,
                    orderInfo: 1,
                    init() {
                        const root = this;

                        $("body").on("change", "#province", function() {
                            root.province = $(this).val();

                            root.$nextTick(() => {
                                root.fetchWard();
                            });
                        });

                        $("body").on('click', '.thanhtoan_btn', function() {
                            if (root.payment == '') {
                                swal_notifyDialog(@json(__('web.vuilongchonhinhthucthanhtoan')), 'warning');
                                return false;
                            }

                            if (root.orderInfo == 1) {} else if (root.orderInfo == 2) {
                                if ($('#date_nhanhang').val() == '') {
                                    swal_notifyDialog(@json(__('web.vuilongchonngaynhanhang')), 'warning');
                                    return false;
                                }
                            }
                        });

                        root.$watch('orderInfo', (value) => {
                            $('.validation-cart').removeClass('was-validated');

                            if (value == 2) {
                                if ($('#date_nhanhang').length) {
                                    $('#date_nhanhang').flatpickr({
                                        enableTime: true,
                                        dateFormat: "d/m/Y - H:i",
                                        minDate: {{ date('d/m/Y', time()) }}
                                    });
                                }
                            }
                        });
                    },
                    fetchWard() {
                        const root = this;

                        holdonOpen();
                        var form_data = new FormData();
                        form_data.append('parent_code', root.province);
                        form_data.append('csrf_token', `{{ csrf_token() }}`);

                        fetch('cart/fetch-ward', {
                            method: 'POST',
                            body: form_data
                        }).then((response) => response.text()).then((result) => {
                            $('.load-ward-select').html(result);
                            initSumoselect();
                            holdonClose();
                        });
                    },
                };
            }
        </script>
    @endpush
@endsection
