<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="clientsAdmin()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('clients.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('clients.subtitle')"></p>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.contact')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.since')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('clients.columns.appointments')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="c in $store.bk.clients" :key="c.id">
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="c.avatar" :alt="c.name" class="h-9 w-9 rounded-full object-cover" />
                                        <p class="font-medium text-heading" x-text="c.name"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="text-xs text-muted">
                                        <p x-text="c.email"></p>
                                        <p x-text="c.phone"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$date(c.since)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="apptCount(c.id)"></td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end">
                                        <button type="button" @click="open(c)"
                                            class="flex items-center gap-1.5 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <x-icon name="eye" :size="14" /> <span x-text="$t('clients.view')"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Detail modal --}}
        <div x-show="detail !== null" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="detail = null" @keydown.escape.window="detail = null">
            <div class="surface-card relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl border shadow-theme-xl" x-show="detail">
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('clients.detailTitle')"></h3>
                    <button type="button" @click="detail = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="px-5 py-5" x-show="detail">
                    <div class="space-y-5">
                        <div class="flex items-center gap-4">
                            <img :src="detail?.avatar" :alt="detail?.name" class="h-14 w-14 rounded-full object-cover" />
                            <div>
                                <p class="text-lg font-semibold text-heading" x-text="detail?.name"></p>
                                <p class="text-sm text-muted" x-text="$t('clients.since') + ' ' + (detail ? $date(detail.since) : '')"></p>
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('clients.contact')"></p>
                                <p class="mt-1 text-sm text-body" x-text="detail?.email"></p>
                                <p class="text-sm text-body" x-text="detail?.phone"></p>
                            </div>
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('clients.totalSpent')"></p>
                                <p class="mt-1 text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(totalSpent)"></p>
                            </div>
                        </div>
                        <template x-if="detail?.notes">
                            <div class="rounded-xl border border-themed p-3">
                                <p class="text-xs text-muted" x-text="$t('clients.notes')"></p>
                                <p class="mt-1 text-sm text-body" x-text="detail?.notes"></p>
                            </div>
                        </template>
                        <div>
                            <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('clients.history')"></p>
                            <template x-if="history.length === 0">
                                <p class="py-4 text-center text-sm text-muted" x-text="$t('clients.noHistory')"></p>
                            </template>
                            <ul class="max-h-56 space-y-2 overflow-y-auto" x-show="history.length > 0">
                                <template x-for="a in history" :key="a.id">
                                    <li class="flex items-center justify-between gap-2 rounded-lg border border-themed p-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-heading" x-text="$store.bk.serviceById(a.serviceId)?.name"></p>
                                            <p class="text-xs text-muted" x-text="$dateTime(a.datetime)"></p>
                                        </div>
                                        <x-bk.status-pill status="a.status" />
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function clientsAdmin() {
                const bk = () => Alpine.store('bk');
                return {
                    detail: null,
                    apptCount(id) { return bk().appointments.filter((a) => a.clientId === id).length; },
                    get history() {
                        return this.detail ? window.bkHelpers.appointmentsForClient(bk().appointments, this.detail.id) : [];
                    },
                    get totalSpent() {
                        return this.history.filter((a) => a.status === 'concluido').reduce((s, a) => s + a.price, 0);
                    },
                    open(c) { this.detail = c; },
                };
            }
        </script>
    @endpush
</x-layout.app>
