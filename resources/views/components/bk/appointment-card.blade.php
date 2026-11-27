@props(['appointment' => 'a'])
{{-- Alpine appointment card; `appointment` is a JS var name in the x-for scope.
     Optional $slot renders action buttons in the footer. --}}
@php($a = $appointment)
<div class="surface-card rounded-2xl border p-4" x-data="{
        get _svc() { return Alpine.store('bk').serviceById({{ $a }}.serviceId); },
        get _pro() { return Alpine.store('bk').professionalById({{ $a }}.professionalId); },
        get _start() { return new Date({{ $a }}.datetime); },
    }">
    <div class="flex items-start gap-4">
        <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            <span class="text-[11px] font-medium uppercase" x-text="_start.toLocaleDateString(window.I18n.lang, { month: 'short' })"></span>
            <span class="text-lg font-bold leading-none" x-text="_start.getDate()"></span>
        </div>
        <div class="min-w-0 flex-1">
            <div class="flex items-start justify-between gap-2">
                <p class="font-semibold text-heading" x-text="_svc?.name"></p>
                <x-bk.status-pill :status="$a . '.status'" />
            </div>
            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
                <span class="inline-flex items-center gap-1.5">
                    <x-icon name="clock" :size="15" /> <span x-text="$date({{ $a }}.datetime) + ' · ' + $time({{ $a }}.datetime)"></span>
                </span>
            </div>
            <template x-if="_pro">
                <div class="mt-3 flex items-center gap-2">
                    <img :src="_pro.avatar" :alt="_pro.name" class="h-7 w-7 rounded-full object-cover" />
                    <span class="text-sm text-body" x-text="_pro.name"></span>
                </div>
            </template>
        </div>
    </div>
    @if (isset($slot) && ! $slot->isEmpty())
        <div class="mt-4 flex flex-wrap gap-2 border-t border-themed pt-3">{{ $slot }}</div>
    @endif
</div>
