<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="settingsPage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        <div class="surface-card max-w-3xl rounded-2xl border p-5 md:p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex gap-1 border-b border-themed">
                <template x-for="(tb, i) in [['settings.tabProfile','user'],['settings.tabGym','dumbbell'],['settings.tabNotifications','bell']]" :key="i">
                    <button type="button" @click="tab = i"
                        class="flex items-center gap-1.5 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === i ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                        <span x-text="$t(tb[0])"></span>
                    </button>
                </template>
            </div>

            {{-- Profile --}}
            <div x-show="tab === 0" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                        <input x-model="profile.name" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                        <input type="email" x-model="profile.email" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                        <input x-model="profile.role" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.phone')"></label>
                        <input x-model="profile.phone" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                </div>
                <div class="flex justify-end border-t border-themed pt-4">
                    <button type="button" @click="$store.auth.updateProfile({ name: profile.name, email: profile.email, role: profile.role }); $store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>

            {{-- Gym --}}
            <div x-show="tab === 1" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.gym.name')"></label>
                        <input x-model="gym.name" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.gym.phone')"></label>
                        <input x-model="gym.phone" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.gym.address')"></label>
                        <input x-model="gym.address" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.gym.openHours')"></label>
                        <input x-model="gym.openHours" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card" />
                    </div>
                </div>
                <div class="flex justify-end border-t border-themed pt-4">
                    <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 2" class="space-y-1">
                <template x-for="k in ['newStudent','payments','classFull','marketing']" :key="k">
                    <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.' + k)"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.' + k + 'Desc')"></p>
                        </div>
                        <button type="button" role="switch" :aria-checked="notifs[k]"
                            @click="notifs[k] = !notifs[k]; $store.ui.notifySuccess($t('settings.saved'))"
                            class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors"
                            :class="notifs[k] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform" :class="notifs[k] ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    profile: {
                        name: $store.auth.user?.name ?? '',
                        email: $store.auth.user?.email ?? '',
                        role: $store.auth.user?.role ?? '',
                        phone: '(11) 99999-0000',
                    },
                    gym: {
                        name: $store.auth.user?.gym || 'Iron Fit Academia',
                        address: 'Av. Paulista, 1000 — São Paulo, SP',
                        phone: '(11) 4002-8922',
                        openHours: '05h30 — 23h00',
                    },
                    notifs: { newStudent: true, payments: true, classFull: false, marketing: false },
                };
            }
        </script>
    @endpush
</x-layout.app>
