<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{
            query: '',
            category: '',
            get filtered() {
                let out = $store.bk.services.filter((s) => s.active);
                if (this.category) out = out.filter((s) => s.category === this.category);
                out = window.bkHelpers.searchServices(out, this.query);
                return out;
            },
            get grouped() {
                const map = {};
                for (const s of this.filtered) {
                    (map[s.category] = map[s.category] || []).push(s);
                }
                return window.bkHelpers.CATEGORIES
                    .filter((c) => map[c] && map[c].length)
                    .map((c) => ({ category: c, items: map[c] }));
            },
        }">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('services.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('services.subtitle')"></p>
        </div>

        {{-- Search + category filter --}}
        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" :size="18" />
                </span>
                <input x-model="query" :placeholder="$t('services.searchPlaceholder')"
                    class="surface-card h-11 w-full rounded-lg border border-themed pl-10 pr-3 text-sm text-body focus-ring" />
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="category = ''"
                    class="h-10 rounded-lg border px-4 text-sm font-medium transition"
                    :class="category === '' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                    x-text="$t('common.all')"></button>
                <template x-for="c in window.bkHelpers.CATEGORIES" :key="c">
                    <button type="button" @click="category = c"
                        class="h-10 rounded-lg border px-4 text-sm font-medium transition"
                        :class="category === c ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300'"
                        x-text="$t('categories.' + c)"></button>
                </template>
            </div>
        </div>

        {{-- Results grouped by category --}}
        <template x-if="filtered.length === 0">
            <div class="mt-12">
                <x-bk.empty-state icon="tag" titleKey="services.empty" />
            </div>
        </template>

        <div class="mt-10 space-y-12" x-show="filtered.length > 0">
            <template x-for="group in grouped" :key="group.category">
                <div>
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('categories.' + group.category)"></h2>
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="service in group.items" :key="service.id">
                            <x-bk.service-card-dynamic />
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-layout.marketing>
