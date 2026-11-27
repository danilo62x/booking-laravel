<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8"
        x-data="{
            tab: 'upcoming',
            get myAppointments() {
                const email = Alpine.store('booking').contact.email;
                const appts = Alpine.store('bk').appointments;
                if (!email) return appts;
                const myIds = new Set(Alpine.store('bk').clients.filter((c) => c.email === email).map((c) => c.id));
                const scoped = appts.filter((a) => myIds.has(a.clientId));
                return scoped.length ? scoped : appts;
            },
            get upcoming() { return window.bkHelpers.upcomingAppointments(this.myAppointments); },
            get past() { return window.bkHelpers.pastAppointments(this.myAppointments); },
            get list() { return this.tab === 'upcoming' ? this.upcoming : this.past; },
            cancel(id) {
                Alpine.store('bk').setStatus(id, 'cancelado');
                Alpine.store('ui').notifySuccess(window.I18n.t('myBookings.canceled'));
            },
        }">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('myBookings.title')"></h1>
                <p class="mt-2 text-muted" x-text="$t('myBookings.subtitle')"></p>
            </div>
            <a href="{{ route('booking') }}"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('myBookings.bookNow')"></span>
            </a>
        </div>

        {{-- Tabs --}}
        <div class="mt-8 flex gap-1 border-b border-themed">
            <template x-for="key in ['upcoming', 'past']" :key="key">
                <button type="button" @click="tab = key"
                    class="-mb-px border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === key ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'"
                    x-text="$t('myBookings.' + key)"></button>
            </template>
        </div>

        <div class="mt-6 space-y-4">
            {{-- Empty states --}}
            <template x-if="list.length === 0 && tab === 'upcoming'">
                <div>
                    <x-bk.empty-state icon="calendar" titleKey="myBookings.emptyUpcoming" descKey="myBookings.emptyUpcomingDesc">
                        <x-slot:action>
                            <a href="{{ route('booking') }}" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white hover:bg-brand-600">
                                <x-icon name="plus" :size="16" /> <span x-text="$t('myBookings.bookNow')"></span>
                            </a>
                        </x-slot:action>
                    </x-bk.empty-state>
                </div>
            </template>
            <template x-if="list.length === 0 && tab === 'past'">
                <div>
                    <x-bk.empty-state icon="clock" titleKey="myBookings.emptyPast" />
                </div>
            </template>

            {{-- List --}}
            <template x-for="a in list" :key="a.id">
                <x-bk.appointment-card>
                    <template x-if="tab === 'upcoming' && a.status !== 'cancelado'">
                        <span class="contents">
                            <a href="{{ route('booking') }}" :title="$t('myBookings.rescheduleHint')"
                                class="flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="refresh-cw" :size="15" /> <span x-text="$t('myBookings.reschedule')"></span>
                            </a>
                            <button type="button" @click="cancel(a.id)"
                                class="flex h-9 items-center gap-1.5 rounded-lg border border-error-300 px-3 text-sm font-medium text-error-600 transition hover:bg-error-50 dark:hover:bg-error-500/10">
                                <x-icon name="x" :size="15" /> <span x-text="$t('myBookings.cancel')"></span>
                            </button>
                        </span>
                    </template>
                </x-bk.appointment-card>
            </template>
        </div>
    </div>
</x-layout.marketing>
