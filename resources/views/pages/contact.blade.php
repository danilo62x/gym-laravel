<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8"
        x-data="{ form: { name: '', email: '', phone: '', message: '' },
            submit() { $store.ui.notifySuccess($t('contact.sent')); this.form = { name: '', email: '', phone: '', message: '' }; } }">
        <div class="text-center">
            <h1 class="text-title-sm font-bold text-heading sm:text-title-md" x-text="$t('contact.title')"></h1>
            <p class="mx-auto mt-3 max-w-xl text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
            <form @submit.prevent="submit()" class="space-y-4 rounded-2xl border border-themed p-6 shadow-theme-sm surface-card">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                        <input required x-model="form.name" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card placeholder:text-muted" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.phone')"></label>
                        <input x-model="form.phone" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card placeholder:text-muted" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.email')"></label>
                    <input required type="email" x-model="form.email" class="h-11 w-full rounded-lg border border-themed bg-card-bg px-3.5 text-sm text-body focus-ring surface-card placeholder:text-muted" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                    <textarea required rows="5" x-model="form.message" class="w-full rounded-lg border border-themed bg-card-bg px-3.5 py-2.5 text-sm text-body focus-ring surface-card placeholder:text-muted"></textarea>
                </div>
                <button type="submit" class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="mail" :size="18" /> <span x-text="$t('contact.send')"></span>
                </button>
            </form>

            <div class="space-y-6">
                <div class="rounded-2xl border border-themed p-6 shadow-theme-sm surface-card">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('contact.infoTitle')"></h2>
                    <ul class="mt-4 space-y-4">
                        <li class="flex items-center gap-3 text-sm text-body">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="map-pin" :size="18" /></span>
                            <span x-text="$t('landing.hours.address')"></span>
                        </li>
                        <li class="flex items-center gap-3 text-sm text-body">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="phone" :size="18" /></span>
                            <span x-text="$t('landing.hours.phone')"></span>
                        </li>
                        <li class="flex items-center gap-3 text-sm text-body">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="clock" :size="18" /></span>
                            <span x-text="$t('landing.hours.weekdays') + ': ' + $t('landing.hours.weekdaysHours')"></span>
                        </li>
                    </ul>
                </div>
                <div class="overflow-hidden rounded-2xl border border-themed shadow-theme-sm">
                    <img src="https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=720&h=360&fit=crop&q=70&auto=format" alt="" class="h-56 w-full object-cover" />
                </div>
            </div>
        </div>
    </div>
</x-layout.marketing>
