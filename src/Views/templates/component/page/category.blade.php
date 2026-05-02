<div class="hidden lg:block">
    <div class="sidebox-group">
        <div class="sidebox-group__header">
            <i class="fa-regular fa-bars sidebox-group__icon"></i>
            <span>{{ __('web.danhmucsanpham') }}</span>
        </div>
        <div class="sidebox-group__body">
            <ul class="sidebox-group__list">
                @foreach ($productList as $vlist)
                    @php
                        $hasSub1 = $vlist->getCategoryCats->isNotEmpty();
                        $isOpen1 = @$itemList['id'] == $vlist['id'];
                    @endphp

                    <li
                        class="sidebox-group__item has-submenu {{ $hasSub1 ? 'sidebox-group__item--has-child' : '' }} {{ $isOpen1 ? 'opened' : '' }}">
                        <a class="sidebox-group__link {{ $isOpen1 ? 'sidebox-group__link--active' : '' }}"
                            href="{{ $vlist->slug }}">
                            {{ $vlist['name' . $lang] }}
                            <span class="sidebox-group__toggle plus-nClick"></span>
                        </a>

                        @if ($hasSub1)
                            <ul class="sidebox-group__sublist">
                                @foreach ($vlist->getCategoryCats as $vcat)
                                    @php
                                        $hasSub2 = $vcat->getCategoryItems->isNotEmpty();
                                        $isOpen2 = @$itemCat['id'] == $vcat['id'];
                                    @endphp

                                    <li
                                        class="sidebox-group__item has-submenu {{ $hasSub2 ? 'sidebox-group__item--has-child' : '' }} {{ $isOpen2 ? 'opened' : '' }}">
                                        <a class="sidebox-group__link {{ $isOpen2 ? 'sidebox-group__link--active' : '' }}"
                                            href="{{ $vcat->slug }}">
                                            {{ $vcat['name' . $lang] }}
                                            <span class="sidebox-group__toggle plus-nClick"></span>
                                        </a>

                                        @if ($hasSub2)
                                            <ul class="sidebox-group__sublist sidebox-group__sublist--level3">
                                                @foreach ($vcat->getCategoryItems as $vitem)
                                                    <li class="sidebox-group__item">
                                                        <a class="sidebox-group__link" href="{{ $vitem->slug }}">
                                                            {{ $vitem['name' . $lang] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
