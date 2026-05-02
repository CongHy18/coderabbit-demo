<div x-data="ContentToc()" x-cloak>
    @if (!empty(@$content))
        <div class="box-toc" :class="{ 'box-toc--open': isOpen }" x-show="hasContent" style="display: none;">
            <div class="box-toc__header" @click.debounce="isOpen = !isOpen;">
                <div class="box-toc__title">
                    <i class="fa-solid fa-list-ul"></i>
                    {{ __('web.mucluc') }}
                </div>
                <i class="box-toc__toggle-icon fa-solid fa-chevron-down"></i>
            </div>
            <div class="box-toc__body">
                <ul class="box-toc__list">
                    <template x-for="(heading, index) in headings" :key="index">
                        <li class="box-toc__item" :class="'box-toc__item--' + heading.tag">
                            <a :href="'#' + heading.id" class="box-toc__link" :class="{ 'box-toc__link--active': activeId === heading.id }" @click.prevent="scrollTo(heading.id)" x-text="heading.text"></a>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    @endif

    <div class="content-main" x-ref="contentMain">
        @if (!empty(@$content))
            {!! Func::insertKeywordLinks(Func::decodeHtmlChars(@$content),$keyw) !!}
        @else
            <div class="alert alert-warning w-100" role="alert">
                <strong>{{ __('web.dangcapnhat') }}...</strong>
            </div>
        @endif
    </div>
</div>

@if (!empty(@$content))
    @push('scripts')
        <script>
            function ContentToc() {
                return {
                    headings: [],
                    isOpen: false,
                    hasContent: false,
                    activeId: null,
                    userInteracted: false,
                    placeholderHeight: 0,

                    init() {
                        console.log(this.$refs.contentMain);

                        if (!this.$refs.contentMain) return;
                        const nodes = this.$refs.contentMain.querySelectorAll('h2, h3, h4');
                        if (nodes.length == 0) return;

                        this.hasContent = true;

                        nodes.forEach((node, index) => {
                            let id = node.id;
                            if (!id) {
                                id = this.slugify(node.innerText) + '-' + (index + 1);
                                node.id = id;
                            }
                            this.headings.push({
                                id: id,
                                text: node.innerText,
                                tag: node.tagName.toLowerCase()
                            });
                        });

                        if (window.innerWidth < 768) this.isOpen = false;
                    },

                    scrollTo(id) {
                        const el = document.getElementById(id);
                        if (el) {
                            const offset = 100;
                            const bodyRect = document.body.getBoundingClientRect().top;
                            const elementRect = el.getBoundingClientRect().top;
                            const elementPosition = elementRect - bodyRect;
                            const offsetPosition = elementPosition - offset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: "smooth"
                            });
                            this.activeId = id;
                        }
                    },

                    slugify(text) {
                        return text.toString().toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/\s+/g, '-').replace(/[^\w\-]+/g, '').replace(/\-\-+/g, '-').replace(/^-+/, '').replace(/-+$/, '');
                    }
                }
            }
        </script>
    @endpush
@endif
