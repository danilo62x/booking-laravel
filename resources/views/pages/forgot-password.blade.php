<x-layout.blank :pageTitle="$pageTitle ?? null">
    <x-ui.auth-shell titleKey="auth.forgotTitle" subtitleKey="auth.forgotSubtitle">
        <form class="space-y-5"
            x-data="{ sent: false }"
            @submit.prevent="sent = true; Alpine.store('ui').notifySuccess(window.I18n.t('auth.resetSent'))">
            <div>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                    <input type="email" required placeholder="seu@email.com"
                        class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                </div>
            </div>
            <button type="submit"
                class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring"
                x-text="$t('auth.sendLink')"></button>
            <p x-show="sent" x-cloak class="rounded-lg bg-success-50 px-4 py-2 text-center text-sm text-success-600 dark:bg-success-500/15 dark:text-success-500"
                x-text="$t('auth.resetSent')"></p>
        </form>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-data x-text="$t('auth.backToLogin')"></a>
        </x-slot:footer>
    </x-ui.auth-shell>
</x-layout.blank>
