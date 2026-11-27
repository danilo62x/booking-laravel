<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($stepKeys = [
        'booking.steps.service',
        'booking.steps.professional',
        'booking.steps.datetime',
        'booking.steps.details',
        'booking.steps.confirm',
    ])
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="bookingWizard()" x-init="init()">

        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('booking.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('booking.subtitle')"></p>
        </div>

        {{-- Step indicator --}}
        <div class="mb-8" x-show="step < 4">
            <ol class="flex w-full items-center">
                @foreach ($stepKeys as $i => $labelKey)
                    <li class="flex items-center {{ $i < count($stepKeys) - 1 ? 'flex-1' : '' }}">
                        <button type="button"
                            @click="if ({{ $i }} < step) setStep({{ $i }})"
                            :class="{{ $i }} < step ? 'cursor-pointer' : 'cursor-default'"
                            class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border text-sm font-semibold transition"
                                :class="{{ $i }} < step ? 'border-brand-500 bg-brand-500 text-white' : ({{ $i }} === step ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-themed text-muted')">
                                <template x-if="{{ $i }} < step"><x-icon name="check" :size="16" :strokeWidth="2.5" /></template>
                                <template x-if="{{ $i }} >= step"><span>{{ $i + 1 }}</span></template>
                            </span>
                            <span class="hidden text-sm font-medium sm:block"
                                :class="{{ $i }} === step ? 'text-heading' : ({{ $i }} < step ? 'text-body' : 'text-muted')"
                                x-text="$t('{{ $labelKey }}')"></span>
                        </button>
                        @if ($i < count($stepKeys) - 1)
                            <span class="mx-3 h-px flex-1" :class="{{ $i }} < step ? 'bg-brand-500' : 'bg-[color:var(--tx-border)]'"></span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            {{-- Main step content --}}
            <div class="min-w-0">
                {{-- Step 0 — service --}}
                <div x-show="step === 0">
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('booking.chooseService')"></h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <template x-for="s in activeServices" :key="s.id">
                            <button type="button" @click="setService(s.id); next()"
                                class="surface-card flex items-center gap-4 rounded-2xl border p-4 text-left transition hover:border-brand-300"
                                :class="serviceId === s.id ? 'border-brand-500 ring-1 ring-brand-500' : ''">
                                <img :src="s.photo" alt="" class="h-16 w-16 shrink-0 rounded-xl object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-heading" x-text="s.name"></p>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-xs text-muted">
                                        <x-icon name="clock" :size="13" /> <span x-text="s.duration"></span> <span x-text="$t('common.minutes')"></span>
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$currency(s.price)"></p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Step 1 — professional --}}
                <div x-show="step === 1">
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('booking.chooseProfessional')"></h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <button type="button" @click="setProfessional(null)"
                            class="surface-card flex items-center gap-4 rounded-2xl border p-4 text-left transition hover:border-brand-300"
                            :class="professionalId === null ? 'border-brand-500 ring-1 ring-brand-500' : ''">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon name="users" :size="24" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-heading" x-text="$t('booking.anyProfessional')"></p>
                                <p class="text-sm text-muted" x-text="$t('booking.anyProfessionalDesc')"></p>
                            </div>
                        </button>
                        <template x-for="p in eligiblePros" :key="p.id">
                            <button type="button" @click="setProfessional(p.id)"
                                class="surface-card flex w-full items-center gap-4 rounded-2xl border p-4 text-left transition hover:border-brand-300"
                                :class="professionalId === p.id ? 'border-brand-500 ring-1 ring-brand-500' : ''">
                                <img :src="p.avatar" :alt="p.name" class="h-14 w-14 shrink-0 rounded-full object-cover" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-heading" x-text="p.name"></p>
                                    <p class="truncate text-sm text-muted" x-text="$t('specialties.' + p.specialty)"></p>
                                    <div class="mt-1 flex items-center gap-1 text-sm text-warning-500">
                                        <x-icon name="star" :size="14" />
                                        <span class="font-medium text-heading" x-text="p.rating.toFixed(1)"></span>
                                    </div>
                                </div>
                                <template x-if="professionalId === p.id">
                                    <span class="ml-auto flex h-6 w-6 items-center justify-center rounded-full bg-brand-500 text-white">
                                        <x-icon name="check" :size="14" :strokeWidth="2.5" />
                                    </span>
                                </template>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Step 2 — date & time --}}
                <div x-show="step === 2" class="grid gap-6 md:grid-cols-2">
                    <div class="surface-card rounded-2xl border p-5">
                        <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('booking.chooseDate')"></h2>
                        {{-- Calendar --}}
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <h4 class="text-sm font-semibold text-heading" x-text="monthLabel"></h4>
                                <div class="flex gap-1">
                                    <button type="button" @click="prevMonth()" :aria-label="$t('calendar.prevMonth')"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                        <x-icon name="chevron-left" :size="16" />
                                    </button>
                                    <button type="button" @click="nextMonth()" :aria-label="$t('calendar.nextMonth')"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                        <x-icon name="chevron-right" :size="16" />
                                    </button>
                                </div>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-muted">
                                <template x-for="(w, wi) in $tArray('calendar.weekdays')" :key="wi">
                                    <div class="py-1" x-text="w"></div>
                                </template>
                            </div>
                            <div class="mt-1 grid grid-cols-7 gap-1">
                                <template x-for="(cell, ci) in calendarCells" :key="ci">
                                    <div class="aspect-square">
                                        <button x-show="cell !== null" type="button" :disabled="cell !== null && isPast(cell)" @click="selectDay(cell)"
                                            class="relative flex h-full w-full flex-col items-center justify-center rounded-lg border text-sm transition"
                                            :class="cell !== null && dayKey(cell) === date
                                                ? 'border-brand-500 bg-brand-500 text-white'
                                                : (cell !== null && isPast(cell)
                                                    ? 'cursor-not-allowed border-transparent text-gray-300 dark:text-gray-700'
                                                    : 'border-transparent hover:border-brand-300 ' + (cell !== null && dayKey(cell) === todayKey ? 'font-bold text-brand-600 dark:text-brand-400' : 'text-body'))">
                                            <span x-text="cell"></span>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="surface-card rounded-2xl border p-5">
                        <h2 class="mb-4 text-lg font-semibold text-heading" x-text="$t('booking.chooseTime')"></h2>
                        <template x-if="!date">
                            <p class="py-10 text-center text-sm text-muted" x-text="$t('booking.selectDateFirst')"></p>
                        </template>
                        <template x-if="date && slots.length === 0">
                            <x-bk.empty-state icon="clock" titleKey="booking.noSlots" descKey="booking.noSlotsDesc" />
                        </template>
                        <template x-if="date && slots.length > 0 && availableSlots.length === 0">
                            <x-bk.empty-state icon="clock" titleKey="booking.fullDay" descKey="booking.fullDayDesc" />
                        </template>
                        <template x-if="date && slots.length > 0 && availableSlots.length > 0">
                            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                                <template x-for="slot in slots" :key="slot.label">
                                    <button type="button" :disabled="!slot.available" @click="setTime(slot.label)"
                                        class="h-10 rounded-lg border text-sm font-medium transition"
                                        :class="time === slot.label
                                            ? 'border-brand-500 bg-brand-500 text-white'
                                            : (slot.available
                                                ? 'border-themed text-body hover:border-brand-300 hover:text-brand-600'
                                                : 'cursor-not-allowed border-transparent text-gray-300 line-through dark:text-gray-700')"
                                        x-text="slot.label"></button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Step 3 — details --}}
                <div x-show="step === 3" class="surface-card max-w-xl rounded-2xl border p-6">
                    <h2 class="mb-5 text-lg font-semibold text-heading" x-text="$t('booking.yourDetails')"></h2>
                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('booking.name')"></label>
                            <input x-model="contact.name" @input="syncContact()" placeholder="João Silva"
                                class="surface-card h-11 w-full rounded-lg border border-themed px-3.5 text-sm text-body focus-ring placeholder:text-muted" />
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('booking.email')"></label>
                                <input type="email" x-model="contact.email" @input="syncContact()" placeholder="joao@email.com"
                                    class="surface-card h-11 w-full rounded-lg border border-themed px-3.5 text-sm text-body focus-ring placeholder:text-muted" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('booking.phone')"></label>
                                <input x-model="contact.phone" @input="syncContact()" placeholder="+55 11 90000-0000"
                                    class="surface-card h-11 w-full rounded-lg border border-themed px-3.5 text-sm text-body focus-ring placeholder:text-muted" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('booking.notes')"></label>
                            <textarea x-model="contact.notes" @input="syncContact()" rows="3" :placeholder="$t('booking.notesPlaceholder')"
                                class="surface-card w-full rounded-lg border border-themed px-3.5 py-2.5 text-sm text-body focus-ring placeholder:text-muted"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Step 4 — success --}}
                <div x-show="step === 4" class="surface-card mx-auto max-w-lg rounded-2xl border p-8 text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-success-500 dark:bg-success-500/15">
                        <x-icon name="check-circle" :size="32" />
                    </span>
                    <h2 class="mt-5 text-xl font-bold text-heading" x-text="$t('booking.successTitle')"></h2>
                    <p class="mt-2 text-sm text-muted" x-text="$t('booking.successDesc')"></p>

                    <div class="mt-6 rounded-xl border border-themed p-4 text-left text-sm">
                        <div class="flex items-center justify-between gap-3 py-1">
                            <span class="text-muted" x-text="$t('booking.summaryService')"></span>
                            <span class="text-right font-medium text-heading" x-text="service?.name || $t('booking.notSelected')"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1">
                            <span class="text-muted" x-text="$t('booking.summaryProfessional')"></span>
                            <span class="text-right font-medium text-heading" x-text="effectivePro?.name || $t('booking.notSelected')"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1">
                            <span class="text-muted" x-text="$t('booking.summaryDate')"></span>
                            <span class="text-right font-medium text-heading" x-text="date ? $date(date) : $t('booking.notSelected')"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1">
                            <span class="text-muted" x-text="$t('booking.summaryTime')"></span>
                            <span class="text-right font-medium text-heading" x-text="time || $t('booking.notSelected')"></span>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('my-bookings') }}"
                            class="flex h-11 flex-1 items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600"
                            x-text="$t('booking.viewMyBookings')"></a>
                        <button type="button" @click="reset()"
                            class="flex h-11 flex-1 items-center justify-center rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                            x-text="$t('booking.bookAnother')"></button>
                    </div>
                </div>

                {{-- Navigation buttons --}}
                <div x-show="step < 4" class="mt-8 flex items-center justify-between">
                    <button type="button" @click="back()" :disabled="step === 0"
                        class="flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 disabled:opacity-40 dark:hover:bg-gray-800">
                        <x-icon name="arrow-left" :size="16" /> <span x-text="$t('common.back')"></span>
                    </button>
                    <button type="button" x-show="step === 3" @click="confirm()" :disabled="!canNext"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                        <x-icon name="check" :size="16" /> <span x-text="$t('booking.confirmButton')"></span>
                    </button>
                    <button type="button" x-show="step !== 3" @click="next()" :disabled="!canNext"
                        class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-40">
                        <span x-text="$t('common.continue')"></span> <x-icon name="arrow-right" :size="16" />
                    </button>
                </div>
            </div>

            {{-- Sidebar summary --}}
            <aside x-show="step < 4" class="lg:sticky lg:top-24 lg:h-fit">
                <div class="surface-card rounded-2xl border p-5">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('booking.summary')"></h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted" x-text="$t('booking.summaryService')"></dt>
                            <dd class="text-right font-medium" :class="service ? 'text-heading' : 'text-muted'" x-text="service?.name || $t('booking.notSelected')"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted" x-text="$t('booking.summaryProfessional')"></dt>
                            <dd class="text-right font-medium" :class="(professionalId === null && step >= 1) || effectivePro ? 'text-heading' : 'text-muted'"
                                x-text="(professionalId === null && step >= 1) ? $t('booking.anyProfessional') : (effectivePro?.name || $t('booking.notSelected'))"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted" x-text="$t('booking.summaryDate')"></dt>
                            <dd class="text-right font-medium" :class="date ? 'text-heading' : 'text-muted'" x-text="date ? $date(date) : $t('booking.notSelected')"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-muted" x-text="$t('booking.summaryTime')"></dt>
                            <dd class="text-right font-medium" :class="time ? 'text-heading' : 'text-muted'" x-text="time || $t('booking.notSelected')"></dd>
                        </div>
                        <template x-if="service">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-muted" x-text="$t('booking.summaryDuration')"></dt>
                                <dd class="text-right font-medium text-heading" x-text="service.duration + ' ' + $t('common.minutes')"></dd>
                            </div>
                        </template>
                    </dl>
                    <template x-if="service">
                        <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                            <span class="text-sm font-medium text-heading" x-text="$t('booking.summaryTotal')"></span>
                            <span class="text-lg font-bold text-brand-600 dark:text-brand-400" x-text="$currency(service.price)"></span>
                        </div>
                    </template>
                    <template x-if="effectivePro">
                        <div class="mt-4 flex items-center gap-2 border-t border-themed pt-4">
                            <img :src="effectivePro.avatar" :alt="effectivePro.name" class="h-9 w-9 rounded-full object-cover" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-heading" x-text="effectivePro.name"></p>
                                <p class="truncate text-xs text-muted" x-text="$t('specialties.' + effectivePro.specialty)"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            function bookingWizard() {
                const bk = () => Alpine.store('bk');
                const bookingStore = () => Alpine.store('booking');
                const H = window.bkHelpers;
                return {
                    cursorYear: 0,
                    cursorMonth: 0,
                    contact: { name: '', email: '', phone: '', notes: '' },

                    init() {
                        const now = new Date();
                        const base = bookingStore().date ? new Date(bookingStore().date) : now;
                        this.cursorYear = base.getFullYear();
                        this.cursorMonth = base.getMonth();
                        this.contact = { ...bookingStore().contact };
                        // Deep-link: /agendar?servico=<slug> preselects the service.
                        const params = new URLSearchParams(window.location.search);
                        const slug = params.get('servico');
                        if (slug) {
                            const svc = bk().serviceBySlug(slug);
                            if (svc && svc.id !== bookingStore().serviceId) {
                                bookingStore().setService(svc.id);
                                bookingStore().setStep(1);
                            }
                        }
                    },

                    // ── booking store proxies ──
                    get step() { return bookingStore().step; },
                    get serviceId() { return bookingStore().serviceId; },
                    get professionalId() { return bookingStore().professionalId; },
                    get date() { return bookingStore().date; },
                    get time() { return bookingStore().time; },
                    setStep(s) { bookingStore().setStep(s); },
                    next() { bookingStore().next(); },
                    back() { bookingStore().back(); },
                    setService(id) { bookingStore().setService(id); },
                    setProfessional(id) { bookingStore().setProfessional(id); },
                    setTime(t) { bookingStore().setTime(t); },
                    syncContact() { bookingStore().setContact({ ...this.contact }); },

                    // ── derived data ──
                    get activeServices() { return bk().services.filter((s) => s.active); },
                    get service() { return bk().serviceById(this.serviceId); },
                    get eligiblePros() {
                        return this.service ? bk().professionalsForService(this.service.id) : [];
                    },
                    get effectivePro() {
                        if (this.professionalId != null) return bk().professionalById(this.professionalId);
                        return this.eligiblePros[0] || null;
                    },
                    get slots() {
                        if (!this.service || !this.effectivePro || !this.date) return [];
                        return H.generateSlots(this.effectivePro, this.service, this.date, bk().appointments);
                    },
                    get availableSlots() { return this.slots.filter((s) => s.available); },
                    get canNext() {
                        if (this.step === 0) return this.serviceId != null;
                        if (this.step === 1) return true;
                        if (this.step === 2) return this.date != null && this.time != null;
                        if (this.step === 3) return this.contact.name && /.+@.+\..+/.test(this.contact.email) && this.contact.phone;
                        return true;
                    },

                    // ── calendar ──
                    get todayKey() { return H.ymd(new Date()); },
                    get monthLabel() {
                        return new Date(this.cursorYear, this.cursorMonth, 1)
                            .toLocaleDateString(window.I18n.lang, { month: 'long', year: 'numeric' });
                    },
                    get calendarCells() {
                        const firstDay = new Date(this.cursorYear, this.cursorMonth, 1).getDay();
                        const daysInMonth = new Date(this.cursorYear, this.cursorMonth + 1, 0).getDate();
                        const cells = [];
                        for (let i = 0; i < firstDay; i++) cells.push(null);
                        for (let d = 1; d <= daysInMonth; d++) cells.push(d);
                        return cells;
                    },
                    dayKey(d) { return H.ymd(new Date(this.cursorYear, this.cursorMonth, d)); },
                    isPast(d) { return this.dayKey(d) < this.todayKey; },
                    selectDay(d) {
                        if (this.isPast(d)) return;
                        bookingStore().setDate(this.dayKey(d));
                    },
                    prevMonth() {
                        const c = new Date(this.cursorYear, this.cursorMonth - 1, 1);
                        this.cursorYear = c.getFullYear();
                        this.cursorMonth = c.getMonth();
                    },
                    nextMonth() {
                        const c = new Date(this.cursorYear, this.cursorMonth + 1, 1);
                        this.cursorYear = c.getFullYear();
                        this.cursorMonth = c.getMonth();
                    },

                    // ── actions ──
                    confirm() {
                        if (!this.canNext) return;
                        const service = this.service;
                        const pro = this.effectivePro;
                        if (!service || !pro || !this.date || !this.time) return;
                        const client = bk().addClient({
                            name: this.contact.name, email: this.contact.email,
                            phone: this.contact.phone, notes: this.contact.notes,
                        });
                        const [h, m] = this.time.split(':').map(Number);
                        const dt = new Date(this.date);
                        dt.setHours(h, m, 0, 0);
                        bk().createAppointment({
                            serviceId: service.id,
                            professionalId: pro.id,
                            clientId: client.id,
                            datetime: dt.toISOString(),
                            duration: service.duration,
                            price: service.price,
                            status: 'pendente',
                            notes: this.contact.notes,
                        });
                        Alpine.store('ui').notifySuccess(window.I18n.t('booking.created'));
                        this.next();
                    },
                    reset() {
                        bookingStore().reset();
                        this.contact = { name: '', email: '', phone: '', notes: '' };
                        const now = new Date();
                        this.cursorYear = now.getFullYear();
                        this.cursorMonth = now.getMonth();
                    },
                };
            }
        </script>
    @endpush
</x-layout.marketing>
