<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="agendaPage()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('agenda.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('agenda.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate(window.bkHelpers.ymd(cursor))"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('agenda.new')"></span>
            </button>
        </div>

        {{-- Toolbar --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <button type="button" @click="advance(-1)" class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="chevron-left" :size="16" />
                </button>
                <button type="button" @click="cursor = new Date()" class="h-9 rounded-lg border border-themed px-3 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('agenda.today')"></button>
                <button type="button" @click="advance(1)" class="flex h-9 w-9 items-center justify-center rounded-lg border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                    <x-icon name="chevron-right" :size="16" />
                </button>
                <span class="ml-2 text-sm font-medium text-heading" x-text="rangeLabel"></span>
            </div>
            <div class="flex items-center rounded-lg border border-themed p-1">
                <button type="button" @click="view = 'day'" class="flex h-8 items-center gap-1.5 rounded-md px-3 text-sm font-medium" :class="view === 'day' ? 'bg-brand-500 text-white' : 'text-body'">
                    <x-icon name="calendar" :size="15" /> <span x-text="$t('agenda.dayView')"></span>
                </button>
                <button type="button" @click="view = 'week'" class="flex h-8 items-center gap-1.5 rounded-md px-3 text-sm font-medium" :class="view === 'week' ? 'bg-brand-500 text-white' : 'text-body'">
                    <x-icon name="grid" :size="15" /> <span x-text="$t('agenda.weekView')"></span>
                </button>
            </div>
        </div>

        {{-- Day view --}}
        <div x-show="view === 'day'" class="grid gap-5 lg:grid-cols-[1fr_340px]">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <template x-for="h in hours" :key="h">
                    <div class="flex items-start gap-3 border-b border-themed px-4 py-3 last:border-0">
                        <span class="w-12 shrink-0 pt-0.5 text-xs font-medium text-muted" x-text="String(h).padStart(2, '0') + ':00'"></span>
                        <div class="flex-1 space-y-1.5">
                            <template x-if="(byHour[h] || []).length === 0">
                                <button type="button" @click="openCreate(dayKey)"
                                    class="flex h-8 w-full items-center rounded-lg border border-dashed border-themed px-2 text-xs text-muted transition hover:border-brand-300 hover:text-brand-600">
                                    <x-icon name="plus" :size="13" /> <span class="ml-1" x-text="$t('agenda.new')"></span>
                                </button>
                            </template>
                            <template x-for="a in (byHour[h] || [])" :key="a.id">
                                <button type="button" @click="openEdit(a)"
                                    class="w-full rounded-lg border-l-4 p-2.5 text-left text-xs transition hover:shadow-theme-sm" :class="blockClass(a)">
                                    <p class="font-semibold text-heading" x-text="$time(a.datetime) + ' · ' + ($store.bk.serviceById(a.serviceId)?.name || '')"></p>
                                    <p class="mt-0.5 truncate text-muted" x-text="($store.bk.clientById(a.clientId)?.name || '') + ' — ' + ($store.bk.professionalById(a.professionalId)?.name || '')"></p>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcomingTitle')"></h3>
                <div class="mt-4 space-y-3">
                    <template x-if="dayAppointments.length === 0">
                        <p class="py-6 text-center text-sm text-muted" x-text="$t('agenda.empty')"></p>
                    </template>
                    <template x-for="a in dayAppointments" :key="a.id">
                        <div class="rounded-xl border border-themed p-3">
                            <button type="button" @click="openEdit(a)"
                                class="w-full rounded-lg border-l-4 p-2.5 text-left text-xs transition hover:shadow-theme-sm"
                                :class="blockClass(a)">
                                <p class="font-semibold text-heading" x-text="$time(a.datetime) + ' · ' + ($store.bk.serviceById(a.serviceId)?.name || '')"></p>
                                <p class="mt-0.5 truncate text-muted" x-text="($store.bk.clientById(a.clientId)?.name || '') + ' — ' + ($store.bk.professionalById(a.professionalId)?.name || '')"></p>
                            </button>
                            <template x-if="a.status !== 'cancelado' && a.status !== 'concluido'">
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <template x-if="a.status === 'pendente'">
                                        <button type="button" @click="setStatus(a.id, 'confirmado')" class="rounded-md bg-brand-500 px-2.5 py-1 text-xs font-medium text-white hover:bg-brand-600" x-text="$t('agenda.confirm')"></button>
                                    </template>
                                    <button type="button" @click="setStatus(a.id, 'concluido')" class="rounded-md border border-success-300 px-2.5 py-1 text-xs font-medium text-success-600 hover:bg-success-50 dark:hover:bg-success-500/10" x-text="$t('agenda.complete')"></button>
                                    <button type="button" @click="setStatus(a.id, 'cancelado')" class="rounded-md border border-error-300 px-2.5 py-1 text-xs font-medium text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10" x-text="$t('agenda.cancel')"></button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Week view --}}
        <div x-show="view === 'week'" class="surface-card overflow-x-auto rounded-2xl border">
            <div class="grid min-w-[760px] grid-cols-7">
                <template x-for="d in weekDays" :key="d.key">
                    <div class="border-r border-themed last:border-r-0">
                        <button type="button" @click="openCreate(d.key)"
                            class="w-full border-b border-themed px-2 py-3 text-center transition hover:bg-gray-50 dark:hover:bg-white/5"
                            :class="d.isToday ? 'bg-brand-50 dark:bg-brand-500/10' : ''">
                            <p class="text-xs font-medium text-muted" x-text="$tArray('calendar.weekdays')[d.weekday]"></p>
                            <p class="text-lg font-bold" :class="d.isToday ? 'text-brand-600 dark:text-brand-400' : 'text-heading'" x-text="d.date"></p>
                        </button>
                        <div class="min-h-[320px] space-y-1.5 p-2">
                            <template x-if="d.appts.length === 0">
                                <p class="pt-6 text-center text-xs text-muted">—</p>
                            </template>
                            <template x-for="a in d.appts" :key="a.id">
                                <button type="button" @click="openEdit(a)"
                                    class="w-full rounded-lg border-l-4 p-2.5 text-left text-xs transition hover:shadow-theme-sm" :class="blockClass(a)">
                                    <p class="font-semibold text-heading" x-text="$time(a.datetime) + ' · ' + ($store.bk.serviceById(a.serviceId)?.name || '')"></p>
                                    <p class="mt-0.5 truncate text-muted" x-text="($store.bk.clientById(a.clientId)?.name || '') + ' — ' + ($store.bk.professionalById(a.professionalId)?.name || '')"></p>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Appointment modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div class="surface-card relative w-full max-w-md overflow-hidden rounded-2xl border shadow-theme-xl">
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('agenda.editTitle') : $t('agenda.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="px-5 py-5">
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.service')"></label>
                            <select x-model.number="form.serviceId" @change="form.professionalId = ''"
                                class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                <option value="" x-text="$t('agenda.errors.service')"></option>
                                <template x-for="s in $store.bk.services" :key="s.id">
                                    <option :value="s.id" x-text="s.name"></option>
                                </template>
                            </select>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.professional')"></label>
                                <select x-model.number="form.professionalId" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                    <option value="" x-text="$t('agenda.errors.professional')"></option>
                                    <template x-for="p in eligiblePros" :key="p.id">
                                        <option :value="p.id" x-text="p.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.client')"></label>
                                <select x-model.number="form.clientId" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                    <option value="" x-text="$t('agenda.selectClient')"></option>
                                    <template x-for="c in $store.bk.clients" :key="c.id">
                                        <option :value="c.id" x-text="c.name"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.date')"></label>
                                <input type="date" x-model="form.date" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.time')"></label>
                                <input type="time" x-model="form.time" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.status')"></label>
                                <select x-model="form.status" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                    <template x-for="s in statuses" :key="s">
                                        <option :value="s" x-text="$t('appointmentStatuses.' + s)"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('agenda.fields.notes')"></label>
                            <textarea x-model="form.notes" rows="2" class="w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body focus-ring"></textarea>
                        </div>
                    </div>
                </div>
                <footer class="flex items-center justify-end gap-2 border-t border-themed px-5 py-3">
                    <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="save()" :disabled="!valid" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600 disabled:opacity-40" x-text="$t('common.save')"></button>
                </footer>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function agendaPage() {
                const H = window.bkHelpers;
                const bk = () => Alpine.store('bk');
                return {
                    view: 'day',
                    cursor: new Date(),
                    hours: Array.from({ length: 13 }, (_, i) => i + 8),
                    modalOpen: false,
                    editing: null,
                    statuses: ['pendente', 'confirmado', 'concluido', 'cancelado'],
                    form: { serviceId: '', professionalId: '', clientId: '', date: '', time: '09:00', status: 'pendente', notes: '' },

                    get dayKey() { return H.ymd(this.cursor); },
                    get dayAppointments() { return H.appointmentsForDay(bk().appointments, this.dayKey); },
                    get byHour() {
                        const map = {};
                        for (const a of this.dayAppointments) {
                            const h = new Date(a.datetime).getHours();
                            (map[h] = map[h] || []).push(a);
                        }
                        return map;
                    },
                    get weekDays() {
                        const start = new Date(this.cursor);
                        const diff = (start.getDay() + 6) % 7;
                        start.setDate(start.getDate() - diff);
                        const todayKey = H.ymd(new Date());
                        return Array.from({ length: 7 }, (_, i) => {
                            const d = new Date(start);
                            d.setDate(start.getDate() + i);
                            const key = H.ymd(d);
                            return { key, date: d.getDate(), weekday: d.getDay(), isToday: key === todayKey, appts: H.appointmentsForDay(bk().appointments, key) };
                        });
                    },
                    get rangeLabel() {
                        const lang = window.I18n.lang;
                        if (this.view === 'day') {
                            return this.cursor.toLocaleDateString(lang, { weekday: 'long', day: 'numeric', month: 'long' });
                        }
                        const wd = this.weekDays;
                        const first = new Date(wd[0].key), last = new Date(wd[6].key);
                        return first.toLocaleDateString(lang, { day: 'numeric', month: 'short' }) + ' – ' + last.toLocaleDateString(lang, { day: 'numeric', month: 'short' });
                    },
                    get eligiblePros() {
                        return this.form.serviceId ? bk().professionalsForService(Number(this.form.serviceId)) : bk().professionals;
                    },
                    get valid() {
                        return this.form.serviceId && this.form.professionalId && this.form.clientId && this.form.time;
                    },

                    advance(n) {
                        const d = new Date(this.cursor);
                        d.setDate(d.getDate() + (this.view === 'day' ? n : n * 7));
                        this.cursor = d;
                    },
                    blockClass(a) {
                        if (a.status === 'cancelado') return 'border-error-400 bg-error-50 opacity-60 dark:bg-error-500/10';
                        if (a.status === 'concluido') return 'border-success-400 bg-success-50 dark:bg-success-500/10';
                        if (a.status === 'confirmado') return 'border-brand-500 bg-brand-50 dark:bg-brand-500/10';
                        return 'border-warning-400 bg-warning-50 dark:bg-warning-500/10';
                    },
                    renderBlock(a) {
                        const svc = bk().serviceById(a.serviceId);
                        const pro = bk().professionalById(a.professionalId);
                        const client = bk().clientById(a.clientId);
                        const cls = this.blockClass(a);
                        return `<button type="button" class="w-full rounded-lg border-l-4 p-2.5 text-left text-xs transition hover:shadow-theme-sm ${cls}">
                            <p class="font-semibold text-heading">${H.formatTime(a.datetime)} · ${svc?.name || ''}</p>
                            <p class="mt-0.5 truncate text-muted">${client?.name || ''} — ${pro?.name || ''}</p></button>`;
                    },
                    blockId(a) { return a; },

                    openCreate(date) {
                        this.editing = null;
                        this.form = { serviceId: '', professionalId: '', clientId: '', date: date || this.dayKey, time: '09:00', status: 'pendente', notes: '' };
                        this.modalOpen = true;
                    },
                    openEdit(a) {
                        this.editing = a;
                        const d = new Date(a.datetime);
                        this.form = {
                            serviceId: a.serviceId, professionalId: a.professionalId, clientId: a.clientId,
                            date: H.ymd(d),
                            time: String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0'),
                            status: a.status, notes: a.notes || '',
                        };
                        this.modalOpen = true;
                    },
                    setStatus(id, status) {
                        bk().setStatus(id, status);
                        Alpine.store('ui').notifySuccess(window.I18n.t('agenda.statusUpdated'));
                    },
                    save() {
                        if (!this.valid) return;
                        const svc = bk().serviceById(Number(this.form.serviceId));
                        const [h, mm] = this.form.time.split(':').map(Number);
                        const dt = new Date(this.form.date);
                        dt.setHours(h, mm, 0, 0);
                        const payload = {
                            serviceId: Number(this.form.serviceId),
                            professionalId: Number(this.form.professionalId),
                            clientId: Number(this.form.clientId),
                            datetime: dt.toISOString(),
                            duration: svc.duration, price: svc.price,
                            status: this.form.status, notes: this.form.notes,
                        };
                        if (this.editing) {
                            bk().updateAppointment(this.editing.id, payload);
                            Alpine.store('ui').notifySuccess(window.I18n.t('agenda.updated'));
                        } else {
                            bk().createAppointment(payload);
                            Alpine.store('ui').notifySuccess(window.I18n.t('agenda.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
