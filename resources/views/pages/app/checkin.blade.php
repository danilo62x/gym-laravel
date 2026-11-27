<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="checkinPage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('checkin.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('checkin.subtitle')"></p>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            {{-- Search & register --}}
            <div class="lg:col-span-2">
                <div class="surface-card rounded-2xl border p-5">
                    <div class="mb-4 flex flex-wrap items-center gap-3">
                        <div class="relative w-full max-w-xs">
                            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
                            <input x-model="query" :placeholder="$t('checkin.searchPlaceholder')"
                                class="focus-ring h-10 w-full rounded-lg border border-themed bg-card-bg py-2 pr-3 pl-9 text-sm text-body surface-card" />
                        </div>
                    </div>
                    <p class="mb-4 flex items-center gap-2 text-xs text-muted">
                        <x-icon name="qr-code" :size="15" /> <span x-text="$t('checkin.scanHint')"></span>
                    </p>

                    <template x-if="query.trim() === ''">
                        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-themed py-12 text-center">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="scan" :size="24" /></span>
                            <p class="mt-3 text-sm font-medium text-heading" x-text="$t('checkin.title')"></p>
                            <p class="mt-1 max-w-xs text-xs text-muted" x-text="$t('checkin.scanHint')"></p>
                        </div>
                    </template>
                    <template x-if="query.trim() !== '' && results.length === 0">
                        <p class="py-8 text-center text-sm text-muted" x-text="$t('common.noResults')"></p>
                    </template>
                    <ul class="space-y-2" x-show="query.trim() !== '' && results.length > 0">
                        <template x-for="s in results" :key="s.id">
                            <li class="flex items-center gap-3 rounded-xl border border-themed p-3">
                                <img :src="s.photo" :alt="s.name" class="h-11 w-11 rounded-full object-cover" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-heading" x-text="s.name"></p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <x-gym.status-pill status="s.status" />
                                        <template x-if="s.status !== 'ativo'">
                                            <span class="text-xs text-warning-600" x-text="$t('checkin.blockedStatus', { status: $t('studentStatus.' + s.status).toLowerCase() })"></span>
                                        </template>
                                    </div>
                                </div>
                                <button type="button"
                                    @click="$store.gym.checkIn(s.id); $store.ui.notify($t('checkin.done', { name: s.name }), s.status !== 'ativo' ? 'warning' : 'success'); query = ''"
                                    class="flex h-10 shrink-0 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="scan" :size="16" /> <span x-text="$t('checkin.register')"></span>
                                </button>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            {{-- Today's list --}}
            <div class="surface-card rounded-2xl border p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('checkin.todayTitle')"></h3>
                    <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15" x-text="$t('checkin.todayCount', { count: today.length })"></span>
                </div>
                <template x-if="today.length === 0"><p class="mt-6 text-center text-sm text-muted" x-text="$t('checkin.noToday')"></p></template>
                <ul class="mt-3 max-h-[28rem] divide-y divide-themed overflow-y-auto no-scrollbar" x-show="today.length > 0">
                    <template x-for="c in today" :key="c.id">
                        <li class="flex items-center gap-3 py-3" x-data="{ stu: $store.gym.students.find(s => s.id === c.studentId) }">
                            <template x-if="stu">
                                <span class="contents">
                                    <img :src="stu.photo" :alt="stu.name" class="h-9 w-9 rounded-full object-cover" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="stu.name"></p>
                                        <p class="truncate text-xs text-muted" x-text="$store.gym.planName(stu.planId)"></p>
                                    </div>
                                    <span class="shrink-0 text-xs text-muted" x-text="$t('checkin.at', { time: window.gyHelpers.formatTime(c.at) })"></span>
                                </span>
                            </template>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function checkinPage() {
                return {
                    query: '',
                    get results() {
                        if (!this.query.trim()) return [];
                        return window.gyHelpers.searchStudents($store.gym.students, this.query).slice(0, 6);
                    },
                    get today() { return window.gyHelpers.todayCheckins($store.gym.checkins); },
                };
            }
        </script>
    @endpush
</x-layout.app>
