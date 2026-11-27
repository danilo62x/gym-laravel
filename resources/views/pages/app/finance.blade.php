<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="financePage()">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('finance.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('finance.subtitle')"></p>
        </div>

        {{-- KPIs --}}
        <div class="mb-5 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <x-gym.kpi-card titleKey="finance.kpis.received" value="$currency(revenue)" icon="dollar" accent="success" />
            <x-gym.kpi-card titleKey="finance.kpis.pending" value="$currency(pending)" icon="clock" accent="warning" />
            <x-gym.kpi-card titleKey="finance.kpis.overdue" value="$currency(overdue)" icon="trending-down" accent="error" />
        </div>

        {{-- Filter --}}
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <select x-model="statusFilter" class="h-10 rounded-lg border border-themed bg-card-bg px-3 text-sm text-body focus-ring surface-card">
                <option value="" x-text="$t('finance.filters.allStatuses')"></option>
                <template x-for="s in ['pago','pendente','atrasado']" :key="s"><option :value="s" x-text="$t('paymentStatus.' + s)"></option></template>
            </select>
        </div>

        {{-- Table --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.student')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.competence')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.due')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.amount')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in paged" :key="p.id">
                            <tr class="border-b border-themed last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50" x-data="{ stu: $store.gym.students.find(s => s.id === p.studentId) }">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="stu?.photo" :alt="stu?.name" class="h-9 w-9 rounded-full object-cover" />
                                        <span class="font-medium text-heading" x-text="stu?.name || '—'"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="p.competence"></td>
                                <td class="px-5 py-3 text-muted" x-text="$date(p.dueDate)"></td>
                                <td class="px-5 py-3 font-semibold text-heading" x-text="$currency(p.amount)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="({ pago: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', pendente: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', atrasado: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' })[p.status]"
                                        x-text="$t('paymentStatus.' + p.status)"></span>
                                </td>
                                <td class="px-5 py-3">
                                    <template x-if="p.status !== 'pago'">
                                        <div class="flex justify-end">
                                            <button type="button" @click="$store.gym.registerPayment(p.id); $store.ui.notifySuccess($t('finance.received'))"
                                                class="flex items-center gap-1.5 rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body hover:bg-success-50 hover:text-success-600 dark:hover:bg-success-500/10">
                                                <x-icon name="check" :size="14" /> <span x-text="$t('finance.registerPayment')"></span>
                                            </button>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filtered.length === 0">
                            <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-muted" x-text="$t('common.noResults')"></td></tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages" class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-50" x-text="$t('common.next')"></button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function financePage() {
                return {
                    statusFilter: '', page: 1, pageSize: 10,
                    get competence() { return window.gyHelpers.currentCompetence(); },
                    get revenue() { return window.gyHelpers.revenueThisMonth($store.gym.payments); },
                    get overdue() { return window.gyHelpers.overdueAmount($store.gym.payments); },
                    get pending() { return window.gyHelpers.pendingThisMonth($store.gym.payments); },
                    get filtered() {
                        let out = $store.gym.payments.filter(p => p.competence === this.competence);
                        if (this.statusFilter) out = out.filter(p => p.status === this.statusFilter);
                        return out;
                    },
                    get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.pageSize)); },
                    get paged() {
                        const p = Math.min(this.page, this.totalPages);
                        return window.gyHelpers.paginate(this.filtered, p, this.pageSize);
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
