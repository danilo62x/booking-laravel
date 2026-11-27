<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="servicesAdmin()">
        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('servicesAdmin.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('servicesAdmin.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('servicesAdmin.new')"></span>
            </button>
        </div>

        {{-- Filter --}}
        <div class="mb-4 flex flex-wrap gap-3">
            <select x-model="category" class="surface-card h-10 rounded-lg border border-themed px-3 text-sm text-body focus-ring">
                <option value="" x-text="$t('servicesAdmin.title') + ' — ' + $t('common.all')"></option>
                <template x-for="c in window.bkHelpers.CATEGORIES" :key="c">
                    <option :value="c" x-text="$t('categories.' + c)"></option>
                </template>
            </select>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wide text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('servicesAdmin.columns.service')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('servicesAdmin.columns.category')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('servicesAdmin.columns.duration')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('servicesAdmin.columns.price')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('servicesAdmin.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="s in rows" :key="s.id">
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="s.photo" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover" />
                                        <p class="font-medium text-heading" x-text="s.name"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="$t('categories.' + s.category)"></span>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="s.duration + ' ' + $t('common.minutes')"></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(s.price)"></td>
                                <td class="px-5 py-3">
                                    <button type="button" @click="toggle(s)" role="switch" :aria-checked="s.active"
                                        class="relative inline-flex h-5 w-9 items-center rounded-full transition" :class="s.active ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="s.active ? 'translate-x-4' : 'translate-x-0.5'"></span>
                                    </button>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex justify-end gap-1">
                                        <button type="button" @click="openEdit(s)" :aria-label="$t('common.edit')"
                                            class="rounded-md p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800"><x-icon name="edit" :size="16" /></button>
                                        <button type="button" @click="remove(s)" :aria-label="$t('common.delete')"
                                            class="rounded-md p-1.5 text-muted hover:bg-error-50 hover:text-error-600 dark:hover:bg-error-500/10"><x-icon name="trash" :size="16" /></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template x-if="rows.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm"
            @click.self="modalOpen = false" @keydown.escape.window="modalOpen = false">
            <div class="surface-card relative w-full max-w-md overflow-hidden rounded-2xl border shadow-theme-xl">
                <header class="flex items-center justify-between border-b border-themed px-5 py-4">
                    <h3 class="text-base font-semibold text-heading" x-text="editing ? $t('servicesAdmin.editTitle') : $t('servicesAdmin.newTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </header>
                <div class="px-5 py-5">
                    <form class="space-y-4" @submit.prevent="save()">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.name')"></label>
                            <input x-model="form.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            <p x-show="errors.name" x-text="errors.name" class="mt-1 text-xs text-error-500"></p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.category')"></label>
                                <select x-model="form.category" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring">
                                    <template x-for="c in window.bkHelpers.CATEGORIES" :key="c">
                                        <option :value="c" x-text="$t('categories.' + c)"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.duration')"></label>
                                <input type="number" x-model.number="form.duration" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.price')"></label>
                                <input type="number" x-model.number="form.price" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('servicesAdmin.fields.description')"></label>
                            <textarea x-model="form.description" rows="3" class="w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body focus-ring"></textarea>
                        </div>
                        <label class="flex items-center gap-2 text-sm text-body">
                            <input type="checkbox" x-model="form.active" class="h-4 w-4 rounded border-themed accent-brand-500" />
                            <span x-text="$t('servicesAdmin.fields.active')"></span>
                        </label>
                        <div class="flex justify-end gap-2 border-t border-themed pt-4">
                            <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                            <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function servicesAdmin() {
                const bk = () => Alpine.store('bk');
                const ui = () => Alpine.store('ui');
                return {
                    category: '',
                    modalOpen: false,
                    editing: null,
                    errors: {},
                    form: { name: '', category: 'cabelo', duration: 30, price: 0, description: '', active: true },

                    get rows() {
                        return this.category ? bk().services.filter((s) => s.category === this.category) : bk().services;
                    },
                    toggle(s) {
                        bk().toggleServiceActive(s.id);
                        ui().notifySuccess(window.I18n.t(s.active ? 'servicesAdmin.activated' : 'servicesAdmin.deactivated'));
                    },
                    remove(s) {
                        bk().removeService(s.id);
                        ui().notifySuccess(window.I18n.t('servicesAdmin.removed'));
                    },
                    openCreate() {
                        this.editing = null;
                        this.errors = {};
                        this.form = { name: '', category: 'cabelo', duration: 30, price: 0, description: '', active: true };
                        this.modalOpen = true;
                    },
                    openEdit(s) {
                        this.editing = s;
                        this.errors = {};
                        this.form = { name: s.name, category: s.category, duration: s.duration, price: s.price, description: s.description, active: s.active };
                        this.modalOpen = true;
                    },
                    save() {
                        this.errors = {};
                        if (!this.form.name) this.errors.name = window.I18n.t('servicesAdmin.errors.name');
                        if (!(this.form.duration >= 5)) this.errors.duration = window.I18n.t('servicesAdmin.errors.duration');
                        if (!(this.form.price >= 0)) this.errors.price = window.I18n.t('servicesAdmin.errors.price');
                        if (Object.keys(this.errors).length) return;
                        const payload = {
                            name: this.form.name, category: this.form.category,
                            duration: Number(this.form.duration), price: Number(this.form.price),
                            description: this.form.description, active: this.form.active,
                            professionalIds: this.editing?.professionalIds ?? [],
                        };
                        if (this.editing) {
                            bk().updateService(this.editing.id, payload);
                            ui().notifySuccess(window.I18n.t('servicesAdmin.updated'));
                        } else {
                            bk().addService(payload);
                            ui().notifySuccess(window.I18n.t('servicesAdmin.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
