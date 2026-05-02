<!-- Modal -->
{{--  data-bs-toggle="modal" data-bs-target="#exampleModal"  --}}

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Đăng ký nhận tin</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form-newsletter validation-newsletter row g-3" id="form-newsletter" novalidate=""
                    method="POST" action="{{ url('letter') }}" enctype="multipart/form-data">
                    <div class="col-md-6">
                        <div class="newsletter-input position-relative">
                            <input type="text"
                                class="form-control rounded:5 bg-clr:white fml:medium fsz:15 clr-text:title"
                                id="fullname-newsletter" name="dataNewsletter[fullname]" placeholder="" required>
                            <span class="label fml:medium fsz:15 clr-text:title">{!! __('web.hoten') !!}</span>
                            <div class="invalid-feedback">{!! __('web.vuilongnhaphoten') !!}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="newsletter-input position-relative">
                            <input type="email"
                                class="form-control rounded:5 bg-clr:white fml:medium fsz:15 clr-text:title"
                                id="email-newsletter" name="dataNewsletter[email]" placeholder="" required>
                            <span class="label fml:medium fsz:15 clr-text:title">Email</span>
                            <div class="invalid-feedback">{!! __('web.vuilongnhapdiachiemail') !!}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="newsletter-input position-relative">
                            <input type="tel"
                                class="form-control rounded:5 bg-clr:white fml:medium fsz:15 clr-text:title"
                                id="phone-newsletter" name="dataNewsletter[phone]" placeholder="" required>
                            <span class="label fml:medium fsz:15 clr-text:title">{!! __('web.sodienthoai') !!}</span>
                            <div class="invalid-feedback">{!! __('web.vuilongnhapsodienthoai') !!}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="newsletter-input position-relative">
                            <input type="text"
                                class="form-control rounded:5 bg-clr:white fml:medium fsz:15 clr-text:title"
                                id="address-newsletter" name="dataNewsletter[address]" placeholder="" required>
                            <span class="label fml:medium fsz:15 clr-text:title">{!! __('web.diachi') !!}</span>
                            <div class="invalid-feedback">{!! __('web.vuilongnhapdiachi') !!}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="newsletter-input position-relative">
                            <textarea class="form-control rounded:5 bg-clr:white fml:medium fsz:15 clr-text:title" id="content-newsletter"
                                name="dataNewsletter[content]" placeholder=""></textarea>
                            <span class="label fml:medium fsz:15 clr-text:title">{!! __('web.noidung') !!}</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="newsletter-button text-center">
                            <input type="submit"
                                class="btn btn-submit rounded:5 bg-clr:main fml:medium fsz:15 clr-text:white text-uppercase pl:15 pr:15 clr-hover:white bg-hover:main-v2 transition"
                                name="submit-newsletter" value="ĐĂNG KÝ NGAY">
                            <input type="hidden" name="dataNewsletter[type]" value="dang-ky-nhan-tin">
                            <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="recaptcha_response_newsletter" id="recaptchaResponseNewsletter2"
                                value="">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
