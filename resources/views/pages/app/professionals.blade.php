<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="professionalsAdmin()">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('professionals.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('professionals.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('professionals.new')"></span>
            </button>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('professionals.columns.professional')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('professionals.columns.specialty')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('professionals.columns.services')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('professionals.columns.rating')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('professionals.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="p in $store.bk.professionals" :key="p.id">
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="p.avatar" :alt="p.name" class="h-9 w-9 rounded-full object-cover" />
                                        <p class="font-medium text-heading" x-text="p.name"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('specialties.' + p.specialty)"></td>
                                <td class="px-5 py-3 text-muted" x-text="$t('professionals.servicesCount', { count: p.serviceIds.length })"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1 text-warning-500">
                                        <x-icon name="star" :size="14" /> <span class="font-medium text-heading" x-text="p.rating.toFixed(1)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <button type="button" @click="toggle(p)" role="switch" :aria-checked="p.active"
                                        class="relative inline-flex h-5 w-9 items-center rounded-full transition" :class="p.active ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="p.active ? 'translate-x-4' : 'translate-x-0.5'"></span>
                                    </button>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end">
                                        <button type="button" @click="openEdit(p)" :aria-label="$t('common.edit')"
                                            class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div class="surface-card relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border shadow-theme-xl">
                <header class="sticky top-0 flex items-center justify-between border-b border-themed surface-card px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('professionals.editTitle') : $t('professionals.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="px-5 py-5">
                    <div class="space-y-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionals.fields.name')"></label>
                                <input x-model="form.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionals.fields.specialty')"></label>
                                <select x-model="form.specialty" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                    <template x-for="s in specialties" :key="s">
                                        <option :value="s" x-text="$t('specialties.' + s)"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('professionals.fields.bio')"></label>
                            <textarea x-model="form.bio" rows="2" class="w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body focus-ring"></textarea>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('professionals.fields.services')"></label>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="s in $store.bk.services" :key="s.id">
                                    <button type="button" @click="toggleService(s.id)"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-medium transition"
                                        :class="form.serviceIds.includes(s.id) ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'border-themed text-body hover:border-brand-300'"
                                        x-text="s.name"></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-heading" x-text="$t('professionals.fields.schedule')"></label>
                            <p class="mb-3 text-xs text-muted" x-text="$t('professionals.scheduleHint')"></p>
                            <div class="space-y-2">
                                <template x-for="day in weekOrder" :key="day">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 text-sm font-medium text-body" x-text="$tArray('calendar.weekdays')[day]"></span>
                                        <template x-if="form.schedule[day]">
                                            <div class="flex items-center gap-2">
                                                <select :value="form.schedule[day][0]" @change="setDay(day, 0, Number($event.target.value))"
                                                    class="h-9 rounded-lg border border-themed bg-transparent px-2 text-sm text-body focus-ring">
                                                    <template x-for="h in startHours" :key="h"><option :value="h" x-text="String(h).padStart(2,'0') + ':00'"></option></template>
                                                </select>
                                                <span class="text-muted">—</span>
                                                <select :value="form.schedule[day][1]" @change="setDay(day, 1, Number($event.target.value))"
                                                    class="h-9 rounded-lg border border-themed bg-transparent px-2 text-sm text-body focus-ring">
                                                    <template x-for="h in endHours" :key="h"><option :value="h" x-text="String(h).padStart(2,'0') + ':00'"></option></template>
                                                </select>
                                            </div>
                                        </template>
                                        <template x-if="!form.schedule[day]">
                                            <span class="text-sm text-muted" x-text="$t('professionals.dayOff')"></span>
                                        </template>
                                        <button type="button" @click="toggleDayOff(day)"
                                            class="ml-auto rounded-md border border-themed px-2.5 py-1 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800"
                                            x-text="form.schedule[day] ? $t('professionals.dayOff') : $t('common.active')"></button>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <label class="flex cursor-pointer items-center gap-2 text-sm text-body">
                            <input type="checkbox" x-model="form.active" class="h-4 w-4 rounded border-themed accent-brand-500" />
                            <span x-text="$t('professionals.fields.active')"></span>
                        </label>
                    </div>
                </div>
                <footer class="sticky bottom-0 flex items-center justify-end gap-2 border-t border-themed surface-card px-5 py-3">
                    <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="save()" :disabled="!form.name.trim()" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600 disabled:opacity-40" x-text="$t('common.save')"></button>
                </footer>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function professionalsAdmin() {
                const bk = () => Alpine.store('bk');
                const ui = () => Alpine.store('ui');
                const EMPTY_SCHEDULE = () => ({ 0: null, 1: [9, 18], 2: [9, 18], 3: [9, 18], 4: [9, 18], 5: [9, 18], 6: null });
                return {
                    modalOpen: false,
                    editing: null,
                    specialties: ['hairstylist', 'barber', 'colorist', 'esthetician', 'manicurist', 'therapist'],
                    weekOrder: [1, 2, 3, 4, 5, 6, 0],
                    startHours: Array.from({ length: 15 }, (_, i) => i + 6),
                    endHours: Array.from({ length: 15 }, (_, i) => i + 8),
                    form: { name: '', specialty: 'hairstylist', bio: '', active: true, serviceIds: [], schedule: EMPTY_SCHEDULE() },

                    toggle(p) {
                        bk().toggleProfessionalActive(p.id);
                        ui().notifySuccess(window.I18n.t(p.active ? 'professionals.activated' : 'professionals.deactivated'));
                    },
                    openCreate() {
                        this.editing = null;
                        this.form = { name: '', specialty: 'hairstylist', bio: '', active: true, serviceIds: [], schedule: EMPTY_SCHEDULE() };
                        this.modalOpen = true;
                    },
                    openEdit(p) {
                        this.editing = p;
                        this.form = {
                            name: p.name, specialty: p.specialty, bio: p.bio, active: p.active,
                            serviceIds: [...p.serviceIds], schedule: JSON.parse(JSON.stringify(p.schedule)),
                        };
                        this.modalOpen = true;
                    },
                    toggleService(id) {
                        const i = this.form.serviceIds.indexOf(id);
                        if (i === -1) this.form.serviceIds.push(id);
                        else this.form.serviceIds.splice(i, 1);
                    },
                    setDay(day, field, value) {
                        const w = this.form.schedule[day] || [9, 18];
                        this.form.schedule[day] = field === 0 ? [value, w[1]] : [w[0], value];
                    },
                    toggleDayOff(day) {
                        this.form.schedule[day] = this.form.schedule[day] ? null : [9, 18];
                    },
                    save() {
                        if (!this.form.name.trim()) return;
                        const payload = {
                            name: this.form.name,
                            avatar: this.editing?.avatar ?? `https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=120&h=120&fit=crop&q=70&auto=format`,
                            specialty: this.form.specialty, bio: this.form.bio,
                            rating: this.editing?.rating ?? 5.0,
                            serviceIds: this.form.serviceIds, schedule: this.form.schedule, active: this.form.active,
                        };
                        if (this.editing) {
                            bk().updateProfessional(this.editing.id, payload);
                            ui().notifySuccess(window.I18n.t('professionals.updated'));
                        } else {
                            bk().addProfessional(payload);
                            ui().notifySuccess(window.I18n.t('professionals.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
