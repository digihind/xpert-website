@props([
    'name' => 'captcha_answer',
    'class' => '',
])

@php
    $challenge = \App\Support\MathCaptcha::challenge();
@endphp

<div {{ $attributes->class(['math-captcha', $class]) }}>
    <label class="block text-sm font-bold text-xpert-ink mb-2" for="{{ $name }}">
        Security check
    </label>
    <input type="hidden" name="captcha_token" value="{{ $challenge['token'] }}">
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <p class="math-captcha__question shrink-0">
            What is <strong>{{ $challenge['question'] }}</strong>?
        </p>
        <input
            type="number"
            inputmode="numeric"
            name="{{ $name }}"
            id="{{ $name }}"
            required
            autocomplete="off"
            placeholder="Answer *"
            value=""
            class="franchise-form__input sm:max-w-[10rem] {{ $errors->has($name) ? 'ring-2 ring-red-300 border-red-300' : '' }}"
        >
    </div>
    @error($name)
        <p class="mt-2 text-xs font-semibold text-red-600">{{ $message }}</p>
    @enderror
    <p class="mt-2 text-[11px] text-slate-400">Helps us block automated spam.</p>
</div>
