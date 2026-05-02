    @if (env('TRANSLATE_TYPE') === 'select')
        <div class="translate-select">
            <div x-data="googleTranslate" class="translate-box">
                <div id="google_translate_element"></div>

                <button @click="toggleBox" class="translate-box__toggle">
                    <svg class="translate-box__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none">
                        <path
                            d="M12 0C5.38443 0 0 5.38443 0 12C0 18.6156 5.38443 24 12 24C18.6156 24 24 18.6156 24 12C24 5.38443 18.6156 0 12 0ZM12 2C12.1807 2 12.4377 2.09561 12.7988 2.51562C13.16 2.93569 13.5547 3.64591 13.8887 4.56445C14.1159 5.18941 14.3041 5.93657 14.4707 6.73047C13.7039 6.87853 12.8764 6.97266 12 6.97266C11.123 6.97266 10.2961 6.8787 9.5293 6.73047C9.69593 5.93657 9.88407 5.18941 10.1113 4.56445C10.4453 3.64591 10.84 2.93569 11.2012 2.51562C11.5623 2.09557 11.8193 2 12 2ZM15.1777 2.52734C16.4403 2.95177 17.5931 3.61198 18.5742 4.46875C18.367 4.94057 17.8632 5.45399 16.9785 5.91406C16.8047 6.00444 16.5951 6.0806 16.3984 6.16211C16.22 5.34612 16.0172 4.56741 15.7676 3.88086C15.5896 3.39149 15.3928 2.94231 15.1777 2.52734ZM8.82031 2.5293C8.60568 2.94365 8.41005 3.39238 8.23242 3.88086C7.98299 4.56679 7.78191 5.345 7.60352 6.16016C7.40714 6.07873 7.19701 6.00433 7.02344 5.91406C6.13875 5.45399 5.63498 4.94057 5.42773 4.46875C6.40804 3.61294 7.55936 2.95386 8.82031 2.5293ZM4.01562 5.98828C4.52142 6.67347 5.25513 7.24732 6.10156 7.6875C6.45999 7.8739 6.84901 8.03711 7.25391 8.18555C7.13772 9.08094 7.0662 10.0226 7.03516 11H2.04883C2.23406 9.12526 2.94349 7.41148 4.01562 5.98828ZM19.9863 5.99023C21.0575 7.41301 21.766 9.12622 21.9512 11H16.9648C16.9338 10.0226 16.8623 9.08094 16.7461 8.18555C17.1512 8.0371 17.5419 7.87392 17.9004 7.6875C18.7463 7.24759 19.4806 6.67484 19.9863 5.99023ZM9.21094 8.70312C10.0911 8.8684 11.0201 8.97266 12 8.97266C12.9791 8.97266 13.9091 8.87009 14.7891 8.70508C14.877 9.43778 14.9349 10.2025 14.9629 11H9.03711C9.06509 10.2018 9.12289 9.4364 9.21094 8.70312ZM2.04883 13H7.03516C7.0654 13.9523 7.13493 14.8694 7.24609 15.7441C6.84428 15.8918 6.45739 16.0532 6.10156 16.2383C5.24007 16.6863 4.49497 17.2733 3.98828 17.9746C2.93177 16.5586 2.23246 14.8586 2.04883 13ZM9.03711 13H14.9629C14.9359 13.7714 14.8821 14.5115 14.7988 15.2227C13.9168 15.0565 12.9843 14.9532 12.002 14.9531H12C11.0177 14.9532 10.0855 15.0565 9.20312 15.2227C9.11982 14.5115 9.06415 13.7715 9.03711 13ZM16.9648 13H21.9512C21.7675 14.8586 21.0682 16.5586 20.0117 17.9746C19.505 17.2733 18.7599 16.6863 17.8984 16.2383C17.5426 16.0532 17.1556 15.8918 16.7539 15.7441C16.8651 14.8694 16.9346 13.9523 16.9648 13ZM12 16.9531C12.882 16.9531 13.714 17.0474 14.4844 17.1973C14.3149 18.0193 14.1227 18.792 13.8887 19.4355C13.5547 20.3541 13.16 21.0643 12.7988 21.4844C12.4377 21.9044 12.1807 22 12 22C11.8193 22 11.5623 21.9044 11.2012 21.4844C10.84 21.0643 10.4453 20.3541 10.1113 19.4355C9.87731 18.792 9.68509 18.0193 9.51562 17.1973C10.2861 17.0476 11.1185 16.9531 12 16.9531ZM7.58984 17.7695C7.77107 18.6109 7.97599 19.4139 8.23242 20.1191C8.41005 20.6076 8.60568 21.0563 8.82031 21.4707C7.54792 21.0423 6.3864 20.3749 5.40039 19.5078C5.59484 19.0223 6.10579 18.4879 7.02148 18.0117C7.19167 17.9232 7.39766 17.8496 7.58984 17.7695ZM16.4102 17.7715C16.6014 17.8512 16.8071 17.9236 16.9766 18.0117C17.8935 18.4886 18.4038 19.0237 18.5977 19.5098C17.6118 20.3762 16.4517 21.0427 15.1797 21.4707C15.3943 21.0563 15.59 20.6076 15.7676 20.1191C16.0238 19.4145 16.229 18.6122 16.4102 17.7715Z"
                            fill="currentColor" />
                    </svg>
                    <span class="translate-box__text" x-text="currentText"></span>
                    <svg class="translate-box__arrow" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 16 16" fill="none">
                        <path
                            d="M12.6564 5.703L8.70344 10.656C8.32844 11.109 7.75044 11.109 7.39094 10.656L3.43794 5.703C3.06294 5.234 3.25044 4.875 3.82844 4.875H12.2659C12.8599 4.875 13.0314 5.2345 12.6564 5.703Z"
                            fill="currentColor" />
                    </svg>
                </button>

                <div x-cloak x-show="boxVisible" @click.away="boxVisible = false" class="translate-box__dropdown">
                    <template x-for="lang in languages" :key="lang.value">
                        <div class="translate-box__item" @click.prevent="changeLanguage(lang)">
                            <span class="translate-box__flag">
                                <img :src="lang.flag" :alt="lang.label">
                            </span>
                            <span class="translate-box__label" x-text="lang.label"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    @else
        <div class="translate-flags">
            <div class="translate d-flex justify-content-end align-items-center gap-[0_10px]">
                <img class="hvr-float" src="assets/images/flags/vi.png"
                    onclick="doGoogleLanguageTranslator('vi|vi'); return false;" />
                <img class="hvr-float" src="assets/images/flags/en.png"
                    onclick="doGoogleLanguageTranslator('vi|en'); return false;" />
                <img class="hvr-float" src="assets/images/flags/cn.png"
                    onclick="doGoogleLanguageTranslator('vi|zh-CN'); return false;" />
                <img class="hvr-float" src="assets/images/flags/jp.png"
                    onclick="doGoogleLanguageTranslator('vi|ja'); return false;" />
                <img class="hvr-float" src="assets/images/flags/kr.png"
                    onclick="doGoogleLanguageTranslator('vi|ko'); return false;" />
            </div>
            <div id="google_language_translator"></div>
        </div>
    @endif





    @push('scripts')
        <div id="google_translate_element"></div>
        <script>
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'vi', // or 'en', etc. — your original page language
                    autoDisplay: false
                }, 'google_translate_element');
            }
        </script>

        
        <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
        <script>
            function googleTranslate() {
                return {
                    currentText: @json(__('web.tiengviet')),
                    boxVisible: false,
                    languages: [{
                            value: 'vi|vi',
                            label: @json(__('web.tiengviet')),
                            flag: 'assets/images/flags/VI.png'
                        },
                        {
                            value: 'vi|en',
                            label: 'English',
                            flag: 'assets/images/flags/EN.png'
                        },
                        {
                            value: 'vi|zh-CN',
                            label: '中文',
                            flag: 'assets/images/flags/CN.png'
                        },
                        {
                            value: 'vi|ja',
                            label: '日本語',
                            flag: 'assets/images/flags/JP.png'
                        },
                        {
                            value: 'vi|ko',
                            label: '한국 돈',
                            flag: 'assets/images/flags/KR.png'
                        },
                    ],
                    init() {
                        this.detectCurrentLanguageFromCookie();
                    },
                    toggleBox() {
                        this.boxVisible = !this.boxVisible;
                    },
                    changeLanguage(lang) {
                        this.currentText = lang.label;
                        this.boxVisible = false;
                        this.doGoogleLanguageTranslator(lang.value);
                    },
                    detectCurrentLanguageFromCookie() {
                        const cookie = document.cookie.split('; ').find(row => row.startsWith('googtrans='));
                        if (!cookie) return;

                        const value = cookie.split('=')[1]; // "/vi/en"
                        const parts = value.split('/');
                        const targetLang = parts[2]; // "en"

                        const matchedLang = this.languages.find(lang => lang.value.endsWith(targetLang));
                        if (matchedLang) {
                            this.currentText = matchedLang.label;
                        }
                    },
                    doGoogleLanguageTranslator(code) {
                        if (!code) return;
                        const targetLang = code.split('|')[1];
                        const combo = Array.from(document.getElementsByTagName('select')).find(el => el.className ===
                            'goog-te-combo');

                        if (
                            !document.getElementById("google_translate_element") ||
                            !combo || combo.innerHTML.length === 0
                        ) {
                            setTimeout(() => this.doGoogleLanguageTranslator(code), 100);
                            return;
                        }

                        combo.value = targetLang;
                        this.fireEvent(combo, 'change');
                    },
                    fireEvent(element, eventName) {
                        try {
                            if (document.createEvent) {
                                const evt = document.createEvent('HTMLEvents');
                                evt.initEvent(eventName, true, true);
                                element.dispatchEvent(evt);
                            } else if (document.createEventObject) {
                                const evt = document.createEventObject();
                                element.fireEvent('on' + eventName, evt);
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    }
                }
            }
        </script>
    @endpush
