<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($heroImg = \App\Support\BkData::serviceImage('hero-salon', 1600, 900))
    @php($mapImg = \App\Support\BkData::serviceImage('map-area', 800, 500))
    @php($stats = [
        ['value' => '12k+', 'key' => 'statsBookings'],
        ['value' => '4.8k+', 'key' => 'statsClients'],
        ['value' => (string) count($professionals), 'key' => 'statsPros'],
        ['value' => '4.9', 'key' => 'statsRating'],
    ])
    @php($howSteps = [
        ['n' => 1, 'key' => 'step1', 'icon' => 'tag'],
        ['n' => 2, 'key' => 'step2', 'icon' => 'calendar'],
        ['n' => 3, 'key' => 'step3', 'icon' => 'check-circle'],
    ])
    @php($infoItems = [
        ['icon' => 'map-pin', 'key' => 'address'],
        ['icon' => 'clock', 'key' => 'hours'],
        ['icon' => 'phone', 'key' => 'phone'],
    ])

    {{-- Hero --}}
    <section class="relative overflow-hidden" x-data>
        <div class="absolute inset-0 -z-10">
            <img src="{{ $heroImg }}" alt="" class="h-full w-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-gray-950/75 via-gray-950/60 to-gray-950/80"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm font-medium text-white backdrop-blur">
                    <x-icon name="zap" :size="14" /> <span x-text="$t('home.heroBadge')"></span>
                </span>
                <h1 class="mt-5 text-4xl font-bold leading-tight text-white sm:text-5xl" x-text="$t('home.heroTitle')"></h1>
                <p class="mt-4 text-lg text-gray-200" x-text="$t('home.heroSubtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('booking') }}"
                        class="inline-flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-7 text-sm font-semibold text-white transition hover:bg-brand-600">
                        <x-icon name="calendar" :size="18" /> <span x-text="$t('home.heroBook')"></span>
                    </a>
                    <a href="{{ route('services') }}"
                        class="inline-flex h-12 items-center gap-2 rounded-xl bg-white/10 px-7 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20"
                        x-text="$t('home.heroServices')"></a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-b border-themed surface-card" x-data>
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ($stats as $s)
                <div class="text-center">
                    <p class="text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $s['value'] }}</p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.{{ $s['key'] }}')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Featured services --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.servicesTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('home.servicesSubtitle')"></p>
            </div>
            <a href="{{ route('services') }}" class="hidden items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 sm:flex">
                <span x-text="$t('common.viewAll')"></span> <x-icon name="arrow-right" :size="16" />
            </a>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <x-bk.service-card :service="$service" />
            @endforeach
        </div>
    </section>

    {{-- Professionals --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.professionalsTitle')"></h2>
                <p class="mt-2 text-muted" x-text="$t('home.professionalsSubtitle')"></p>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (array_slice($professionals, 0, 4) as $professional)
                    <x-bk.professional-card :professional="$professional" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it works --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="text-center">
            <h2 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('home.howTitle')"></h2>
            <p class="mt-2 text-muted" x-text="$t('home.howSubtitle')"></p>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($howSteps as $step)
                <div class="relative rounded-2xl border border-themed p-6 text-center">
                    <span class="absolute -top-4 left-1/2 -translate-x-1/2 flex h-8 w-8 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white">{{ $step['n'] }}</span>
                    <span class="mx-auto mt-2 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $step['icon'] }}" :size="26" />
                    </span>
                    <h3 class="mt-4 font-semibold text-heading" x-text="$t('home.{{ $step['key'] }}Title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('home.{{ $step['key'] }}Text')"></p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Info: hours & address --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <h2 class="text-2xl font-bold text-heading" x-text="$t('home.infoTitle')"></h2>
                <ul class="mt-5 space-y-4">
                    @foreach ($infoItems as $i)
                        <li class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="{{ $i['icon'] }}" :size="18" />
                            </span>
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="$t('contact.{{ $i['key'] }}')"></p>
                                <p class="text-sm text-muted" x-text="$t('contact.{{ $i['key'] }}Value')"></p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="overflow-hidden rounded-2xl border border-themed">
                <img src="{{ $mapImg }}" alt="" class="h-full max-h-72 w-full object-cover" />
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-6 py-14 text-center sm:px-12">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-white/10"></div>
            <h2 class="relative text-2xl font-bold text-white sm:text-3xl" x-text="$t('home.ctaTitle')"></h2>
            <p class="relative mx-auto mt-3 max-w-xl text-brand-50" x-text="$t('home.ctaSubtitle')"></p>
            <a href="{{ route('booking') }}"
                class="relative mt-8 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="calendar" :size="18" /> <span x-text="$t('home.ctaButton')"></span>
            </a>
        </div>
    </section>
</x-layout.marketing>
