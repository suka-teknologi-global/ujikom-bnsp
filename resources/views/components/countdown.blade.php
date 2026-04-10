@php
$targetTimestamp = $targetTimestamp ?? null;
$link = $link ?? null;
$uid = 'countdown-' . md5(($targetTimestamp ?? 'null') . '|' . ($link ?? ''));
@endphp

<div class="text-center">
    <div id="{{ $uid }}" class="text-sm font-mono"></div>
</div>

@once
@push('scripts')
<script>
    function initCountdown(elId, targetTimestamp, link) {
        const el = document.getElementById(elId);
        if (!el || !targetTimestamp) return;

        const update = () => {
            const now = Date.now();
            const diff = targetTimestamp - now;

            if (diff <= 0) {
                if (link) {
                    el.innerHTML = '<a href="' + link + '" target="_blank" class="text-primary-600 underline">Post Test Dibuka</a>';
                } else {
                    el.textContent = 'Post Test Dibuka';
                }
                return;
            }

            const totalSeconds = Math.floor(diff / 1000);
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            const hh = String(hours).padStart(2, '0');
            const mm = String(minutes).padStart(2, '0');
            const ss = String(seconds).padStart(2, '0');

            el.textContent = `Dibuka dalam ${hh}:${mm}:${ss}`;
        };

        update();
        setInterval(update, 1000);
    }
</script>
@endpush
@endonce

@push('scripts')
<script>
    initCountdown('{{ $uid }}', {{ $targetTimestamp ?? 'null' }}, {!! $link ? json_encode($link) : 'null' !!});
</script>
@endpush