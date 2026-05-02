  <div class="sort-select" x-data="{ open: false }">
      <p class="click-sort" @click="open = ! open">
          {!! __('web.sapxep') !!}:
          <span class="sort-show">{!! __('web.moinhat') !!}</span>
      </p>
      <div class="sort-select-main sort" x-show="open">
          <p>
              <a data-sort="1" class="{{ Request()->sort == 1 || empty(Request()->sort) ? 'check' : '' }}">
                  <i></i>{!! __('web.moinhat') !!}
              </a>
          </p>
          <p>
              <a data-sort="2" class="{{ Request()->sort == 2 ? 'check' : '' }}">
                  <i></i>{!! __('web.cunhat') !!}
              </a>
          </p>
          <p>
              <a data-sort="3" class="{{ Request()->sort == 3 ? 'check' : '' }}">
                  <i></i>{!! __('web.giacaodenthap') !!}
              </a>
          </p>
          <p>
              <a data-sort="4" class="{{ Request()->sort == 4 ? 'check' : '' }}">
                  <i></i>{!! __('web.giathapdencao') !!}
              </a>
          </p>
          <input type="hidden" name="url" class="url-search" value="{{ Request()->url() }}" />
      </div>
  </div>
