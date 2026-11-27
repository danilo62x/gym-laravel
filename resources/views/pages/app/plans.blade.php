<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="plansAdmin()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('plansAdmin.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('plansAdmin.subtitle')"></p>
        </div>

        {{-- Tabs --}}
        <div class="mb-6 flex gap-1 border-b border-themed">
            <template x-for="(tb, i) in [['plansAdmin.tabPlans','award'],['plansAdmin.tabEnrollments','users']]" :key="i">
                <button type="button" @click="tab = i"
                    class="flex items-center gap-1.5 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === i ? 'border-brand-500 text-brand-600' : 'border-transparent text-muted hover:text-heading'">
                    <span x-text="$t(tb[0])"></span>
                </button>
            </template>
        </div>

        {{-- Plans tab --}}
        <div x-show="tab === 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <template x-for="p in $store.gym.plans" :key="p.id">
                <div class="relative flex flex-col rounded-2xl border p-6 shadow-theme-sm surface-card" :class="p.popular ? 'border-brand-500 ring-1 ring-brand-500' : 'border-themed'">
                    <template x-if="p.popular">
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-3 py-1 text-xs font-semibold text-white shadow-theme-sm" x-text="$t('plansPage.popular')"></span>
                    </template>
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="award" :size="22" /></span>
                        <div>
                            <h3 class="text-lg font-bold text-heading" x-text="p.name"></h3>
                            <p class="text-xs text-muted" x-text="$t('planPeriods.' + p.period)"></p>
                        </div>
                    </div>
                    <div class="mt-5">
                        <span class="text-title-sm font-bold text-heading" x-text="$currency(p.monthly)"></span>
                        <span class="text-sm text-muted" x-text="$t('common.perMonth')"></span>
                    </div>
                    <ul class="mt-5 flex-1 space-y-3 text-sm">
                        <template x-for="f in p.features" :key="f">
                            <li class="flex items-center gap-2.5 text-body">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check" :size="13" :strokeWidth="2.5" /></span>
                                <span x-text="$t('plans.features.' + f)"></span>
                            </li>
                        </template>
                    </ul>
                    <span class="mt-6 flex h-11 w-full items-center justify-center rounded-lg border border-themed text-sm font-medium text-body"
                        x-text="$t('plansAdmin.activeStudents', { count: studentsByPlan(p.id) })"></span>
                </div>
            </template>
        </div>

        {{-- Enrollments tab --}}
        <div x-show="tab === 1" class="overflow-x-auto rounded-2xl border border-themed surface-card">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead>
                    <tr class="border-b border-themed text-muted">
                        <th class="px-5 py-3 font-medium" x-text="$t('students.columns.name')"></th>
                        <th class="px-5 py-3 font-medium" x-text="$t('students.columns.plan')"></th>
                        <th class="px-5 py-3 font-medium" x-text="$t('students.columns.status')"></th>
                        <th class="px-5 py-3 font-medium" x-text="$t('students.form.enrolledAt')"></th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="s in $store.gym.students.slice(0, 14)" :key="s.id">
                        <tr class="border-b border-themed last:border-0">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img :src="s.photo" :alt="s.name" class="h-9 w-9 rounded-full object-cover" />
                                    <span class="font-medium text-heading" x-text="s.name"></span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-muted" x-text="$store.gym.planName(s.planId)"></td>
                            <td class="px-5 py-3"><x-gym.status-pill status="s.status" /></td>
                            <td class="px-5 py-3 text-muted" x-text="$date(s.enrolledAt)"></td>
                            <td class="px-5 py-3 text-right">
                                <button type="button" @click="openEnroll(s)" class="rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('plansAdmin.changePlan')"></button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Enroll modal --}}
        <div x-show="enrolling" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="enrolling = null">
            <div class="absolute inset-0 bg-gray-900/50" @click="enrolling = null"></div>
            <div class="surface-card relative w-full max-w-md rounded-2xl border p-6 shadow-theme-xl" x-transition>
                <div class="mb-1 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('plansAdmin.enrollTitle')"></h3>
                    <button type="button" @click="enrolling = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
                </div>
                <p class="mb-4 text-sm text-muted" x-text="enrolling?.name"></p>
                <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('plansAdmin.changePlan')"></label>
                <select x-model="selectedPlan" class="focus-ring h-11 w-full rounded-lg border border-themed bg-card-bg px-3 text-sm text-body surface-card">
                    <template x-for="p in $store.gym.plans" :key="p.id"><option :value="p.id" x-text="p.name + ' — ' + $currency(p.monthly) + $t('common.perMonth')"></option></template>
                </select>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="enrolling = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="button" @click="$store.gym.enroll(enrolling.id, Number(selectedPlan)); $store.ui.notifySuccess($t('plansAdmin.enrolled')); enrolling = null" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function plansAdmin() {
                return {
                    tab: 0, enrolling: null, selectedPlan: 1,
                    studentsByPlan(planId) { return $store.gym.students.filter(s => s.planId === planId).length; },
                    openEnroll(s) { this.enrolling = s; this.selectedPlan = s.planId; },
                };
            }
        </script>
    @endpush
</x-layout.app>
