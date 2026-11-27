<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($heroImg = \App\Support\BkData::serviceImage('about-hero', 1600, 700))
    @php($stats = [
        ['value' => '10+', 'key' => 'statsYears'],
        ['value' => '12k+', 'key' => 'statsBookings'],
        ['value' => (string) count($professionals), 'key' => 'statsPros'],
        ['value' => '4.9', 'key' => 'statsRating'],
    ])
    @php($values = [
        ['key' => 'value1', 'icon' => 'star'],
        ['key' => 'value2', 'icon' => 'zap'],
        ['key' => 'value3', 'icon' => 'shield-check'],
    ])

    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-themed" x-data>
        <div class="absolute inset-0 -z-10">
            <img src="{{ $heroImg }}" alt="" class="h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-gray-950/70 to-gray-950/80"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-20 text-center sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-white sm:text-4xl" x-text="$t('about.title')"></h1>
            <p class="mx-auto mt-3 max-w-xl text-gray-200" x-text="$t('about.subtitle')"></p>
        </div>
    </section>

    {{-- Mission --}}
    <section class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8" x-data>
        <h2 class="text-2xl font-bold text-heading" x-text="$t('about.missionTitle')"></h2>
        <p class="mt-4 text-muted" x-text="$t('about.missionText')"></p>
    </section>

    {{-- Stats --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ($stats as $s)
                <div class="text-center">
                    <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $s['value'] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('about.{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Values --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <h2 class="text-center text-2xl font-bold text-heading" x-text="$t('about.valuesTitle')"></h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($values as $v)
                <div class="rounded-2xl border border-themed p-6 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $v['icon'] }}" :size="26" />
                    </span>
                    <h3 class="mt-4 font-semibold text-heading" x-text="$t('about.{{ $v['key'] }}Title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('about.{{ $v['key'] }}Text')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Team --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-heading" x-text="$t('about.teamTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('about.teamSubtitle')"></p>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($professionals as $professional)
                    <x-bk.professional-card :professional="$professional" />
                @endforeach
            </div>
        </div>
    </section>
</x-layout.marketing>
