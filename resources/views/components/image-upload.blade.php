@props([
    'name',
    'label',
    'hint' => 'PNG, JPG or WebP up to 4MB',
    'current' => null,
    'removeName' => null,
    'removeLabel' => 'Remove image',
    'previewClass' => 'h-20 w-auto object-contain',
])

@php
    $previewUrl = null;
    if ($current) {
        $previewUrl = str_starts_with($current, 'images/') || str_starts_with($current, 'http')
            ? asset($current)
            : asset('storage/' . $current);
    }
    $uid = 'upload_' . \Illuminate\Support\Str::random(8);
@endphp

<div class="rounded-xl border border-dashed border-navy/20 bg-offwhite/60 hover:border-gold hover:bg-gold/5 transition p-4" data-upload-card="{{ $uid }}">
    <div class="flex items-start justify-between gap-3 mb-2">
        <div>
            <div class="text-xs font-bold text-navy">{{ $label }}</div>
            <div class="text-[11px] text-slate-blue/65">{{ $hint }}</div>
        </div>
        @if($removeName && $current)
            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-red-600 cursor-pointer shrink-0">
                <input type="checkbox" name="{{ $removeName }}" value="1" class="rounded border-red-300 text-red-600 focus:ring-red-500">
                <span>{{ $removeLabel }}</span>
            </label>
        @endif
    </div>

    <label for="{{ $uid }}" class="flex items-center gap-4 cursor-pointer mt-2">
        <div class="w-20 h-16 rounded-lg bg-white border border-navy/10 flex items-center justify-center overflow-hidden shrink-0 shadow-xs">
            <img id="{{ $uid }}_preview"
                 src="{{ $previewUrl ?? '' }}"
                 alt="{{ $label }}"
                 class="{{ $previewUrl ? 'w-full h-full object-contain p-1' : 'hidden' }}">
            <svg id="{{ $uid }}_placeholder" class="w-6 h-6 text-slate-blue/40 {{ $previewUrl ? 'hidden' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-navy/15 text-xs font-semibold text-navy shadow-xs hover:border-gold transition">
                <svg class="w-3.5 h-3.5 text-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Choose Image</span>
            </span>
            <div id="{{ $uid }}_filename" class="text-[11px] text-slate-blue/70 truncate mt-1.5">
                {{ $current ? 'Current image active — click to replace' : 'Drag & drop or click to browse' }}
            </div>
        </div>
        <input id="{{ $uid }}" type="file" name="{{ $name }}" accept="image/*" class="hidden">
    </label>
</div>

<script>
(function () {
    const input = document.getElementById('{{ $uid }}');
    const preview = document.getElementById('{{ $uid }}_preview');
    const placeholder = document.getElementById('{{ $uid }}_placeholder');
    const filename = document.getElementById('{{ $uid }}_filename');
    const card = document.querySelector('[data-upload-card="{{ $uid }}"]');

    function showFile(file) {
        if (!file) return;
        filename.textContent = file.name;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            preview.classList.add('w-full', 'h-full', 'object-contain', 'p-1');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    input.addEventListener('change', () => { if (input.files[0]) showFile(input.files[0]); });
    card.addEventListener('dragover', e => { e.preventDefault(); card.classList.add('border-gold', 'bg-gold/10'); });
    card.addEventListener('dragleave', () => card.classList.remove('border-gold', 'bg-gold/10'));
    card.addEventListener('drop', e => {
        e.preventDefault();
        card.classList.remove('border-gold', 'bg-gold/10');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            showFile(e.dataTransfer.files[0]);
        }
    });
})();
</script>
