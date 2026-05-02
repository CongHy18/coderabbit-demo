@extends('layout')
@section('content')
    <div class="wrap-main">
        <div class="wrap-content">
            <div class="section-contact">
                <div class="contact-info flex flex-col md:flex-row gap-[15px] mb-[30px]">
                    <div class="contact-content w-full md:w-[40%]">
                        <div class="title-detail">
                            <h1>{{ $contact['name' . $lang] }}</h1>
                        </div>
                        <div class="content-main">{!! Func::decodeHtmlChars($contact['content' . $lang] ?? '') !!}</div>
                    </div>
                    <div class="contact-form w-full md:w-[60%] bg-[#f5f5f5] p-[15px] rounded-[10px] border border-[#ddd]">
                        <form class="validation-contact" id="form_contact" novalidate method="post"
                            action="{{ url('lien-he-post') }}" enctype="multipart/form-data">
                            <div class="grid grid-cols-2 gap-[0_15px]">
                                <div class="contact-input mb-[15px]">
                                    <input type="text" class="form-control" name="dataContact[fullname]"
                                        id="fullname-contact" placeholder="{{ __('web.hovaten') }}" value=""
                                        autocomplete="off" required>
                                    <div class="invalid-feedback">
                                        <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z"
                                                fill="currentColor"></path>
                                        </svg>
                                        {{ __('web.thongtinbatbuoc') }}
                                    </div>
                                </div>

                                <div class="contact-input mb-[15px]">
                                    <input type="text" class="form-control" name="dataContact[phone]" id="phone-contact"
                                        placeholder="{{ __('web.sodienthoai') }}" value="" autocomplete="off"
                                        required>
                                    <div class="invalid-feedback">
                                        <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z"
                                                fill="currentColor"></path>
                                        </svg>
                                        {{ __('web.thongtinbatbuoc') }}
                                    </div>
                                </div>
                            </div>

                            <div class="contact-input mb-[15px]">
                                <input type="email" class="form-control" name="dataContact[email]" id="email-contact"
                                    placeholder="{{ __('web.email') }}" value="" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    <svg class="mr-1 inline-block h-5 w-5 shrink-0 grow-0" viewBox="0 0 24 24"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 2C17.523 2 22 6.478 22 12C22 17.522 17.523 22 12 22C6.477 22 2 17.522 2 12C2 6.478 6.477 2 12 2ZM12.0018 15.0037C11.4503 15.0037 11.0031 15.4508 11.0031 16.0024C11.0031 16.5539 11.4503 17.001 12.0018 17.001C12.5533 17.001 13.0005 16.5539 13.0005 16.0024C13.0005 15.4508 12.5533 15.0037 12.0018 15.0037ZM11.9996 7C11.4868 7.00018 11.0643 7.38638 11.0067 7.88374L11 8.00036L11.0018 13.0012L11.0086 13.1179C11.0665 13.6152 11.4893 14.0011 12.0022 14.0009C12.515 14.0007 12.9375 13.6145 12.9951 13.1171L13.0018 13.0005L13 7.99964L12.9932 7.88302C12.9353 7.3857 12.5125 6.99982 11.9996 7Z"
                                            fill="currentColor"></path>
                                    </svg>
                                    {{ __('web.thongtinbatbuoc') }}
                                </div>
                            </div>

                            <div class="contact-input mb-[15px]">
                                <input type="text" class="form-control" name="dataContact[subject]" id="subject-contact"
                                    placeholder="{{ __('web.tieude') }}" value="" autocomplete="off">
                            </div>



                            <div class="contact-input mb-[15px]">
                                <textarea rows="4" type="text" class="form-control" name="dataContact[content]" id="content-contact"
                                    placeholder="{{ __('web.noidung') }}" autocomplete="off"></textarea>
                            </div>

                            <div class="contact-input mb-[15px]">
                                <div class="cf-turnstile" data-sitekey="{{ config('app.recaptcha.sitekey') }}"
                                    data-theme="light"></div>
                            </div>

                            <div class="contact-input-submit">
                                <input type="hidden" name="dataContact[type]" value="lien-he" />
                                <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                                <input type="submit" class="btn btn-primary !mr-[10px] !p-[7px_30px] !font-medium"
                                    name="submit-contact" value="{{ __('web.gui') }}" />
                                <input type="reset" class="btn btn-secondary !p-[7px_30px] !font-medium"
                                    value="{{ __('web.nhaplai') }}" />
                                <input type="hidden" name="form_type" value="contact">
                                <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="contact-map">{!! Func::decodeHtmlChars($optSetting['coords_iframe'] ?? '') !!}</div>
            </div>
        </div>
    </div>
@endsection
