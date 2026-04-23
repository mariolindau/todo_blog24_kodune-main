@php
    $text = data_get($previewComment ?? null, 'comment', '');
@endphp

<div class="p-2">
    <div class="fw-semibold mb-2 text-dark">Täispikk kommentaar</div>
    <div class="text-dark" style="white-space: pre-wrap; line-height: 1.5;">
        {{ $text }}
    </div>
</div>
