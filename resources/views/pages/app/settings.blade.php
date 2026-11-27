<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex gap-1 border-b border-themed">
                @php($tabs = [
                    ['i' => 0, 'icon' => 'user', 'key' => 'profile'],
                    ['i' => 1, 'icon' => 'briefcase', 'key' => 'business'],
                    ['i' => 2, 'icon' => 'bell', 'key' => 'notifications'],
                ])
                @foreach ($tabs as $tabItem)
                    <button type="button" @click="tab = {{ $tabItem['i'] }}"
                        class="-mb-px flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $tabItem['i'] }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                        <x-icon name="{{ $tabItem['icon'] }}" :size="16" /> <span x-text="$t('settings.tabs.{{ $tabItem['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <form x-show="tab === 0" class="max-w-xl space-y-4" @submit.prevent="saveProfile()">
                <div class="flex items-center gap-4">
                    <img :src="$store.auth.user?.avatar || 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=120&h=120&fit=crop&q=70&auto=format'" alt="" class="h-14 w-14 rounded-full object-cover" />
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.profile.changePhoto')"></button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                        <input x-model="profile.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                        <input type="email" x-model="profile.email" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                        <input x-model="profile.role" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.phone')"></label>
                        <input x-model="profile.phone" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- Business --}}
            <form x-show="tab === 1" class="max-w-xl space-y-4" @submit.prevent="saveBusiness()">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.name')"></label>
                    <input x-model="business.name" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.address')"></label>
                    <input x-model="business.address" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.phone')"></label>
                    <input x-model="business.phone" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.openTime')"></label>
                        <input type="time" x-model="business.openTime" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.closeTime')"></label>
                        <input type="time" x-model="business.closeTime" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.business.slotInterval')"></label>
                        <input type="number" x-model.number="business.slotInterval" class="h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body focus-ring" />
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.business.save')"></button>
            </form>

            {{-- Notifications --}}
            <div x-show="tab === 2" class="max-w-xl">
                <template x-for="k in ['email', 'push', 'reminders', 'marketing']" :key="k">
                    <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.' + k)"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.' + k + 'Desc')"></p>
                        </div>
                        <button type="button" @click="notif[k] = !notif[k]" role="switch" :aria-checked="notif[k]"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="notif[k] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="notif[k] ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                </template>
                <button type="button" @click="$store.ui.notifySuccess(window.I18n.t('settings.notifications.saved'))"
                    class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                const auth = () => Alpine.store('auth');
                const ui = () => Alpine.store('ui');
                return {
                    tab: 0,
                    profile: { name: '', email: '', role: '', phone: '' },
                    business: { name: '', address: '', phone: '', openTime: '09:00', closeTime: '19:00', slotInterval: 30 },
                    notif: { email: true, push: false, reminders: true, marketing: false },

                    init() {
                        const u = auth().user || {};
                        this.profile = { name: u.name || '', email: u.email || '', role: u.role || '', phone: u.phone || '' };
                        this.business = {
                            name: u.business || '',
                            address: window.I18n.t('contact.addressValue'),
                            phone: window.I18n.t('contact.phoneValue'),
                            openTime: '09:00', closeTime: '19:00', slotInterval: 30,
                        };
                    },
                    saveProfile() {
                        auth().updateProfile({ ...this.profile });
                        ui().notifySuccess(window.I18n.t('settings.profile.saved'));
                    },
                    saveBusiness() {
                        auth().updateProfile({ business: this.business.name });
                        ui().notifySuccess(window.I18n.t('settings.business.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
