<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

<div style="margin-top: 28px; padding-top: 20px; border-top: 1px solid #e4e4e7;">
    <p style="margin: 0 0 2px; font-size: 15px; color: #52525b; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">Salam Hangat,</p>
    <p style="margin: 0; font-size: 15px; font-weight: 700; color: #1d4ed8; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">TIM IT PT Suka Teknologi Global</p>
</div>

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
© {{ date('Y') }} PT Suka Teknologi Global. Hak Cipta Dilindungi.
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
