<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($mapImg = \App\Support\BkData::serviceImage('contact-map', 800, 400))
    @php($info = [
        ['icon' => 'map-pin', 'key' => 'address'],
        ['icon' => 'phone', 'key' => 'phone'],
        ['icon' => 'mail', 'key' => 'email'],
        ['icon' => 'clock', 'key' => 'hours'],
    ])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" x-data>
        <div class="text-center">
            <h1 class="text-2xl font-bold text-heading sm:text-3xl" x-text="$t('contact.title')"></h1>
            <p class="mt-2 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_1.2fr]">
            <div class="space-y-6">
                <div class="surface-card rounded-2xl border p-6">
                    <h2 class="text-lg font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                    <ul class="mt-5 space-y-4">
                        @foreach ($info as $i)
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
                    <img src="{{ $mapImg }}" alt="" class="h-56 w-full object-cover" />
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-6"
                x-data="{
                    form: { name: '', email: '', message: '' },
                    errors: {},
                    submit() {
                        this.errors = {};
                        if (!this.form.name) this.errors.name = window.I18n.t('contact.errors.name');
                        if (!/.+@.+\..+/.test(this.form.email)) this.errors.email = window.I18n.t('contact.errors.email');
                        if (!this.form.message) this.errors.message = window.I18n.t('contact.errors.message');
                        if (Object.keys(this.errors).length) return;
                        Alpine.store('ui').notifySuccess(window.I18n.t('contact.success'));
                        this.form = { name: '', email: '', message: '' };
                    },
                }">
                <h2 class="text-lg font-semibold text-heading" x-text="$t('contact.formTitle')"></h2>
                <form class="mt-5 space-y-4" @submit.prevent="submit()">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                        <input x-model="form.name" placeholder="João Silva"
                            class="surface-card h-11 w-full rounded-lg border border-themed px-3.5 text-sm text-body focus-ring placeholder:text-muted" />
                        <p x-show="errors.name" x-text="errors.name" class="mt-1 text-xs text-error-500"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                        <input type="email" x-model="form.email" placeholder="joao@email.com"
                            class="surface-card h-11 w-full rounded-lg border border-themed px-3.5 text-sm text-body focus-ring placeholder:text-muted" />
                        <p x-show="errors.email" x-text="errors.email" class="mt-1 text-xs text-error-500"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                        <textarea x-model="form.message" rows="5"
                            class="surface-card w-full rounded-lg border border-themed px-3.5 py-2.5 text-sm text-body focus-ring placeholder:text-muted"></textarea>
                        <p x-show="errors.message" x-text="errors.message" class="mt-1 text-xs text-error-500"></p>
                    </div>
                    <button type="submit"
                        class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="mail" :size="16" /> <span x-text="$t('contact.send')"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout.marketing>
