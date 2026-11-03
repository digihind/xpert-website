@php
    $issued = \App\Support\FormSpamGuard::issued();
    $trapId = 'hp-'.substr(md5(spl_object_hash((object) $issued['token']).microtime(true)), 0, 8);
@endphp
{{-- Hidden from humans via inline CSS so it works even if Vite CSS is not uploaded. --}}
<div
    class="form-spam-trap"
    aria-hidden="true"
    style="position:absolute!important;left:-10000px!important;top:auto!important;width:1px!important;height:1px!important;overflow:hidden!important;opacity:0!important;pointer-events:none!important;"
>
    <label for="{{ $trapId }}">Website</label>
    <input
        type="text"
        name="website"
        id="{{ $trapId }}"
        value=""
        tabindex="-1"
        autocomplete="off"
        autocapitalize="off"
        spellcheck="false"
    >
    <input type="hidden" name="form_started" value="{{ $issued['token'] }}">
</div>
