@props([
    'name',
    'id' => null,
    'label' => null,
    'placeholder' => '',
    'required' => false,
    'minlength' => null,
    'value' => '',
])

@php
    $uid = $id ?: 'pw_' . \Illuminate\Support\Str::random(8);
@endphp

<div>
    @if($label)
        <label for="{{ $uid }}" class="block text-xs sm:text-sm font-semibold text-navy mb-1.5">{{ $label }}</label>
    @endif
    <div class="relative">
        <input
            id="{{ $uid }}"
            type="password"
            name="{{ $name }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($minlength) minlength="{{ $minlength }}" @endif
            {{ $attributes->merge(['class' => 'w-full pl-3.5 pr-10 py-2.5 text-sm']) }}
        >
        <button type="button"
                onclick="togglePasswordVisibility('{{ $uid }}', this)"
                aria-label="Toggle password visibility"
                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-blue/60 hover:text-navy transition">
            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
            </svg>
        </button>
    </div>
</div>

@once
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const openIcon = btn.querySelector('.eye-open');
        const closedIcon = btn.querySelector('.eye-closed');
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        openIcon.classList.toggle('hidden', isPassword);
        closedIcon.classList.toggle('hidden', !isPassword);
    }
</script>
@endonce
