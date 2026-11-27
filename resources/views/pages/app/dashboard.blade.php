<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($revenue = \App\Support\BkData::revenueSeries())

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
        get metrics() {
            return window.bkHelpers.computeMetrics($store.bk.appointments, $store.bk.professionals);
        },
        get top() {
            return window.bkHelpers.countByService($store.bk.appointments, $store.bk.services);
        },
        get upcoming() {
            return window.bkHelpers.upcomingAppointments($store.bk.appointments, 5);
        },
    }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.today" value="metrics.today" icon="calendar" accent="brand" trend="up" trendValue="8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.week" value="metrics.week" icon="activity" accent="info" trend="up" trendValue="12%" />
            <x-ui.stats-card titleKey="dashboard.kpis.revenue" value="$currency(metrics.revenue)" icon="dollar" accent="success" trend="up" trendValue="6%" />
            <x-ui.stats-card titleKey="dashboard.kpis.occupancy" value="metrics.occupancy + '%'" icon="trending-up" accent="warning" />
        </div>

        {{-- Charts row: trend (line+column) + by service (donut) --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.trendTitle')"></h3>
                <div class="mt-4" x-data="trendChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.byServiceTitle')"></h3>
                <div class="mt-4" x-data="byServiceChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Upcoming + top services --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcomingTitle')"></h3>
                    <a href="{{ route('app.agenda') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <template x-if="upcoming.length === 0">
                    <p class="mt-6 text-center text-sm text-muted" x-text="$t('dashboard.noUpcoming')"></p>
                </template>
                <ul class="mt-4 divide-y divide-themed" x-show="upcoming.length > 0">
                    <template x-for="a in upcoming" :key="a.id">
                        <li class="flex items-center gap-3 py-3"
                            x-data="{
                                get svc() { return $store.bk.serviceById(a.serviceId); },
                                get pro() { return $store.bk.professionalById(a.professionalId); },
                                get client() { return $store.bk.clientById(a.clientId); },
                            }">
                            <template x-if="pro">
                                <img :src="pro.avatar" :alt="pro.name" class="h-9 w-9 rounded-full object-cover" />
                            </template>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="svc?.name"></p>
                                <p class="truncate text-xs text-muted" x-text="(client?.name || '') + ' · ' + $dateTime(a.datetime)"></p>
                            </div>
                            <x-bk.status-pill status="a.status" />
                        </li>
                    </template>
                </ul>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topServicesTitle')"></h3>
                    <a href="{{ route('app.services') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <ul class="mt-4 space-y-3">
                    <template x-for="(x, i) in top" :key="x.service.id">
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-sm font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="i + 1"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="x.service.name"></p>
                                <p class="text-xs text-muted" x-text="x.count + ' ' + $t('dashboard.bookingsLabel')"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$currency(x.service.price)"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const BK_REVENUE = @json($revenue);

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                };
            }

            function trendChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'line', height: 300, stacked: false },
                            colors: ['#465fff', '#12b76a'],
                            stroke: { curve: 'smooth', width: [0, 3] },
                            plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
                            dataLabels: { enabled: false },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: BK_REVENUE.categories },
                            yaxis: [
                                { labels: { formatter: (v) => `${Math.round(v)}` } },
                                { opposite: true, labels: { formatter: (v) => `${Math.round(v)}` } },
                            ],
                            series: [
                                { name: window.I18n.t('dashboard.legendAppointments'), type: 'column', data: BK_REVENUE.appointments },
                                { name: window.I18n.t('dashboard.legendRevenue'), type: 'line', data: BK_REVENUE.revenue },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function byServiceChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        const top = window.bkHelpers.countByService(Alpine.store('bk').appointments, Alpine.store('bk').services);
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'donut', height: 300 },
                            colors: ['#465fff', '#0ba5ec', '#f79009', '#12b76a', '#f04438'],
                            labels: top.map((x) => x.service.name),
                            legend: { ...base.legend, show: true, position: 'bottom' },
                            dataLabels: { enabled: true },
                            plotOptions: { pie: { donut: { size: '62%' } } },
                            series: top.map((x) => x.count),
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
