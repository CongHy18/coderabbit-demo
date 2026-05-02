@php
    $selectedIds = !empty($multiple) && $multiple ? (array) ($id ?? []) : [(int) ($id ?? 0)];
@endphp

<select id="{{ $element ?? '' }}" name="{{ !empty($multiple) && $multiple ? $datakind . '[' . $element . '][]' : $datakind . '[' . $element . ']' }}" class="select sumoselect" {{ !empty($multiple) && $multiple ? 'multiple' : '' }}>
    @if (empty($multiple) || !$multiple)
        <option value="0">{{ $placeholder ?? __('web.chondanhmuc') }}</option>
    @endif

    @foreach ($rows ?? [] as $v)
        <option value="{{ $v['id'] ?? 0 }}" {{ in_array($v['id'], $selectedIds) ? 'selected' : '' }}>{{ $v['name'] ?? '' }}</option>
    @endforeach
</select>
