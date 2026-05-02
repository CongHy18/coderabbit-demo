 <form class="validation-newsletter flex flex-wrap gap-[20px]" id="form_newsletter" novalidate method="post"
     action="{{ url('api', ['method' => 'newsletter-post']) }}" enctype="multipart/form-data">
     <div class="form-group form-newsletter mb-0 w-full md:w-[calc(50%-10px)]">
         <input type="text" class="form-control" name="dataNewsletter[fullname]" id="fullname-newsletter"
             placeholder="{{ __('web.hovaten') }}" value="" autocomplete="off" required>
     </div>
     <div class="form-group form-newsletter mb-0 w-full md:w-[calc(50%-10px)]">
         <input type="text" class="form-control" name="dataNewsletter[phone]" id="phone-newsletter"
             placeholder="{{ __('web.sodienthoai') }}" value="" autocomplete="off" required>
     </div>
     <div class="form-group form-newsletter mb-0 w-full md:w-[calc(50%-10px)]">
         <input type="email" class="form-control" name="dataNewsletter[email]" id="email-newsletter"
             placeholder="{{ __('web.email') }}" value="" autocomplete="off" required>
     </div>
     <div class="form-group form-newsletter mb-0 w-full md:w-[calc(50%-10px)]">
         <input type="text" class="form-control" name="dataNewsletter[address]" id="address-newsletter"
             placeholder="{{ __('web.address') }}" value="" autocomplete="off" required>
     </div>
     <div class="form-group form-newsletter mb-0 w-full">
         <textarea rows="5" type="text" class="form-control" name="dataNewsletter[content]" id="content-newsletter"
             placeholder="{{ __('web.noidung') }}" autocomplete="off"></textarea>
     </div>
     <div class="form-button flex flex-col md:flex-row items-start justify-center gap-[20px] text-center w-full">
         <button type="submit"
             class="form-btn--submit w-full md:w-[300px] h-[65px] !font-bold !text-[15px] !uppercase bg-main text-white rounded-[5px] hover:bg-main-v2 hover:text-white transition py-[10px] px-[35px]"
             disabled>{{ __('web.dangky') }}</button>
         <div class="cf-turnstile" data-sitekey="{{ config('app.recaptcha.sitekey') }}"
             data-callback="onTurnstileSuccess" data-theme="light">
         </div>
     </div>

     <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
     <input type="hidden" name="form_type" value="newsletter">
 </form>
