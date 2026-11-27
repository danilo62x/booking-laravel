@props(['professional'])
{{-- Server-rendered professional card (mirrors booking/react bk/ProfessionalCard). --}}
<div class="surface-card flex flex-col items-center rounded-2xl border p-6 text-center" x-data>
    <span class="relative inline-flex shrink-0">
        <img src="{{ $professional['avatar'] }}" alt="{{ $professional['name'] }}"
            class="h-16 w-16 rounded-full object-cover" loading="lazy" />
    </span>
    <p class="mt-4 font-semibold text-heading">{{ $professional['name'] }}</p>
    <p class="text-sm text-muted" x-text="$t('specialties.{{ $professional['specialty'] }}')"></p>
    <div class="mt-2 flex items-center gap-1 text-sm text-warning-500">
        <x-icon name="star" :size="15" />
        <span class="font-medium text-heading">{{ number_format($professional['rating'], 1) }}</span>
    </div>
    <p class="mt-3 text-sm text-muted">{{ $professional['bio'] }}</p>
</div>
